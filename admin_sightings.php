<?php
require_once 'includes/auth_check.php';
requireAuth();

// Only allow admin access
if (!hasRole('admin')) {
    header("Location: /dashboard.php?error=Access denied");
    exit();
}

require_once 'config/database.php';
$database = new Database();
$db = $database->getConnection();

// Handle filters
$location_filter = $_GET['location'] ?? '';
$status_filter = $_GET['status'] ?? '';
$species_filter = $_GET['species'] ?? '';
$ranger_filter = $_GET['ranger'] ?? '';
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';

// Build query with filters
$query = "SELECT s.*, u.full_name as ranger_name, u.username as ranger_username 
          FROM sightings s 
          LEFT JOIN users u ON s.user_id = u.id 
          WHERE 1=1";

$params = [];

if (!empty($location_filter)) {
    $query .= " AND s.location = :location";
    $params[':location'] = $location_filter;
}

if (!empty($status_filter)) {
    $query .= " AND s.status = :status";
    $params[':status'] = $status_filter;
}

if (!empty($species_filter)) {
    $query .= " AND s.species LIKE :species";
    $params[':species'] = "%$species_filter%";
}

if (!empty($ranger_filter)) {
    $query .= " AND u.username = :ranger";
    $params[':ranger'] = $ranger_filter;
}

if (!empty($date_from)) {
    $query .= " AND DATE(s.created_at) >= :date_from";
    $params[':date_from'] = $date_from;
}

if (!empty($date_to)) {
    $query .= " AND DATE(s.created_at) <= :date_to";
    $params[':date_to'] = $date_to;
}

$query .= " ORDER BY s.created_at DESC";

$stmt = $db->prepare($query);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->execute();
$sightings = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get unique values for filters
$locations_stmt = $db->query("SELECT DISTINCT location FROM sightings ORDER BY location");
$locations = $locations_stmt->fetchAll(PDO::FETCH_COLUMN);

$species_stmt = $db->query("SELECT DISTINCT species FROM sightings ORDER BY species");
$species_list = $species_stmt->fetchAll(PDO::FETCH_COLUMN);

$rangers_stmt = $db->query("SELECT DISTINCT u.username, u.full_name FROM sightings s JOIN users u ON s.user_id = u.id ORDER BY u.full_name");
$rangers = $rangers_stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $sighting_id = $_POST['sighting_id'];
    $new_status = $_POST['status'];
    $admin_notes = $_POST['admin_notes'] ?? '';

    $update_query = "UPDATE sightings SET status = :status, admin_notes = :admin_notes, updated_at = NOW() WHERE id = :id";
    $update_stmt = $db->prepare($update_query);
    $update_stmt->bindParam(':status', $new_status);
    $update_stmt->bindParam(':admin_notes', $admin_notes);
    $update_stmt->bindParam(':id', $sighting_id);

    if ($update_stmt->execute()) {
        header("Location: /admin_sightings.php?success=Status updated successfully");
        exit();
    } else {
        $error = "Failed to update status";
    }
}

// Handle export
if (isset($_GET['export'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="sightings_export_' . date('Y-m-d') . '.csv"');
    
    $output = fopen('php://output', 'w');
    
    // Add CSV headers
    fputcsv($output, ['ID', 'Species', 'Location', 'Ranger', 'Status', 'Date', 'Observer Name', 'Observer Email', 'Details']);
    
    // Add data
    foreach ($sightings as $sighting) {
        fputcsv($output, [
            $sighting['id'],
            $sighting['species'],
            $sighting['location'],
            $sighting['ranger_name'],
            $sighting['status'],
            $sighting['created_at'],
            $sighting['observer_name'],
            $sighting['observer_email'],
            substr($sighting['animal_details'], 0, 100) . '...'
        ]);
    }
    
    fclose($output);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Sightings - Kigali Wildlife</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
</head>

<body>
    <?php include 'components/navbar.php'; ?>

    <div class="dashboard-layout">
        <?php include 'components/sidebar.php'; ?>
        
        <main class="dashboard-main">
            <!-- Page Header -->
            <div class="dashboard-header">
                <div class="header-content">
                    <h1>Manage Wildlife Sightings</h1>
                    <p>Review and manage all wildlife reports submitted by rangers</p>
                </div>
                <div class="header-actions">
                    <button class="btn btn-secondary" onclick="exportSightings()">
                        <i data-feather="download"></i>
                        Export CSV
                    </button>
                    <a href="dashboard.php" class="btn btn-outline">
                        <i data-feather="arrow-left"></i>
                        Back to Dashboard
                    </a>
                </div>
            </div>

            <!-- Alert Messages -->
            <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success show">
                <strong>Success!</strong> <?php echo htmlspecialchars($_GET['success']); ?>
            </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
            <div class="alert alert-error show">
                <strong>Error!</strong> <?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>

            <!-- Filters Section -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3>Filter Sightings</h3>
                    <button class="btn btn-link" id="toggleFilters">
                        <i data-feather="filter"></i>
                        Toggle Filters
                    </button>
                </div>
                
                <div class="filter-controls active" id="filterControls">
                    <form method="GET" class="filter-form">
                        <div class="filter-grid">
                            <div class="filter-group">
                                <label for="location">Park Location</label>
                                <select id="location" name="location">
                                    <option value="">All Locations</option>
                                    <?php foreach ($locations as $location): ?>
                                        <option value="<?php echo htmlspecialchars($location); ?>" <?php echo $location_filter === $location ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($location); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="filter-group">
                                <label for="status">Status</label>
                                <select id="status" name="status">
                                    <option value="">All Status</option>
                                    <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="verified" <?php echo $status_filter === 'verified' ? 'selected' : ''; ?>>Verified</option>
                                    <option value="rejected" <?php echo $status_filter === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                </select>
                            </div>

                            <div class="filter-group">
                                <label for="species">Species</label>
                                <select id="species" name="species">
                                    <option value="">All Species</option>
                                    <?php foreach ($species_list as $species): ?>
                                        <option value="<?php echo htmlspecialchars($species); ?>" <?php echo $species_filter === $species ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($species); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="filter-group">
                                <label for="ranger">Ranger</label>
                                <select id="ranger" name="ranger">
                                    <option value="">All Rangers</option>
                                    <?php foreach ($rangers as $ranger): ?>
                                        <option value="<?php echo htmlspecialchars($ranger['username']); ?>" <?php echo $ranger_filter === $ranger['username'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($ranger['full_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="filter-group">
                                <label for="date_from">Date From</label>
                                <input type="date" id="date_from" name="date_from" value="<?php echo htmlspecialchars($date_from); ?>">
                            </div>

                            <div class="filter-group">
                                <label for="date_to">Date To</label>
                                <input type="date" id="date_to" name="date_to" value="<?php echo htmlspecialchars($date_to); ?>">
                            </div>
                        </div>

                        <div class="filter-actions">
                            <button type="submit" class="btn btn-primary">
                                <i data-feather="search"></i>
                                Apply Filters
                            </button>
                            <a href="admin_sightings.php" class="btn btn-secondary">
                                <i data-feather="refresh-cw"></i>
                                Clear Filters
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Statistics Summary -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-feather="eye"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo count($sightings); ?></h3>
                        <p>Total Sightings</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-feather="clock"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo count(array_filter($sightings, function($s) { return $s['status'] === 'pending'; })); ?></h3>
                        <p>Pending Review</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-feather="check-circle"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo count(array_filter($sightings, function($s) { return $s['status'] === 'verified'; })); ?></h3>
                        <p>Verified</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-feather="users"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo count(array_unique(array_column($sightings, 'ranger_name'))); ?></h3>
                        <p>Active Rangers</p>
                    </div>
                </div>
            </div>

            <!-- Sightings Table -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3>All Wildlife Sightings</h3>
                    <div class="table-info">
                        Showing <?php echo count($sightings); ?> records
                    </div>
                </div>

                <div class="table-container">
                    <table class="table" id="sightingsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Species</th>
                                <th>Location</th>
                                <th>Ranger</th>
                                <th>Status</th>
                                <th>Date & Time</th>
                                <th>Observer</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($sightings)): ?>
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <div class="empty-state">
                                            <i data-feather="inbox"></i>
                                            <h4>No sightings found</h4>
                                            <p>No wildlife sightings match your current filters.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($sightings as $sighting): ?>
                                <tr>
                                    <td><?php echo $sighting['id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($sighting['species']); ?></strong>
                                        <br>
                                        <small class="text-muted"><?php echo htmlspecialchars(substr($sighting['animal_details'], 0, 80)); ?>...</small>
                                    </td>
                                    <td>
                                        <span class="badge badge-info"><?php echo htmlspecialchars($sighting['location']); ?></span>
                                    </td>
                                    <td>
                                        <div class="user-info">
                                            <strong><?php echo htmlspecialchars($sighting['ranger_name']); ?></strong>
                                            <br>
                                            <small>@<?php echo htmlspecialchars($sighting['ranger_username']); ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?php echo $sighting['status'] === 'verified' ? 'success' : ($sighting['status'] === 'pending' ? 'warning' : 'error'); ?>">
                                            <?php echo ucfirst($sighting['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php echo date('M j, Y', strtotime($sighting['created_at'])); ?>
                                        <br>
                                        <small><?php echo date('g:i A', strtotime($sighting['created_at'])); ?></small>
                                    </td>
                                    <td>
                                        <?php if ($sighting['observer_name']): ?>
                                            <?php echo htmlspecialchars($sighting['observer_name']); ?>
                                            <?php if ($sighting['observer_email']): ?>
                                                <br>
                                                <small><?php echo htmlspecialchars($sighting['observer_email']); ?></small>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted">Anonymous</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn-action view-btn" onclick="viewSighting(<?php echo $sighting['id']; ?>)">
                                                <i data-feather="eye"></i>
                                            </button>
                                            <button class="btn-action edit-btn" onclick="editStatus(<?php echo $sighting['id']; ?>, '<?php echo $sighting['status']; ?>')">
                                                <i data-feather="edit"></i>
                                            </button>
                                            <button class="btn-action delete-btn" onclick="deleteSighting(<?php echo $sighting['id']; ?>)">
                                                <i data-feather="trash-2"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <?php include 'components/footer.php'; ?>
    <?php include 'components/modal.php'; ?>
    <?php include 'components/toast.php'; ?>

    <!-- Status Update Modal -->
    <div id="statusModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Update Sighting Status</h3>
                <button class="modal-close" onclick="closeModal('statusModal')">
                    <i data-feather="x"></i>
                </button>
            </div>
            <form method="POST" id="statusForm">
                <input type="hidden" name="update_status" value="1">
                <input type="hidden" name="sighting_id" id="sighting_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="status" class="form-label required">Status</label>
                        <select id="status" name="status" class="form-select" required>
                            <option value="pending">Pending</option>
                            <option value="verified">Verified</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="admin_notes" class="form-label">Admin Notes</label>
                        <textarea id="admin_notes" name="admin_notes" class="form-textarea" placeholder="Add any notes or comments..." rows="3"></textarea>
                        <span class="form-help">Optional notes for the ranger</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('statusModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            feather.replace();
            
            // Toggle filters
            const toggleFilters = document.getElementById('toggleFilters');
            const filterControls = document.getElementById('filterControls');
            
            if (toggleFilters && filterControls) {
                toggleFilters.addEventListener('click', () => {
                    filterControls.classList.toggle('active');
                });
            }
        });

        function viewSighting(sightingId) {
            window.location.href = 'sighting_details.php?id=' + sightingId;
        }

        function editStatus(sightingId, currentStatus) {
            document.getElementById('sighting_id').value = sightingId;
            document.getElementById('status').value = currentStatus;
            document.getElementById('admin_notes').value = '';
            openModal('statusModal');
        }

        function deleteSighting(sightingId) {
            if (confirm('Are you sure you want to delete this sighting? This action cannot be undone.')) {
                window.location.href = 'delete_sighting.php?id=' + sightingId + '&admin=1';
            }
        }

        function exportSightings() {
            // Get current filter parameters
            const params = new URLSearchParams(window.location.search);
            params.set('export', '1');
            window.location.href = 'admin_sightings.php?' + params.toString();
        }

        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modals = document.getElementsByClassName('modal');
            for (let modal of modals) {
                if (event.target === modal) {
                    modal.style.display = 'none';
                    document.body.style.overflow = 'auto';
                }
            }
        }
    </script>

    <style>
        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: var(--spacing-lg);
            margin-bottom: var(--spacing-lg);
        }

        .filter-actions {
            display: flex;
            gap: var(--spacing-md);
            justify-content: flex-end;
        }

        .action-buttons {
            display: flex;
            gap: var(--spacing-sm);
        }

        .btn-action {
            padding: 6px;
            border: none;
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: all var(--transition-fast);
        }

        .btn-action.view-btn {
            background: rgba(59, 130, 246, 0.1);
            color: #3B82F6;
        }

        .btn-action.edit-btn {
            background: rgba(245, 158, 11, 0.1);
            color: #F59E0B;
        }

        .btn-action.delete-btn {
            background: rgba(239, 68, 68, 0.1);
            color: #EF4444;
        }

        .btn-action:hover {
            transform: translateY(-1px);
        }

        .user-info strong {
            display: block;
            font-size: var(--font-size-sm);
        }

        .user-info small {
            color: var(--color-gray-500);
            font-size: var(--font-size-xs);
        }

        .text-center {
            text-align: center;
        }

        .text-muted {
            color: var(--color-gray-500);
        }

        .empty-state {
            padding: var(--spacing-xxl);
            text-align: center;
            color: var(--color-gray-500);
        }

        .empty-state i {
            width: 48px;
            height: 48px;
            margin-bottom: var(--spacing-md);
        }

        @media (max-width: 768px) {
            .filter-grid {
                grid-template-columns: 1fr;
            }
            
            .filter-actions {
                flex-direction: column;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</body>
</html>