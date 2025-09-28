<?php
session_start();

// Check for logout message
$logout_message = '';
if (isset($_GET['message']) && $_GET['message'] === 'logged_out') {
    $logout_message = "You have been successfully logged out.";
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];
    
    // Basic validation
    if (empty($username) || empty($password) || empty($role)) {
        $error_message = "Please fill in all fields and select a role.";
    } else {
        // Simple authentication (in production, use proper database authentication)
        $valid_credentials = [
            'rice_banner' => ['username' => 'rice_farmer', 'password' => 'rice123'],
            'corn_banner' => ['username' => 'corn_farmer', 'password' => 'corn123'],
            'high_value_crops' => ['username' => 'crops_farmer', 'password' => 'crops123'],
            'livestock' => ['username' => 'livestock_farmer', 'password' => 'livestock123']
        ];
        
        if (isset($valid_credentials[$role]) && 
            $username === $valid_credentials[$role]['username'] && 
            $password === $valid_credentials[$role]['password']) {
            
            $_SESSION['user_role'] = $role;
            $_SESSION['username'] = $username;
            $_SESSION['logged_in'] = true;
            
            // Redirect based on role
            switch($role) {
                case 'rice_banner':
                    header('Location: dashboard.php?role=rice_banner');
                    break;
                case 'corn_banner':
                    header('Location: dashboard.php?role=corn_banner');
                    break;
                case 'high_value_crops':
                    header('Location: dashboard.php?role=high_value_crops');
                    break;
                case 'livestock':
                    header('Location: dashboard.php?role=livestock');
                    break;
                default:
                    header('Location: dashboard.php');
            }
            exit();
        } else {
            $error_message = "Invalid credentials for the selected role.";
        }
    }
}

// Check if already logged in
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']) {
    header('Location: dashboard.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgriGrant - Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            height: 100vh;
            overflow: hidden;
        }

        .login-container {
            display: flex;
            height: 100vh;
        }

        /* Left Side - Branding */
        .brand-section {
            flex: 1;
            background: linear-gradient(135deg, #2e7d32 0%, #1b5e20 50%, #4caf50 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .brand-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" patternUnits="userSpaceOnUse" width="20" height="20"><circle cx="10" cy="10" r="1" fill="%23ffffff" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>') repeat;
            opacity: 0.3;
        }

        .brand-content {
            text-align: center;
            color: white;
            z-index: 2;
            max-width: 400px;
            padding: 2rem;
        }

        .logo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
            position: relative;
        }

        .logo::before {
            content: '';
            position: absolute;
            top: -10px;
            left: -10px;
            right: -10px;
            bottom: -10px;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.1);
            animation: pulse 2s ease-in-out infinite;
        }

        .logo i {
            font-size: 3rem;
            color: #4caf50;
            filter: drop-shadow(0 0 20px rgba(76, 175, 80, 0.5));
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.1); opacity: 0.5; }
        }

        .brand-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            background: linear-gradient(45deg, #ffffff, #e8f5e8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .brand-subtitle {
            font-size: 1.2rem;
            font-weight: 400;
            opacity: 0.9;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .brand-features {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-top: 2rem;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.5rem 0;
        }

        .feature-item i {
            font-size: 1.2rem;
            color: #4caf50;
            width: 20px;
        }

        .feature-item span {
            font-size: 1rem;
            opacity: 0.9;
        }

        /* Floating Elements */
        .floating-elements {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
        }

        .floating-leaf {
            position: absolute;
            font-size: 2rem;
            animation: float 6s ease-in-out infinite;
        }

        .leaf-1 { top: 10%; left: 10%; animation-delay: 0s; }
        .leaf-2 { top: 20%; right: 15%; animation-delay: 2s; }
        .leaf-3 { bottom: 20%; left: 20%; animation-delay: 4s; }
        .leaf-4 { bottom: 30%; right: 10%; animation-delay: 1s; }
        .leaf-5 { top: 60%; left: 5%; animation-delay: 3s; }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(10deg); }
        }

        /* Right Side - Login Form */
        .login-section {
            flex: 1;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .login-form-container {
            width: 100%;
            max-width: 400px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-title {
            font-size: 2rem;
            font-weight: 600;
            color: #2e7d32;
            margin-bottom: 0.5rem;
        }

        .login-subtitle {
            color: #666;
            font-size: 1rem;
        }

        .login-form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-size: 0.9rem;
            font-weight: 500;
            color: #333;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-group i {
            color: #4caf50;
            width: 16px;
        }

        .input-container {
            position: relative;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #4caf50;
            background: white;
            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
        }

        .program-selection {
            background: linear-gradient(135deg, #f8f9fa, #e8f5e8);
            border-radius: 12px;
            padding: 1.5rem;
            border: 1px solid rgba(76, 175, 80, 0.2);
        }

        .program-selection h3 {
            font-size: 1rem;
            color: #2e7d32;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .program-selection select {
            background: white;
            border: 2px solid #e1e5e9;
        }

        .login-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #4caf50, #2e7d32);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(76, 175, 80, 0.3);
        }

        .login-btn:active {
            transform: translateY(0);
        }

        .error-message,
        .success-message {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
        }

        .error-message {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
        }

        .success-message {
            background: #e8f5e8;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
        }

        .demo-credentials {
            margin-top: 2rem;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #4caf50;
        }


        .demo-credentials h4 {
            color: #2e7d32;
            margin-bottom: 1rem;
            font-size: 1rem;
        }

        .credential-item {
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            color: #666;
        }

        .credential-item strong {
            color: #333;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }

            .brand-section {
                min-height: 40vh;
                padding: 1rem;
            }

            .brand-title {
                font-size: 2rem;
            }

            .brand-subtitle {
                font-size: 1rem;
            }

            .login-section {
                padding: 1rem;
            }

            .floating-elements {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .brand-section {
                min-height: 30vh;
            }

            .logo {
                width: 80px;
                height: 80px;
                margin-bottom: 1rem;
            }

            .logo i {
                font-size: 2rem;
            }

            .brand-title {
                font-size: 1.5rem;
            }

            .brand-features {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Left Side - AgriGrant Branding -->
        <div class="brand-section">
            <div class="floating-elements">
                <div class="floating-leaf leaf-1">🌾</div>
                <div class="floating-leaf leaf-2">🌱</div>
                <div class="floating-leaf leaf-3">🍃</div>
                <div class="floating-leaf leaf-4">🌿</div>
                <div class="floating-leaf leaf-5">🌾</div>
            </div>
            
            <div class="brand-content">
                <div class="logo">
                    <i class="fas fa-seedling"></i>
                </div>
                
                <h1 class="brand-title">AgriGrant</h1>
                <p class="brand-subtitle">Empowering Filipino Farmers Through Technology and Support</p>
                
                <div class="brand-features">
                    <div class="feature-item">
                        <i class="fas fa-seedling"></i>
                        <span>Agricultural Program Management</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-users"></i>
                        <span>Farmer Registry & Support</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-chart-line"></i>
                        <span>Real-time Analytics & Reports</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-handshake"></i>
                        <span>Subsidy Distribution</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="login-section">
            <div class="login-form-container">
                <div class="login-header">
                    <h2 class="login-title">Welcome Back</h2>
                    <p class="login-subtitle">Sign in to your AgriGrant dashboard</p>
                </div>

                <form class="login-form" method="POST" action="">
                    <?php if (isset($error_message)): ?>
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle"></i>
                            <?php echo htmlspecialchars($error_message); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($logout_message)): ?>
                        <div class="success-message">
                            <i class="fas fa-check-circle"></i>
                            <?php echo htmlspecialchars($logout_message); ?>
                        </div>
                    <?php endif; ?>

                    <!-- Username Field -->
                    <div class="form-group">
                        <label for="username">
                            <i class="fas fa-user"></i>
                            Username
                        </label>
                        <div class="input-container">
                            <input type="text" id="username" name="username" required 
                                   placeholder="Enter your username" 
                                   value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div class="form-group">
                        <label for="password">
                            <i class="fas fa-lock"></i>
                            Password
                        </label>
                        <div class="input-container">
                            <input type="password" id="password" name="password" required 
                                   placeholder="Enter your password">
                        </div>
                    </div>

                    <!-- Program Selection -->
                    <div class="program-selection">
                        <h3>
                            <i class="fas fa-seedling"></i>
                            Select Agricultural Program
                        </h3>
                        <select name="role" id="program-select" required>
                            <option value="">Choose your agricultural program...</option>
                            <option value="rice_banner" <?php echo (isset($_POST['role']) && $_POST['role'] === 'rice_banner') ? 'selected' : ''; ?>>
                                🌾 Rice Banner Program
                            </option>
                            <option value="corn_banner" <?php echo (isset($_POST['role']) && $_POST['role'] === 'corn_banner') ? 'selected' : ''; ?>>
                                🌽 Corn Banner Program
                            </option>
                            <option value="high_value_crops" <?php echo (isset($_POST['role']) && $_POST['role'] === 'high_value_crops') ? 'selected' : ''; ?>>
                                🥬 High Value Crops
                            </option>
                            <option value="livestock" <?php echo (isset($_POST['role']) && $_POST['role'] === 'livestock') ? 'selected' : ''; ?>>
                                🐄 Livestock Program
                            </option>
                        </select>
                    </div>

                    <!-- Login Button -->
                    <button type="submit" class="login-btn">
                        <span class="btn-text">Sign In to AgriGrant</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </form>


                <!-- Demo Credentials -->
                <div class="demo-credentials">
                    <h4><i class="fas fa-info-circle"></i> Demo Credentials</h4>
                    <div class="credential-item">
                        <strong>🌾 Rice Banner:</strong> rice_farmer / rice123
                    </div>
                    <div class="credential-item">
                        <strong>🌽 Corn Banner:</strong> corn_farmer / corn123
                    </div>
                    <div class="credential-item">
                        <strong>🥬 High Value Crops:</strong> crops_farmer / crops123
                    </div>
                    <div class="credential-item">
                        <strong>🐄 Livestock:</strong> livestock_farmer / livestock123
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Program selection interaction
        const programSelect = document.getElementById('program-select');
        const usernameField = document.getElementById('username');
        const passwordField = document.getElementById('password');

        programSelect.addEventListener('change', function() {
            const role = this.value;
            
            // Auto-fill demo credentials based on program selection
            switch(role) {
                case 'rice_banner':
                    usernameField.value = 'rice_farmer';
                    passwordField.value = 'rice123';
                    break;
                case 'corn_banner':
                    usernameField.value = 'corn_farmer';
                    passwordField.value = 'corn123';
                    break;
                case 'high_value_crops':
                    usernameField.value = 'crops_farmer';
                    passwordField.value = 'crops123';
                    break;
                case 'livestock':
                    usernameField.value = 'livestock_farmer';
                    passwordField.value = 'livestock123';
                    break;
                default:
                    usernameField.value = '';
                    passwordField.value = '';
            }
        });

        // Enhanced form validation
        document.querySelector('.login-form').addEventListener('submit', function(e) {
            const role = document.getElementById('program-select').value;
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();
            
            if (!role) {
                e.preventDefault();
                showError('Please select an agricultural program.');
                return;
            }
            
            if (!username || !password) {
                e.preventDefault();
                showError('Please fill in all fields.');
                return;
            }

            // Add loading state to button
            const submitBtn = document.querySelector('.login-btn');
            submitBtn.innerHTML = '<span class="btn-text">Signing In...</span> <i class="fas fa-spinner fa-spin"></i>';
            submitBtn.disabled = true;
        });

        // Show error message function
        function showError(message) {
            // Remove existing error if any
            const existingError = document.querySelector('.temp-error');
            if (existingError) {
                existingError.remove();
            }

            // Create new error message
            const errorDiv = document.createElement('div');
            errorDiv.className = 'error-message temp-error';
            errorDiv.innerHTML = `<i class="fas fa-exclamation-triangle"></i> ${message}`;
            
            // Insert at the beginning of the form
            const form = document.querySelector('.login-form');
            form.insertBefore(errorDiv, form.firstChild);

            // Auto-remove after 5 seconds
            setTimeout(() => {
                if (errorDiv.parentNode) {
                    errorDiv.remove();
                }
            }, 5000);
        }

        // Add smooth animations on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Add entrance animations
            const brandSection = document.querySelector('.brand-section');
            const loginSection = document.querySelector('.login-section');
            
            brandSection.style.opacity = '0';
            loginSection.style.opacity = '0';
            brandSection.style.transform = 'translateX(-50px)';
            loginSection.style.transform = 'translateX(50px)';
            
            setTimeout(() => {
                brandSection.style.transition = 'all 0.8s ease';
                loginSection.style.transition = 'all 0.8s ease';
                brandSection.style.opacity = '1';
                loginSection.style.opacity = '1';
                brandSection.style.transform = 'translateX(0)';
                loginSection.style.transform = 'translateX(0)';
            }, 100);
        });
    </script>
</body>
</html>
