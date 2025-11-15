<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: /dashboard");
    exit();
}

require_once 'config/database.php';
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    
    $database = new Database();
    $db = $database->getConnection();

    // Check if email exists
    $query = "SELECT id, email, full_name FROM users WHERE email = :email";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->rowCount() == 1) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // In a real application, you would:
        // 1. Generate a reset token
        // 2. Store it in the database with expiration
        // 3. Send an email with reset link
        
        // For demo purposes, we'll just show success message
        $success = "Password reset instructions have been sent to your email address.";
        
        // Log this activity (in real app)
        error_log("Password reset requested for: " . $email);
        
    } else {
        $error = "If an account with that email exists, reset instructions have been sent.";
        // Don't reveal whether email exists or not for security
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Password recovery for Kigali Wildlife system">
  
    <title>Reset Password - Kigali Wildlife</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
</head>

<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card compact">
            <div class="auth-form">
                <div class="form-header">
                    <a href="login" class="back-link">
                        <i data-feather="arrow-left"></i>
                        Back to Login
                    </a>
                    <h2>Reset Your Password</h2>
                    <p>Enter your email address and we'll send you instructions to reset your password.</p>
                </div>

                <!-- Alert Messages -->
                <?php if ($success): ?>
                <div class="alert alert-success show">
                    <strong>Success!</strong> <?php echo htmlspecialchars($success); ?>
                </div>
                <?php endif; ?>
                <?php if ($error): ?>
                <div class="alert alert-error show">
                    <strong>Error!</strong> <?php echo htmlspecialchars($error); ?>
                </div>
                <?php endif; ?>

                <form method="POST" id="forgotPasswordForm" novalidate>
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

                    <button type="submit" class="btn btn-primary btn-block btn-large" id="resetBtn">
                        <i data-feather="send" class="btn-icon"></i>
                        Send Reset Instructions
                    </button>
                </form>

                <div class="auth-help">
                    <h4>Need help?</h4>
                    <p>Contact the system administrator at <strong>support@kigalwildlife.gov.rw</strong> or call <strong>+250 788 123 456</strong></p>
                </div>

                <div class="auth-footer">
                    <div class="security-notice">
                        <i data-feather="shield"></i>
                        <span>For security reasons, reset links expire after 1 hour.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            feather.replace();
        });
    </script>
</body>
</html>