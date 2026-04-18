<?php
/**
 * Payment Processing Form
 * Part 2: Payment Processing System
 * Only allows payments for registered students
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

// Get recent payments for display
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
    <title>Payment Processing - Student Payment System</title>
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
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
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
            margin-bottom: 10px;
        }
        
        .main-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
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
        
        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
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
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
        }
        
        .stat-value {
            font-size: 1.5rem;
            font-weight: bold;
            color: #667eea;
        }
        
        .stat-label {
            color: #666;
            font-size: 0.9rem;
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
            <h1>Student Payment Management System</h1>
            <div class="nav-links">
                <a href="student_registration.php">Student Registration</a>
                <a href="payment_processing.php">Payment Processing</a>
                <a href="../index.html">Home</a>
            </div>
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
                <h2 class="section-title">Process Payment</h2>
                
                <?php if (empty($students)): ?>
                    <div class="alert alert-info">
                        <strong>Notice:</strong> No registered students found. Please register students first before processing payments.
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
                            <label class="form-label" for="amount">Amount Paid *</label>
                            <input type="number" class="form-input" id="amount" name="amount" 
                                   step="0.01" min="0.01" placeholder="Enter amount" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="payment_method">Payment Method *</label>
                            <select class="form-select" id="payment_method" name="payment_method" required>
                                <option value="">Select payment method...</option>
                                <option value="cash">Cash</option>
                                <option value="credit_card">Credit Card</option>
                                <option value="debit_card">Debit Card</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="mobile_money">Mobile Money</option>
                                <option value="check">Check</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="notes">Notes (Optional)</label>
                            <textarea class="form-textarea" id="notes" name="notes" 
                                      placeholder="Add any additional notes about this payment..."></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Process Payment</button>
                    </form>
                <?php endif; ?>
            </div>
            
            <div class="table-section">
                <h2 class="section-title">Recent Payments</h2>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-value"><?php echo count($students); ?></div>
                        <div class="stat-label">Registered Students</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?php echo count($recent_payments); ?></div>
                        <div class="stat-label">Recent Payments</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">$<?php echo number_format(array_sum(array_column($recent_payments, 'amount')), 2); ?></div>
                        <div class="stat-label">Total Revenue</div>
                    </div>
                </div>
                
                <?php if (!empty($recent_payments)): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Receipt #</th>
                                <th>Student</th>
                                <th>Amount</th>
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
                                    <td><strong>$<?php echo number_format($payment['amount'], 2); ?></strong></td>
                                    <td><?php echo htmlspecialchars($payment['payment_method']); ?></td>
                                    <td><?php echo date('M j, Y', strtotime($payment['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; padding: 30px; color: #666;">No payments processed yet.</p>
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
