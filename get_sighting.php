<?php
require_once 'includes/auth_check.php';
requireAuth();

header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Sighting ID required']);
    exit;
}

require_once 'config/database.php';
$database = new Database();
$db = $database->getConnection();

$query = "SELECT s.*, u.full_name as observer_name 
          FROM sightings s 
          LEFT JOIN users u ON s.user_id = u.id 
          WHERE s.id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $_GET['id']);
$stmt->execute();

if ($stmt->rowCount() == 1) {
    $sighting = $stmt->fetch(PDO::FETCH_ASSOC);
    echo json_encode(['success' => true, 'sighting' => $sighting]);
} else {
    echo json_encode(['success' => false, 'message' => 'Sighting not found']);
}
?>