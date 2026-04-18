<?php
/**
 * Accountant Payment Recording Form
 * Student Payment Management System
 * Records payments with student selection and amount tracking
 */

require_once "../config/database.php";

// Get all registered students for dropdown
$students = $database->query("SELECT id, reg_number, name, class FROM students WHERE status = 'active' ORDER BY name");

// Handle payment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'] ?? '';
    $amount = $_POST['amount'] ?? '';
    $payment_method = $_POST['payment_method'] ?? '';
    $notes = $_POST['notes'] ?? '';
    
    // Validation
    if (!empty($student_id) && !empty($amount) && !empty($payment_method)) {
        // Verify student exists and is registered
        $student_check = $database->query("SELECT id, name, reg_number FROM students WHERE id = ? AND status = 'active'", [$student_id]);
        
        if (!empty($student_check)) {
            $student = $student_check[0];
            
            // Generate receipt number
            $receipt_number = 'RCPT' . date('YmdHis') . rand(1000, 9999);
            
            // Insert payment
            $payment_data = [
                'student_id' => $student_id,
                'amount' => $amount,
                'payment_method' => $payment_method,
                'receipt_number' => $receipt_number,
                'payment_type' => 'tuition',
                'status' => 'completed',
                'payment_date' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'notes' => $notes
            ];
            
            $success = $database->insert('payments', $payment_data);
            
            if ($success) {
                $success_message = "Payment recorded successfully! Receipt: $receipt_number";
                // Clear form
                $student_id = $amount = $payment_method = $notes = '';
            } else {
                $error_message = "Failed to record payment. Please try again.";
            }
        } else {
            $error_message = "Student not found or not registered!";
        }
    } else {
        $error_message = "Please fill in all required fields.";
    }
}

// Get recent payments for reference
$recent_payments = $database->query("
    SELECT p.*, s.name as student_name, s.reg_number 
    FROM payments p 
    JOIN students s ON p.student_id = s.id 
    ORDER BY p.created_at DESC 
    LIMIT 10
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accountant Payment Recording - Student Payment System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            background: rgba(255,255,255,0.1);
            color: white;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        
        .main-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .form-section, .table-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 20px;
            color: #333;
            text-align: center;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #555;
        }
        
        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 1rem;
            background: #f8f9fa;
            transition: border-color 0.3s ease;
        }
        
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none;
            border-color: #667eea;
            background: white;
        }
        
        .form-textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .student-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
        }
        
        .student-info h4 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .student-info p {
            margin: 5px 0;
            color: #666;
        }
        
        .btn {
            padding: 14px 32px;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            width: 100%;
            text-align: center;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .table th,
        .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e9ecef;
        }
        
        .table th {
            font-weight: 600;
            color: #555;
            background: #f8f9fa;
        }
        
        .table tbody tr:hover {
            background: #f8f9fa;
        }
        
        .badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .badge-success {
            background: #d4edda;
            color: #155724;
        }
        
        .nav-links {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            padding: 10px 20px;
            border-radius: 8px;
            background: rgba(255,255,255,0.2);
            transition: background 0.3s ease;
        }
        
        .nav-links a:hover {
            background: rgba(255,255,255,0.3);
        }
        
        .payment-requirement {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid #b3d9ff;
        }
        
        .payment-requirement h3 {
            color: #004085;
            margin-bottom: 10px;
        }
        
        .payment-requirement .amount {
            font-size: 2rem;
            font-weight: bold;
            color: #004085;
        }
        
        @media (max-width: 768px) {
            .main-content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Accountant Payment Recording</h1>
            <div class="nav-links">
                <a href="student_registration.php">Student Registration</a>
                <a href="accountant_payment.php">Payment Recording</a>
                <a href="payment_table.php">Payment Table</a>
                <a href="../index.html">Home</a>
            </div>
        </div>
        
        <div class="payment-requirement">
            <h3>Required Payment Per Student</h3>
            <div class="amount">150,000 RWF</div>
        </div>
        
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success">
                <strong>Success!</strong> <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error_message)): ?>
            <div class="alert alert-error">
                <strong>Error!</strong> <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>
        
        <div class="main-content">
            <div class="form-section">
                <h2 class="section-title">Record New Payment</h2>
                
                <?php if (empty($students)): ?>
                    <div class="alert alert-error">
                        <strong>Notice:</strong> No registered students found. Please register students first before recording payments.
                    </div>
                <?php else: ?>
                    <form method="POST">
                        <div class="form-group">
                            <label class="form-label" for="student_id">Select Student *</label>
                            <select class="form-select" id="student_id" name="student_id" required onchange="showStudentInfo(this.value)">
                                <option value="">Choose a registered student...</option>
                                <?php foreach ($students as $student): ?>
                                    <option value="<?php echo $student['id']; ?>">
                                        <?php echo htmlspecialchars($student['reg_number'] . ' - ' . $student['name'] . ' (' . $student['class'] . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div id="studentInfo" style="display: none;">
                            <div class="student-info">
                                <h4>Student Information</h4>
                                <p><strong>Name:</strong> <span id="studentName"></span></p>
                                <p><strong>Registration:</strong> <span id="studentRegNumber"></span></p>
                                <p><strong>Class:</strong> <span id="studentClass"></span></p>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="amount">Amount Paid (RWF) *</label>
                            <input type="number" class="form-input" id="amount" name="amount" 
                                   step="1" min="1" placeholder="Enter amount in RWF" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="payment_method">Payment Method *</label>
                            <select class="form-select" id="payment_method" name="payment_method" required>
                                <option value="">Select payment method...</option>
                                <option value="cash">Cash</option>
                                <option value="mobile_money">Mobile Money</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="credit_card">Credit Card</option>
                                <option value="debit_card">Debit Card</option>
                                <option value="check">Check</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="notes">Notes (Optional)</label>
                            <textarea class="form-textarea" id="notes" name="notes" 
                                      placeholder="Add any additional notes about this payment..."></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Record Payment</button>
                    </form>
                <?php endif; ?>
            </div>
            
            <div class="table-section">
                <h2 class="section-title">Recent Payments</h2>
                
                <?php if (!empty($recent_payments)): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Receipt #</th>
                                <th>Student</th>
                                <th>Amount (RWF)</th>
                                <th>Method</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_payments as $payment): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($payment['receipt_number']); ?></strong></td>
                                    <td>
                                        <?php echo htmlspecialchars($payment['student_name']); ?><br>
                                        <small><?php echo htmlspecialchars($payment['reg_number']); ?></small>
                                    </td>
                                    <td><strong><?php echo number_format($payment['amount']); ?> RWF</strong></td>
                                    <td><?php echo htmlspecialchars($payment['payment_method']); ?></td>
                                    <td><?php echo date('M j, Y', strtotime($payment['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; padding: 30px; color: #666;">No payments recorded yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script>
        // Student data for quick lookup
        const students = <?php echo json_encode($students); ?>;
        
        function showStudentInfo(studentId) {
            const infoDiv = document.getElementById('studentInfo');
            
            if (!studentId) {
                infoDiv.style.display = 'none';
                return;
            }
            
            const student = students.find(s => s.id == studentId);
            if (student) {
                document.getElementById('studentName').textContent = student.name;
                document.getElementById('studentRegNumber').textContent = student.reg_number;
                document.getElementById('studentClass').textContent = student.class;
                infoDiv.style.display = 'block';
            }
        }
        
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const studentId = document.getElementById('student_id').value;
            const amount = document.getElementById('amount').value;
            const paymentMethod = document.getElementById('payment_method').value;
            
            if (!studentId || !amount || !paymentMethod) {
                e.preventDefault();
                alert('Please fill in all required fields.');
                return false;
            }
            
            if (parseFloat(amount) <= 0) {
                e.preventDefault();
                alert('Amount must be greater than 0.');
                return false;
            }
        });
    </script>
</body>
</html>
