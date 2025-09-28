<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit();
}

// Get user role and username
$user_role = $_SESSION['user_role'] ?? 'unknown';
$username = $_SESSION['username'] ?? 'User';

// Role-specific data and configurations
$role_config = [
    'rice_banner' => [
        'title' => 'Rice Banner Program',
        'icon' => '🌾',
        'primary_color' => '#8BC34A',
        'secondary_color' => '#4CAF50',
        'focus_metrics' => ['rice_production', 'seed_distribution', 'farmer_training']
    ],
    'corn_banner' => [
        'title' => 'Corn Banner Program', 
        'icon' => '🌽',
        'primary_color' => '#FFB74D',
        'secondary_color' => '#FF9800',
        'focus_metrics' => ['corn_yield', 'fertilizer_support', 'equipment_loans']
    ],
    'high_value_crops' => [
        'title' => 'High Value Crops Program',
        'icon' => '🥬',
        'primary_color' => '#66BB6A',
        'secondary_color' => '#4CAF50',
        'focus_metrics' => ['crop_diversity', 'market_access', 'organic_certification']
    ],
    'livestock' => [
        'title' => 'Livestock Program',
        'icon' => '🐄',
        'primary_color' => '#8D6E63',
        'secondary_color' => '#795548',
        'focus_metrics' => ['livestock_count', 'feed_support', 'veterinary_services']
    ]
];

$current_role = $role_config[$user_role] ?? $role_config['rice_banner'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgriGrant Dashboard - <?php echo $current_role['title']; ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="layout/styles.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns/dist/chartjs-adapter-date-fns.bundle.min.js"></script>
    <style>
        :root {
            --primary-color: <?php echo $current_role['primary_color']; ?>;
            --secondary-color: <?php echo $current_role['secondary_color']; ?>;
            --gradient-primary: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            --gradient-bg: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --glass-bg: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.2);
            --shadow-light: 0 8px 32px rgba(0, 0, 0, 0.1);
            --shadow-heavy: 0 20px 60px rgba(0, 0, 0, 0.2);
            --text-primary: #1a1a1a;
            --text-secondary: #6b7280;
            --surface: #ffffff;
            --surface-elevated: #f8fafc;
        }

        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 50%, #f5f7fa 100%);
            min-height: 100vh;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 25% 25%, rgba(var(--primary-color), 0.1) 0%, transparent 25%),
                radial-gradient(circle at 75% 75%, rgba(var(--secondary-color), 0.1) 0%, transparent 25%);
            pointer-events: none;
            z-index: -1;
        }

        /* Enhanced Welcome Banner */
        .welcome-banner {
            background: var(--gradient-primary);
            margin: -2rem -2rem 3rem -2rem;
            padding: 3rem 2rem;
            position: relative;
            overflow: hidden;
            color: white;
        }

        .welcome-banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="pattern" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="%23ffffff" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23pattern)"/></svg>');
            opacity: 0.3;
        }

        .welcome-content {
            position: relative;
            z-index: 2;
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .welcome-text h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            background: linear-gradient(45deg, #ffffff, rgba(255,255,255,0.8));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .welcome-subtitle {
            font-size: 1.25rem;
            opacity: 0.9;
            font-weight: 500;
        }

        .welcome-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-top: 2rem;
        }

        .welcome-stat {
            text-align: center;
        }

        .welcome-stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            display: block;
        }

        .welcome-stat-label {
            font-size: 0.9rem;
            opacity: 0.8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        .welcome-icon {
            font-size: 6rem;
            opacity: 0.2;
            text-align: center;
        }

        /* Modern Stats Grid */
        .stats-section {
            margin-bottom: 3rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--surface);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: var(--shadow-light);
            border: 1px solid rgba(255, 255, 255, 0.8);
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: var(--gradient-primary);
            transition: all 0.4s ease;
        }

        .stat-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: var(--shadow-heavy);
            border-color: var(--primary-color);
        }

        .stat-card:hover::before {
            height: 100%;
            opacity: 0.05;
        }

        .stat-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
        }

        .stat-icon {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            box-shadow: 0 10px 30px rgba(var(--primary-color), 0.3);
            transition: all 0.3s ease;
        }

        .stat-card:hover .stat-icon {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 20px 40px rgba(var(--primary-color), 0.4);
        }

        .stat-trend {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .stat-trend.up {
            color: #10b981;
        }

        .stat-trend.down {
            color: #ef4444;
        }

        .stat-content h3 {
            font-size: 1rem;
            color: var(--text-secondary);
            margin-bottom: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-number {
            font-size: 3.5rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 1rem;
            line-height: 1;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-description {
            color: var(--text-secondary);
            font-size: 0.95rem;
            line-height: 1.5;
            margin-bottom: 1.5rem;
        }

        .stat-progress {
            width: 100%;
            height: 8px;
            background: #e5e7eb;
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 1rem;
        }

        .stat-progress-bar {
            height: 100%;
            background: var(--gradient-primary);
            border-radius: 4px;
            transition: width 1.5s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .stat-progress-bar::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.3) 50%, transparent 70%);
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(200%); }
        }

        /* Modern Charts Section */
        .charts-section {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .chart-container {
            background: var(--surface);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: var(--shadow-light);
            border: 1px solid rgba(255, 255, 255, 0.8);
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .chart-container:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-heavy);
        }

        .chart-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid #f1f5f9;
        }

        .chart-header h2 {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
        }

        .chart-controls {
            display: flex;
            gap: 1rem;
        }

        .chart-select {
            padding: 0.75rem 1.25rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            background: white;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-primary);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .chart-select:hover {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(var(--primary-color), 0.1);
        }

        .chart-wrapper {
            height: 350px;
            position: relative;
            padding: 1rem 0;
        }

        /* Enhanced Activity Section */
        .activity-section {
            margin-bottom: 3rem;
        }

        .activity-card {
            background: var(--surface);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: var(--shadow-light);
            border: 1px solid rgba(255, 255, 255, 0.8);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .activity-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-heavy);
        }

        .activity-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid #f1f5f9;
        }

        .activity-header h2 {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .view-all {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 0.5rem 1.25rem;
            border-radius: 12px;
            border: 2px solid var(--primary-color);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .view-all:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(var(--primary-color), 0.3);
        }

        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            padding: 1.5rem;
            border-radius: 16px;
            background: rgba(248, 250, 252, 0.7);
            border: 1px solid rgba(226, 232, 240, 0.8);
            transition: all 0.3s ease;
        }

        .activity-item:hover {
            background: rgba(var(--primary-color), 0.05);
            border-color: var(--primary-color);
            transform: translateX(5px);
        }

        .activity-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
            box-shadow: 0 8px 25px rgba(var(--primary-color), 0.3);
            flex-shrink: 0;
        }

        .activity-content {
            flex: 1;
        }

        .activity-content p {
            margin-bottom: 0.5rem;
            color: var(--text-primary);
            font-weight: 500;
            font-size: 1.05rem;
        }

        .activity-time {
            font-size: 0.9rem;
            color: var(--text-secondary);
            font-weight: 500;
        }

        /* Quick Actions Panel */
        .quick-actions {
            background: var(--surface);
            border-radius: 24px;
            padding: 2rem;
            box-shadow: var(--shadow-light);
            border: 1px solid rgba(255, 255, 255, 0.8);
            margin-bottom: 2rem;
        }

        .quick-actions h3 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
        }

        .action-btn {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1.25rem;
            background: rgba(248, 250, 252, 0.8);
            border: 2px solid transparent;
            border-radius: 16px;
            text-decoration: none;
            color: var(--text-primary);
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .action-btn:hover {
            background: var(--gradient-primary);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(var(--primary-color), 0.25);
        }

        .action-btn i {
            font-size: 1.25rem;
        }

        /* Activity Section */
        .activity-section {
            margin-bottom: 2rem;
        }

        .activity-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .activity-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e0e0e0;
        }

        .activity-header h2 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
        }

        .view-all {
            color: #4caf50;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .view-all:hover {
            color: #2e7d32;
        }

        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border-radius: 12px;
            transition: background 0.3s ease;
        }

        .activity-item:hover {
            background: #f8f9fa;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4caf50, #2e7d32);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
        }

        .activity-content p {
            margin-bottom: 0.25rem;
            color: #333;
        }

        .activity-time {
            font-size: 0.85rem;
            color: #666;
        }

        .stat-card,
        .chart-container,
        .activity-card {
            animation: fadeInUp 0.6s ease-out;
        }

        /* Stats Section */
        .stats-section {
            margin-bottom: 2rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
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

        .farmers .stat-icon {
            background: linear-gradient(135deg, #4caf50, #2e7d32);
        }

        .programs .stat-icon {
            background: linear-gradient(135deg, #8bc34a, #4caf50);
        }

        .applications .stat-icon {
            background: linear-gradient(135deg, #ff9800, #f57c00);
        }

        .distribution .stat-icon {
            background: linear-gradient(135deg, #2196f3, #1976d2);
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
            font-size: 2.5rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .stat-change {
            font-size: 0.85rem;
            font-weight: 600;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
        }

        .stat-change.positive {
            background: rgba(76, 175, 80, 0.1);
            color: #2e7d32;
        }

        .stat-change.warning {
            background: rgba(255, 152, 0, 0.1);
            color: #f57c00;
        }

        /* Charts Section */
        .charts-section {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .chart-container {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e0e0e0;
        }

        .chart-header h2 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
        }

        .chart-controls {
            display: flex;
            gap: 1rem;
        }

        .chart-select {
            padding: 0.5rem 1rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: white;
            font-size: 0.9rem;
        }

        .chart-wrapper {
            height: 300px;
            position: relative;
        }

        /* Activity Section */
        .activity-section {
            margin-bottom: 2rem;
        }

        .activity-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .activity-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e0e0e0;
        }

        .activity-header h2 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
        }

        .view-all {
            color: #4caf50;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .view-all:hover {
            color: #2e7d32;
        }

        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border-radius: 12px;
            transition: background 0.3s ease;
        }

        .activity-item:hover {
            background: #f8f9fa;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4caf50, #2e7d32);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
        }

        .activity-content p {
            margin-bottom: 0.25rem;
            color: #333;
        }

        .activity-time {
            font-size: 0.85rem;
            color: #666;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .charts-section {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 1rem;
            }
            
            .main-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
            
            .main-header h1 {
                font-size: 2rem;
            }
            
            .header-actions {
                flex-direction: column;
                align-items: stretch;
                width: 100%;
            }
            
            .user-info {
                justify-content: center;
            }
            
            .btn-logout {
                justify-content: center;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .stat-card {
                flex-direction: column;
                text-align: center;
            }
        }

        /* Animation and Effects */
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

        .stat-card,
        .chart-container,
        .activity-card {
            animation: fadeInUp 0.6s ease-out;
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #4caf50;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #2e7d32;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php include 'layout/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <?php include 'layout/header.php'; ?>
            
            <div class="page-content">
                <!-- Welcome Banner -->
                <section class="welcome-banner">
                    <div class="welcome-content">
                        <div class="welcome-text">
                            <h1><?php echo $current_role['icon']; ?> Welcome back, <?php echo htmlspecialchars($username); ?>!</h1>
                            <p class="welcome-subtitle">Managing <?php echo $current_role['title']; ?> Dashboard</p>
                            <div class="welcome-stats">
                                <div class="welcome-stat">
                                    <span class="welcome-stat-number">1,247</span>
                                    <span class="welcome-stat-label">Total Farmers</span>
                                </div>
                                <div class="welcome-stat">
                                    <span class="welcome-stat-number">₱15.2M</span>
                                    <span class="welcome-stat-label">Budget Allocated</span>
                                </div>
                                <div class="welcome-stat">
                                    <span class="welcome-stat-number">85%</span>
                                    <span class="welcome-stat-label">Success Rate</span>
                                </div>
                            </div>
                        </div>
                        <div class="welcome-icon"><?php echo $current_role['icon']; ?></div>
                    </div>
                </section>

                <!-- Quick Actions -->
                <section class="quick-actions">
                    <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
                    <div class="actions-grid">
                        <a href="farmer_registry.php" class="action-btn">
                            <i class="fas fa-user-plus"></i>
                            <span>Add Farmer</span>
                        </a>
                        <a href="Subsidy.php" class="action-btn">
                            <i class="fas fa-seedling"></i>
                            <span>New Program</span>
                        </a>
                        <a href="distribution.php" class="action-btn">
                            <i class="fas fa-truck"></i>
                            <span>Schedule Distribution</span>
                        </a>
                        <a href="applications.php" class="action-btn">
                            <i class="fas fa-file-alt"></i>
                            <span>Review Applications</span>
                        </a>
                        <a href="monitoring.php" class="action-btn">
                            <i class="fas fa-chart-line"></i>
                            <span>View Analytics</span>
                        </a>
                        <button class="action-btn" onclick="openManageRegistryModal()">
                            <i class="fas fa-database"></i>
                            <span>Import Data</span>
                        </button>
                    </div>
                </section>

                <!-- Enhanced Stats Cards -->
                <section class="stats-section">
                    <div class="stats-grid">
                        <div class="stat-card" onclick="navigateTo('farmer_registry.php')">
                            <div class="stat-card-header">
                                <div class="stat-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="stat-trend up">
                                    <i class="fas fa-arrow-up"></i>
                                    +12%
                                </div>
                            </div>
                            <div class="stat-content">
                                <h3>Registered Farmers</h3>
                                <div class="stat-number" data-target="1247">0</div>
                                <p class="stat-description">Active farmers enrolled in the <?php echo $current_role['title']; ?></p>
                                <div class="stat-progress">
                                    <div class="stat-progress-bar" data-progress="75"></div>
                                </div>
                                <small>Target: 1,650 farmers</small>
                            </div>
                        </div>

                        <div class="stat-card" onclick="navigateTo('Subsidy.php')">
                            <div class="stat-card-header">
                                <div class="stat-icon">
                                    <i class="fas fa-seedling"></i>
                                </div>
                                <div class="stat-trend up">
                                    <i class="fas fa-arrow-up"></i>
                                    +2
                                </div>
                            </div>
                            <div class="stat-content">
                                <h3>Active Programs</h3>
                                <div class="stat-number" data-target="8">0</div>
                                <p class="stat-description">Currently running subsidy programs across different commodities</p>
                                <div class="stat-progress">
                                    <div class="stat-progress-bar" data-progress="90"></div>
                                </div>
                                <small>Budget Utilization: 90%</small>
                            </div>
                        </div>

                        <div class="stat-card" onclick="navigateTo('applications.php')">
                            <div class="stat-card-header">
                                <div class="stat-icon">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                                <div class="stat-trend down">
                                    <i class="fas fa-arrow-down"></i>
                                    -5%
                                </div>
                            </div>
                            <div class="stat-content">
                                <h3>Pending Applications</h3>
                                <div class="stat-number" data-target="156">0</div>
                                <p class="stat-description">Applications awaiting review and approval</p>
                                <div class="stat-progress">
                                    <div class="stat-progress-bar" data-progress="35"></div>
                                </div>
                                <small>Average processing: 3.2 days</small>
                            </div>
                        </div>

                        <div class="stat-card" onclick="navigateTo('distribution.php')">
                            <div class="stat-card-header">
                                <div class="stat-icon">
                                    <i class="fas fa-truck"></i>
                                </div>
                                <div class="stat-trend up">
                                    <i class="fas fa-arrow-up"></i>
                                    +18%
                                </div>
                            </div>
                            <div class="stat-content">
                                <h3>Aid Distributed</h3>
                                <div class="stat-number" data-target="2400000">0</div>
                                <p class="stat-description">Total subsidy amount distributed this quarter</p>
                                <div class="stat-progress">
                                    <div class="stat-progress-bar" data-progress="68"></div>
                                </div>
                                <small>Quarterly target: ₱3.5M</small>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Enhanced Charts Section -->
                <section class="charts-section">
                    <div class="chart-container">
                        <div class="chart-header">
                            <h2><i class="fas fa-chart-line"></i> Distribution Trends</h2>
                            <div class="chart-controls">
                                <select class="chart-select" id="chartPeriod">
                                    <option value="6months">Last 6 Months</option>
                                    <option value="1year">Last Year</option>
                                    <option value="2years">Last 2 Years</option>
                                </select>
                            </div>
                        </div>
                        <div class="chart-wrapper">
                            <canvas id="distributionChart"></canvas>
                        </div>
                    </div>
                    
                    <div class="chart-container">
                        <div class="chart-header">
                            <h2><i class="fas fa-chart-pie"></i> Program Distribution</h2>
                        </div>
                        <div class="chart-wrapper">
                            <canvas id="programChart"></canvas>
                        </div>
                    </div>
                </section>

                <!-- Enhanced Recent Activity -->
                <section class="activity-section">
                    <div class="activity-card">
                        <div class="activity-header">
                            <h2><i class="fas fa-clock"></i> Recent Activity</h2>
                            <a href="monitoring.php" class="view-all">
                                View All <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="activity-list">
                            <div class="activity-item">
                                <div class="activity-icon">
                                    <i class="fas fa-user-plus"></i>
                                </div>
                                <div class="activity-content">
                                    <p><strong>New farmer registered:</strong> Juan Dela Cruz from Barangay San Isidro</p>
                                    <span class="activity-time"><i class="fas fa-clock"></i> 2 hours ago</span>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="activity-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="activity-content">
                                    <p><strong>Application approved:</strong> <?php echo $current_role['title']; ?> - ₱5,000 subsidy</p>
                                    <span class="activity-time"><i class="fas fa-clock"></i> 4 hours ago</span>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="activity-icon">
                                    <i class="fas fa-truck"></i>
                                </div>
                                <div class="activity-content">
                                    <p><strong>Distribution completed:</strong> 50 farmers received aid in Region III</p>
                                    <span class="activity-time"><i class="fas fa-clock"></i> 6 hours ago</span>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="activity-icon">
                                    <i class="fas fa-seedling"></i>
                                </div>
                                <div class="activity-content">
                                    <p><strong>New program launched:</strong> Enhanced Seed Quality Initiative</p>
                                    <span class="activity-time"><i class="fas fa-clock"></i> 1 day ago</span>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="activity-icon">
                                    <i class="fas fa-file-import"></i>
                                </div>
                                <div class="activity-content">
                                    <p><strong>RSBSA data imported:</strong> 120 new farmer records added</p>
                                    <span class="activity-time"><i class="fas fa-clock"></i> 2 days ago</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </main>

    </div>

    <script>
        // Modern Dashboard Interactions
        
        // Animated number counter
        function animateNumber(element, target, duration = 2000) {
            const start = 0;
            const startTime = performance.now();
            
            function updateNumber(currentTime) {
                const elapsedTime = currentTime - startTime;
                const progress = Math.min(elapsedTime / duration, 1);
                
                const easeOutQuart = 1 - Math.pow(1 - progress, 4);
                const currentNumber = Math.floor(easeOutQuart * target);
                
                if (target >= 1000000) {
                    element.textContent = '₱' + (currentNumber / 1000000).toFixed(1) + 'M';
                } else if (target >= 1000) {
                    element.textContent = currentNumber.toLocaleString();
                } else {
                    element.textContent = currentNumber;
                }
                
                if (progress < 1) {
                    requestAnimationFrame(updateNumber);
                }
            }
            
            requestAnimationFrame(updateNumber);
        }
        
        // Animate progress bars
        function animateProgressBars() {
            const progressBars = document.querySelectorAll('.stat-progress-bar');
            progressBars.forEach(bar => {
                const progress = bar.getAttribute('data-progress');
                setTimeout(() => {
                    bar.style.width = progress + '%';
                }, Math.random() * 500 + 500);
            });
        }
        
        // Navigation function
        function navigateTo(url) {
            window.location.href = url;
        }
        
        // Manage Farmer Registry Modal
        function openManageRegistryModal() {
            const modal = document.getElementById('manageRegistryModal');
            if (modal) {
                modal.style.display = 'flex';
            }
        }

        function closeManageRegistryModal() {
            const modal = document.getElementById('manageRegistryModal');
            if (modal) {
                modal.style.display = 'none';
            }
        }
        
        // Initialize dashboard
        document.addEventListener('DOMContentLoaded', function() {
            // Animate numbers
            const numberElements = document.querySelectorAll('.stat-number[data-target]');
            numberElements.forEach(element => {
                const target = parseInt(element.getAttribute('data-target'));
                setTimeout(() => {
                    animateNumber(element, target);
                }, Math.random() * 300 + 200);
            });
            
            // Animate progress bars
            animateProgressBars();
            
            // Add entrance animations to cards
            const cards = document.querySelectorAll('.stat-card, .chart-container, .activity-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100 + 300);
            });
            
            // Initialize charts after a delay
            setTimeout(initializeCharts, 800);
        });
        
        // Enhanced Chart Initialization
        function initializeCharts() {
            // Distribution Trends Chart
            const distributionCtx = document.getElementById('distributionChart');
            if (distributionCtx) {
                new Chart(distributionCtx, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                        datasets: [{
                            label: 'Aid Distributed (₱)',
                            data: [1200000, 1900000, 3000000, 5000000, 2000000, 3000000],
                            borderColor: 'var(--primary-color)',
                            backgroundColor: 'rgba(139, 195, 74, 0.1)',
                            borderWidth: 4,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: 'var(--primary-color)',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 3,
                            pointRadius: 8,
                            pointHoverRadius: 12
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: {
                            duration: 2000,
                            easing: 'easeInOutQuart'
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                titleColor: '#ffffff',
                                bodyColor: '#ffffff',
                                borderColor: 'var(--primary-color)',
                                borderWidth: 2,
                                cornerRadius: 12,
                                padding: 16
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    font: {
                                        family: 'Inter',
                                        size: 12,
                                        weight: 500
                                    }
                                }
                            },
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(0, 0, 0, 0.05)'
                                },
                                ticks: {
                                    font: {
                                        family: 'Inter',
                                        size: 12,
                                        weight: 500
                                    },
                                    callback: function(value) {
                                        return '₱' + (value / 1000000).toFixed(1) + 'M';
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // Program Performance Doughnut Chart
            const programCtx = document.getElementById('programChart');
            if (programCtx) {
                new Chart(programCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['<?php echo $current_role['title']; ?>', 'Training Programs', 'Equipment Support', 'Market Access', 'Others'],
                        datasets: [{
                            data: [45, 20, 15, 12, 8],
                            backgroundColor: [
                                'var(--primary-color)',
                                '#8BC34A',
                                '#FFB74D',
                                '#64B5F6',
                                '#E57373'
                            ],
                            borderWidth: 0,
                            hoverOffset: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: {
                            animateRotate: true,
                            duration: 2000
                        },
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 20,
                                    usePointStyle: true,
                                    font: {
                                        family: 'Inter',
                                        size: 13,
                                        weight: 500
                                    }
                                }
                            },
                            tooltip: {
                                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                titleColor: '#ffffff',
                                bodyColor: '#ffffff',
                                borderColor: 'var(--primary-color)',
                                borderWidth: 2,
                                cornerRadius: 12,
                                padding: 16
                            }
                        }
                    }
                });
            }
        }
        
        // Real-time updates simulation
        setInterval(function() {
            const trendElements = document.querySelectorAll('.stat-trend');
            trendElements.forEach(element => {
                // Add subtle pulse animation
                element.style.animation = 'pulse 1s ease-in-out';
                setTimeout(() => {
                    element.style.animation = '';
                }, 1000);
            });
        }, 30000); // Every 30 seconds
        
        // Add CSS animation for pulse effect
        const style = document.createElement('style');
        style.textContent = `
            @keyframes pulse {
                0% { transform: scale(1); }
                50% { transform: scale(1.05); }
                100% { transform: scale(1); }
            }
        `;
        document.head.appendChild(style);
    </script>
    <!-- Manage Farmer Registry Modal -->
    <div id="manageRegistryModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); align-items:center; justify-content:center; z-index:2000;">
        <div style="background:#fff; width:90%; max-width:640px; border-radius:16px; box-shadow:0 8px 32px rgba(0,0,0,0.2); overflow:hidden;">
            <div style="display:flex; align-items:center; justify-content:space-between; padding:1rem 1.5rem; border-bottom:1px solid #eee;">
                <h2 style="margin:0; font-size:1.25rem; color:#2e7d32;">Manage Farmer Registry</h2>
                <button onclick="closeManageRegistryModal()" style="background:transparent; border:none; font-size:1.25rem; cursor:pointer;">✕</button>
            </div>
            <div style="padding:1.25rem 1.5rem; display:grid; gap:1rem;">
                <a href="farmer_registry.php#import" class="btn btn-primary" style="text-decoration:none; display:flex; align-items:center; gap:0.5rem; justify-content:center;">
                    <i class="fas fa-file-import"></i>
                    Import RSBSA List
                </a>
                <a href="farmer_registry.php#list" class="btn" style="text-decoration:none; background:#2196f3; color:#fff; display:flex; align-items:center; gap:0.5rem; justify-content:center;">
                    <i class="fas fa-table"></i>
                    View Farmers
                </a>
                <a href="farmer_registry.php#list" class="btn" style="text-decoration:none; background:#ff9800; color:#fff; display:flex; align-items:center; gap:0.5rem; justify-content:center;">
                    <i class="fas fa-user-edit"></i>
                    Update Farmer Record
                </a>
            </div>
            <div style="padding:0.75rem 1.5rem; background:#f9fafb; border-top:1px solid #eee; text-align:right;">
                <button class="btn" style="background:#e0e0e0;" onclick="closeManageRegistryModal()">Close</button>
            </div>
        </div>
    </div>
</body>
</html>
