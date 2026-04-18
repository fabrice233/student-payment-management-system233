/**
 * API Connector for Student Payment Management System
 * Connects payment recording and payment table with real-time updates
 */

class PaymentAPI {
    constructor() {
        this.baseURL = 'api/payment_api.php';
        this.init();
    }
    
    init() {
        console.log('Payment API Initialized');
        this.checkConnection();
    }
    
    async request(endpoint, method = 'GET', data = null) {
        try {
            const options = {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                }
            };
            
            if (data && method !== 'GET') {
                options.body = JSON.stringify(data);
            }
            
            const response = await fetch(`${this.baseURL}?action=${endpoint}`, options);
            const result = await response.json();
            
            if (!result.success) {
                throw new Error(result.error || 'API request failed');
            }
            
            return result.data;
        } catch (error) {
            console.error('API Error:', error);
            this.showError(error.message);
            return null;
        }
    }
    
    async checkConnection() {
        try {
            const result = await this.request('statistics');
            if (result) {
                console.log('API Connection: OK');
                this.showSuccess('API connected successfully');
            }
        } catch (error) {
            console.error('API Connection: Failed', error);
        }
    }
    
    async getStudents() {
        return await this.request('students');
    }
    
    async getStudentPayment(studentId) {
        return await this.request(`student&id=${studentId}`);
    }
    
    async getAllStudentsPaymentStatus() {
        return await this.request('all');
    }
    
    async recordPayment(paymentData) {
        return await this.request('record', 'POST', paymentData);
    }
    
    async getStatistics() {
        return await this.request('statistics');
    }
    
    showError(message) {
        const errorDiv = document.createElement('div');
        errorDiv.className = 'api-error';
        errorDiv.innerHTML = `
            <div class="error-content">
                <strong>Error:</strong> ${message}
                <button onclick="this.parentElement.remove()">×</button>
            </div>
        `;
        errorDiv.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #f5c6cb;
            z-index: 9999;
            max-width: 300px;
        `;
        
        document.body.appendChild(errorDiv);
        setTimeout(() => errorDiv.remove(), 5000);
    }
    
    showSuccess(message) {
        const successDiv = document.createElement('div');
        successDiv.className = 'api-success';
        successDiv.innerHTML = `
            <div class="success-content">
                <strong>Success:</strong> ${message}
                <button onclick="this.parentElement.remove()">×</button>
            </div>
        `;
        successDiv.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #c3e6cb;
            z-index: 9999;
            max-width: 300px;
        `;
        
        document.body.appendChild(successDiv);
        setTimeout(() => successDiv.remove(), 3000);
    }
}

// Payment Recording Class
class PaymentRecorder {
    constructor() {
        this.students = [];
        this.payments = [];
        this.init();
    }
    
    async init() {
        await this.loadStudents();
        this.setupEventListeners();
        this.setupAutoRefresh();
    }
    
    async loadStudents() {
        if (window.api) {
            this.students = await window.api.getStudents() || [];
            this.updateStudentDropdown();
        }
    }
    
    updateStudentDropdown() {
        const select = document.getElementById('student_id');
        if (select) {
            select.innerHTML = '<option value="">Choose a registered student...</option>';
            this.students.forEach(student => {
                const option = document.createElement('option');
                option.value = student.id;
                option.textContent = `${student.reg_number} - ${student.name} (${student.class})`;
                select.appendChild(option);
            });
        }
    }
    
    setupEventListeners() {
        const form = document.getElementById('paymentForm');
        if (form) {
            form.addEventListener('submit', (e) => this.handlePaymentSubmit(e));
        }
        
        const studentSelect = document.getElementById('student_id');
        if (studentSelect) {
            studentSelect.addEventListener('change', (e) => this.showStudentInfo(e.target.value));
        }
    }
    
    async handlePaymentSubmit(e) {
        e.preventDefault();
        
        const formData = new FormData(e.target);
        const paymentData = {
            student_id: formData.get('student_id'),
            amount: parseFloat(formData.get('amount')),
            payment_method: formData.get('payment_method'),
            payment_type: 'tuition',
            notes: formData.get('notes') || ''
        };
        
        // Validation
        if (!paymentData.student_id || !paymentData.amount || !paymentData.payment_method) {
            this.showError('Please fill in all required fields');
            return;
        }
        
        if (paymentData.amount <= 0) {
            this.showError('Amount must be greater than 0');
            return;
        }
        
        // Show loading
        this.showLoading('Processing payment...');
        
        try {
            if (window.api) {
                const result = await window.api.recordPayment(paymentData);
                if (result) {
                    this.showSuccess(`Payment recorded! Receipt: ${result.receipt_number}`);
                    e.target.reset();
                    this.hideStudentInfo();
                    
                    // Refresh payment table if exists
                    if (window.paymentTable) {
                        window.paymentTable.refreshData();
                    }
                }
            }
        } catch (error) {
            this.showError(error.message);
        } finally {
            this.hideLoading();
        }
    }
    
    showStudentInfo(studentId) {
        const infoDiv = document.getElementById('studentInfo');
        if (!studentId) {
            infoDiv.style.display = 'none';
            return;
        }
        
        const student = this.students.find(s => s.id == studentId);
        if (student) {
            document.getElementById('studentName').textContent = student.name;
            document.getElementById('studentRegNumber').textContent = student.reg_number;
            document.getElementById('studentClass').textContent = student.class;
            infoDiv.style.display = 'block';
        }
    }
    
    hideStudentInfo() {
        const infoDiv = document.getElementById('studentInfo');
        if (infoDiv) {
            infoDiv.style.display = 'none';
        }
    }
    
    showError(message) {
        if (window.api) {
            window.api.showError(message);
        } else {
            alert('Error: ' + message);
        }
    }
    
    showSuccess(message) {
        if (window.api) {
            window.api.showSuccess(message);
        } else {
            alert('Success: ' + message);
        }
    }
    
    showLoading(message) {
        const loadingDiv = document.createElement('div');
        loadingDiv.id = 'loadingOverlay';
        loadingDiv.innerHTML = `
            <div class="loading-content">
                <div class="loading-spinner"></div>
                <div class="loading-text">${message}</div>
            </div>
        `;
        loadingDiv.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        `;
        
        const style = document.createElement('style');
        style.textContent = `
            .loading-content {
                background: white;
                padding: 30px;
                border-radius: 10px;
                text-align: center;
            }
            .loading-spinner {
                border: 4px solid #f3f3f3;
                border-top: 4px solid #667eea;
                border-radius: 50%;
                width: 40px;
                height: 40px;
                animation: spin 1s linear infinite;
                margin-bottom: 15px;
            }
            .loading-text {
                font-weight: 600;
                color: #333;
            }
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
        `;
        document.head.appendChild(style);
        document.body.appendChild(loadingDiv);
    }
    
    hideLoading() {
        const loadingDiv = document.getElementById('loadingOverlay');
        if (loadingDiv) {
            loadingDiv.remove();
        }
    }
    
    setupAutoRefresh() {
        // Auto-refresh every 30 seconds
        setInterval(() => {
            if (window.paymentTable) {
                window.paymentTable.refreshData();
            }
        }, 30000);
    }
}

// Payment Table Class
class PaymentTable {
    constructor() {
        this.students = [];
        this.init();
    }
    
    async init() {
        await this.loadData();
        this.setupEventListeners();
        this.setupAutoRefresh();
    }
    
    async loadData() {
        if (window.api) {
            const data = await window.api.getAllStudentsPaymentStatus();
            if (data) {
                this.students = data;
                this.updateTable();
                this.updateStatistics();
            }
        }
    }
    
    setupEventListeners() {
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('input', () => this.filterTable());
        }
        
        const statusFilter = document.getElementById('statusFilter');
        if (statusFilter) {
            statusFilter.addEventListener('change', () => this.filterTable());
        }
    }
    
    filterTable() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const statusFilter = document.getElementById('statusFilter').value;
        const rows = document.querySelectorAll('#tableBody tr');
        
        rows.forEach(row => {
            const studentInfo = row.querySelector('.student-info').textContent.toLowerCase();
            const studentDetails = row.querySelector('.student-details').textContent.toLowerCase();
            const rowStatus = row.dataset.status;
            
            const matchesSearch = searchTerm === '' || studentInfo.includes(searchTerm) || studentDetails.includes(searchTerm);
            const matchesStatus = statusFilter === '' || rowStatus === statusFilter;
            
            row.style.display = matchesSearch && matchesStatus ? '' : 'none';
        });
    }
    
    updateTable() {
        const tbody = document.getElementById('tableBody');
        if (!tbody) return;
        
        tbody.innerHTML = '';
        
        this.students.forEach(student => {
            const row = document.createElement('tr');
            row.dataset.status = student.status;
            
            const statusClass = student.status === 'fully_paid' ? 'paid' : '';
            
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
                <td class="amount-remaining ${statusClass}">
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
    
    updateStatistics() {
        const stats = this.calculateStatistics();
        
        // Update stat cards
        const elements = {
            totalStudents: document.querySelector('.stat-value.info'),
            fullyPaid: document.querySelector('.stat-value.success'),
            partiallyPaid: document.querySelector('.stat-value.warning'),
            notPaid: document.querySelector('.stat-value.danger'),
            totalCollected: document.querySelector('.stat-value.success:nth-of-type(2)'),
            totalRemaining: document.querySelector('.stat-value.danger:nth-of-type(2)')
        };
        
        Object.keys(elements).forEach(key => {
            if (elements[key]) {
                elements[key].textContent = stats[key].toLocaleString();
            }
        });
    }
    
    calculateStatistics() {
        const stats = {
            totalStudents: this.students.length,
            fullyPaid: 0,
            partiallyPaid: 0,
            notPaid: 0,
            totalCollected: 0,
            totalRemaining: 0
        };
        
        this.students.forEach(student => {
            if (student.status === 'fully_paid') stats.fullyPaid++;
            else if (student.status === 'partially_paid') stats.partiallyPaid++;
            else stats.notPaid++;
            
            stats.totalCollected += student.total_paid;
            stats.totalRemaining += student.remaining;
        });
        
        return stats;
    }
    
    async refreshData() {
        await this.loadData();
    }
    
    setupAutoRefresh() {
        // Auto-refresh every 30 seconds
        setInterval(() => this.refreshData(), 30000);
    }
}

// Initialize API and components
document.addEventListener('DOMContentLoaded', function() {
    window.api = new PaymentAPI();
    window.paymentRecorder = new PaymentRecorder();
    window.paymentTable = new PaymentTable();
    
    console.log('Student Payment System API Initialized');
});
