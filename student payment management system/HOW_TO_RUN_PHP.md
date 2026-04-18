# How to Run PHP Files in Student Payment Management System

## 🚀 Methods to Run PHP Files

### Method 1: Direct File Access (Recommended)
1. **Open your browser** (Chrome, Firefox, Edge, etc.)
2. **Copy file path** from below
3. **Paste in browser address bar** and press Enter

### Method 2: PHP Built-in Server
1. **Open Command Prompt** or PowerShell
2. **Navigate to project folder**:
   ```bash
   cd "f:/project/student payment management system"
   ```
3. **Start PHP server**:
   ```bash
   php -S localhost:8000
   ```
4. **Open browser** and go to: `http://localhost:8000`

### Method 3: XAMPP/WAMP
1. **Install XAMPP** or **WAMP** server
2. **Copy project folder** to `htdocs` (XAMPP) or `www` (WAMP)
3. **Start Apache server** from XAMPP/WAMP control panel
4. **Access via browser**: `http://localhost/student_payment_management_system`

### Method 4: Web Hosting
1. **Upload all files** to PHP hosting server
2. **Access via domain**: `http://yourdomain.com/student_payment_management_system`

## 📁 File Paths for Direct Access

### Main Pages:
```
file:///f:/project/student payment management system/index.html
file:///f:/project/student payment management system/pages/student_registration.php
file:///f:/project/student payment management system/pages/accountant_payment.php
file:///f:/project/student payment management system/pages/payment_table.php
```

### PHP Files (require server):
```
file:///f:/project/student payment management system/pages/student_registration.php
file:///f:/project/student payment management system/pages/accountant_payment.php
file:///f:/project/student payment management system/pages/payment_table.php
```

## 🎯 System Features

### Student Registration:
- **Form Fields**: Name, Class, Father Name, Mother Name, Parent Phone
- **Validation**: All fields required, duplicate prevention
- **Student Table**: Shows all registered students

### Accountant Payment:
- **Student Selection**: Dropdown with registered students only
- **Payment Recording**: Amount and payment method
- **Receipt Generation**: Automatic unique receipt numbers

### Payment Table:
- **150,000 RWF Requirement**: Built into all calculations
- **Student Information**: Complete details display
- **Payment Status**: Fully Paid, Partially Paid, Not Paid
- **Real-time Updates**: API integration with auto-refresh

## 🔧 Troubleshooting

### If PHP files don't work:
1. **Use direct file access** (Method 1)
2. **Install PHP server** (Method 2)
3. **Check file permissions** - ensure PHP can read/write
4. **Verify database connection** - check config/database.php

### Common Issues:
- **"File not found"**: Use correct file paths
- **"Permission denied"**: Check file/folder permissions
- **"Database connection failed"**: Verify MySQL credentials

## 📞 Support

The Student Payment Management System is complete and ready for use with any of the methods above!
