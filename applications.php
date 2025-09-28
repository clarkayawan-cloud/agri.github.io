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
    <title>Applications - AgriGrant</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="layout/styles.css" rel="stylesheet">
    <style>
        .page-content {
            max-width: none;
            padding: 2rem;
        }
        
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
        }
        
        .application-list {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        }
        
        .application-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        
        .application-table th,
        .application-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .application-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #2e7d32;
        }
        
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-pending { background: rgba(255, 152, 0, 0.1); color: #f57c00; }
        .status-approved { background: rgba(76, 175, 80, 0.1); color: #2e7d32; }
        .status-rejected { background: rgba(244, 67, 54, 0.1); color: #d32f2f; }
        
        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php include 'layout/sidebar.php'; ?>
        
        <main class="main-content">
            <?php include 'layout/header.php'; ?>
            
            <div class="page-content">
                <!-- Stats Section -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: white; background: linear-gradient(135deg, #ff9800, #f57c00);">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div>
                            <h3 style="font-size: 0.9rem; color: #666; margin-bottom: 0.5rem; font-weight: 600; text-transform: uppercase;">Pending Applications</h3>
                            <p style="font-size: 2rem; font-weight: 700; color: #333; margin-bottom: 0.5rem;">156</p>
                            <span style="color: #666;">Needs review</span>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: white; background: linear-gradient(135deg, #4caf50, #2e7d32);">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <h3 style="font-size: 0.9rem; color: #666; margin-bottom: 0.5rem; font-weight: 600; text-transform: uppercase;">Approved Applications</h3>
                            <p style="font-size: 2rem; font-weight: 700; color: #333; margin-bottom: 0.5rem;">432</p>
                            <span style="color: #666;">This month</span>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: white; background: linear-gradient(135deg, #f44336, #d32f2f);">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div>
                            <h3 style="font-size: 0.9rem; color: #666; margin-bottom: 0.5rem; font-weight: 600; text-transform: uppercase;">Rejected Applications</h3>
                            <p style="font-size: 2rem; font-weight: 700; color: #333; margin-bottom: 0.5rem;">23</p>
                            <span style="color: #666;">This month</span>
                        </div>
                    </div>
                </div>

                <!-- Applications List -->
                <div class="application-list">
                    <h2 style="color: #2e7d32; margin-bottom: 1rem;">Recent Applications</h2>
                    <div class="applications-table-container" style="overflow-x: auto;">
                        <table class="application-table">
                            <thead>
                                <tr>
                                    <th>Application ID</th>
                                    <th>Farmer Name</th>
                                    <th>Program</th>
                                    <th>Amount Requested</th>
                                    <th>Date Applied</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="applicationsTableBody">
                                <tr>
                                    <td>APP-2024-001</td>
                                    <td>Juan Dela Cruz</td>
                                    <td>Rice Seed Subsidy</td>
                                    <td>₱5,000</td>
                                    <td>2024-03-15</td>
                                    <td><span class="status-badge status-pending">Pending</span></td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn btn-sm btn-primary" onclick="reviewApplication('APP-2024-001')">Review</button>
                                            <button class="btn btn-sm btn-success" onclick="approveApplication('APP-2024-001')">Approve</button>
                                            <button class="btn btn-sm btn-danger" onclick="rejectApplication('APP-2024-001')">Reject</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>APP-2024-002</td>
                                    <td>Maria Santos</td>
                                    <td>Corn Fertilizer Support</td>
                                    <td>₱3,000</td>
                                    <td>2024-03-14</td>
                                    <td><span class="status-badge status-approved">Approved</span></td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn btn-sm btn-primary" onclick="viewApplication('APP-2024-002')">View</button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        function reviewApplication(id) {
            alert(`Reviewing application ${id}`);
        }
        
        function approveApplication(id) {
            if (confirm(`Are you sure you want to approve application ${id}?`)) {
                alert(`Application ${id} approved!`);
            }
        }
        
        function rejectApplication(id) {
            if (confirm(`Are you sure you want to reject application ${id}?`)) {
                alert(`Application ${id} rejected!`);
            }
        }
        
        function viewApplication(id) {
            alert(`Viewing details for application ${id}`);
        }
    </script>
</body>
</html>