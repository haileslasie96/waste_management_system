<?php
require_once '../config/auth.php';
requireRole('resident');

$message = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCSRFToken()) {
        $error = "Invalid request. Please refresh the page.";
    } else {

        $description = trim($_POST['description'] ?? '');
        $neighborhood = trim($_POST['neighborhood'] ?? '');
        $latitude = $_POST['latitude'] ?? '';
        $longitude = $_POST['longitude'] ?? '';

        if (
            $description === '' ||
            $neighborhood === '' ||
            !is_numeric($latitude) ||
            !is_numeric($longitude)
        ) {
            $error = "Please complete all required fields and select a map location.";
        } elseif (
            strlen($description) > 2000 ||
            strlen($neighborhood) > 150 ||
            $latitude < -90 || $latitude > 90 ||
            $longitude < -180 || $longitude > 180
        ) {
            $error = "Please check your information and try again.";
        } elseif (
            !isset($_FILES['report_image']) ||
            $_FILES['report_image']['error'] !== UPLOAD_ERR_OK
        ) {
            $error = "Please upload a report photo.";
        } elseif ($_FILES['report_image']['size'] > 5 * 1024 * 1024) {
            $error = "Image must be smaller than 5 MB.";
        } else {

            $tmpFile = $_FILES['report_image']['tmp_name'];

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($tmpFile);

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($allowedTypes[$mime])) {
                $error = "Only JPG, PNG, and WEBP images are allowed.";
            } else {

                $uploadDir = __DIR__ . '/../uploads/dumping_reports/';

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $fileName = bin2hex(random_bytes(16)) .
                    '.' . $allowedTypes[$mime];

                $filePath = $uploadDir . $fileName;

                if (move_uploaded_file($tmpFile, $filePath)) {

                    try {
                        $sql = "INSERT INTO dumping_reports
                        (user_id, description, neighborhood,
                        latitude, longitude, image)
                        VALUES (?, ?, ?, ?, ?, ?)";

                        $stmt = $pdo->prepare($sql);

                        $stmt->execute([
                            $_SESSION['user_id'],
                            $description,
                            $neighborhood,
                            $latitude,
                            $longitude,
                            $fileName
                        ]);

                        $message = "Your illegal dumping report was submitted successfully!";

                    } catch (PDOException $e) {

                        if (file_exists($filePath)) {
                            unlink($filePath);
                        }

                        error_log($e->getMessage());
                        $error = "Unable to save your report. Please try again.";
                    }

                } else {
                    $error = "Image upload failed. Please try again.";
                }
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

    <title>Report Illegal Dumping | EcoSodo</title>

    <link rel="stylesheet" href="../assets/resident.css">

    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    >

    <style>
        .report-container {
            max-width: 900px;
            margin: 30px auto;
            padding: 25px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.07);
        }

        .report-container h2 {
            color: #166534;
            margin-bottom: 10px;
        }

        .report-container label {
            display: block;
            margin: 18px 0 7px;
            font-weight: 600;
        }

        .report-container input,
        .report-container textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 15px;
        }

        .report-container textarea {
            min-height: 120px;
            resize: vertical;
        }

        #map {
            height: 350px;
            width: 100%;
            margin-top: 10px;
            border-radius: 10px;
        }

        .submit-report {
            margin-top: 22px;
            background: #15803d;
            color: white;
            padding: 13px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }

        .submit-report:hover {
            background: #166534;
        }

        .success-message {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 8px;
            margin: 15px 0;
        }

        .error-message {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 8px;
            margin: 15px 0;
        }
    </style>
</head>

<body>

<div class="report-container">

    <h2>Report Illegal Waste Dumping</h2>

    <p>
        Help keep Wolaita Sodo clean by reporting illegal waste dumping.
    </p>

    <?php if ($message): ?>
        <div class="success-message">
            <?= htmlspecialchars($message) ?>
            <br><br>
            <a href="my_reports.php">View My Reports</a>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error-message">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(generateCSRFToken()) ?>"
        >

        <label>Neighborhood / Kebele</label>

        <input
            type="text"
            name="neighborhood"
            placeholder="Enter your neighborhood"
            maxlength="150"
            required
        >

        <label>Description of the Problem</label>

        <textarea
            name="description"
            placeholder="Describe the illegal dumping location and problem..."
            maxlength="2000"
            required
        ></textarea>

        <label>Upload Evidence Photo</label>

        <input
            type="file"
            name="report_image"
            accept=".jpg,.jpeg,.png,.webp"
            required
        >

        <label>Select the Dumping Location on the Map</label>

        <p>Click on the map to select the location.</p>

        <div id="map"></div>

        <input
            type="hidden"
            name="latitude"
            id="latitude"
            required
        >

        <input
            type="hidden"
            name="longitude"
            id="longitude"
            required
        >

        <p id="location-status">
            Please select a location on the map.
        </p>

        <button type="submit" class="submit-report">
            Submit Report
        </button>

    </form>

</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>

    // Approximate starting map location for Wolaita Sodo.
    const map = L.map('map').setView([6.85, 37.75], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker;

    function selectLocation(lat, lng) {

        if (marker) {
            map.removeLayer(marker);
        }

        marker = L.marker([lat, lng], {
            draggable: true
        }).addTo(map);

        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;

        document.getElementById('location-status').textContent =
            "Selected location: " +
            lat.toFixed(6) + ", " + lng.toFixed(6);

        marker.on('dragend', function(event) {

            const position = event.target.getLatLng();

            document.getElementById('latitude').value =
                position.lat;

            document.getElementById('longitude').value =
                position.lng;

            document.getElementById('location-status').textContent =
                "Selected location: " +
                position.lat.toFixed(6) + ", " +
                position.lng.toFixed(6);
        });
    }

    map.on('click', function(event) {
        selectLocation(
            event.latlng.lat,
            event.latlng.lng
        );
    });

    document.querySelector('form').addEventListener('submit', function(event) {

        if (!document.getElementById('latitude').value ||
            !document.getElementById('longitude').value) {

            event.preventDefault();

            alert("Please select the dumping location on the map.");
        }

    });

</script>

</body>
</html>
