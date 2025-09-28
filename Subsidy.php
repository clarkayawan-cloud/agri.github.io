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
    <title>Subsidy Programs - AgriGrant</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="layout/styles.css" rel="stylesheet">
    <style>
        /* Subsidy Programs Specific Styles */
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

        .btn-secondary {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
        }

        .btn-secondary:hover {
            background: rgba(255,255,255,0.3);
        }

        .btn-success {
            background: #4caf50;
            color: white;
        }

        .btn-warning {
            background: #ff9800;
            color: white;
        }

        .btn-danger {
            background: #f44336;
            color: white;
        }

        .btn-info {
            background: #2196f3;
            color: white;
        }

        /* Stats Cards */
        .stats-section {
            margin-bottom: 2rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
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
            border: 1px solid rgba(255,255,255,0.2);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #4caf50, #2e7d32);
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

        .active-programs .stat-icon {
            background: linear-gradient(135deg, #4caf50, #2e7d32);
        }

        .total-budget .stat-icon {
            background: linear-gradient(135deg, #2196f3, #1976d2);
        }

        .beneficiaries .stat-icon {
            background: linear-gradient(135deg, #ff9800, #f57c00);
        }

        .completed .stat-icon {
            background: linear-gradient(135deg, #8bc34a, #4caf50);
        }

        .stat-content h3 {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 0.5rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 0.5rem;
        }

        /* Form Styles */
        .form-container {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .form-container h2 {
            color: #2e7d32;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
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

        .form-group.full-width {
            grid-column: 1 / -1;
        }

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

        /* Programs List Styles */
        .programs-list {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        }

        .list-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e0e0e0;
        }

        .list-header h2 {
            color: #2e7d32;
            font-size: 1.5rem;
        }

        .list-controls {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            padding: 0.75rem 1rem 0.75rem 2.5rem;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            width: 250px;
        }

        .search-box i {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
        }

        .list-controls select {
            padding: 0.75rem;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            background: white;
        }

        /* Table Styles */
        .programs-table-container {
            overflow-x: auto;
        }

        .programs-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .programs-table th,
        .programs-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        .programs-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #2e7d32;
        }

        .programs-table tbody tr:hover {
            background: #f8f9fa;
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-active {
            background: rgba(76, 175, 80, 0.1);
            color: #2e7d32;
        }

        .status-pending {
            background: rgba(255, 152, 0, 0.1);
            color: #f57c00;
        }

        .status-completed {
            background: rgba(33, 150, 243, 0.1);
            color: #1976d2;
        }

        .status-inactive {
            background: rgba(244, 67, 54, 0.1);
            color: #d32f2f;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }

        /* Program Cards */
        .program-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 1.5rem;
            margin-top: 1rem;
        }

        .program-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border: 1px solid #e0e0e0;
            transition: all 0.3s ease;
        }

        .program-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        }

        .program-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .program-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #2e7d32;
            margin-bottom: 0.5rem;
        }

        .program-description {
            color: #666;
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        .program-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
        }

        .detail-label {
            font-size: 0.8rem;
            color: #666;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 0.25rem;
        }

        .detail-value {
            font-weight: 600;
            color: #333;
        }

        .program-actions {
            display: flex;
            gap: 0.5rem;
            justify-content: flex-end;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .main-container {
                padding: 0 1rem;
            }

            .page-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .list-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .list-controls {
                width: 100%;
                flex-direction: column;
            }

            .search-box input {
                width: 100%;
            }

            .program-cards {
                grid-template-columns: 1fr;
            }
        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-container,
        .programs-list,
        .program-card {
            animation: fadeInUp 0.6s ease-out;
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
                    <button class="btn btn-primary" onclick="toggleForm()">
                        <i class="fas fa-plus"></i>
                        Create New Program
                    </button>
                </div>

        <!-- Stats Section -->
        <section class="stats-section">
            <div class="stats-grid">
                <div class="stat-card active-programs">
                    <div class="stat-icon">
                        <i class="fas fa-seedling"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Active Programs</h3>
                        <p class="stat-number">8</p>
                        <span class="stat-change positive">+2 this month</span>
                    </div>
                </div>
                <div class="stat-card total-budget">
                    <div class="stat-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Total Budget</h3>
                        <p class="stat-number">₱15.2M</p>
                        <span class="stat-change positive">+12% allocated</span>
                    </div>
                </div>
                <div class="stat-card beneficiaries">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Total Beneficiaries</h3>
                        <p class="stat-number">1,247</p>
                        <span class="stat-change positive">+156 this month</span>
                    </div>
                </div>
                <div class="stat-card completed">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Completed Programs</h3>
                        <p class="stat-number">24</p>
                        <span class="stat-change positive">+3 this quarter</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Create Program Form -->
        <div id="createProgramForm" class="form-container" style="display: none;">
            <h2 id="programFormTitle">Create New Subsidy Program</h2>
            <form id="programCreationForm" onsubmit="submitProgramForm(event)">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="programName">Program Name *</label>
                        <input type="text" id="programName" name="programName" required>
                    </div>
                    <div class="form-group">
                        <label for="programType">Program Type *</label>
                        <select id="programType" name="programType" required>
                            <option value="">Select Program Type</option>
                            <option value="Seed Subsidy">Seed Subsidy</option>
                            <option value="Fertilizer Support">Fertilizer Support</option>
                            <option value="Equipment Loan">Equipment Loan</option>
                            <option value="Training Program">Training Program</option>
                            <option value="Market Access">Market Access</option>
                            <option value="Insurance Support">Insurance Support</option>
                            <option value="Technology Transfer">Technology Transfer</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="targetCrop">Banner Commodity *</label>
                        <select id="targetCrop" name="targetCrop" required>
                            <option value="">Select Banner Commodity</option>
                            <option value="Rice">Rice</option>
                            <option value="Corn">Corn</option>
                            <option value="Livestock">Livestock</option>
                            <option value="High Value Crops">High Value Crops</option>
                            <option value="All Commodities">All Commodities</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="budget">Total Budget (₱) *</label>
                        <input type="number" id="budget" name="budget" min="0" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label for="subsidyAmount">Subsidy Amount per Farmer (₱) *</label>
                        <input type="number" id="subsidyAmount" name="subsidyAmount" min="0" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label for="maxBeneficiaries">Maximum Beneficiaries *</label>
                        <input type="number" id="maxBeneficiaries" name="maxBeneficiaries" min="1" required>
                    </div>
                    <div class="form-group">
                        <label for="startDate">Start Date *</label>
                        <input type="date" id="startDate" name="startDate" required>
                    </div>
                    <div class="form-group">
                        <label for="endDate">End Date *</label>
                        <input type="date" id="endDate" name="endDate" required>
                    </div>
                    <div class="form-group">
                        <label for="eligibilityCriteria">Eligibility Criteria *</label>
                        <textarea id="eligibilityCriteria" name="eligibilityCriteria" rows="3" required placeholder="e.g., Must be registered farmer, minimum 1 hectare farm size, etc."></textarea>
                    </div>
                    <div class="form-group full-width">
                        <label for="description">Program Description *</label>
                        <textarea id="description" name="description" rows="4" required placeholder="Detailed description of the program, its objectives, and benefits"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="requirements">Required Documents</label>
                        <textarea id="requirements" name="requirements" rows="3" placeholder="List of required documents for application"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="contactPerson">Contact Person *</label>
                        <input type="text" id="contactPerson" name="contactPerson" required>
                    </div>
                    <div class="form-group">
                        <label for="contactNumber">Contact Number *</label>
                        <input type="tel" id="contactNumber" name="contactNumber" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Contact Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="cancelProgramEdit()">Cancel</button>
                    <button id="programSubmitBtn" type="submit" class="btn btn-primary">Create Program</button>
                </div>
            </form>
        </div>

        <!-- Programs List -->
        <div class="programs-list">
            <div class="list-header">
                <h2>Subsidy Programs</h2>
                <div class="list-controls">
                    <div class="search-box">
                        <input type="text" id="searchPrograms" placeholder="Search programs..." onkeyup="searchPrograms()">
                        <i class="fas fa-search"></i>
                    </div>
                    <select id="filterType" onchange="filterPrograms()">
                        <option value="">All Types</option>
                        <option value="Seed Subsidy">Seed Subsidy</option>
                        <option value="Fertilizer Support">Fertilizer Support</option>
                        <option value="Equipment Loan">Equipment Loan</option>
                        <option value="Training Program">Training Program</option>
                        <option value="Market Access">Market Access</option>
                        <option value="Insurance Support">Insurance Support</option>
                        <option value="Technology Transfer">Technology Transfer</option>
                    </select>
                    <select id="filterStatus" onchange="filterPrograms()">
                        <option value="">All Status</option>
                        <option value="Active">Active</option>
                        <option value="Pending">Pending</option>
                        <option value="Completed">Completed</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
            </div>
            
            <!-- Programs Cards View -->
            <div class="program-cards" id="programsCards">
                <!-- Programs will be populated here -->
            </div>

            <!-- Programs Table View -->
            <div class="programs-table-container" id="programsTable" style="display: none;">
                <table class="programs-table">
                    <thead>
                        <tr>
                            <th>Program Name</th>
                            <th>Type</th>
                            <th>Target Crop</th>
                            <th>Budget</th>
                            <th>Beneficiaries</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="programsTableBody">
                        <!-- Programs will be populated here -->
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 1rem; text-align: center;">
                <button class="btn btn-info" onclick="toggleView()">
                    <i class="fas fa-th"></i>
                    Toggle View
                </button>
            </div>
        </div>
    </div>

    <script>
        // Sample programs data
        let programs = [
            {
                id: 1,
                programName: 'Rice Seed Subsidy Program',
                programType: 'Seed Subsidy',
                targetCrop: 'Rice',
                budget: 5000000,
                subsidyAmount: 5000,
                maxBeneficiaries: 1000,
                currentBeneficiaries: 850,
                startDate: '2024-01-01',
                endDate: '2024-12-31',
                status: 'Active',
                eligibilityCriteria: 'Must be registered farmer with minimum 1 hectare rice farm',
                description: 'Provides high-quality rice seeds to eligible farmers to improve yield and quality',
                requirements: 'Valid ID, Farm certificate, Land title or lease agreement',
                contactPerson: 'Juan Dela Cruz',
                contactNumber: '09123456789',
                email: 'rice.subsidy@agrigrant.gov.ph'
            },
            {
                id: 2,
                programName: 'Corn Fertilizer Support',
                programType: 'Fertilizer Support',
                targetCrop: 'Corn',
                budget: 3000000,
                subsidyAmount: 3000,
                maxBeneficiaries: 1000,
                currentBeneficiaries: 750,
                startDate: '2024-02-01',
                endDate: '2024-11-30',
                status: 'Active',
                eligibilityCriteria: 'Registered corn farmers with minimum 0.5 hectare farm',
                description: 'Provides subsidized fertilizers for corn production to increase yield',
                requirements: 'Valid ID, Farm certificate, Soil analysis report',
                contactPerson: 'Maria Santos',
                contactNumber: '09876543210',
                email: 'corn.support@agrigrant.gov.ph'
            },
            {
                id: 3,
                programName: 'Vegetable Farming Equipment Loan',
                programType: 'Equipment Loan',
                targetCrop: 'High Value Crops',
                budget: 8000000,
                subsidyAmount: 15000,
                maxBeneficiaries: 500,
                currentBeneficiaries: 320,
                startDate: '2024-03-01',
                endDate: '2025-02-28',
                status: 'Active',
                eligibilityCriteria: 'Vegetable farmers with minimum 0.3 hectare farm and good credit standing',
                description: 'Low-interest loan program for farming equipment to modernize vegetable production',
                requirements: 'Valid ID, Farm certificate, Credit check, Business plan',
                contactPerson: 'Pedro Garcia',
                contactNumber: '09111222333',
                email: 'equipment.loan@agrigrant.gov.ph'
            },
            {
                id: 4,
                programName: 'Organic Farming Training',
                programType: 'Training Program',
                targetCrop: 'All Commodities',
                budget: 2000000,
                subsidyAmount: 2000,
                maxBeneficiaries: 1000,
                currentBeneficiaries: 1000,
                startDate: '2024-01-15',
                endDate: '2024-06-15',
                status: 'Completed',
                eligibilityCriteria: 'Any registered farmer interested in organic farming',
                description: 'Comprehensive training program on organic farming techniques and certification',
                requirements: 'Valid ID, Farm certificate, Training application form',
                contactPerson: 'Ana Rodriguez',
                contactNumber: '09444555666',
                email: 'organic.training@agrigrant.gov.ph'
            }
        ];

        let isCardView = true;

        // Toggle form visibility
        function toggleForm() {
            const form = document.getElementById('createProgramForm');
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }

        // Toggle between card and table view
        function toggleView() {
            isCardView = !isCardView;
            const cardsContainer = document.getElementById('programsCards');
            const tableContainer = document.getElementById('programsTable');
            
            if (isCardView) {
                cardsContainer.style.display = 'grid';
                tableContainer.style.display = 'none';
            } else {
                cardsContainer.style.display = 'none';
                tableContainer.style.display = 'block';
            }
            
            updateProgramsDisplay();
        }

        // Submit program form (create or update)
        let editingProgramId = null;

        function submitProgramForm(event) {
            event.preventDefault();
            
            const formData = new FormData(event.target);
            const programData = {};
            
            for (let [key, value] of formData.entries()) {
                programData[key] = value;
            }
            // Validate banner commodity
            const allowedCommodities = ['Rice','Corn','Livestock','High Value Crops','All Commodities'];
            if (!allowedCommodities.includes(programData.targetCrop)) {
                alert('Please select a valid banner commodity.');
                return;
            }

            // Coerce numeric fields
            programData.budget = Number(programData.budget);
            programData.subsidyAmount = Number(programData.subsidyAmount);
            programData.maxBeneficiaries = Number(programData.maxBeneficiaries);

            if (editingProgramId) {
                // Update existing
                const idx = programs.findIndex(p => p.id === editingProgramId);
                if (idx !== -1) {
                    const existing = programs[idx];
                    programs[idx] = {
                        ...existing,
                        ...programData,
                        id: existing.id,
                        currentBeneficiaries: existing.currentBeneficiaries ?? 0,
                        status: existing.status || 'Active'
                    };
                }
                editingProgramId = null;
                document.getElementById('programFormTitle').textContent = 'Create New Subsidy Program';
                document.getElementById('programSubmitBtn').textContent = 'Create Program';
            } else {
                // Create new
                programData.id = programs.length ? Math.max(...programs.map(p => p.id)) + 1 : 1;
                programData.currentBeneficiaries = 0;
                programData.status = 'Active';
                programs.push(programData);
            }
            
            // Update display
            updateProgramsDisplay();
            
            // Reset form
            event.target.reset();
            
            // Hide form
            toggleForm();
            
            // Show success message
            alert('Program saved successfully!');
        }

        // Update programs display
        function updateProgramsDisplay() {
            if (isCardView) {
                updateProgramsCards();
            } else {
                updateProgramsTable();
            }
        }

        // Update programs cards
        function updateProgramsCards() {
            const container = document.getElementById('programsCards');
            container.innerHTML = '';
            
            programs.forEach(program => {
                const card = document.createElement('div');
                card.className = 'program-card';
                card.innerHTML = `
                    <div class="program-header">
                        <div>
                            <div class="program-title">${program.programName}</div>
                            <span class="status-badge status-${program.status.toLowerCase()}">${program.status}</span>
                        </div>
                    </div>
                    <div class="program-description">${program.description}</div>
                    <div class="program-details">
                        <div class="detail-item">
                            <div class="detail-label">Type</div>
                            <div class="detail-value">${program.programType}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Target Crop</div>
                            <div class="detail-value">${program.targetCrop}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Budget</div>
                            <div class="detail-value">₱${program.budget.toLocaleString()}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Subsidy Amount</div>
                            <div class="detail-value">₱${program.subsidyAmount.toLocaleString()}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Beneficiaries</div>
                            <div class="detail-value">${program.currentBeneficiaries}/${program.maxBeneficiaries}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Duration</div>
                            <div class="detail-value">${formatDate(program.startDate)} - ${formatDate(program.endDate)}</div>
                        </div>
                    </div>
                    <div class="program-actions">
                        <button class="btn btn-sm btn-info" onclick="viewProgram(${program.id})">View</button>
                        <button class="btn btn-sm btn-warning" onclick="editProgram(${program.id})">Edit</button>
                        <button class="btn btn-sm btn-danger" onclick="deleteProgram(${program.id})">Delete</button>
                    </div>
                `;
                container.appendChild(card);
            });
        }

        // Update programs table
        function updateProgramsTable() {
            const tbody = document.getElementById('programsTableBody');
            tbody.innerHTML = '';
            
            programs.forEach(program => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${program.programName}</td>
                    <td>${program.programType}</td>
                    <td>${program.targetCrop}</td>
                    <td>₱${program.budget.toLocaleString()}</td>
                    <td>${program.currentBeneficiaries}/${program.maxBeneficiaries}</td>
                    <td><span class="status-badge status-${program.status.toLowerCase()}">${program.status}</span></td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-sm btn-info" onclick="viewProgram(${program.id})">View</button>
                            <button class="btn btn-sm btn-warning" onclick="editProgram(${program.id})">Edit</button>
                            <button class="btn btn-sm btn-danger" onclick="deleteProgram(${program.id})">Delete</button>
                        </div>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // Search programs
        function searchPrograms() {
            const searchTerm = document.getElementById('searchPrograms').value.toLowerCase();
            const filteredPrograms = programs.filter(program => 
                program.programName.toLowerCase().includes(searchTerm) ||
                program.description.toLowerCase().includes(searchTerm) ||
                program.programType.toLowerCase().includes(searchTerm)
            );
            
            displayFilteredPrograms(filteredPrograms);
        }

        // Filter programs
        function filterPrograms() {
            const typeFilter = document.getElementById('filterType').value;
            const statusFilter = document.getElementById('filterStatus').value;
            
            let filteredPrograms = programs;
            
            if (typeFilter) {
                filteredPrograms = filteredPrograms.filter(program => program.programType === typeFilter);
            }
            
            if (statusFilter) {
                filteredPrograms = filteredPrograms.filter(program => program.status === statusFilter);
            }
            
            displayFilteredPrograms(filteredPrograms);
        }

        // Display filtered programs
        function displayFilteredPrograms(filteredPrograms) {
            if (isCardView) {
                displayFilteredCards(filteredPrograms);
            } else {
                displayFilteredTable(filteredPrograms);
            }
        }

        // Display filtered cards
        function displayFilteredCards(filteredPrograms) {
            const container = document.getElementById('programsCards');
            container.innerHTML = '';
            
            filteredPrograms.forEach(program => {
                const card = document.createElement('div');
                card.className = 'program-card';
                card.innerHTML = `
                    <div class="program-header">
                        <div>
                            <div class="program-title">${program.programName}</div>
                            <span class="status-badge status-${program.status.toLowerCase()}">${program.status}</span>
                        </div>
                    </div>
                    <div class="program-description">${program.description}</div>
                    <div class="program-details">
                        <div class="detail-item">
                            <div class="detail-label">Type</div>
                            <div class="detail-value">${program.programType}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Target Crop</div>
                            <div class="detail-value">${program.targetCrop}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Budget</div>
                            <div class="detail-value">₱${program.budget.toLocaleString()}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Subsidy Amount</div>
                            <div class="detail-value">₱${program.subsidyAmount.toLocaleString()}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Beneficiaries</div>
                            <div class="detail-value">${program.currentBeneficiaries}/${program.maxBeneficiaries}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Duration</div>
                            <div class="detail-value">${formatDate(program.startDate)} - ${formatDate(program.endDate)}</div>
                        </div>
                    </div>
                    <div class="program-actions">
                        <button class="btn btn-sm btn-info" onclick="viewProgram(${program.id})">View</button>
                        <button class="btn btn-sm btn-warning" onclick="editProgram(${program.id})">Edit</button>
                        <button class="btn btn-sm btn-danger" onclick="deleteProgram(${program.id})">Delete</button>
                    </div>
                `;
                container.appendChild(card);
            });
        }

        // Display filtered table
        function displayFilteredTable(filteredPrograms) {
            const tbody = document.getElementById('programsTableBody');
            tbody.innerHTML = '';
            
            filteredPrograms.forEach(program => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${program.programName}</td>
                    <td>${program.programType}</td>
                    <td>${program.targetCrop}</td>
                    <td>₱${program.budget.toLocaleString()}</td>
                    <td>${program.currentBeneficiaries}/${program.maxBeneficiaries}</td>
                    <td><span class="status-badge status-${program.status.toLowerCase()}">${program.status}</span></td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-sm btn-info" onclick="viewProgram(${program.id})">View</button>
                            <button class="btn btn-sm btn-warning" onclick="editProgram(${program.id})">Edit</button>
                            <button class="btn btn-sm btn-danger" onclick="deleteProgram(${program.id})">Delete</button>
                        </div>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // View program details
        function viewProgram(id) {
            const program = programs.find(p => p.id === id);
            if (program) {
                alert(`Program Details:\n\nName: ${program.programName}\nType: ${program.programType}\nTarget Crop: ${program.targetCrop}\nBudget: ₱${program.budget.toLocaleString()}\nSubsidy Amount: ₱${program.subsidyAmount.toLocaleString()}\nMax Beneficiaries: ${program.maxBeneficiaries}\nCurrent Beneficiaries: ${program.currentBeneficiaries}\nStart Date: ${formatDate(program.startDate)}\nEnd Date: ${formatDate(program.endDate)}\nStatus: ${program.status}\n\nDescription:\n${program.description}\n\nEligibility Criteria:\n${program.eligibilityCriteria}\n\nRequirements:\n${program.requirements}\n\nContact Person: ${program.contactPerson}\nContact Number: ${program.contactNumber}\nEmail: ${program.email}`);
            }
        }

        // Edit program
        function editProgram(id) {
            const program = programs.find(p => p.id === id);
            if (program) {
                // Pre-fill form with program data
                Object.keys(program).forEach(key => {
                    const element = document.getElementById(key);
                    if (element) {
                        element.value = program[key];
                    }
                });
                
                // Show form
                const form = document.getElementById('createProgramForm');
                form.style.display = 'block';
                document.getElementById('programFormTitle').textContent = 'Edit Subsidy Program';
                document.getElementById('programSubmitBtn').textContent = 'Save Changes';
                editingProgramId = id;
                
                // Scroll to form
                document.getElementById('createProgramForm').scrollIntoView({ behavior: 'smooth' });
            }
        }

        function cancelProgramEdit() {
            // Reset edit state and hide form
            editingProgramId = null;
            document.getElementById('programCreationForm').reset();
            document.getElementById('programFormTitle').textContent = 'Create New Subsidy Program';
            document.getElementById('programSubmitBtn').textContent = 'Create Program';
            toggleForm();
        }

        // Delete program
        function deleteProgram(id) {
            if (confirm('Are you sure you want to delete this program?')) {
                programs = programs.filter(p => p.id !== id);
                updateProgramsDisplay();
                alert('Program deleted successfully!');
            }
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

        // Initialize display on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateProgramsDisplay();
        });
    </script>
            </div>
        </main>
    </div>
</body>
</html>
