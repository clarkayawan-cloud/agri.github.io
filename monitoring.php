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
    <title>Monitoring - AgriGrant</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="layout/styles.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .page-content {
            max-width: none;
            padding: 2rem;
        }
        
        .monitoring-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .monitoring-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        }
        
        .chart-container {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .chart-wrapper {
            height: 300px;
            position: relative;
        }
        
        .metric-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .metric-item:last-child {
            border-bottom: none;
        }
        
        .metric-value {
            font-weight: 700;
            font-size: 1.2rem;
            color: #2e7d32;
        }
        
        .performance-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }
        
        .performance-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .performance-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2e7d32;
            margin-bottom: 0.5rem;
        }
        
        .performance-label {
            color: #666;
            font-size: 0.9rem;
            text-transform: uppercase;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php include 'layout/sidebar.php'; ?>
        
        <main class="main-content">
            <?php include 'layout/header.php'; ?>
            
            <div class="page-content">
                <!-- Performance Metrics -->
                <div class="performance-grid">
                    <div class="performance-card">
                        <div class="performance-value">98.5%</div>
                        <div class="performance-label">System Uptime</div>
                    </div>
                    <div class="performance-card">
                        <div class="performance-value">1,247</div>
                        <div class="performance-label">Active Farmers</div>
                    </div>
                    <div class="performance-card">
                        <div class="performance-value">₱15.2M</div>
                        <div class="performance-label">Total Budget</div>
                    </div>
                    <div class="performance-card">
                        <div class="performance-value">85%</div>
                        <div class="performance-label">Success Rate</div>
                    </div>
                </div>

                <!-- Charts Section -->
                <div class="monitoring-grid">
                    <div class="chart-container">
                        <h3 style="color: #2e7d32; margin-bottom: 1rem;">Program Distribution</h3>
                        <div class="chart-wrapper">
                            <canvas id="programChart"></canvas>
                        </div>
                    </div>
                    
                    <div class="monitoring-card">
                        <h3 style="color: #2e7d32; margin-bottom: 1rem;">System Metrics</h3>
                        <div class="metric-item">
                            <span>Total Farmers Registered</span>
                            <span class="metric-value">1,247</span>
                        </div>
                        <div class="metric-item">
                            <span>Active Programs</span>
                            <span class="metric-value">8</span>
                        </div>
                        <div class="metric-item">
                            <span>Pending Applications</span>
                            <span class="metric-value">156</span>
                        </div>
                        <div class="metric-item">
                            <span>Completed Distributions</span>
                            <span class="metric-value">48</span>
                        </div>
                        <div class="metric-item">
                            <span>Total Aid Distributed</span>
                            <span class="metric-value">₱2.4M</span>
                        </div>
                    </div>
                </div>
                
                <div class="chart-container">
                    <h3 style="color: #2e7d32; margin-bottom: 1rem;">Monthly Progress</h3>
                    <div class="chart-wrapper">
                        <canvas id="progressChart"></canvas>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Program Distribution Chart
        const programCtx = document.getElementById('programChart').getContext('2d');
        new Chart(programCtx, {
            type: 'doughnut',
            data: {
                labels: ['Rice Programs', 'Corn Programs', 'High Value Crops', 'Livestock', 'Training'],
                datasets: [{
                    data: [35, 25, 20, 15, 5],
                    backgroundColor: [
                        '#4CAF50',
                        '#8BC34A',
                        '#CDDC39',
                        '#FFC107',
                        '#FF9800'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    }
                }
            }
        });

        // Progress Chart
        const progressCtx = document.getElementById('progressChart').getContext('2d');
        new Chart(progressCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Applications Processed',
                    data: [120, 190, 300, 500, 200, 300],
                    borderColor: '#4CAF50',
                    backgroundColor: 'rgba(76, 175, 80, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }, {
                    label: 'Aid Distributed (₱000s)',
                    data: [800, 1200, 1800, 2400, 1600, 2000],
                    borderColor: '#2196F3',
                    backgroundColor: 'rgba(33, 150, 243, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>