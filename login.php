<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: /dashboard");
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'config/database.php';
    $database = new Database();
    $db = $database->getConnection();

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT id, username, email, password_hash, full_name, role, park_location FROM users WHERE email = :email";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->rowCount() == 1) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_park'] = $user['park_location'];
            $_SESSION['LAST_ACTIVITY'] = time();
            
            header("Location: /dashboard");
            exit();
        } else {
            $error = "Invalid email or password";
        }
    } else {
        $error = "Invalid email or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Staff login for Kigali Wildlife management system">
    
    <title>Ranger Login - Kigali Wildlife</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
</head>

<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <!-- Left Side - Branding -->
            <div class="auth-branding">
                <div class="brand-content">
                    <a href="index.php" class="brand-logo">
                        <i data-feather="compass"></i>
                        <span>Kigali Wildlife</span>
                    </a>
                    <h1>Welcome Back, Ranger</h1>
                    <p>Access the wildlife management dashboard to monitor and protect Rwanda's precious wildlife.</p>
                    
                    <div class="auth-features">
                        <div class="feature">
                            <i data-feather="shield"></i>
                            <div>
                                <h4>Secure Access</h4>
                                <p>Protected government system</p>
                            </div>
                        </div>
                        <div class="feature">
                            <i data-feather="bar-chart-2"></i>
                            <div>
                                <h4>Real-time Data</h4>
                                <p>Live wildlife monitoring</p>
                            </div>
                        </div>
                        <div class="feature">
                            <i data-feather="users"></i>
                            <div>
                                <h4>Team Collaboration</h4>
                                <p>Coordinate with ranger teams</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Login Form -->
            <div class="auth-form">
                <div class="form-header">
                    <h2>Ranger Login</h2>
                    <p>Enter your credentials to continue</p>
                </div>

                <!-- Alert Messages -->
                <?php if ($error): ?>
                <div class="alert alert-error show">
                    <strong>Error!</strong> <?php echo htmlspecialchars($error); ?>
                </div>
                <?php endif; ?>

                <form method="POST" id="loginForm" novalidate>
                    <div class="form-group">
                        <label for="email" class="form-label required">Email Address</label>
                        <div class="input-with-icon">
                            <i data-feather="mail"></i>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                class="form-input"
                                placeholder="ranger@kigalwildlife.gov.rw"
                                required
                                autocomplete="email"
                                value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                            >
                        </div>
                        <span class="form-error" id="emailError">Please enter a valid email address</span>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label required">Password</label>
                        <div class="input-with-icon">
                            <i data-feather="lock"></i>
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                class="form-input"
                                placeholder="Enter your password"
                                required
                                minlength="6"
                                autocomplete="current-password"
                            >
                            <button type="button" class="password-toggle" id="passwordToggle">
                                <i data-feather="eye"></i>
                            </button>
                        </div>
                        <span class="form-error" id="passwordError">Password must be at least 6 characters</span>
                    </div>

                    <div class="form-options">
                        <div class="checkbox-group">
                            <input type="checkbox" id="rememberMe" name="rememberMe">
                            <label for="rememberMe" class="checkbox-label">
                                Remember me on this device
                            </label>
                        </div>
                        <a href="forgot-password.php" class="forgot-link">Forgot password?</a>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block btn-large" id="loginBtn">
                        <i data-feather="log-in" class="btn-icon"></i>
                        Login to Dashboard
                    </button>

                    <div class="auth-divider">
                        <span>or</span>
                    </div>

                    <div class="social-login">
                        <button type="button" class="btn btn-outline btn-block">
                            <i data-feather="smartphone"></i>
                            Continue with Mobile ID
                        </button>
                    </div>
                </form>

                <div class="auth-footer">
                    <p>Not a ranger? <a href="index.php">Return to public site</a></p>
                    <div class="security-notice">
                        <i data-feather="shield"></i>
                        <span>Secure government system. Unauthorized access prohibited.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            feather.replace();
            
            // Password toggle
            const passwordToggle = document.getElementById('passwordToggle');
            const passwordInput = document.getElementById('password');
            
            if (passwordToggle && passwordInput) {
                passwordToggle.addEventListener('click', () => {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    
                    const icon = passwordToggle.querySelector('i');
                    icon.setAttribute('data-feather', type === 'password' ? 'eye' : 'eye-off');
                    feather.replace();
                });
            }
        });
    </script>
</body>
</html>