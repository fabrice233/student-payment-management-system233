<?php
/**
 * Payment Table
 * Student Payment Management System
 * Shows student information, amount paid, remaining amount (150,000 RWF)
 * Uses API for real-time updates
 */

require_once "../config/database.php";

// Get all students with payment status
$students = $database->query("SELECT * FROM students ORDER BY name");

// Calculate payment status for each student
$studentPayments = [];
foreach ($students as $student) {
    $payments = $database->query("SELECT * FROM payments WHERE student_id = ? ORDER BY created_at DESC", [$student['id']]);
    $totalPaid = array_sum(array_column($payments, 'amount'));
    $requiredPayment = 150000; // 150,000 RWF requirement
    $remaining = max(0, $requiredPayment - $totalPaid);
    
    $studentPayments[] = [
        'id' => $student['id'],
        'reg_number' => $student['reg_number'],
        'name' => $student['name'],
        'class' => $student['class'],
        'father_name' => $student['father_name'],
        'mother_name' => $student['mother_name'],
        'parent_phone_number' => $student['parent_phone_number'],
        'total_paid' => $totalPaid,
        'required_payment' => $requiredPayment,
        'remaining' => $remaining,
        'status' => $totalPaid >= $requiredPayment ? 'fully_paid' : ($totalPaid > 0 ? 'partially_paid' : 'not_paid'),
        'payment_count' => count($payments),
        'last_payment_date' => !empty($payments) ? $payments[0]['created_at'] : null
    ];
}

// Calculate statistics
$totalStudents = count($studentPayments);
$fullyPaid = 0;
$partiallyPaid = 0;
$notPaid = 0;
$totalCollected = 0;
$totalRemaining = 0;

foreach ($studentPayments as $student) {
    if ($student['status'] === 'fully_paid') $fullyPaid++;
    elseif ($student['status'] === 'partially_paid') $partiallyPaid++;
    else $notPaid++;
    
    $totalCollected += $student['total_paid'];
    $totalRemaining += $student['remaining'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Payment Table - Student Payment System</title>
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
            max-width: 1400px;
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
            margin-bottom: 15px;
        }
        
        .payment-requirement {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 15px 25px;
            border-radius: 15px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .payment-requirement h2 {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }
        
        .payment-requirement .amount {
            font-size: 2.5rem;
            font-weight: bold;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stat-value.success { color: #28a745; }
        .stat-value.warning { color: #ffc107; }
        .stat-value.danger { color: #dc3545; }
        .stat-value.info { color: #17a2b8; }
        
        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }
        
        .table-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            overflow-x: auto;
        }
        
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .table-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
        }
        
        .search-box {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .search-input {
            padding: 8px 16px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 1rem;
            width: 250px;
        }
        
        .filter-select {
            padding: 8px 16px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 1rem;
        }
        
        .payment-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }
        
        .payment-table th,
        .payment-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e9ecef;
        }
        
        .payment-table th {
            font-weight: 600;
            color: #555;
            background: #f8f9fa;
            position: sticky;
            top: 0;
        }
        
        .payment-table tbody tr:hover {
            background: #f8f9fa;
        }
        
        .student-info {
            font-weight: 600;
            color: #333;
        }
        
        .student-details {
            font-size: 0.85rem;
            color: #666;
        }
        
        .amount-paid {
            font-weight: 600;
            color: #28a745;
        }
        
        .amount-remaining {
            font-weight: 600;
            color: #dc3545;
        }
        
        .amount-remaining.paid {
            color: #28a745;
        }
        
        .payment-status {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .payment-status.fully-paid {
            background: #d4edda;
            color: #155724;
        }
        
        .payment-status.partially-paid {
            background: #fff3cd;
            color: #856404;
        }
        
        .payment-status.not-paid {
            background: #f8d7da;
            color: #721c24;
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
        
        .refresh-btn {
            background: #17a2b8;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }
        
        .refresh-btn:hover {
            background: #138496;
        }
        
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .table-header {
                flex-direction: column;
                gap: 15px;
            }
            
            .search-box {
                width: 100%;
                flex-direction: column;
            }
            
            .search-input {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Student Payment Table</h1>
            <div class="payment-requirement">
                <h2>Required Payment Per Student</h2>
                <div class="amount">150,000 RWF</div>
            </div>
            <div class="nav-links">
                <a href="student_registration.php">Student Registration</a>
                <a href="accountant_payment.php">Payment Recording</a>
                <a href="payment_table.php">Payment Table</a>
                <a href="../index.html">Home</a>
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value info"><?php echo $totalStudents; ?></div>
                <div class="stat-label">Total Students</div>
            </div>
            <div class="stat-card">
                <div class="stat-value success"><?php echo $fullyPaid; ?></div>
                <div class="stat-label">Fully Paid</div>
            </div>
            <div class="stat-card">
                <div class="stat-value warning"><?php echo $partiallyPaid; ?></div>
                <div class="stat-label">Partially Paid</div>
            </div>
            <div class="stat-card">
                <div class="stat-value danger"><?php echo $notPaid; ?></div>
                <div class="stat-label">Not Paid</div>
            </div>
            <div class="stat-card">
                <div class="stat-value success"><?php echo number_format($totalCollected); ?></div>
                <div class="stat-label">Total Collected (RWF)</div>
            </div>
            <div class="stat-card">
                <div class="stat-value danger"><?php echo number_format($totalRemaining); ?></div>
                <div class="stat-label">Total Remaining (RWF)</div>
            </div>
        </div>
        
        <div class="table-container">
            <div class="table-header">
                <h2 class="table-title">Student Payment Status</h2>
                <div class="search-box">
                    <input type="text" class="search-input" id="searchInput" placeholder="Search students...">
                    <select class="filter-select" id="statusFilter">
                        <option value="">All Status</option>
                        <option value="fully-paid">Fully Paid</option>
                        <option value="partially-paid">Partially Paid</option>
                        <option value="not-paid">Not Paid</option>
                    </select>
                    <button class="refresh-btn" onclick="loadData()">Refresh</button>
                </div>
            </div>
            
            <table class="payment-table" id="paymentTable">
                <thead>
                    <tr>
                        <th>Student Information</th>
                        <th>Class</th>
                        <th>Parent Phone</th>
                        <th>Required Amount</th>
                        <th>Amount Paid</th>
                        <th>Remaining</th>
                        <th>Status</th>
                        <th>Last Payment</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php foreach ($studentPayments as $student): ?>
                        <tr data-status="<?php echo $student['status']; ?>">
                            <td>
                                <div class="student-info"><?php echo htmlspecialchars($student['name']); ?></div>
                                <div class="student-details"><?php echo htmlspecialchars($student['reg_number']); ?></div>
                                <div class="student-details"><?php echo htmlspecialchars($student['father_name']); ?> & <?php echo htmlspecialchars($student['mother_name']); ?></div>
                            </td>
                            <td><?php echo htmlspecialchars($student['class']); ?></td>
                            <td><?php echo htmlspecialchars($student['parent_phone_number']); ?></td>
                            <td><strong><?php echo number_format($student['required_payment']); ?></strong> RWF</td>
                            <td class="amount-paid"><?php echo number_format($student['total_paid']); ?> RWF</td>
                            <td class="amount-remaining <?php echo $student['remaining'] <= 0 ? 'paid' : ''; ?>">
                                <?php echo number_format($student['remaining']); ?> RWF
                            </td>
                            <td>
                                <span class="payment-status <?php echo $student['status']; ?>">
                                    <?php 
                                    echo $student['status'] === 'fully_paid' ? 'Fully Paid' : 
                                         ($student['status'] === 'partially_paid' ? 'Partially Paid' : 'Not Paid'); 
                                    ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($student['last_payment_date']): ?>
                                    <?php echo date('M j, Y', strtotime($student['last_payment_date'])); ?>
                                <?php else: ?>
                                    <span style="color: #999;">No payments</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <script src="../api_connector.js"></script>
    <script>
        // Student payment data
        const studentPayments = <?php echo json_encode($studentPayments); ?>;
        
        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#tableBody tr');
            
            rows.forEach(row => {
                const studentInfo = row.querySelector('.student-info').textContent.toLowerCase();
                const studentDetails = row.querySelector('.student-details').textContent.toLowerCase();
                
                if (studentInfo.includes(searchTerm) || studentDetails.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
        
        // Status filter functionality
        document.getElementById('statusFilter').addEventListener('change', function() {
            const filterValue = this.value;
            const rows = document.querySelectorAll('#tableBody tr');
            
            rows.forEach(row => {
                if (filterValue === '' || row.dataset.status === filterValue) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
        
        // Load data via API
        async function loadData() {
            try {
                if (window.api) {
                    const response = await window.api.request('all');
                    if (response && response.data) {
                        updateTable(response.data);
                    }
                }
            } catch (error) {
                console.error('Failed to load data:', error);
            }
        }
        
        function updateTable(data) {
            const tbody = document.getElementById('tableBody');
            tbody.innerHTML = '';
            
            data.forEach(student => {
                const row = document.createElement('tr');
                row.dataset.status = student.status;
                
                row.innerHTML = `
                    <td>
                        <div class="student-info">${student.name}</div>
                        <div class="student-details">${student.reg_number}</div>
                        <div class="student-details">${student.father_name} & ${student.mother_name}</div>
                    </td>
                    <td>${student.class}</td>
                    <td>${student.parent_phone_number}</td>
                    <td><strong>${student.required_payment.toLocaleString()}</strong> RWF</td>
                    <td class="amount-paid">${student.total_paid.toLocaleString()} RWF</td>
                    <td class="amount-remaining ${student.remaining <= 0 ? 'paid' : ''}">
                        ${student.remaining.toLocaleString()} RWF
                    </td>
                    <td>
                        <span class="payment-status ${student.status}">
                            ${student.status === 'fully_paid' ? 'Fully Paid' : 
                              (student.status === 'partially_paid' ? 'Partially Paid' : 'Not Paid')}
                        </span>
                    </td>
                    <td>
                        ${student.last_payment_date ? 
                            new Date(student.last_payment_date).toLocaleDateString() : 
                            '<span style="color: #999;">No payments</span>'}
                    </td>
                `;
                
                tbody.appendChild(row);
            });
        }
        
        // Auto-refresh every 30 seconds
        setInterval(loadData, 30000);
    </script>
</body>
</html>
