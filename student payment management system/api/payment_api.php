<?php
/**
 * Payment API
 * Student Payment Management System
 * Connects payment recording and payment table
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

require_once '../config/database.php';

class PaymentAPI {
    private $db;
    private $required_payment = 150000; // 150,000 RWF requirement
    
    public function __construct() {
        $this->db = new Database();
    }
    
    // Get all students for dropdown
    public function getStudents() {
        try {
            $students = $this->db->query("SELECT id, reg_number, name, class FROM students WHERE status = 'active' ORDER BY name");
            return [
                'success' => true,
                'data' => $students
            ];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    // Get student payment details
    public function getStudentPayment($studentId) {
        try {
            $student = $this->db->query("SELECT * FROM students WHERE id = ?", [$studentId]);
            if (empty($student)) {
                return ['success' => false, 'error' => 'Student not found'];
            }
            
            $payments = $this->db->query("SELECT * FROM payments WHERE student_id = ? ORDER BY created_at DESC", [$studentId]);
            $totalPaid = array_sum(array_column($payments, 'amount'));
            $remaining = $this->required_payment - $totalPaid;
            
            return [
                'success' => true,
                'data' => [
                    'student' => $student[0],
                    'payments' => $payments,
                    'total_paid' => $totalPaid,
                    'required_payment' => $this->required_payment,
                    'remaining' => max(0, $remaining),
                    'status' => $totalPaid >= $this->required_payment ? 'fully_paid' : ($totalPaid > 0 ? 'partially_paid' : 'not_paid')
                ]
            ];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    // Get all students with payment status
    public function getAllStudentsPaymentStatus() {
        try {
            $students = $this->db->query("SELECT * FROM students ORDER BY name");
            $result = [];
            
            foreach ($students as $student) {
                $payments = $this->db->query("SELECT * FROM payments WHERE student_id = ?", [$student['id']]);
                $totalPaid = array_sum(array_column($payments, 'amount'));
                $remaining = $this->required_payment - $totalPaid;
                
                $result[] = [
                    'id' => $student['id'],
                    'reg_number' => $student['reg_number'],
                    'name' => $student['name'],
                    'class' => $student['class'],
                    'father_name' => $student['father_name'],
                    'mother_name' => $student['mother_name'],
                    'parent_phone_number' => $student['parent_phone_number'],
                    'total_paid' => $totalPaid,
                    'required_payment' => $this->required_payment,
                    'remaining' => max(0, $remaining),
                    'status' => $totalPaid >= $this->required_payment ? 'fully_paid' : ($totalPaid > 0 ? 'partially_paid' : 'not_paid'),
                    'payment_count' => count($payments)
                ];
            }
            
            return [
                'success' => true,
                'data' => $result
            ];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    // Record payment
    public function recordPayment($data) {
        try {
            $required = ['student_id', 'amount', 'payment_method'];
            foreach ($required as $field) {
                if (empty($data[$field])) {
                    return ['success' => false, 'error' => "Missing required field: $field"];
                }
            }
            
            // Verify student exists
            $student = $this->db->query("SELECT id FROM students WHERE id = ?", [$data['student_id']]);
            if (empty($student)) {
                return ['success' => false, 'error' => 'Student not found'];
            }
            
            // Get current payment status
            $currentPayments = $this->db->query("SELECT * FROM payments WHERE student_id = ?", [$data['student_id']]);
            $totalPaid = array_sum(array_column($currentPayments, 'amount'));
            $remaining = $this->required_payment - $totalPaid;
            
            // Generate receipt number
            $receiptNumber = 'RCPT' . date('YmdHis') . rand(1000, 9999);
            
            // Insert payment
            $paymentData = [
                'student_id' => $data['student_id'],
                'amount' => $data['amount'],
                'payment_method' => $data['payment_method'],
                'receipt_number' => $receiptNumber,
                'payment_type' => $data['payment_type'] ?? 'tuition',
                'notes' => $data['notes'] ?? '',
                'status' => 'completed',
                'payment_date' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $success = $this->db->insert('payments', $paymentData);
            
            if ($success) {
                $newTotal = $totalPaid + $data['amount'];
                $newRemaining = $this->required_payment - $newTotal;
                
                return [
                    'success' => true,
                    'data' => [
                        'payment_id' => $this->db->getLastInsertId(),
                        'receipt_number' => $receiptNumber,
                        'amount' => $data['amount'],
                        'new_total_paid' => $newTotal,
                        'new_remaining' => max(0, $newRemaining),
                        'message' => 'Payment recorded successfully'
                    ]
                ];
            }
            
            return ['success' => false, 'error' => 'Failed to record payment'];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    // Get system statistics
    public function getStatistics() {
        try {
            $students = $this->db->query("SELECT COUNT(*) as total FROM students WHERE status = 'active'")[0]['total'];
            $payments = $this->db->query("SELECT COUNT(*) as total, SUM(amount) as amount FROM payments")[0];
            
            $allStatus = $this->getAllStudentsPaymentStatus();
            $fullyPaid = 0;
            $partiallyPaid = 0;
            $notPaid = 0;
            $totalCollected = 0;
            $totalRemaining = 0;
            
            if ($allStatus['success']) {
                foreach ($allStatus['data'] as $student) {
                    if ($student['status'] === 'fully_paid') $fullyPaid++;
                    elseif ($student['status'] === 'partially_paid') $partiallyPaid++;
                    else $notPaid++;
                    
                    $totalCollected += $student['total_paid'];
                    $totalRemaining += $student['remaining'];
                }
            }
            
            return [
                'success' => true,
                'data' => [
                    'total_students' => $students,
                    'total_payments' => $payments['total'] ?? 0,
                    'total_collected' => $totalCollected,
                    'total_remaining' => $totalRemaining,
                    'fully_paid' => $fullyPaid,
                    'partially_paid' => $partiallyPaid,
                    'not_paid' => $notPaid,
                    'required_payment' => $this->required_payment
                ]
            ];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}

// Handle API requests
$api = new PaymentAPI();
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

switch ($method) {
    case 'GET':
        switch ($action) {
            case 'students':
                echo json_encode($api->getStudents());
                break;
            case 'student':
                $id = $_GET['id'] ?? 0;
                echo json_encode($api->getStudentPayment($id));
                break;
            case 'all':
                echo json_encode($api->getAllStudentsPaymentStatus());
                break;
            case 'statistics':
                echo json_encode($api->getStatistics());
                break;
            default:
                echo json_encode(['success' => false, 'error' => 'Invalid action']);
        }
        break;
        
    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        switch ($action) {
            case 'record':
                echo json_encode($api->recordPayment($input));
                break;
            default:
                echo json_encode(['success' => false, 'error' => 'Invalid action']);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'error' => 'Method not allowed']);
}
?>
