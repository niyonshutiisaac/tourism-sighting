<?php
require_once 'includes/auth_check.php';
requireAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'config/database.php';
    $database = new Database();
    $db = $database->getConnection();

    $location = $_POST['location'];
    $species = $_POST['animalSpecies'];
    $animal_details = $_POST['animalDetails'];
    $sighting_date = $_POST['sightingDate'];
    $sighting_time = $_POST['sightingTime'];
    $observer_name = $_POST['observerName'] ?? null;
    $observer_email = $_POST['observerEmail'] ?? null;
    $user_id = $_SESSION['user_id'];

    // Handle image upload
    $images = [];
    if (!empty($_FILES['sightingImages']['name'][0])) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        foreach ($_FILES['sightingImages']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['sightingImages']['error'][$key] === UPLOAD_ERR_OK) {
                $file_name = uniqid() . '_' . basename($_FILES['sightingImages']['name'][$key]);
                $file_path = $upload_dir . $file_name;
                
                if (move_uploaded_file($tmp_name, $file_path)) {
                    $images[] = $file_path;
                }
            }
        }
    }

    $query = "INSERT INTO sightings (user_id, location, species, animal_details, sighting_date, sighting_time, observer_name, observer_email, images) 
              VALUES (:user_id, :location, :species, :animal_details, :sighting_date, :sighting_time, :observer_name, :observer_email, :images)";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':location', $location);
    $stmt->bindParam(':species', $species);
    $stmt->bindParam(':animal_details', $animal_details);
    $stmt->bindParam(':sighting_date', $sighting_date);
    $stmt->bindParam(':sighting_time', $sighting_time);
    $stmt->bindParam(':observer_name', $observer_name);
    $stmt->bindParam(':observer_email', $observer_email);
    $stmt->bindParam(':images', json_encode($images));

    if ($stmt->execute()) {
        header("Location: /dashboard?success=Sighting reported successfully");
        exit();
    } else {
        $error = "Failed to submit sighting. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Report wildlife sightings in Rwanda">
    
    <title>Report Sighting - Kigali Wildlife</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
</head>

<body>
    <?php include 'components/navbar.php'; ?>

    <main class="container">
        <div class="page-header">
            <h1 class="page-title">Report Wildlife Sighting</h1>
            <p class="page-description">Help us track and protect Rwanda's precious wildlife. Your observations make a difference.</p>
        </div>

        <!-- Alert Messages -->
        <?php if (isset($error)): ?>
        <div class="alert alert-error show">
            <strong>Error!</strong> <?php echo htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>

        <div class="form-layout">
            <!-- Main Form -->
            <div class="card form-card">
                <div class="card-header">
                    <h3 class="card-title">Sighting Details</h3>
                    <div class="form-progress">
                        <div class="progress-step active">1</div>
                        <div class="progress-step">2</div>
                        <div class="progress-step">3</div>
                    </div>
                </div>

                <form method="POST" id="sightingForm" novalidate enctype="multipart/form-data">
                    <!-- Location -->
                    <div class="form-group">
                        <label for="location" class="form-label required">Park Location</label>
                        <select id="location" name="location" class="form-select" required>
                            <option value="">Select a park...</option>
                            <option value="Volcanoes National Park">Volcanoes National Park</option>
                            <option value="Akagera National Park">Akagera National Park</option>
                            <option value="Nyungwe National Park">Nyungwe National Park</option>
                            <option value="Gishwati-Mukura National Park">Gishwati-Mukura National Park</option>
                        </select>
                        <span class="form-error" id="locationError">Please select a park location</span>
                    </div>

                    <!-- Animal Species -->
                    <div class="form-group">
                        <label for="animalSpecies" class="form-label required">Animal Species</label>
                        <select id="animalSpecies" name="animalSpecies" class="form-select" required>
                            <option value="">Select species...</option>
                            <option value="Mountain Gorilla">Mountain Gorilla</option>
                            <option value="Lion">Lion</option>
                            <option value="Elephant">African Elephant</option>
                            <option value="Leopard">Leopard</option>
                            <option value="Chimpanzee">Chimpanzee</option>
                            <option value="other">Other (specify in details)</option>
                        </select>
                    </div>

                    <!-- Animal Details -->
                    <div class="form-group">
                        <label for="animalDetails" class="form-label required">Observation Details</label>
                        <textarea 
                            id="animalDetails" 
                            name="animalDetails" 
                            class="form-textarea" 
                            placeholder="Describe the animal(s) you observed, including behavior, number of individuals, notable characteristics..."
                            required
                            minlength="20"
                            maxlength="1000"
                        ></textarea>
                        <span class="form-help">Please provide at least 20 characters (Current: <span id="charCount">0</span>/1000)</span>
                        <span class="form-error" id="animalDetailsError">Please provide detailed information about the animal sighting</span>
                    </div>

                    <!-- Image Upload -->
                    <div class="form-group">
                        <label for="sightingImages" class="form-label">Upload Images</label>
                        <div class="image-upload-area" id="imageUploadArea">
                            <i data-feather="upload" class="upload-icon"></i>
                            <p>Drag & drop images here or click to browse</p>
                            <input type="file" id="sightingImages" name="sightingImages[]" accept="image/*" multiple>
                            <button type="button" class="btn btn-secondary" onclick="document.getElementById('sightingImages').click()">
                                Select Images
                            </button>
                        </div>
                        <div id="imagePreview" class="image-preview-container"></div>
                        <span class="form-help">Maximum 5 images, 5MB each. Supported formats: JPG, PNG, WebP</span>
                    </div>

                    <!-- Date and Time -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="sightingDate" class="form-label required">Date of Sighting</label>
                            <input type="date" id="sightingDate" name="sightingDate" class="form-input" required value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="sightingTime" class="form-label required">Time of Sighting</label>
                            <input type="time" id="sightingTime" name="sightingTime" class="form-input" required value="<?php echo date('H:i'); ?>">
                        </div>
                    </div>

                    <!-- Observer Info -->
                    <div class="form-group">
                        <label for="observerName" class="form-label">Your Name (Optional)</label>
                        <input type="text" id="observerName" name="observerName" class="form-input" placeholder="Enter your name" maxlength="100" value="<?php echo htmlspecialchars($_SESSION['user_name']); ?>">
                        <span class="form-help">Optional: Help us recognize your contribution to conservation</span>
                    </div>

                    <!-- Contact Info -->
                    <div class="form-group">
                        <label for="observerEmail" class="form-label">Email (Optional)</label>
                        <input type="email" id="observerEmail" name="observerEmail" class="form-input" placeholder="your.email@example.com" value="<?php echo htmlspecialchars($_SESSION['user_email']); ?>">
                        <span class="form-help">Optional: We may contact you for additional details</span>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn btn-primary btn-block btn-large" id="submitBtn">
                        <i data-feather="send" class="btn-icon"></i>
                        Submit Wildlife Report
                    </button>
                </form>
            </div>

            <!-- Sidebar Info -->
            <div class="info-sidebar">
                <div class="card">
                    <h3>Why Report Matters</h3>
                    <ul class="info-list">
                        <li>
                            <i data-feather="trending-up"></i>
                            <div>
                                <strong>Population Monitoring</strong>
                                <p>Track animal numbers and health</p>
                            </div>
                        </li>
                        <li>
                            <i data-feather="shield"></i>
                            <div>
                                <strong>Anti-Poaching</strong>
                                <p>Help protect endangered species</p>
                            </div>
                        </li>
                        <li>
                            <i data-feather="map"></i>
                            <div>
                                <strong>Habitat Protection</strong>
                                <p>Identify critical conservation areas</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="card emergency-card">
                    <h3>🚨 Emergency Contact</h3>
                    <p>For injured animals or poaching incidents:</p>
                    <div class="emergency-contacts">
                        <a href="tel:+250788123456" class="emergency-link">
                            <i data-feather="phone"></i>
                            +250 788 123 456
                        </a>
                        <a href="tel:119" class="emergency-link">
                            <i data-feather="alert-triangle"></i>
                            Emergency: 119
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'components/footer.php'; ?>
    <?php include 'components/toast.php'; ?>

    <script src="assets/js/script.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            feather.replace();
            
            // Character count for textarea
            const textarea = document.getElementById('animalDetails');
            const charCount = document.getElementById('charCount');
            
            if (textarea && charCount) {
                textarea.addEventListener('input', function() {
                    charCount.textContent = this.value.length;
                });
            }

            // Image preview functionality
            const fileInput = document.getElementById('sightingImages');
            const previewContainer = document.getElementById('imagePreview');
            
            if (fileInput && previewContainer) {
                fileInput.addEventListener('change', function() {
                    previewContainer.innerHTML = '';
                    Array.from(this.files).forEach(file => {
                        if (file.type.startsWith('image/')) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                const preview = document.createElement('div');
                                preview.className = 'image-preview';
                                preview.innerHTML = `
                                    <img src="${e.target.result}" alt="${file.name}">
                                    <button type="button" class="image-preview-remove" onclick="this.parentElement.remove()">
                                        <i data-feather="x"></i>
                                    </button>
                                `;
                                previewContainer.appendChild(preview);
                                feather.replace();
                            };
                            reader.readAsDataURL(file);
                        }
                    });
                });
            }
        });
    </script>
</body>
</html>