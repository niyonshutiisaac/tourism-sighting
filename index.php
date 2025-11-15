<?php
require_once 'config/database.php';
$database = new Database();
$db = $database->getConnection();

// Get recent sightings for homepage
$query = "SELECT s.*, u.full_name as observer_name 
          FROM sightings s 
          LEFT JOIN users u ON s.user_id = u.id 
          WHERE s.status = 'verified' 
          ORDER BY s.created_at DESC 
          LIMIT 6";
$stmt = $db->prepare($query);
$stmt->execute();
$recent_sightings = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get statistics
$stats_query = "SELECT 
    COUNT(*) as total_sightings,
    COUNT(DISTINCT location) as active_parks,
    COUNT(DISTINCT species) as species_count
    FROM sightings 
    WHERE status = 'verified'";
$stats_stmt = $db->prepare($stats_query);
$stats_stmt->execute();
$stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Kigali Sights - Report wildlife sightings in Rwanda's national parks">
    <title>Kigali Wildlife Watcher - Protect Rwanda's Wildlife</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
</head>

<body>
    <?php include 'components/navbar.php'; ?>

    <main class="container">
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="hero-content">
                <h1 class="hero-title">Protect Rwanda's Wildlife Heritage</h1>
                <p class="hero-description">Join our community effort to monitor and conserve endangered species across Rwanda's national parks</p>
                <div class="hero-actions">
                    <a href="logger.php" class="btn btn-primary btn-large">
                        <i data-feather="plus-circle"></i>
                        Report Sighting
                    </a>
                    <a href="login" class="btn btn-secondary btn-large">
                        <i data-feather="lock"></i>
                        Ranger Portal
                    </a>
                </div>
            </div>
            <div class="hero-visual">
                <div class="floating-card">
                    <i data-feather="eye"></i>
                    <h4><?php echo $stats['total_sightings'] ?? 0; ?>+ Sightings</h4>
                    <p>Reported this month</p>
                </div>
                <div class="floating-card">
                    <i data-feather="shield"></i>
                    <h4><?php echo $stats['species_count'] ?? 0; ?> Species</h4>
                    <p>Being monitored</p>
                </div>
            </div>
        </section>

        <!-- Features Grid -->
        <section class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i data-feather="eye"></i>
                </div>
                <h3>Citizen Science</h3>
                <p>Your observations help researchers understand wildlife patterns and protect endangered species</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i data-feather="shield"></i>
                </div>
                <h3>Data Protection</h3>
                <p>All sightings are verified and used responsibly by conservation authorities</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i data-feather="map"></i>
                </div>
                <h3>Park Coverage</h3>
                <p>Comprehensive monitoring across Akagera, Volcanoes, Nyungwe and urban wildlife corridors</p>
            </div>
        </section>

        <!-- Recent Sightings -->
        <section class="recent-sightings">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Recent Wildlife Sightings</h2>
                    <a href="dashboard" class="btn btn-link">View All →</a>
                </div>
                <div class="sightings-grid" id="recentSightings">
                    <?php foreach($recent_sightings as $sighting): ?>
                    <div class="sighting-card">
                        <div class="sighting-header">
                            <h4><?php echo htmlspecialchars($sighting['species']); ?></h4>
                            <span class="badge badge-success">Verified</span>
                        </div>
                        <p class="sighting-location"><?php echo htmlspecialchars($sighting['location']); ?></p>
                        <p class="sighting-details"><?php echo htmlspecialchars(substr($sighting['animal_details'], 0, 100)); ?>...</p>
                        <div class="sighting-footer">
                            <span class="sighting-observer">By <?php echo htmlspecialchars($sighting['observer_name'] ?? 'Anonymous'); ?></span>
                            <span class="sighting-date"><?php echo date('M j, Y', strtotime($sighting['created_at'])); ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Statistics -->
        <section class="statistics">
            <div class="stats-grid">
                <div class="stat-card">
                    <h3 id="totalSightingsCount"><?php echo $stats['total_sightings'] ?? 0; ?></h3>
                    <p>Total Sightings</p>
                </div>
                <div class="stat-card">
                    <h3 id="activeParksCount"><?php echo $stats['active_parks'] ?? 3; ?></h3>
                    <p>Active Parks</p>
                </div>
                <div class="stat-card">
                    <h3 id="speciesCount"><?php echo $stats['species_count'] ?? 42; ?></h3>
                    <p>Species Tracked</p>
                </div>
                <div class="stat-card">
                    <h3 id="rangersCount">156</h3>
                    <p>Active Rangers</p>
                </div>
            </div>
        </section>
    </main>

    <?php include 'components/footer.php'; ?>
    <?php include 'components/toast.php'; ?>

    <script src="assets/js/script.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            feather.replace();
        });
    </script>
</body>
</html>