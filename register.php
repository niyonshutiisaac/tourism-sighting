<?php
session_start();
require_once 'config/database.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: /dashboard");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = trim($_POST['full_name']);
    $role = $_POST['role'];
    $park_location = $_POST['park_location'];

    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
        $error = "All required fields must be filled.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        $database = new Database();
        $db = $database->getConnection();

        // Check if username or email already exists
        $check_query = "SELECT id FROM users WHERE username = :username OR email = :email";
        $check_stmt = $db->prepare($check_query);
        $check_stmt->bindParam(':username', $username);
        $check_stmt->bindParam(':email', $email);
        $check_stmt->execute();

        if ($check_stmt->rowCount() > 0) {
            $error = "Username or email already exists.";
        } else {
            // Hash password
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // Default avatar based on role
            $avatar_url = $role === 'admin' 
                ? 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=150&h=150&fit=crop&crop=face'
                : 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&h=150&fit=crop&crop=face';

            // Insert new user - using only existing columns
            $insert_query = "INSERT INTO users (username, email, password_hash, full_name, role, park_location, avatar_url, created_at, updated_at) 
                            VALUES (:username, :email, :password_hash, :full_name, :role, :park_location, :avatar_url, NOW(), NOW())";
            
            $insert_stmt = $db->prepare($insert_query);
            $insert_stmt->bindParam(':username', $username);
            $insert_stmt->bindParam(':email', $email);
            $insert_stmt->bindParam(':password_hash', $password_hash);
            $insert_stmt->bindParam(':full_name', $full_name);
            $insert_stmt->bindParam(':role', $role);
            $insert_stmt->bindParam(':park_location', $park_location);
            $insert_stmt->bindParam(':avatar_url', $avatar_url);

            if ($insert_stmt->execute()) {
                $success = "Account created successfully! You can now login.";
                // Clear form
                $_POST = array();
            } else {
                $error = "Failed to create account. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Register for Kigali Wildlife System">
    <title>Register - Kigali Wildlife</title>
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
                    <h1>Join Our Conservation Team</h1>
                    <p>Register as a wildlife ranger or administrator to help protect Rwanda's precious wildlife heritage.</p>
                    
                    <div class="auth-features">
                        <div class="feature">
                            <i data-feather="shield"></i>
                            <div>
                                <h4>Secure System</h4>
                                <p>Protected government platform</p>
                            </div>
                        </div>
                        <div class="feature">
                            <i data-feather="users"></i>
                            <div>
                                <h4>Team Collaboration</h4>
                                <p>Work with conservation experts</p>
                            </div>
                        </div>
                        <div class="feature">
                            <i data-feather="map"></i>
                            <div>
                                <h4>National Coverage</h4>
                                <p>Monitor all Rwandan parks</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Registration Form -->
            <div class="auth-form">
                <div class="form-header">
                    <h2>Create Account</h2>
                    <p>Fill in your details to join the conservation team</p>
                </div>

                <!-- Alert Messages -->
                <?php if ($error): ?>
                <div class="alert alert-error show">
                    <strong>Error!</strong> <?php echo htmlspecialchars($error); ?>
                </div>
                <?php endif; ?>

                <?php if ($success): ?>
                <div class="alert alert-success show">
                    <strong>Success!</strong> <?php echo htmlspecialchars($success); ?>
                </div>
                <?php endif; ?>

                <form method="POST" id="registerForm" novalidate>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="username" class="form-label required">Username</label>
                            <div class="input-with-icon">
                                <i data-feather="user"></i>
                                <input 
                                    type="text" 
                                    id="username" 
                                    name="username" 
                                    class="form-input"
                                    placeholder="ranger.jean"
                                    required
                                    minlength="3"
                                    maxlength="50"
                                    value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                                >
                            </div>
                            <span class="form-help">Unique username for login</span>
                            <span class="form-error" id="usernameError"></span>
                        </div>

                        <div class="form-group">
                            <label for="role" class="form-label required">Role</label>
                            <select id="role" name="role" class="form-select" required>
                                <option value="">Select Role</option>
                                <option value="ranger" <?php echo (isset($_POST['role']) && $_POST['role'] === 'ranger') ? 'selected' : ''; ?>>Wildlife Ranger</option>
                                <option value="admin" <?php echo (isset($_POST['role']) && $_POST['role'] === 'admin') ? 'selected' : ''; ?>>Administrator</option>
                            </select>
                            <span class="form-error" id="roleError"></span>
                        </div>
                    </div>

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
                                value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                            >
                        </div>
                        <span class="form-error" id="emailError"></span>
                    </div>

                    <div class="form-group">
                        <label for="full_name" class="form-label required">Full Name</label>
                            <input 
                                type="text" 
                                id="full_name" 
                                name="full_name" 
                                class="form-input"
                                placeholder="Jean Paul Ndayisaba"
                                required
                                value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>"
                            >
                        <span class="form-error" id="fullNameError"></span>
                    </div>

                    <div class="form-group">
                        <label for="park_location" class="form-label required">Assigned Park</label>
                        <select id="park_location" name="park_location" class="form-select" required>
                            <option value="">Select Park</option>
                            <option value="Volcanoes National Park" <?php echo (isset($_POST['park_location']) && $_POST['park_location'] === 'Volcanoes National Park') ? 'selected' : ''; ?>>Volcanoes National Park</option>
                            <option value="Akagera National Park" <?php echo (isset($_POST['park_location']) && $_POST['park_location'] === 'Akagera National Park') ? 'selected' : ''; ?>>Akagera National Park</option>
                            <option value="Nyungwe National Park" <?php echo (isset($_POST['park_location']) && $_POST['park_location'] === 'Nyungwe National Park') ? 'selected' : ''; ?>>Nyungwe National Park</option>
                            <option value="Gishwati-Mukura National Park" <?php echo (isset($_POST['park_location']) && $_POST['park_location'] === 'Gishwati-Mukura National Park') ? 'selected' : ''; ?>>Gishwati-Mukura National Park</option>
                            <option value="Headquarters" <?php echo (isset($_POST['park_location']) && $_POST['park_location'] === 'Headquarters') ? 'selected' : ''; ?>>Headquarters</option>
                        </select>
                        <span class="form-error" id="parkLocationError"></span>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="password" class="form-label required">Password</label>
                            <div class="input-with-icon">
                                <i data-feather="lock"></i>
                                <input 
                                    type="password" 
                                    id="password" 
                                    name="password" 
                                    class="form-input"
                                    placeholder="Enter password"
                                    required
                                    minlength="6"
                                >
                                <button type="button" class="password-toggle" data-target="password">
                                    <i data-feather="eye"></i>
                                </button>
                            </div>
                            <span class="form-help">Minimum 6 characters</span>
                            <span class="form-error" id="passwordError"></span>
                        </div>

                        <div class="form-group">
                            <label for="confirm_password" class="form-label required">Confirm Password</label>
                            <div class="input-with-icon">
                                <i data-feather="lock"></i>
                                <input 
                                    type="password" 
                                    id="confirm_password" 
                                    name="confirm_password" 
                                    class="form-input"
                                    placeholder="Confirm password"
                                    required
                                    minlength="6"
                                >
                                <button type="button" class="password-toggle" data-target="confirm_password">
                                    <i data-feather="eye"></i>
                                </button>
                            </div>
                            <span class="form-error" id="confirmPasswordError"></span>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="checkbox-group">
                            <input type="checkbox" id="terms" name="terms" required>
                            <label for="terms" class="checkbox-label">
                                I agree to the <a href="#" class="link">Terms of Service</a> and <a href="#" class="link">Privacy Policy</a>
                            </label>
                        </div>
                        <span class="form-error" id="termsError"></span>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block btn-large" id="registerBtn">
                        <i data-feather="user-plus" class="btn-icon"></i>
                        Create Account
                    </button>

                    <div class="auth-divider">
                        <span>or</span>
                    </div>

                    <div class="auth-footer">
                        <p>Already have an account? <a href="login" class="link">Sign in here</a></p>
                        <div class="security-notice">
                            <i data-feather="shield"></i>
                            <span>Secure registration. All data is protected.</span>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            feather.replace();
            
            // Password toggle functionality
            const passwordToggles = document.querySelectorAll('.password-toggle');
            passwordToggles.forEach(toggle => {
                toggle.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const targetInput = document.getElementById(targetId);
                    const type = targetInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    targetInput.setAttribute('type', type);
                    
                    const icon = this.querySelector('i');
                    icon.setAttribute('data-feather', type === 'password' ? 'eye' : 'eye-off');
                    feather.replace();
                });
            });

            // Real-time password validation
            const passwordInput = document.getElementById('password');
            const confirmPasswordInput = document.getElementById('confirm_password');
            
            function validatePassword() {
                const password = passwordInput.value;
                const confirmPassword = confirmPasswordInput.value;
                const passwordError = document.getElementById('passwordError');
                const confirmPasswordError = document.getElementById('confirmPasswordError');
                
                // Clear previous errors
                passwordError.textContent = '';
                confirmPasswordError.textContent = '';
                
                // Validate password length
                if (password.length > 0 && password.length < 6) {
                    passwordError.textContent = 'Password must be at least 6 characters';
                    return false;
                }
                
                // Validate password match
                if (confirmPassword.length > 0 && password !== confirmPassword) {
                    confirmPasswordError.textContent = 'Passwords do not match';
                    return false;
                }
                
                return true;
            }
            
            passwordInput.addEventListener('input', validatePassword);
            confirmPasswordInput.addEventListener('input', validatePassword);

            // Form validation
            const form = document.getElementById('registerForm');
            form.addEventListener('submit', function(e) {
                let isValid = true;
                
                // Clear previous errors
                const errorElements = document.querySelectorAll('.form-error');
                errorElements.forEach(el => el.textContent = '');
                
                // Validate required fields
                const requiredFields = form.querySelectorAll('[required]');
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        const errorElement = document.getElementById(field.id + 'Error');
                        if (errorElement) {
                            errorElement.textContent = 'This field is required';
                        }
                        isValid = false;
                    }
                });
                
                // Validate password match
                if (passwordInput.value !== confirmPasswordInput.value) {
                    document.getElementById('confirmPasswordError').textContent = 'Passwords do not match';
                    isValid = false;
                }
                
                // Validate password length
                if (passwordInput.value.length < 6) {
                    document.getElementById('passwordError').textContent = 'Password must be at least 6 characters';
                    isValid = false;
                }
                
                // Validate terms acceptance
                const termsCheckbox = document.getElementById('terms');
                if (!termsCheckbox.checked) {
                    document.getElementById('termsError').textContent = 'You must accept the terms and conditions';
                    isValid = false;
                }
                
                if (!isValid) {
                    e.preventDefault();
                    // Scroll to first error
                    const firstError = form.querySelector('.form-error:not(:empty)');
                    if (firstError) {
                        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
            });

            // Dynamic park location based on role
            const roleSelect = document.getElementById('role');
            const parkSelect = document.getElementById('park_location');
            
            roleSelect.addEventListener('change', function() {
                if (this.value === 'admin') {
                    // For admins, show Headquarters option and select it by default
                    parkSelect.innerHTML = `
                        <option value="">Select Park</option>
                        <option value="Headquarters" selected>Headquarters</option>
                        <option value="Volcanoes National Park">Volcanoes National Park</option>
                        <option value="Akagera National Park">Akagera National Park</option>
                        <option value="Nyungwe National Park">Nyungwe National Park</option>
                        <option value="Gishwati-Mukura National Park">Gishwati-Mukura National Park</option>
                    `;
                } else {
                    // For rangers, show all parks except Headquarters
                    parkSelect.innerHTML = `
                        <option value="">Select Park</option>
                        <option value="Volcanoes National Park">Volcanoes National Park</option>
                        <option value="Akagera National Park">Akagera National Park</option>
                        <option value="Nyungwe National Park">Nyungwe National Park</option>
                        <option value="Gishwati-Mukura National Park">Gishwati-Mukura National Park</option>
                    `;
                }
            });
        });
    </script>
</body>
</html>