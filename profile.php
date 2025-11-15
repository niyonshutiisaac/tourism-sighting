<?php
require_once 'includes/auth_check.php';
requireAuth();

require_once 'config/database.php';
$database = new Database();
$db = $database->getConnection();

// Get user data
$user_query = "SELECT * FROM users WHERE id = :user_id";
$user_stmt = $db->prepare($user_query);
$user_stmt->bindParam(':user_id', $_SESSION['user_id']);
$user_stmt->execute();
$user = $user_stmt->fetch(PDO::FETCH_ASSOC);

// Get user statistics
$stats_query = "SELECT 
    COUNT(*) as total_sightings,
    COUNT(CASE WHEN status = 'verified' THEN 1 END) as verified_sightings
    FROM sightings 
    WHERE user_id = :user_id";
$stats_stmt = $db->prepare($stats_query);
$stats_stmt->bindParam(':user_id', $_SESSION['user_id']);
$stats_stmt->execute();
$user_stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $park_location = $_POST['park_location'];

    $update_query = "UPDATE users SET full_name = :full_name, email = :email, phone = :phone, park_location = :park_location WHERE id = :user_id";
    $update_stmt = $db->prepare($update_query);
    $update_stmt->bindParam(':full_name', $full_name);
    $update_stmt->bindParam(':email', $email);
    $update_stmt->bindParam(':phone', $phone);
    $update_stmt->bindParam(':park_location', $park_location);
    $update_stmt->bindParam(':user_id', $_SESSION['user_id']);

    if ($update_stmt->execute()) {
        $_SESSION['user_name'] = $full_name;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_park'] = $park_location;
        $success = "Profile updated successfully!";
    } else {
        $error = "Failed to update profile. Please try again.";
    }
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (password_verify($current_password, $user['password_hash'])) {
        if ($new_password === $confirm_password) {
            if (strlen($new_password) >= 6) {
                $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
                $password_query = "UPDATE users SET password_hash = :password_hash WHERE id = :user_id";
                $password_stmt = $db->prepare($password_query);
                $password_stmt->bindParam(':password_hash', $new_hash);
                $password_stmt->bindParam(':user_id', $_SESSION['user_id']);
                
                if ($password_stmt->execute()) {
                    $success = "Password changed successfully!";
                } else {
                    $error = "Failed to change password. Please try again.";
                }
            } else {
                $error = "New password must be at least 6 characters long.";
            }
        } else {
            $error = "New passwords do not match.";
        }
    } else {
        $error = "Current password is incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Ranger profile management for Kigali Wildlife">
    <title>My Profile - Kigali Wildlife</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
</head>

<body>
    <?php include 'components/navbar.php'; ?>

    <div class="dashboard-layout">
        <?php include 'components/sidebar.php'; ?>
        
        <main class="dashboard-main">
            <!-- Profile Header -->
            <div class="dashboard-header">
                <div class="header-content">
                    <h1>My Profile</h1>
                    <p>Manage your account settings and preferences</p>
                </div>
                <div class="header-actions">
                    <button class="btn btn-secondary" onclick="window.history.back()">
                        <i data-feather="arrow-left"></i>
                        Back
                    </button>
                </div>
            </div>

            <!-- Alert Messages -->
            <?php if (isset($success)): ?>
            <div class="alert alert-success show">
                <strong>Success!</strong> <?php echo htmlspecialchars($success); ?>
            </div>
            <?php endif; ?>
            <?php if (isset($error)): ?>
            <div class="alert alert-error show">
                <strong>Error!</strong> <?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>

            <div class="profile-layout">
                <!-- Sidebar Navigation -->
                <div class="profile-sidebar">
                    <div class="profile-card">
                        <div class="profile-avatar">
                            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=120&h=120&fit=crop&crop=face" alt="Ranger Profile">
                            <button class="avatar-edit" onclick="notificationManager.showInfo('Avatar editor coming soon')">
                                <i data-feather="camera"></i>
                            </button>
                        </div>
                        <div class="profile-info">
                            <h3 id="profileName"><?php echo htmlspecialchars($user['full_name']); ?></h3>
                            <p class="profile-role"><?php echo ucfirst($user['role']); ?> Ranger</p>
                            <p class="profile-location"><?php echo htmlspecialchars($user['park_location']); ?></p>
                        </div>
                        <div class="profile-stats">
                            <div class="stat">
                                <strong id="sightingsCount"><?php echo $user_stats['total_sightings']; ?></strong>
                                <span>Sightings</span>
                            </div>
                            <div class="stat">
                                <strong id="verifiedCount"><?php echo $user_stats['verified_sightings']; ?></strong>
                                <span>Verified</span>
                            </div>
                        </div>
                    </div>

                    <nav class="profile-nav">
                        <a href="#personal" class="nav-item active" data-tab="personal">
                            <i data-feather="user"></i>
                            Personal Info
                        </a>
                        <a href="#security" class="nav-item" data-tab="security">
                            <i data-feather="lock"></i>
                            Security
                        </a>
                        <a href="#preferences" class="nav-item" data-tab="preferences">
                            <i data-feather="settings"></i>
                            Preferences
                        </a>
                    </nav>
                </div>

                <!-- Main Content -->
                <div class="profile-content">
                    <!-- Personal Information Tab -->
                    <div class="profile-tab active" id="personal-tab">
                        <div class="tab-header">
                            <h2>Personal Information</h2>
                            <p>Update your personal details and contact information</p>
                        </div>

                        <form method="POST" class="profile-form" id="personalForm">
                            <input type="hidden" name="update_profile" value="1">
                            <div class="form-section">
                                <h3>Basic Information</h3>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="full_name" class="form-label required">Full Name</label>
                                        <input type="text" id="full_name" name="full_name" class="form-input" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="username" class="form-label">Username</label>
                                        <input type="text" id="username" name="username" class="form-input" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                                        <span class="form-help">Username cannot be changed</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="email" class="form-label required">Email Address</label>
                                    <input type="email" id="email" name="email" class="form-input" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" id="phone" name="phone" class="form-input" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="form-section">
                                <h3>Professional Details</h3>
                                <div class="form-group">
                                    <label for="ranger_id" class="form-label">Ranger ID</label>
                                    <input type="text" id="ranger_id" class="form-input" value="RNG-<?php echo str_pad($user['id'], 3, '0', STR_PAD_LEFT); ?>" disabled>
                                    <span class="form-help">Your unique ranger identification number</span>
                                </div>

                                <div class="form-group">
                                    <label for="park_location" class="form-label required">Assigned Park</label>
                                    <select id="park_location" name="park_location" class="form-select" required>
                                        <option value="Volcanoes National Park" <?php echo $user['park_location'] === 'Volcanoes National Park' ? 'selected' : ''; ?>>Volcanoes National Park</option>
                                        <option value="Akagera National Park" <?php echo $user['park_location'] === 'Akagera National Park' ? 'selected' : ''; ?>>Akagera National Park</option>
                                        <option value="Nyungwe National Park" <?php echo $user['park_location'] === 'Nyungwe National Park' ? 'selected' : ''; ?>>Nyungwe National Park</option>
                                        <option value="Gishwati-Mukura National Park" <?php echo $user['park_location'] === 'Gishwati-Mukura National Park' ? 'selected' : ''; ?>>Gishwati-Mukura National Park</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="role" class="form-label">Role</label>
                                    <input type="text" id="role" class="form-input" value="<?php echo ucfirst($user['role']); ?> Ranger" disabled>
                                </div>

                                <div class="form-group">
                                    <label for="join_date" class="form-label">Join Date</label>
                                    <input type="text" id="join_date" class="form-input" value="<?php echo date('F j, Y', strtotime($user['created_at'])); ?>" disabled>
                                </div>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </div>
                        </form>
                    </div>

                    <!-- Security Tab -->
                    <div class="profile-tab" id="security-tab">
                        <div class="tab-header">
                            <h2>Security Settings</h2>
                            <p>Manage your password and account security</p>
                        </div>

                        <form method="POST" class="profile-form" id="securityForm">
                            <input type="hidden" name="change_password" value="1">
                            <div class="form-section">
                                <h3>Change Password</h3>
                                <div class="form-group">
                                    <label for="current_password" class="form-label required">Current Password</label>
                                    <input type="password" id="current_password" name="current_password" class="form-input" required>
                                </div>

                                <div class="form-group">
                                    <label for="new_password" class="form-label required">New Password</label>
                                    <input type="password" id="new_password" name="new_password" class="form-input" required minlength="6">
                                    <span class="form-help">Minimum 6 characters</span>
                                </div>

                                <div class="form-group">
                                    <label for="confirm_password" class="form-label required">Confirm New Password</label>
                                    <input type="password" id="confirm_password" name="confirm_password" class="form-input" required>
                                </div>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">Change Password</button>
                            </div>
                        </form>

                        <div class="security-settings" style="margin-top: 2rem;">
                            <div class="security-card danger">
                                <div class="security-info">
                                    <h4>Delete Account</h4>
                                    <p>Permanently delete your account and all data</p>
                                </div>
                                <button class="btn btn-danger" onclick="openDeleteAccount()">
                                    Delete Account
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Preferences Tab -->
                    <div class="profile-tab" id="preferences-tab">
                        <div class="tab-header">
                            <h2>Preferences</h2>
                            <p>Customize your dashboard experience</p>
                        </div>

                        <form class="preferences-form" id="preferencesForm">
                            <div class="form-section">
                                <h3>Display Preferences</h3>
                                <div class="form-group">
                                    <label for="language" class="form-label">Language</label>
                                    <select id="language" name="language" class="form-select">
                                        <option value="en" selected>English</option>
                                        <option value="rw">Kinyarwanda</option>
                                        <option value="fr">French</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="timezone" class="form-label">Timezone</label>
                                    <select id="timezone" name="timezone" class="form-select">
                                        <option value="Africa/Kigali" selected>Central Africa Time (CAT)</option>
                                        <option value="UTC">UTC</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="date_format" class="form-label">Date Format</label>
                                    <select id="date_format" name="date_format" class="form-select">
                                        <option value="MM/DD/YYYY">MM/DD/YYYY</option>
                                        <option value="DD/MM/YYYY" selected>DD/MM/YYYY</option>
                                        <option value="YYYY-MM-DD">YYYY-MM-DD</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-section">
                                <h3>Dashboard Preferences</h3>
                                <div class="checkbox-group">
                                    <input type="checkbox" id="compact_view" name="compact_view" checked>
                                    <label for="compact_view" class="checkbox-label">
                                        Use compact view in tables
                                    </label>
                                </div>

                                <div class="checkbox-group">
                                    <input type="checkbox" id="auto_refresh" name="auto_refresh">
                                    <label for="auto_refresh" class="checkbox-label">
                                        Auto-refresh dashboard data
                                    </label>
                                </div>

                                <div class="checkbox-group">
                                    <input type="checkbox" id="show_charts" name="show_charts" checked>
                                    <label for="show_charts" class="checkbox-label">
                                        Show charts and graphs
                                    </label>
                                </div>
                            </div>

                            <div class="form-actions">
                                <button type="button" class="btn btn-secondary" onclick="resetPreferences()">Reset to Defaults</button>
                                <button type="submit" class="btn btn-primary">Save Preferences</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <?php include 'components/footer.php'; ?>
    <?php include 'components/toast.php'; ?>
    <?php include 'components/modal.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            feather.replace();
            initializeProfilePage();
        });

        function initializeProfilePage() {
            // Tab navigation
            const navItems = document.querySelectorAll('.profile-nav .nav-item');
            navItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Update active nav item
                    navItems.forEach(nav => nav.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Show corresponding tab
                    const tabName = this.getAttribute('data-tab');
                    const tabs = document.querySelectorAll('.profile-tab');
                    tabs.forEach(tab => tab.classList.remove('active'));
                    document.getElementById(`${tabName}-tab`).classList.add('active');
                });
            });

            // Preferences form submission
            const preferencesForm = document.getElementById('preferencesForm');
            if (preferencesForm) {
                preferencesForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    notificationManager.showSuccess('Preferences saved successfully');
                });
            }
        }

        function resetPreferences() {
            document.getElementById('preferencesForm').reset();
            notificationManager.showInfo('Preferences reset to defaults');
        }

        function openDeleteAccount() {
            if (confirm('Are you sure you want to delete your account? This action cannot be undone and all your data will be permanently lost.')) {
                notificationManager.showWarning('Account deletion requested. Please contact administrator.');
            }
        }
    </script>
</body>
</html>