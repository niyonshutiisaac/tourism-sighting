<?php
require_once 'includes/auth_check.php';
requireAuth();

if (!isset($_GET['id'])) {
    if (isset($_GET['admin'])) {
        header("Location: /admin_sightings.php?error=Invalid request");
    } else {
        header("Location: /dashboard.php?error=Invalid request");
    }
    exit();
}

if (!hasRole('admin')) {
    header("Location: /dashboard.php?error=Insufficient permissions");
    exit();
}

require_once 'config/database.php';
$database = new Database();
$db = $database->getConnection();

// Verify sighting exists and get images
$check_query = "SELECT images FROM sightings WHERE id = :id";
$check_stmt = $db->prepare($check_query);
$check_stmt->bindParam(':id', $_GET['id']);
$check_stmt->execute();

if ($check_stmt->rowCount() == 1) {
    $sighting = $check_stmt->fetch(PDO::FETCH_ASSOC);
    
    // Delete associated images
    if ($sighting['images']) {
        $images = json_decode($sighting['images'], true);
        foreach ($images as $image_path) {
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }
    }
    
    // Delete sighting
    $delete_query = "DELETE FROM sightings WHERE id = :id";
    $delete_stmt = $db->prepare($delete_query);
    $delete_stmt->bindParam(':id', $_GET['id']);
    
    if ($delete_stmt->execute()) {
        if (isset($_GET['admin'])) {
            header("Location: /admin_sightings.php?success=Sighting deleted successfully");
        } else {
            header("Location: /dashboard.php?success=Sighting deleted successfully");
        }
    } else {
        if (isset($_GET['admin'])) {
            header("Location: /admin_sightings.php?error=Failed to delete sighting");
        } else {
            header("Location: /dashboard.php?error=Failed to delete sighting");
        }
    }
} else {
    if (isset($_GET['admin'])) {
        header("Location: /admin_sightings.php?error=Sighting not found");
    } else {
        header("Location: /dashboard.php?error=Sighting not found");
    }
}
exit();
?>