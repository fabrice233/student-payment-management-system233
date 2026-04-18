<?php
/**
 * Student Registration Form
 * Part 1: Student Registration System
 */

require_once "../config/database.php";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reg_number = $_POST['reg_number'] ?? '';
    $name = $_POST['name'] ?? '';
    $class = $_POST['class'] ?? '';
    $father_name = $_POST['father_name'] ?? '';
    $mother_name = $_POST['mother_name'] ?? '';
    $parent_phone_number = $_POST['parent_phone_number'] ?? '';
    
    // Validation
    if (!empty($reg_number) && !empty($name) && !empty($class) && 
        !empty($father_name) && !empty($mother_name) && !empty($parent_phone_number)) {
        
        // Check if registration number already exists
        $check_sql = "SELECT id FROM students WHERE reg_number = ?";
        $existing = $database->query($check_sql, [$reg_number]);
        
        if (empty($existing)) {
            // Insert student
            $student_data = [
                'reg_number' => $reg_number,
                'name' => $name,
                'class' => $class,
                'father_name' => $father_name,
                'mother_name' => $mother_name,
                'parent_phone_number' => $parent_phone_number
            ];
            
            $success = $database->insert('students', $student_data);
            
            if ($success) {
                $success_message = "Student registered successfully!";
                // Clear form
                $reg_number = $name = $class = $father_name = $mother_name = $parent_phone_number = '';
            } else {
                $error_message = "Failed to register student. Please try again.";
            }
        } else {
            $error_message = "Registration number already exists!";
        }
    } else {
        $error_message = "Please fill in all required fields.";
    }
}

// Get all students for display
$students = $database->query("SELECT * FROM students ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - Student Payment System</title>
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
        
        .form-input, .form-select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 1rem;
            background: #f8f9fa;
            transition: border-color 0.3s ease;
        }
        
        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: #667eea;
            background: white;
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
                <h2 class="section-title">Register New Student</h2>
                
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label" for="reg_number">Registration Number *</label>
                        <input type="text" class="form-input" id="reg_number" name="reg_number" 
                               value="<?php echo htmlspecialchars($reg_number ?? ''); ?>" 
                               placeholder="Enter registration number" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="name">Student Name *</label>
                        <input type="text" class="form-input" id="name" name="name" 
                               value="<?php echo htmlspecialchars($name ?? ''); ?>" 
                               placeholder="Enter student name" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="class">Class *</label>
                        <select class="form-select" id="class" name="class" required>
                            <option value="">Select class...</option>
                            <option value="Grade 1" <?php echo (isset($class) && $class == 'Grade 1') ? 'selected' : ''; ?>>Grade 1</option>
                            <option value="Grade 2" <?php echo (isset($class) && $class == 'Grade 2') ? 'selected' : ''; ?>>Grade 2</option>
                            <option value="Grade 3" <?php echo (isset($class) && $class == 'Grade 3') ? 'selected' : ''; ?>>Grade 3</option>
                            <option value="Grade 4" <?php echo (isset($class) && $class == 'Grade 4') ? 'selected' : ''; ?>>Grade 4</option>
                            <option value="Grade 5" <?php echo (isset($class) && $class == 'Grade 5') ? 'selected' : ''; ?>>Grade 5</option>
                            <option value="Grade 6" <?php echo (isset($class) && $class == 'Grade 6') ? 'selected' : ''; ?>>Grade 6</option>
                            <option value="Grade 7" <?php echo (isset($class) && $class == 'Grade 7') ? 'selected' : ''; ?>>Grade 7</option>
                            <option value="Grade 8" <?php echo (isset($class) && $class == 'Grade 8') ? 'selected' : ''; ?>>Grade 8</option>
                            <option value="Grade 9" <?php echo (isset($class) && $class == 'Grade 9') ? 'selected' : ''; ?>>Grade 9</option>
                            <option value="Grade 10" <?php echo (isset($class) && $class == 'Grade 10') ? 'selected' : ''; ?>>Grade 10</option>
                            <option value="Grade 11" <?php echo (isset($class) && $class == 'Grade 11') ? 'selected' : ''; ?>>Grade 11</option>
                            <option value="Grade 12" <?php echo (isset($class) && $class == 'Grade 12') ? 'selected' : ''; ?>>Grade 12</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="father_name">Father Name *</label>
                        <input type="text" class="form-input" id="father_name" name="father_name" 
                               value="<?php echo htmlspecialchars($father_name ?? ''); ?>" 
                               placeholder="Enter father's name" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="mother_name">Mother Name *</label>
                        <input type="text" class="form-input" id="mother_name" name="mother_name" 
                               value="<?php echo htmlspecialchars($mother_name ?? ''); ?>" 
                               placeholder="Enter mother's name" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="parent_phone_number">Parent Phone Number *</label>
                        <input type="text" class="form-input" id="parent_phone_number" name="parent_phone_number" 
                               value="<?php echo htmlspecialchars($parent_phone_number ?? ''); ?>" 
                               placeholder="Enter parent phone number" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Register Student</button>
                </form>
            </div>
            
            <div class="table-section">
                <h2 class="section-title">Registered Students</h2>
                
                <?php if (!empty($students)): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Reg Number</th>
                                <th>Name</th>
                                <th>Class</th>
                                <th>Father</th>
                                <th>Mother</th>
                                <th>Phone</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($student['reg_number']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($student['name']); ?></td>
                                    <td><?php echo htmlspecialchars($student['class']); ?></td>
                                    <td><?php echo htmlspecialchars($student['father_name']); ?></td>
                                    <td><?php echo htmlspecialchars($student['mother_name']); ?></td>
                                    <td><?php echo htmlspecialchars($student['parent_phone_number']); ?></td>
                                    <td><span class="badge badge-success"><?php echo htmlspecialchars($student['status']); ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; padding: 30px; color: #666;">No students registered yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
