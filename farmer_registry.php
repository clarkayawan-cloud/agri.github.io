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
    <title>Farmer Registry - AgriGrant</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="layout/styles.css" rel="stylesheet">
    <style>
        /* Farmer Registry Specific Styles */
        .page-content {
            max-width: none;
            padding: 2rem;
        }

        .page-actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e0e0e0;
        }

        @media (max-width: 768px) {
            .page-actions {
                flex-direction: column;
                gap: 0.75rem;
            }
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

        /* Farmers List Styles */
        .farmers-list {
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
        .farmers-table-container {
            overflow-x: auto;
        }

        .farmers-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .farmers-table th,
        .farmers-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        .farmers-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #2e7d32;
        }

        .farmers-table tbody tr:hover {
            background: #f8f9fa;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }

        .btn-edit {
            background: #2196f3;
            color: white;
        }

        .btn-delete {
            background: #f44336;
            color: white;
        }

        .btn-view {
            background: #4caf50;
            color: white;
        }

        /* Additional responsive styles for forms */
        @media (max-width: 768px) {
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
        }

        /* Animation */
        .form-container,
        .farmers-list {
            animation: fadeInUp 0.6s ease-out;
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

        /* Farmers List Styles */
        .farmers-list {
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
        .farmers-table-container {
            overflow-x: auto;
        }

        .farmers-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .farmers-table th,
        .farmers-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        .farmers-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #2e7d32;
        }

        .farmers-table tbody tr:hover {
            background: #f8f9fa;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }

        .btn-edit {
            background: #2196f3;
            color: white;
        }

        .btn-delete {
            background: #f44336;
            color: white;
        }

        .btn-view {
            background: #4caf50;
            color: white;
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
        .farmers-list {
            animation: fadeInUp 0.6s ease-out;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php include 'layout/sidebar.php'; ?>
        
        <main class="main-content">
            <?php include 'layout/header.php'; ?>
            
            <div class="page-content" id="list">
                <div class="page-actions">
                    <a href="#import" class="btn btn-primary" onclick="scrollToImport(event)">
                        <i class="fas fa-file-import"></i>
                        Import RSBSA List
                    </a>
                    <button class="btn btn-primary" onclick="toggleForm()">
                        <i class="fas fa-plus"></i>
                        Add New Farmer
                    </button>
                    <button class="btn btn-primary" onclick="openRegisterFarmModal()">
                        <i class="fas fa-tractor"></i>
                        Register Farm
                    </button>
                </div>

        <!-- Add Farmer Form -->
        <div id="addFarmerForm" class="form-container" style="display: none;">
            <h2>Register New Farmer</h2>
            <form id="farmerRegistrationForm" onsubmit="submitFarmerForm(event)">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="firstName">First Name *</label>
                        <input type="text" id="firstName" name="firstName" required>
                    </div>
                    <div class="form-group">
                        <label for="lastName">Last Name *</label>
                        <input type="text" id="lastName" name="lastName" required>
                    </div>
                    <div class="form-group">
                        <label for="middleName">Middle Name</label>
                        <input type="text" id="middleName" name="middleName">
                    </div>
                    <div class="form-group">
                        <label for="contactNumber">Contact Number *</label>
                        <input type="tel" id="contactNumber" name="contactNumber" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email">
                    </div>
                    <div class="form-group">
                        <label for="birthDate">Date of Birth *</label>
                        <input type="date" id="birthDate" name="birthDate" required>
                    </div>
                    <div class="form-group">
                        <label for="gender">Gender *</label>
                        <select id="gender" name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="civilStatus">Civil Status</label>
                        <select id="civilStatus" name="civilStatus">
                            <option value="">Select Civil Status</option>
                            <option value="Single">Single</option>
                            <option value="Married">Married</option>
                            <option value="Widowed">Widowed</option>
                            <option value="Divorced">Divorced</option>
                        </select>
                    </div>
                    <div class="form-group full-width">
                        <label for="address">Complete Address *</label>
                        <textarea id="address" name="address" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="barangay">Barangay *</label>
                        <input type="text" id="barangay" name="barangay" required>
                    </div>
                    <div class="form-group">
                        <label for="municipality">Municipality/City *</label>
                        <input type="text" id="municipality" name="municipality" required>
                    </div>
                    <div class="form-group">
                        <label for="province">Province *</label>
                        <input type="text" id="province" name="province" required>
                    </div>
                    <div class="form-group">
                        <label for="farmSize">Farm Size (hectares) *</label>
                        <input type="number" id="farmSize" name="farmSize" step="0.01" min="0" required>
                    </div>
            <div class="form-group">
                        <label for="cropType">Primary Crop Type *</label>
                        <select id="cropType" name="cropType" required>
                            <option value="">Select Crop Type</option>
                            <option value="Rice">Rice</option>
                            <option value="Corn">Corn</option>
                            <option value="Vegetables">Vegetables</option>
                            <option value="Fruits">Fruits</option>
                            <option value="Livestock">Livestock</option>
                            <option value="Poultry">Poultry</option>
                            <option value="Other">Other</option>
                        </select>
            </div>
            <div class="form-group">
                        <label for="farmingExperience">Years of Farming Experience</label>
                        <input type="number" id="farmingExperience" name="farmingExperience" min="0">
            </div>
            <div class="form-group">
                        <label for="cooperative">Cooperative/Association</label>
                        <input type="text" id="cooperative" name="cooperative">
                    </div>
                    <div class="form-group full-width">
                        <label for="notes">Additional Notes</label>
                        <textarea id="notes" name="notes" rows="3"></textarea>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="toggleForm()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Register Farmer</button>
                </div>
            </form>
            </div>

        <!-- Import RSBSA Section -->
        <div id="import" class="form-container">
            <h2>Import RSBSA List (CSV/Excel)</h2>
            <form id="rsbsaImportForm" onsubmit="handleImport(event)">
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label for="rsbsaFile">Upload File *</label>
                        <input type="file" id="rsbsaFile" name="rsbsaFile" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" required>
                        <small id="fileHelp" style="color:#666;">Accepted: CSV or Excel (.xlsx/.xls). Columns: RSBSA_ID, FirstName, LastName, Barangay, Municipality, Province, ContactNumber</small>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="reset" class="btn btn-secondary">Clear</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-upload"></i> Import</button>
                </div>
            </form>
            <div id="importResult" style="margin-top:1rem; font-weight:600;"></div>
        </div>

        <!-- Farmers List -->
        <div class="farmers-list">
            <div class="list-header">
                <h2>Registered Farmers</h2>
                <div class="list-controls">
                    <div class="search-box">
                        <input type="text" id="searchFarmers" placeholder="Search farmers..." onkeyup="searchFarmers()">
                        <i class="fas fa-search"></i>
                    </div>
                    <select id="filterCrop" onchange="filterFarmers()">
                        <option value="">All Crops</option>
                        <option value="Rice">Rice</option>
                        <option value="Corn">Corn</option>
                        <option value="Vegetables">Vegetables</option>
                        <option value="Fruits">Fruits</option>
                        <option value="Livestock">Livestock</option>
                        <option value="Poultry">Poultry</option>
                    </select>
                </div>
            </div>
            <div class="farmers-table-container">
                <table class="farmers-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Location</th>
                            <th>Farm Size</th>
                            <th>Crop Type</th>
                            <th>Experience</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="farmersTableBody">
                        <!-- Sample data -->
                        <tr>
                            <td>Juan Dela Cruz</td>
                            <td>09123456789</td>
                            <td>Barangay 1, Manila</td>
                            <td>2.5 hectares</td>
                            <td>Rice</td>
                            <td>10 years</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-sm btn-view" onclick="viewFarmer(1)">View</button>
                                    <button class="btn btn-sm btn-edit" onclick="editFarmer(1)">Edit</button>
                                    <button class="btn btn-sm btn-delete" onclick="deleteFarmer(1)">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Maria Santos</td>
                            <td>09876543210</td>
                            <td>Barangay 2, Quezon City</td>
                            <td>1.8 hectares</td>
                            <td>Vegetables</td>
                            <td>5 years</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-sm btn-view" onclick="viewFarmer(2)">View</button><!-- MAKE THIS AS MODAL-->
                                    <button class="btn btn-sm btn-edit" onclick="editFarmer(2)">Edit</button>
                                    <button class="btn btn-sm btn-delete" onclick="deleteFarmer(2)">Delete</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
            </div>

    <script>
        // Sample farmers data (acts as in-memory DB placeholder)
        let farmers = [
            {
                id: 1,
                rsbsaId: 'RSBSA-0001',
                firstName: 'Juan',
                lastName: 'Dela Cruz',
                middleName: 'Santos',
                contactNumber: '09123456789',
                email: 'juan@email.com',
                birthDate: '1985-05-15',
                gender: 'Male',
                civilStatus: 'Married',
                address: '123 Main Street',
                barangay: 'Barangay 1',
                municipality: 'Manila',
                province: 'Metro Manila',
                farmSize: 2.5,
                cropType: 'Rice',
                farmingExperience: 10,
                cooperative: 'Manila Farmers Cooperative',
                notes: 'Experienced rice farmer with good track record',
                active: true
            },
            {
                id: 2,
                rsbsaId: 'RSBSA-0002',
                firstName: 'Maria',
                lastName: 'Santos',
                middleName: 'Garcia',
                contactNumber: '09876543210',
                email: 'maria@email.com',
                birthDate: '1990-08-22',
                gender: 'Female',
                civilStatus: 'Single',
                address: '456 Oak Avenue',
                barangay: 'Barangay 2',
                municipality: 'Quezon City',
                province: 'Metro Manila',
                farmSize: 1.8,
                cropType: 'Vegetables',
                farmingExperience: 5,
                cooperative: 'Quezon City Vegetable Growers',
                notes: 'Specializes in organic vegetables',
                active: true
            }
        ];

        // Toggle form visibility
        function toggleForm() {
            const form = document.getElementById('addFarmerForm');
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }

        // Submit farmer form
        function submitFarmerForm(event) {
            event.preventDefault();
            
            const formData = new FormData(event.target);
            const farmerData = {};
            
            for (let [key, value] of formData.entries()) {
                farmerData[key] = value;
            }
            
            // Add ID
            farmerData.id = farmers.length + 1;
            
            // Add to farmers array
            farmers.push(farmerData);
            
            // Update table
            updateFarmersTable();
            
            // Reset form
            event.target.reset();
            
            // Hide form
            toggleForm();
            
            // Show success message
            alert('Farmer registered successfully!');
        }

        // Update farmers table
        function updateFarmersTable() {
            const tbody = document.getElementById('farmersTableBody');
            tbody.innerHTML = '';
            
            farmers.forEach(farmer => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${farmer.firstName} ${farmer.lastName}${farmer.active === false ? ' <span style="color:#f44336; font-weight:600;">(Inactive)</span>' : ''}</td>
                    <td>${farmer.contactNumber}</td>
                    <td>${farmer.barangay}, ${farmer.municipality}</td>
                    <td>${farmer.farmSize} hectares</td>
                    <td>${farmer.cropType}</td>
                    <td>${farmer.farmingExperience} years</td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-sm btn-view" onclick="viewFarmer(${farmer.id})">View</button>
                            <button class="btn btn-sm btn-edit" onclick="editFarmer(${farmer.id})">Edit</button>
                            <button class="btn btn-sm btn-view" onclick="openRegisterFarmModal(${farmer.id})">Register Farm</button>
                            <button class="btn btn-sm btn-delete" onclick="deactivateFarmer(${farmer.id})">${farmer.active === false ? 'Activate' : 'Deactivate'}</button>
    </div>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // Search farmers
        function searchFarmers() {
            const searchTerm = document.getElementById('searchFarmers').value.toLowerCase();
            const rows = document.querySelectorAll('#farmersTableBody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        }

        // Filter farmers by crop type
        function filterFarmers() {
            const filterValue = document.getElementById('filterCrop').value;
            const rows = document.querySelectorAll('#farmersTableBody tr');
            
            rows.forEach(row => {
                if (filterValue === '') {
                    row.style.display = '';
                } else {
                    const cropType = row.cells[4].textContent;
                    row.style.display = cropType === filterValue ? '' : 'none';
                }
            });
        }

        // View farmer details
        function viewFarmer(id) {
            const farmer = farmers.find(f => f.id === id);
            if (farmer) {
                alert(`Farmer Details:\n\nName: ${farmer.firstName} ${farmer.lastName}\nContact: ${farmer.contactNumber}\nEmail: ${farmer.email}\nAddress: ${farmer.address}, ${farmer.barangay}, ${farmer.municipality}, ${farmer.province}\nFarm Size: ${farmer.farmSize} hectares\nCrop Type: ${farmer.cropType}\nExperience: ${farmer.farmingExperience} years\nCooperative: ${farmer.cooperative}\nNotes: ${farmer.notes}`);
            }
        }

        // Edit farmer
        function editFarmer(id) {
            const farmer = farmers.find(f => f.id === id);
            if (farmer) {
                // Pre-fill form with farmer data
                Object.keys(farmer).forEach(key => {
                    const element = document.getElementById(key);
                    if (element) {
                        element.value = farmer[key];
                    }
                });
                
                // Show form
                toggleForm();
                
                // Scroll to form
                document.getElementById('addFarmerForm').scrollIntoView({ behavior: 'smooth' });
            }
        }

        // Deactivate/Activate farmer (account status)
        function deactivateFarmer(id) {
            const index = farmers.findIndex(f => f.id === id);
            if (index === -1) return;
            const farmer = farmers[index];
            const nextActive = farmer.active === false ? true : false;
            const actionText = nextActive ? 'activate' : 'deactivate';
            if (confirm(`Are you sure you want to ${actionText} this user?`)) {
                farmers[index].active = nextActive;
                updateFarmersTable();
                alert(`Account status changed to ${nextActive ? 'active' : 'inactive'}.`);
            }
        }

        // Import helpers
        function scrollToImport(event) {
            if (event) event.preventDefault();
            document.getElementById('import').scrollIntoView({ behavior: 'smooth' });
        }

        function handleImport(event) {
            event.preventDefault();
            const input = document.getElementById('rsbsaFile');
            const file = input.files && input.files[0];
            const resultEl = document.getElementById('importResult');
            resultEl.style.color = '#333';
            resultEl.textContent = '';

            if (!file) {
                resultEl.style.color = '#f44336';
                resultEl.textContent = 'Please select a file to import.';
                return;
            }

            const allowed = ['text/csv', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
            const isCsv = file.name.toLowerCase().endsWith('.csv');
            if (!isCsv) {
                // For this vanilla implementation, only CSV is processed client-side
                resultEl.style.color = '#f44336';
                resultEl.textContent = 'Invalid file format. Please upload a CSV file.';
                return;
            }

            const reader = new FileReader();
            reader.onerror = () => {
                resultEl.style.color = '#f44336';
                resultEl.textContent = 'Invalid file format. Could not read file.';
            };
            reader.onload = () => {
                try {
                    const text = reader.result;
                    const parsed = parseCsv(text);
                    if (!parsed || parsed.length === 0) {
                        resultEl.style.color = '#f44336';
                        resultEl.textContent = 'Invalid file format. No records found.';
                        return;
                    }
                    const { importedCount, updatedCount } = importFarmers(parsed);
                    updateFarmersTable();
                    resultEl.style.color = '#2e7d32';
                    resultEl.textContent = `Import complete. Imported: ${importedCount}, Updated existing: ${updatedCount}.`;
                } catch (e) {
                    resultEl.style.color = '#f44336';
                    resultEl.textContent = 'Invalid file format.';
                }
            };
            reader.readAsText(file);
        }

        function parseCsv(text) {
            // Basic CSV parsing (no quotes with commas support). Expected header names.
            const lines = text.split(/\r?\n/).filter(l => l.trim().length > 0);
            if (lines.length < 2) return [];
            const header = lines[0].split(',').map(h => h.trim().toLowerCase());
            const required = ['rsbsa_id','firstname','lastname','barangay','municipality','province','contactnumber'];
            const hasAll = required.every(k => header.includes(k));
            if (!hasAll) return [];

            const records = [];
            for (let i = 1; i < lines.length; i++) {
                const cols = lines[i].split(',').map(c => c.trim());
                if (cols.length !== header.length) continue;
                const row = {};
                header.forEach((h, idx) => row[h] = cols[idx]);
                records.push(row);
            }
            return records;
        }

        function importFarmers(records) {
            let importedCount = 0;
            let updatedCount = 0;
            records.forEach(r => {
                const rsbsaId = r['rsbsa_id'] || r['RSBSA_ID'];
                const firstName = r['firstname'] || r['FirstName'];
                const lastName = r['lastname'] || r['LastName'];
                const barangay = r['barangay'] || r['Barangay'];
                const municipality = r['municipality'] || r['Municipality'];
                const province = r['province'] || r['Province'];
                const contactNumber = r['contactnumber'] || r['ContactNumber'];
                if (!rsbsaId || !firstName || !lastName) return;

                const existingIndex = farmers.findIndex(f => f.rsbsaId && f.rsbsaId.toString().toLowerCase() === rsbsaId.toString().toLowerCase());
                if (existingIndex !== -1) {
                    // Update existing
                    const existing = farmers[existingIndex];
                    farmers[existingIndex] = {
                        ...existing,
                        firstName,
                        lastName,
                        barangay: barangay || existing.barangay,
                        municipality: municipality || existing.municipality,
                        province: province || existing.province,
                        contactNumber: contactNumber || existing.contactNumber,
                        rsbsaId
                    };
                    updatedCount++;
                } else {
                    // Insert new
                    const newRecord = {
                        id: farmers.length ? Math.max(...farmers.map(f => f.id)) + 1 : 1,
                        rsbsaId,
                        firstName,
                        lastName,
                        middleName: '',
                        contactNumber: contactNumber || '',
                        email: '',
                        birthDate: '',
                        gender: '',
                        civilStatus: '',
                        address: '',
                        barangay: barangay || '',
                        municipality: municipality || '',
                        province: province || '',
                        farmSize: 0,
                        cropType: '',
                        farmingExperience: 0,
                        cooperative: '',
                        notes: '',
                        active: true
                    };
                    farmers.push(newRecord);
                    importedCount++;
                }
            });
            return { importedCount, updatedCount };
        }

        // Initialize table on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateFarmersTable();
        });

        // ===================== Register Farm Workflow =====================
        function ensureFarmerStructure(farmer) {
            if (!farmer.farms) farmer.farms = [];
            return farmer;
        }

        function openRegisterFarmModal(preselectedFarmerId) {
            const modal = document.getElementById('registerFarmModal');
            // Populate farmer select
            const select = document.getElementById('rf_farmer');
            select.innerHTML = '<option value="">Select Farmer</option>';
            farmers.forEach(f => {
                const opt = document.createElement('option');
                opt.value = String(f.id);
                opt.textContent = `${f.firstName} ${f.lastName}${f.active === false ? ' (Inactive)' : ''}`;
                select.appendChild(opt);
            });
            if (preselectedFarmerId) {
                select.value = String(preselectedFarmerId);
            }
            // Reset step visibility
            document.getElementById('rf_step_select').style.display = 'block';
            document.getElementById('rf_step_form').style.display = 'none';
            // Clear form
            document.getElementById('rf_form').reset();
            // Show modal
            modal.style.display = 'flex';
        }

        function closeRegisterFarmModal() {
            const modal = document.getElementById('registerFarmModal');
            modal.style.display = 'none';
        }

        function rfProceedToForm() {
            const select = document.getElementById('rf_farmer');
            const selectedId = parseInt(select.value, 10);
            const errorEl = document.getElementById('rf_error');
            errorEl.textContent = '';
            if (!selectedId) {
                errorEl.textContent = 'Farmer not registered. Import from RSBSA first.';
                errorEl.style.color = '#f44336';
                return;
            }
            const farmer = farmers.find(f => f.id === selectedId);
            if (!farmer) {
                errorEl.textContent = 'Farmer not registered. Import from RSBSA first.';
                errorEl.style.color = '#f44336';
                return;
            }
            document.getElementById('rf_selected_farmer_id').value = String(selectedId);
            document.getElementById('rf_step_select').style.display = 'none';
            document.getElementById('rf_step_form').style.display = 'block';
        }

        function submitFarmRegistration(event) {
            event.preventDefault();
            const farmerId = parseInt(document.getElementById('rf_selected_farmer_id').value, 10);
            const farmer = farmers.find(f => f.id === farmerId);
            const notice = document.getElementById('rf_notice');
            notice.textContent = '';
            notice.style.color = '#333';
            if (!farmer) {
                notice.style.color = '#f44336';
                notice.textContent = 'Farmer not registered. Import from RSBSA first.';
                return;
            }

            const barangay = document.getElementById('rf_barangay').value.trim();
            const municipality = document.getElementById('rf_municipality').value.trim();
            const province = document.getElementById('rf_province').value.trim();
            const areaHa = parseFloat(document.getElementById('rf_area').value);
            const commodity = document.getElementById('rf_commodity').value.trim();

            if (!commodity) {
                notice.style.color = '#f57c00';
                notice.textContent = 'Please select a banner commodity.';
                return;
            }

            const farmRecord = {
                id: Date.now(),
                barangay,
                municipality,
                province,
                areaHectares: isNaN(areaHa) ? 0 : areaHa,
                commodity
            };

            ensureFarmerStructure(farmer).farms.push(farmRecord);
            // Tag commodity at profile level (for quick reference)
            farmer.cropType = commodity;
            // Optionally update location fields if provided
            if (barangay) farmer.barangay = barangay;
            if (municipality) farmer.municipality = municipality;
            if (province) farmer.province = province;

            updateFarmersTable();
            notice.style.color = '#2e7d32';
            notice.textContent = 'Farm registered successfully and commodity linked.';
            // Close after short delay
            setTimeout(() => { closeRegisterFarmModal(); }, 900);
        }
    </script>
            </div>
        </main>
    </div>

    <!-- Register Farm Modal -->
    <div id="registerFarmModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); align-items:center; justify-content:center; z-index:2000;">
        <div style="background:#fff; width:95%; max-width:720px; border-radius:16px; box-shadow:0 8px 32px rgba(0,0,0,0.2); overflow:hidden;">
            <div style="display:flex; align-items:center; justify-content:space-between; padding:1rem 1.5rem; border-bottom:1px solid #eee;">
                <h2 style="margin:0; font-size:1.25rem; color:#2e7d32;">Register Farm</h2>
                <button onclick="closeRegisterFarmModal()" style="background:transparent; border:none; font-size:1.25rem; cursor:pointer;">✕</button>
            </div>
            <div id="rf_step_select" style="padding:1rem 1.5rem;">
                <div class="form-group">
                    <label for="rf_farmer" style="font-weight:600; margin-bottom:0.5rem;">Select Farmer</label>
                    <select id="rf_farmer" style="padding:0.75rem; border:2px solid #e0e0e0; border-radius:8px; width:100%;"></select>
                </div>
                <div id="rf_error" style="margin-top:0.75rem; font-weight:600;"></div>
                <div class="form-actions" style="justify-content:flex-end; padding-top:1rem; border-top:1px solid #e0e0e0;">
                    <button class="btn btn-secondary" onclick="closeRegisterFarmModal()">Cancel</button>
                    <button class="btn btn-primary" onclick="rfProceedToForm()">Continue</button>
                </div>
            </div>
            <div id="rf_step_form" style="padding:1rem 1.5rem; display:none;">
                <form id="rf_form" onsubmit="submitFarmRegistration(event)">
                    <input type="hidden" id="rf_selected_farmer_id">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="rf_barangay">Barangay *</label>
                            <input type="text" id="rf_barangay" required>
                        </div>
                        <div class="form-group">
                            <label for="rf_municipality">Municipality/City *</label>
                            <input type="text" id="rf_municipality" required>
                        </div>
                        <div class="form-group">
                            <label for="rf_province">Province *</label>
                            <input type="text" id="rf_province" required>
                        </div>
                        <div class="form-group">
                            <label for="rf_area">Area (hectares) *</label>
                            <input type="number" step="0.01" min="0" id="rf_area" required>
                        </div>
                        <div class="form-group">
                            <label for="rf_commodity">Banner Commodity *</label>
                            <select id="rf_commodity" required>
                                <option value="">Select Commodity</option>
                                <option value="Rice">Rice</option>
                                <option value="Corn">Corn</option>
                                <option value="Livestock">Livestock</option>
                                <option value="High Value Crops">High Value Crops</option>
                            </select>
                        </div>
                        <div class="form-group full-width">
                            <label for="rf_notes">Notes</label>
                            <textarea id="rf_notes" rows="3" placeholder="Optional notes"></textarea>
                        </div>
                    </div>
                    <div id="rf_notice" style="margin-bottom:0.75rem; font-weight:600;"></div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="closeRegisterFarmModal()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
