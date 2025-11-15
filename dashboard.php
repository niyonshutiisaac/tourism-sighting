<?php
require_once 'includes/auth_check.php';
requireAuth();

require_once 'config/database.php';
$database = new Database();
$db = $database->getConnection();

// Get dashboard statistics
$stats_query = "SELECT 
    COUNT(*) as total_sightings,
    COUNT(CASE WHEN DATE(created_at) = CURDATE() THEN 1 END) as today_sightings,
    COUNT(DISTINCT location) as active_parks,
    COUNT(DISTINCT user_id) as active_rangers
    FROM sightings 
    WHERE status = 'verified'";
$stats_stmt = $db->prepare($stats_query);
$stats_stmt->execute();
$dashboard_stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);

// Get recent sightings for table
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$sightings_query = "SELECT s.*, u.full_name as observer_name 
                   FROM sightings s 
                   LEFT JOIN users u ON s.user_id = u.id 
                   ORDER BY s.created_at DESC 
                   LIMIT :limit OFFSET :offset";
$sightings_stmt = $db->prepare($sightings_query);
$sightings_stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$sightings_stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$sightings_stmt->execute();
$sightings = $sightings_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get total count for pagination
$count_stmt = $db->query("SELECT COUNT(*) FROM sightings");
$total_sightings = $count_stmt->fetchColumn();
$total_pages = ceil($total_sightings / $limit);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Kigali Wildlife</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
</head>

<body>
    <?php include 'components/navbar.php'; ?>
    
    <div class="dashboard-layout">
        <?php include 'components/sidebar.php'; ?>
        
        <main class="dashboard-main">
            <!-- Dashboard Header -->
            <div class="dashboard-header">
                <div class="header-content">
                    <h1>Wildlife Conservation Dashboard</h1>
                    <p>Monitor and manage wildlife observations across Rwanda's national parks</p>
                </div>
                <div class="header-actions">
                    <button class="btn btn-primary" id="quickReportBtn" onclick="window.location.href='logger.php'">
                        <i data-feather="plus"></i>
                        Quick Report
                    </button>
                    <div class="user-menu">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=40&h=40&fit=crop&crop=face" alt="User" class="user-avatar">
                        <span><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                        <i data-feather="chevron-down"></i>
                    </div>
                </div>
            </div>

            <!-- Alert Messages -->
            <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success show">
                <strong>Success!</strong> <?php echo htmlspecialchars($_GET['success']); ?>
            </div>
            <?php endif; ?>

            <!-- Statistics Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-feather="eye"></i>
                    </div>
                    <div class="stat-content">
                        <h3 id="totalSightings"><?php echo $dashboard_stats['total_sightings']; ?></h3>
                        <p>Total Sightings</p>
                        <span class="stat-trend positive">
                            <i data-feather="trending-up"></i>
                            12% increase
                        </span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-feather="calendar"></i>
                    </div>
                    <div class="stat-content">
                        <h3 id="todaySightings"><?php echo $dashboard_stats['today_sightings']; ?></h3>
                        <p>Today's Reports</p>
                        <span class="stat-trend positive">
                            <i data-feather="trending-up"></i>
                            <?php echo $dashboard_stats['today_sightings']; ?> new today
                        </span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-feather="map-pin"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $dashboard_stats['active_parks']; ?></h3>
                        <p>Active Parks</p>
                        <span class="stat-trend">
                            All operational
                        </span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-feather="users"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $dashboard_stats['active_rangers']; ?></h3>
                        <p>Active Rangers</p>
                        <span class="stat-trend positive">
                            <i data-feather="trending-up"></i>
                            8 online
                        </span>
                    </div>
                </div>
            </div>

            <!-- Recent Sightings Table -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3>Recent Wildlife Sightings</h3>
                    <div class="header-actions">
                        <div class="search-box">
                            <i data-feather="search"></i>
                            <input type="text" id="searchSightings" placeholder="Search sightings...">
                        </div>
                        <button class="btn btn-secondary" id="exportBtn">
                            <i data-feather="download"></i>
                            Export
                        </button>
                        <button class="btn btn-primary" id="filterBtn">
                            <i data-feather="filter"></i>
                            Filter
                        </button>
                    </div>
                </div>

                <div class="table-container">
                    <table class="table" id="sightingsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Species</th>
                                <th>Location</th>
                                <th>Observer</th>
                                <th>Date & Time</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="sightingsTableBody">
                            <?php foreach($sightings as $sighting): ?>
                            <tr>
                                <td><?php echo $sighting['id']; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($sighting['species']); ?></strong><br>
                                    <small><?php echo htmlspecialchars(substr($sighting['animal_details'], 0, 80)); ?>...</small>
                                </td>
                                <td><?php echo htmlspecialchars($sighting['location']); ?></td>
                                <td><?php echo htmlspecialchars($sighting['observer_name'] ?? 'Anonymous'); ?></td>
                                <td><?php echo date('M j, Y g:i A', strtotime($sighting['created_at'])); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $sighting['status'] === 'verified' ? 'success' : 'warning'; ?>">
                                        <?php echo ucfirst($sighting['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn-action view-btn" onclick="viewSighting(<?php echo $sighting['id']; ?>)">
                                        <i data-feather="eye"></i>
                                    </button>
                                    <?php if (hasRole('admin')): ?>
                                    <button class="btn-action delete-btn" onclick="deleteSighting(<?php echo $sighting['id']; ?>)">
                                        <i data-feather="trash-2"></i>
                                    </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="table-pagination">
                    <div class="pagination-info">
                        Showing <span id="showingStart"><?php echo $offset + 1; ?></span> to <span id="showingEnd"><?php echo min($offset + $limit, $total_sightings); ?></span> of <span id="totalRecords"><?php echo $total_sightings; ?></span> records
                    </div>
                    <div class="pagination-controls">
                        <button class="pagination-btn" id="prevPage" <?php echo $page <= 1 ? 'disabled' : ''; ?> onclick="window.location.href='?page=<?php echo $page - 1; ?>'">
                            <i data-feather="chevron-left"></i>
                        </button>
                        <span class="pagination-page">Page <span id="currentPage"><?php echo $page; ?></span></span>
                        <button class="pagination-btn" id="nextPage" <?php echo $page >= $total_pages ? 'disabled' : ''; ?> onclick="window.location.href='?page=<?php echo $page + 1; ?>'">
                            <i data-feather="chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <?php include 'components/footer.php'; ?>
    <?php include 'components/modal.php'; ?>
    <?php include 'components/toast.php'; ?>

    <script src="assets/js/script.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            feather.replace();
        });

        function viewSighting(id) {
            window.location.href = 'sighting_details.php?id=' + id;
        }

        function deleteSighting(id) {
            if (confirm('Are you sure you want to delete this sighting?')) {
                window.location.href = 'delete_sighting.php?id=' + id;
            }
        }
    </script>
</body>
</html>