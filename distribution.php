<?php
// Start session to check authentication
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Distribution Management - AgriGrant</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="layout/styles.css" rel="stylesheet">
    <style>
        /* Distribution Management Specific Styles */
        .page-content {
            max-width: none;
            padding: 2rem;
        }

        .page-actions {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e0e0e0;
        }

        .btn-success { background: #4caf50; color: white; }
        .btn-warning { background: #ff9800; color: white; }
        .btn-danger { background: #f44336; color: white; }
        .btn-info { background: #2196f3; color: white; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 1.5rem;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .scheduled .stat-icon { background: linear-gradient(135deg, #2196f3, #1976d2); }
        .completed .stat-icon { background: linear-gradient(135deg, #4caf50, #2e7d32); }
        .pending .stat-icon { background: linear-gradient(135deg, #ff9800, #f57c00); }
        .total .stat-icon { background: linear-gradient(135deg, #9c27b0, #7b1fa2); }

        .form-container {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width { grid-column: 1 / -1; }

        .form-group label {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 0.75rem;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #4caf50;
            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            padding-top: 1rem;
            border-top: 1px solid #e0e0e0;
        }

        .tabs {
            display: flex;
            margin-bottom: 2rem;
            background: white;
            border-radius: 12px;
            padding: 0.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .tab {
            flex: 1;
            padding: 1rem;
            text-align: center;
            cursor: pointer;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .tab.active {
            background: linear-gradient(135deg, #4caf50, #2e7d32);
            color: white;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .table-container {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        .table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #2e7d32;
        }

        .table tbody tr:hover {
            background: #f8f9fa;
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-scheduled { background: rgba(33, 150, 243, 0.1); color: #1976d2; }
        .status-in-progress { background: rgba(255, 152, 0, 0.1); color: #f57c00; }
        .status-completed { background: rgba(76, 175, 80, 0.1); color: #2e7d32; }
        .status-cancelled { background: rgba(244, 67, 54, 0.1); color: #d32f2f; }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }

        .search-controls {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
            align-items: center;
        }

        .search-box {
            position: relative;
            flex: 1;
        }

        .search-box input {
            padding: 0.75rem 1rem 0.75rem 2.5rem;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            width: 100%;
        }

        .search-box i {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
        }

        @media (max-width: 768px) {
            .main-container { padding: 0 1rem; }
            .page-header { flex-direction: column; gap: 1rem; align-items: flex-start; }
            .form-grid { grid-template-columns: 1fr; }
            .tabs { flex-direction: column; }
            .search-controls { flex-direction: column; }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php include 'layout/sidebar.php'; ?>
        
        <main class="main-content">
            <?php include 'layout/header.php'; ?>
            
            <div class="page-content">
                <div class="page-actions">
                    <button class="btn btn-primary" onclick="showCreateForm()">
                        <i class="fas fa-plus"></i>
                        Schedule Distribution
                    </button>
                </div>

        <!-- Stats Section -->
        <div class="stats-grid">
            <div class="stat-card scheduled">
                <div class="stat-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div>
                    <h3>Scheduled</h3>
                    <p style="font-size: 2rem; font-weight: 700; margin: 0.5rem 0;">12</p>
                    <span style="color: #666; font-size: 0.9rem;">+3 this week</span>
                </div>
            </div>
            <div class="stat-card completed">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <h3>Completed</h3>
                    <p style="font-size: 2rem; font-weight: 700; margin: 0.5rem 0;">48</p>
                    <span style="color: #666; font-size: 0.9rem;">+8 this month</span>
                </div>
            </div>
            <div class="stat-card pending">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <h3>In Progress</h3>
                    <p style="font-size: 2rem; font-weight: 700; margin: 0.5rem 0;">5</p>
                    <span style="color: #666; font-size: 0.9rem;">2 delayed</span>
                </div>
            </div>
            <div class="stat-card total">
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div>
                    <h3>Total Distributed</h3>
                    <p style="font-size: 2rem; font-weight: 700; margin: 0.5rem 0;">₱2.4M</p>
                    <span style="color: #666; font-size: 0.9rem;">+18% this quarter</span>
                </div>
            </div>
        </div>

        <!-- Create Distribution Form -->
        <div id="createForm" class="form-container" style="display: none;">
            <h2>Schedule New Distribution</h2>
            <form id="distributionForm" onsubmit="submitDistribution(event)">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="programId">Subsidy Program *</label>
                        <select id="programId" name="programId" required>
                            <option value="">Select Program</option>
                            <option value="1">Rice Seed Subsidy Program</option>
                            <option value="2">Corn Fertilizer Support</option>
                            <option value="3">Vegetable Equipment Loan</option>
                            <option value="4">Organic Farming Training</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="distributionType">Distribution Type *</label>
                        <select id="distributionType" name="distributionType" required>
                            <option value="">Select Type</option>
                            <option value="Cash">Cash Distribution</option>
                            <option value="In-Kind">In-Kind Distribution</option>
                            <option value="Voucher">Voucher Distribution</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="distributionDate">Distribution Date *</label>
                        <input type="date" id="distributionDate" name="distributionDate" required>
                    </div>
                    <div class="form-group">
                        <label for="distributionTime">Distribution Time *</label>
                        <input type="time" id="distributionTime" name="distributionTime" required>
                    </div>
                    <div class="form-group">
                        <label for="location">Distribution Location *</label>
                        <input type="text" id="location" name="location" required>
                    </div>
                    <div class="form-group">
                        <label for="coordinator">Distribution Coordinator *</label>
                        <input type="text" id="coordinator" name="coordinator" required>
                    </div>
                    <div class="form-group">
                        <label for="totalAmount">Total Amount (₱) *</label>
                        <input type="number" id="totalAmount" name="totalAmount" min="0" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label for="beneficiaryCount">Number of Beneficiaries *</label>
                        <input type="number" id="beneficiaryCount" name="beneficiaryCount" min="1" required>
                    </div>
                    <div class="form-group full-width">
                        <label for="notes">Distribution Notes</label>
                        <textarea id="notes" name="notes" rows="3" placeholder="Special instructions, requirements, or notes for this distribution"></textarea>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="hideCreateForm()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Schedule Distribution</button>
                </div>
            </form>
        </div>

        <!-- Tabs -->
        <div class="tabs">
            <div class="tab active" onclick="showTab('scheduled')">
                <i class="fas fa-calendar-alt"></i> Scheduled
            </div>
            <div class="tab" onclick="showTab('in-progress')">
                <i class="fas fa-clock"></i> In Progress
            </div>
            <div class="tab" onclick="showTab('completed')">
                <i class="fas fa-check-circle"></i> Completed
            </div>
            <div class="tab" onclick="showTab('inventory')">
                <i class="fas fa-boxes"></i> Inventory
            </div>
        </div>

        <!-- Scheduled Distributions -->
        <div id="scheduled" class="tab-content active">
            <div class="table-container">
                <div class="search-controls">
                    <div class="search-box">
                        <input type="text" id="searchScheduled" placeholder="Search scheduled distributions..." onkeyup="searchTable('scheduled')">
                        <i class="fas fa-search"></i>
                    </div>
                    <select onchange="filterByStatus('scheduled')">
                        <option value="">All Status</option>
                        <option value="Scheduled">Scheduled</option>
                        <option value="Ready">Ready</option>
                    </select>
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Program</th>
                            <th>Type</th>
                            <th>Date & Time</th>
                            <th>Location</th>
                            <th>Amount</th>
                            <th>Beneficiaries</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="scheduledTableBody">
                        <!-- Data will be populated here -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- In Progress Distributions -->
        <div id="in-progress" class="tab-content">
            <div class="table-container">
                <div class="search-controls">
                    <div class="search-box">
                        <input type="text" id="searchInProgress" placeholder="Search in-progress distributions..." onkeyup="searchTable('in-progress')">
                        <i class="fas fa-search"></i>
                    </div>
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Program</th>
                            <th>Type</th>
                            <th>Date & Time</th>
                            <th>Location</th>
                            <th>Progress</th>
                            <th>Distributed</th>
                            <th>Remaining</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="inProgressTableBody">
                        <!-- Data will be populated here -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Completed Distributions -->
        <div id="completed" class="tab-content">
            <div class="table-container">
                <div class="search-controls">
                    <div class="search-box">
                        <input type="text" id="searchCompleted" placeholder="Search completed distributions..." onkeyup="searchTable('completed')">
                        <i class="fas fa-search"></i>
                    </div>
                    <select onchange="filterByDate('completed')">
                        <option value="">All Time</option>
                        <option value="today">Today</option>
                        <option value="week">This Week</option>
                        <option value="month">This Month</option>
                    </select>
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Program</th>
                            <th>Type</th>
                            <th>Date & Time</th>
                            <th>Location</th>
                            <th>Total Amount</th>
                            <th>Beneficiaries</th>
                            <th>Completion Time</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="completedTableBody">
                        <!-- Data will be populated here -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Inventory Management -->
        <div id="inventory" class="tab-content">
            <div class="table-container">
                <div class="search-controls">
                    <div class="search-box">
                        <input type="text" id="searchInventory" placeholder="Search inventory..." onkeyup="searchTable('inventory')">
                        <i class="fas fa-search"></i>
                    </div>
                    <button class="btn btn-primary" onclick="showAddInventory()">
                        <i class="fas fa-plus"></i> Add Stock
                    </button>
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Type</th>
                            <th>Current Stock</th>
                            <th>Unit</th>
                            <th>Unit Value</th>
                            <th>Total Value</th>
                            <th>Last Updated</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="inventoryTableBody">
                        <!-- Data will be populated here -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Sample data
        let distributions = [
            {
                id: 1,
                programId: 1,
                programName: 'Rice Seed Subsidy Program',
                distributionType: 'In-Kind',
                distributionDate: '2024-01-15',
                distributionTime: '09:00',
                location: 'Barangay Hall, Manila',
                coordinator: 'Juan Dela Cruz',
                totalAmount: 500000,
                beneficiaryCount: 100,
                distributedCount: 0,
                status: 'Scheduled',
                notes: 'Rice seeds distribution for approved farmers'
            },
            {
                id: 2,
                programId: 2,
                programName: 'Corn Fertilizer Support',
                distributionType: 'Voucher',
                distributionDate: '2024-01-20',
                distributionTime: '10:00',
                location: 'Quezon City Hall',
                coordinator: 'Maria Santos',
                totalAmount: 300000,
                beneficiaryCount: 150,
                distributedCount: 0,
                status: 'Scheduled',
                notes: 'Fertilizer vouchers for corn farmers'
            }
        ];

        let inventory = [
            {
                id: 1,
                item: 'Rice Seeds (High Yield)',
                type: 'Seeds',
                currentStock: 500,
                unit: 'bags',
                unitValue: 1000,
                lastUpdated: '2024-01-10'
            },
            {
                id: 2,
                item: 'Fertilizer (NPK)',
                type: 'Fertilizer',
                currentStock: 200,
                unit: 'bags',
                unitValue: 500,
                lastUpdated: '2024-01-12'
            },
            {
                id: 3,
                item: 'Cash Reserve',
                type: 'Cash',
                currentStock: 1000000,
                unit: 'pesos',
                unitValue: 1,
                lastUpdated: '2024-01-14'
            }
        ];

        // Show/hide create form
        function showCreateForm() {
            document.getElementById('createForm').style.display = 'block';
        }

        function hideCreateForm() {
            document.getElementById('createForm').style.display = 'none';
        }

        // Tab switching
        function showTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remove active class from all tabs
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(tabName).classList.add('active');
            
            // Add active class to clicked tab
            event.target.classList.add('active');
            
            // Update table data based on tab
            updateTableData(tabName);
        }

        // Update table data based on active tab
        function updateTableData(tabName) {
            switch(tabName) {
                case 'scheduled':
                    updateScheduledTable();
                    break;
                case 'in-progress':
                    updateInProgressTable();
                    break;
                case 'completed':
                    updateCompletedTable();
                    break;
                case 'inventory':
                    updateInventoryTable();
                    break;
            }
        }

        // Update scheduled distributions table
        function updateScheduledTable() {
            const tbody = document.getElementById('scheduledTableBody');
            tbody.innerHTML = '';
            
            distributions.filter(d => d.status === 'Scheduled' || d.status === 'Ready').forEach(dist => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${dist.programName}</td>
                    <td>${dist.distributionType}</td>
                    <td>${formatDate(dist.distributionDate)} ${dist.distributionTime}</td>
                    <td>${dist.location}</td>
                    <td>₱${dist.totalAmount.toLocaleString()}</td>
                    <td>${dist.beneficiaryCount}</td>
                    <td><span class="status-badge status-${dist.status.toLowerCase()}">${dist.status}</span></td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-sm btn-info" onclick="viewDistribution(${dist.id})">View</button>
                            <button class="btn btn-sm btn-success" onclick="startDistribution(${dist.id})">Start</button>
                            <button class="btn btn-sm btn-warning" onclick="editDistribution(${dist.id})">Edit</button>
                            <button class="btn btn-sm btn-danger" onclick="cancelDistribution(${dist.id})">Cancel</button>
                        </div>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // Update in-progress distributions table
        function updateInProgressTable() {
            const tbody = document.getElementById('inProgressTableBody');
            tbody.innerHTML = '';
            
            distributions.filter(d => d.status === 'In Progress').forEach(dist => {
                const progress = Math.round((dist.distributedCount / dist.beneficiaryCount) * 100);
                const remaining = dist.beneficiaryCount - dist.distributedCount;
                
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${dist.programName}</td>
                    <td>${dist.distributionType}</td>
                    <td>${formatDate(dist.distributionDate)} ${dist.distributionTime}</td>
                    <td>${dist.location}</td>
                    <td>${progress}%</td>
                    <td>${dist.distributedCount}</td>
                    <td>${remaining}</td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-sm btn-info" onclick="viewDistribution(${dist.id})">View</button>
                            <button class="btn btn-sm btn-success" onclick="recordDistribution(${dist.id})">Record</button>
                            <button class="btn btn-sm btn-warning" onclick="completeDistribution(${dist.id})">Complete</button>
                        </div>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // Update completed distributions table
        function updateCompletedTable() {
            const tbody = document.getElementById('completedTableBody');
            tbody.innerHTML = '';
            
            distributions.filter(d => d.status === 'Completed').forEach(dist => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${dist.programName}</td>
                    <td>${dist.distributionType}</td>
                    <td>${formatDate(dist.distributionDate)} ${dist.distributionTime}</td>
                    <td>${dist.location}</td>
                    <td>₱${dist.totalAmount.toLocaleString()}</td>
                    <td>${dist.beneficiaryCount}</td>
                    <td>${dist.completionTime || 'N/A'}</td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-sm btn-info" onclick="viewDistribution(${dist.id})">View</button>
                            <button class="btn btn-sm btn-warning" onclick="generateReport(${dist.id})">Report</button>
                        </div>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // Update inventory table
        function updateInventoryTable() {
            const tbody = document.getElementById('inventoryTableBody');
            tbody.innerHTML = '';
            
            inventory.forEach(item => {
                const totalValue = item.currentStock * item.unitValue;
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${item.item}</td>
                    <td>${item.type}</td>
                    <td>${item.currentStock.toLocaleString()}</td>
                    <td>${item.unit}</td>
                    <td>₱${item.unitValue.toLocaleString()}</td>
                    <td>₱${totalValue.toLocaleString()}</td>
                    <td>${formatDate(item.lastUpdated)}</td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-sm btn-info" onclick="viewInventory(${item.id})">View</button>
                            <button class="btn btn-sm btn-warning" onclick="updateStock(${item.id})">Update</button>
                            <button class="btn btn-sm btn-success" onclick="addStock(${item.id})">Add</button>
                        </div>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // Submit distribution form
        function submitDistribution(event) {
            event.preventDefault();
            
            const formData = new FormData(event.target);
            const distributionData = {};
            
            for (let [key, value] of formData.entries()) {
                distributionData[key] = value;
            }
            
            // Add ID and default values
            distributionData.id = distributions.length + 1;
            distributionData.distributedCount = 0;
            distributionData.status = 'Scheduled';
            distributionData.programName = getProgramName(distributionData.programId);
            
            // Add to distributions array
            distributions.push(distributionData);
            
            // Update display
            updateScheduledTable();
            
            // Reset form
            event.target.reset();
            
            // Hide form
            hideCreateForm();
            
            // Show success message
            alert('Distribution scheduled successfully!');
        }

        // Get program name by ID
        function getProgramName(programId) {
            const programs = {
                '1': 'Rice Seed Subsidy Program',
                '2': 'Corn Fertilizer Support',
                '3': 'Vegetable Equipment Loan',
                '4': 'Organic Farming Training'
            };
            return programs[programId] || 'Unknown Program';
        }

        // Format date
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', { 
                year: 'numeric', 
                month: 'short', 
                day: 'numeric' 
            });
        }

        // Distribution actions
        function viewDistribution(id) {
            const dist = distributions.find(d => d.id === id);
            if (dist) {
                alert(`Distribution Details:\n\nProgram: ${dist.programName}\nType: ${dist.distributionType}\nDate: ${formatDate(dist.distributionDate)} ${dist.distributionTime}\nLocation: ${dist.location}\nCoordinator: ${dist.coordinator}\nTotal Amount: ₱${dist.totalAmount.toLocaleString()}\nBeneficiaries: ${dist.beneficiaries}\nStatus: ${dist.status}\nNotes: ${dist.notes}`);
            }
        }

        function startDistribution(id) {
            const dist = distributions.find(d => d.id === id);
            if (dist) {
                dist.status = 'In Progress';
                updateScheduledTable();
                updateInProgressTable();
                alert('Distribution started successfully!');
            }
        }

        function recordDistribution(id) {
            const dist = distributions.find(d => d.id === id);
            if (dist) {
                const count = prompt(`How many beneficiaries have received their subsidies? (${dist.distributedCount}/${dist.beneficiaryCount})`);
                if (count && !isNaN(count)) {
                    dist.distributedCount = parseInt(count);
                    updateInProgressTable();
                    alert('Distribution recorded successfully!');
                }
            }
        }

        function completeDistribution(id) {
            const dist = distributions.find(d => d.id === id);
            if (dist) {
                dist.status = 'Completed';
                dist.completionTime = new Date().toLocaleString();
                updateInProgressTable();
                updateCompletedTable();
                alert('Distribution completed successfully!');
            }
        }

        function cancelDistribution(id) {
            if (confirm('Are you sure you want to cancel this distribution?')) {
                const dist = distributions.find(d => d.id === id);
                if (dist) {
                    dist.status = 'Cancelled';
                    updateScheduledTable();
                    alert('Distribution cancelled successfully!');
                }
            }
        }

        function editDistribution(id) {
            const dist = distributions.find(d => d.id === id);
            if (dist) {
                // Pre-fill form with distribution data
                Object.keys(dist).forEach(key => {
                    const element = document.getElementById(key);
                    if (element) {
                        element.value = dist[key];
                    }
                });
                
                // Show form
                showCreateForm();
            }
        }

        function generateReport(id) {
            const dist = distributions.find(d => d.id === id);
            if (dist) {
                alert(`Generating report for ${dist.programName}...\n\nReport will include:\n- Distribution summary\n- Beneficiary list\n- Financial details\n- Completion statistics`);
            }
        }

        // Inventory actions
        function viewInventory(id) {
            const item = inventory.find(i => i.id === id);
            if (item) {
                alert(`Inventory Details:\n\nItem: ${item.item}\nType: ${item.type}\nCurrent Stock: ${item.currentStock} ${item.unit}\nUnit Value: ₱${item.unitValue.toLocaleString()}\nTotal Value: ₱${(item.currentStock * item.unitValue).toLocaleString()}\nLast Updated: ${formatDate(item.lastUpdated)}`);
            }
        }

        function updateStock(id) {
            const item = inventory.find(i => i.id === id);
            if (item) {
                const newStock = prompt(`Update stock for ${item.item} (Current: ${item.currentStock} ${item.unit})`);
                if (newStock && !isNaN(newStock)) {
                    item.currentStock = parseInt(newStock);
                    item.lastUpdated = new Date().toISOString().split('T')[0];
                    updateInventoryTable();
                    alert('Stock updated successfully!');
                }
            }
        }

        function addStock(id) {
            const item = inventory.find(i => i.id === id);
            if (item) {
                const addAmount = prompt(`Add stock for ${item.item} (Current: ${item.currentStock} ${item.unit})`);
                if (addAmount && !isNaN(addAmount)) {
                    item.currentStock += parseInt(addAmount);
                    item.lastUpdated = new Date().toISOString().split('T')[0];
                    updateInventoryTable();
                    alert('Stock added successfully!');
                }
            }
        }

        function showAddInventory() {
            alert('Add new inventory item functionality would be implemented here.');
        }

        // Search functionality
        function searchTable(tableType) {
            const searchTerm = document.getElementById(`search${tableType.charAt(0).toUpperCase() + tableType.slice(1).replace('-', '')}`).value.toLowerCase();
            // Implement search logic based on table type
            console.log(`Searching ${tableType}: ${searchTerm}`);
        }

        // Filter functionality
        function filterByStatus(tableType) {
            const filterValue = event.target.value;
            console.log(`Filtering ${tableType} by status: ${filterValue}`);
        }

        function filterByDate(tableType) {
            const filterValue = event.target.value;
            console.log(`Filtering ${tableType} by date: ${filterValue}`);
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateScheduledTable();
        });
    </script>
            </div>
        </main>
    </div>
</body>
</html>
