<?php
require_once 'includes/auth_check.php';
requireAuth();

require_once 'config/database.php';
$database = new Database();
$db = $database->getConnection();

// Get sightings for map
$query = "SELECT s.*, u.full_name as observer_name 
          FROM sightings s 
          LEFT JOIN users u ON s.user_id = u.id 
          WHERE s.status = 'verified' 
          ORDER BY s.created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$sightings = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Add coordinates if not present (for demo purposes)
foreach ($sightings as &$sighting) {
    if (!$sighting['latitude'] || !$sighting['longitude']) {
        // Assign random coordinates within Rwanda for demo
        $sighting['latitude'] = -1.9403 + (rand(-100, 100) / 1000);
        $sighting['longitude'] = 29.8739 + (rand(-100, 100) / 1000);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Interactive wildlife sightings map for Kigali Wildlife">
    <title>Sightings Map - Kigali Wildlife</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #wildlifeMap {
            height: 600px;
            width: 100%;
            border-radius: var(--radius-lg);
        }
        .map-container {
            position: relative;
            margin-bottom: var(--spacing-xl);
        }
        .map-legend, .map-stats {
            position: absolute;
            background: var(--color-white);
            padding: var(--spacing-lg);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            z-index: 1000;
        }
        .map-legend {
            top: 20px;
            right: 20px;
            min-width: 200px;
        }
        .map-stats {
            bottom: 20px;
            left: 20px;
            min-width: 200px;
        }
        .species-marker {
            background: var(--color-white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-md);
            border: 3px solid;
        }
        .species-marker i {
            width: 16px;
            height: 16px;
        }
    </style>
</head>

<body>
    <?php include 'components/navbar.php'; ?>

    <div class="dashboard-layout">
        <?php include 'components/sidebar.php'; ?>
        
        <main class="dashboard-main">
            <!-- Map Header -->
            <div class="dashboard-header">
                <div class="header-content">
                    <h1>Wildlife Sightings Map</h1>
                    <p>Interactive map showing recent wildlife observations across Rwanda</p>
                </div>
                <div class="header-actions">
                    <button class="btn btn-secondary" id="printMap">
                        <i data-feather="printer"></i>
                        Print Map
                    </button>
                    <button class="btn btn-primary" id="addSighting" onclick="window.location.href='logger.php'">
                        <i data-feather="plus"></i>
                        Add Sighting
                    </button>
                </div>
            </div>

            <!-- Map Controls -->
            <div class="map-controls">
                <div class="control-group">
                    <label>Time Range:</label>
                    <select id="timeRange">
                        <option value="1">Last 24 hours</option>
                        <option value="7" selected>Last 7 days</option>
                        <option value="30">Last 30 days</option>
                        <option value="90">Last 90 days</option>
                        <option value="all">All time</option>
                    </select>
                </div>

                <div class="control-group">
                    <label>Species:</label>
                    <select id="speciesFilter">
                        <option value="all">All Species</option>
                        <option value="Mountain Gorilla">Mountain Gorilla</option>
                        <option value="Lion">Lion</option>
                        <option value="Elephant">Elephant</option>
                        <option value="Chimpanzee">Chimpanzee</option>
                        <option value="Leopard">Leopard</option>
                    </select>
                </div>

                <div class="control-group">
                    <label>Status:</label>
                    <select id="statusFilter">
                        <option value="all">All Status</option>
                        <option value="verified">Verified</option>
                        <option value="pending">Pending</option>
                    </select>
                </div>

                <button class="btn btn-secondary" id="resetFilters">
                    <i data-feather="refresh-cw"></i>
                    Reset
                </button>
            </div>

            <!-- Map Container -->
            <div class="map-container">
                <div id="wildlifeMap"></div>
                
                <!-- Map Legend -->
                <div class="map-legend">
                    <h4>Legend</h4>
                    <div class="legend-item">
                        <span class="legend-icon" style="background: #00A651; width: 12px; height: 12px; border-radius: 50%; display: inline-block;"></span>
                        <span>Mountain Gorilla</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-icon" style="background: #FAD201; width: 12px; height: 12px; border-radius: 50%; display: inline-block;"></span>
                        <span>Lion</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-icon" style="background: #00A1DE; width: 12px; height: 12px; border-radius: 50%; display: inline-block;"></span>
                        <span>Elephant</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-icon" style="background: #FF6B35; width: 12px; height: 12px; border-radius: 50%; display: inline-block;"></span>
                        <span>Chimpanzee</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-icon" style="background: #8B5CF6; width: 12px; height: 12px; border-radius: 50%; display: inline-block;"></span>
                        <span>Leopard</span>
                    </div>
                </div>

                <!-- Map Stats -->
                <div class="map-stats">
                    <h4>Map Statistics</h4>
                    <div class="stat">
                        <strong id="visibleSightings"><?php echo count($sightings); ?></strong>
                        <span>Visible Sightings</span>
                    </div>
                    <div class="stat">
                        <strong id="totalSightings"><?php echo count($sightings); ?></strong>
                        <span>Total in Range</span>
                    </div>
                    <div class="stat">
                        <strong id="speciesCount"><?php echo count(array_unique(array_column($sightings, 'species'))); ?></strong>
                        <span>Species Types</span>
                    </div>
                </div>
            </div>

            <!-- Sightings List -->
            <div class="map-sightings-list">
                <h3>Recent Sightings in View</h3>
                <div id="sightingsList" class="sightings-cards">
                    <?php foreach(array_slice($sightings, 0, 6) as $sighting): ?>
                    <div class="sighting-card" data-id="<?php echo $sighting['id']; ?>">
                        <div class="sighting-header">
                            <h4><?php echo htmlspecialchars($sighting['species']); ?></h4>
                            <span class="badge badge-success">Verified</span>
                        </div>
                        <p class="sighting-location">
                            <i data-feather="map-pin"></i>
                            <?php echo htmlspecialchars($sighting['location']); ?>
                        </p>
                        <p class="sighting-details"><?php echo htmlspecialchars(substr($sighting['animal_details'], 0, 100)); ?>...</p>
                        <div class="sighting-footer">
                            <span class="sighting-observer">By <?php echo htmlspecialchars($sighting['observer_name'] ?? 'Anonymous'); ?></span>
                            <span class="sighting-date"><?php echo date('M j, Y', strtotime($sighting['created_at'])); ?></span>
                        </div>
                        <button class="btn btn-sm btn-outline" onclick="focusOnSighting(<?php echo $sighting['id']; ?>)">
                            <i data-feather="map-pin"></i>
                            Show on Map
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </main>
    </div>

    <?php include 'components/footer.php'; ?>
    <?php include 'components/modal.php'; ?>
    <?php include 'components/toast.php'; ?>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        let map;
        let sightingsLayer;
        const sightingsData = <?php echo json_encode($sightings); ?>;

        document.addEventListener('DOMContentLoaded', function() {
            feather.replace();
            initializeMap();
            setupMapEvents();
        });

        function initializeMap() {
            // Initialize the map centered on Rwanda
            map = L.map('wildlifeMap').setView([-1.9403, 29.8739], 8);

            // Add OpenStreetMap tiles
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 18
            }).addTo(map);

            // Add Rwanda parks boundaries (simplified)
            addParkBoundaries();
            
            // Load sightings data
            loadSightingsData();
        }

        function addParkBoundaries() {
            // Simplified park boundaries for demonstration
            const parks = {
                volcanoes: {
                    name: "Volcanoes National Park",
                    coords: [[-1.45, 29.45], [-1.45, 29.55], [-1.55, 29.55], [-1.55, 29.45]],
                    color: "#00A651"
                },
                akagera: {
                    name: "Akagera National Park", 
                    coords: [[-1.55, 30.65], [-1.55, 30.75], [-1.65, 30.75], [-1.65, 30.65]],
                    color: "#FAD201"
                },
                nyungwe: {
                    name: "Nyungwe National Park",
                    coords: [[-2.45, 29.15], [-2.45, 29.25], [-2.55, 29.25], [-2.55, 29.15]],
                    color: "#00A1DE"
                }
            };

            Object.values(parks).forEach(park => {
                L.polygon(park.coords, {
                    color: park.color,
                    fillOpacity: 0.1,
                    weight: 2
                }).addTo(map).bindPopup(`<strong>${park.name}</strong><br>National Park`);
            });
        }

        function loadSightingsData() {
            // Clear existing layers
            if (sightingsLayer) {
                map.removeLayer(sightingsLayer);
            }

            sightingsLayer = L.layerGroup().addTo(map);

            // Add markers for each sighting
            sightingsData.forEach(sighting => {
                const marker = createSightingMarker(sighting);
                sightingsLayer.addLayer(marker);
            });
        }

        function createSightingMarker(sighting) {
            const icon = getSpeciesIcon(sighting.species);
            
            const marker = L.marker([sighting.latitude, sighting.longitude], { icon })
                .bindPopup(`
                    <div class="map-popup">
                        <h4>${sighting.species}</h4>
                        <p><strong>Location:</strong> ${sighting.location}</p>
                        <p><strong>Date:</strong> ${new Date(sighting.created_at).toLocaleDateString()}</p>
                        <p><strong>Status:</strong> <span class="status-verified">${sighting.status}</span></p>
                        <p><strong>Observer:</strong> ${sighting.observer_name || 'Anonymous'}</p>
                        <p>${sighting.animal_details.substring(0, 200)}...</p>
                        <button onclick="viewSightingDetails(${sighting.id})" class="btn btn-sm btn-primary">
                            View Details
                        </button>
                    </div>
                `);

            return marker;
        }

        function getSpeciesIcon(species) {
            const speciesColors = {
                'Mountain Gorilla': '#00A651',
                'Lion': '#FAD201',
                'Elephant': '#00A1DE',
                'Chimpanzee': '#FF6B35',
                'Leopard': '#8B5CF6'
            };

            const color = speciesColors[species] || '#6B7280';
            
            return L.divIcon({
                className: 'species-marker',
                html: `<div style="background: ${color}; width: 20px; height: 20px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.2);"></div>`,
                iconSize: [26, 26],
                iconAnchor: [13, 13]
            });
        }

        function setupMapEvents() {
            // Filter controls
            const filters = ['timeRange', 'speciesFilter', 'statusFilter'];
            filters.forEach(filterId => {
                const element = document.getElementById(filterId);
                if (element) {
                    element.addEventListener('change', applyMapFilters);
                }
            });

            // Reset filters
            const resetBtn = document.getElementById('resetFilters');
            if (resetBtn) {
                resetBtn.addEventListener('click', resetMapFilters);
            }

            // Print map
            const printBtn = document.getElementById('printMap');
            if (printBtn) {
                printBtn.addEventListener('click', printMap);
            }
        }

        function applyMapFilters() {
            const speciesFilter = document.getElementById('speciesFilter').value;
            const statusFilter = document.getElementById('statusFilter').value;
            
            // Filter markers based on selections
            sightingsLayer.eachLayer(layer => {
                const sighting = layer.sightingData;
                let visible = true;
                
                if (speciesFilter !== 'all' && sighting.species !== speciesFilter) {
                    visible = false;
                }
                
                if (statusFilter !== 'all' && sighting.status !== statusFilter) {
                    visible = false;
                }
                
                if (visible) {
                    map.addLayer(layer);
                } else {
                    map.removeLayer(layer);
                }
            });
            
            notificationManager.showInfo('Filters applied');
        }

        function resetMapFilters() {
            const filters = ['timeRange', 'speciesFilter', 'statusFilter'];
            filters.forEach(filterId => {
                const element = document.getElementById(filterId);
                if (element) element.value = 'all';
            });
            
            // Show all markers
            sightingsLayer.eachLayer(layer => {
                map.addLayer(layer);
            });
            
            applyMapFilters();
        }

        function focusOnSighting(sightingId) {
            const sighting = sightingsData.find(s => s.id == sightingId);
            if (sighting) {
                map.setView([sighting.latitude, sighting.longitude], 12);
                
                // Open popup if available
                sightingsLayer.eachLayer(layer => {
                    if (layer.getLatLng().lat === sighting.latitude && 
                        layer.getLatLng().lng === sighting.longitude) {
                        layer.openPopup();
                    }
                });
            }
        }

        function viewSightingDetails(sightingId) {
            // Use the modal function from modal.php
            if (typeof viewSightingDetails === 'function') {
                viewSightingDetails(sightingId);
            }
        }

        function printMap() {
            window.print();
        }

        // Store sighting data with each layer
        sightingsData.forEach(sighting => {
            const marker = createSightingMarker(sighting);
            marker.sightingData = sighting;
            sightingsLayer.addLayer(marker);
        });
    </script>
</body>
</html>