<?php

require_once '../config/auth.php';

requireRole('resident');

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCSRFToken()) {

        $error = "Invalid form submission. Please try again.";

    } else {

        $user_id = $_SESSION['user_id'];

        $waste_type = trim($_POST['waste_type'] ?? '');

        $description = trim($_POST['description'] ?? '');

        $neighborhood = trim($_POST['neighborhood'] ?? '');

        $preferred_date = $_POST['preferred_date'] ?? '';

        $allowed_types = [
            'Household Waste',
            'Plastic Waste',
            'Organic Waste',
            'Construction Waste',
            'Other'
        ];

        if (
            $waste_type === '' ||
            $neighborhood === '' ||
            !in_array($waste_type, $allowed_types, true)
        ) {

            $error = "Please provide valid request information.";

        } elseif (strlen($neighborhood) > 150 ||
                  strlen($description) > 2000) {

            $error = "Some information is too long.";

        } elseif (
            $preferred_date !== '' &&
            (
                !DateTime::createFromFormat('Y-m-d', $preferred_date) ||
                DateTime::createFromFormat('Y-m-d', $preferred_date)
                    ->format('Y-m-d') !== $preferred_date ||
                $preferred_date < date('Y-m-d')
            )
        ) {

            $error = "Please select a valid date that is not in the past.";

        } else {

            $stmt = $pdo->prepare("
                INSERT INTO waste_requests
                (
                    user_id,
                    waste_type,
                    description,
                    neighborhood,
                    preferred_date
                )
                VALUES (?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $user_id,
                $waste_type,
                $description,
                $neighborhood,
                $preferred_date ?: null
            ]);

            $success = "Your waste pickup request was submitted successfully!";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Waste Pickup Request | EcoSodo</title>

<link rel="stylesheet" href="../assets/resident.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="sidebar">

    <div class="brand">
        <i class="fas fa-leaf"></i>
        EcoSodo
    </div>

    <ul>

        <li>
            <a href="dashboard.php">
                <i class="fas fa-home"></i>
                Dashboard
            </a>
        </li>

        <li class="active">
            <a href="pickup_request.php">
                <i class="fas fa-trash"></i>
                Request Pickup
            </a>
        </li>

        <li>
            <a href="my_requests.php">
                <i class="fas fa-list"></i>
                My Requests
            </a>
        </li>

    </ul>

    <div class="sidebar-bottom">

        <a href="../auth/logout.php">
            <i class="fas fa-sign-out-alt"></i>
            Logout
        </a>

    </div>

</div>


<div class="main-content">

    <header>

        <div>

            <h2>Waste Pickup Request</h2>

            <p>Request waste collection in your neighborhood</p>

        </div>

    </header>


    <div class="form-container">

        <h2>
            <i class="fas fa-recycle"></i>
            Submit a New Request
        </h2>

        <p class="form-description">
            Complete the form below to request waste collection.
        </p>


        <?php if ($error): ?>

            <div class="error-message">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>


        <?php if ($success): ?>

            <div class="success-message">

                <?= htmlspecialchars($success) ?>

                <br><br>

                <a href="my_requests.php">
                    View My Requests
                </a>

            </div>

        <?php endif; ?>


        <form method="POST">

            <input type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(generateCSRFToken()) ?>">


            <label>Waste Category *</label>

            <select name="waste_type" required>

                <option value="">Select waste category</option>

                <option value="Household Waste">Household Waste</option>

                <option value="Plastic Waste">Plastic Waste</option>

                <option value="Organic Waste">Organic Waste</option>

                <option value="Construction Waste">Construction Waste</option>

                <option value="Other">Other</option>

            </select>


            <label>Neighborhood / Kebele *</label>

            <input
                type="text"
                name="neighborhood"
                id="pickup-neighborhood"
                placeholder="Enter your neighborhood or kebele"
                maxlength="150"
                required
            >

            <div class="pickup-map-container">
                <p class="pickup-map-caption">
                    Approximate neighborhood map. Enter your neighborhood to update the map.
                </p>
                <iframe
                    id="pickup-location-map"
                    class="pickup-location-map"
                    title="Map of the selected pickup neighborhood in Wolaita Sodo"
                    src="https://maps.google.com/maps?q=Wolaita%20Sodo%2C%20Ethiopia&amp;output=embed"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>


            <label>Description</label>

            <textarea
                name="description"
                rows="5"
                maxlength="2000"
                placeholder="Describe the waste collection problem..."
            ></textarea>


            <label>Preferred Collection Date</label>

            <input
                type="date"
                name="preferred_date"
                min="<?= date('Y-m-d') ?>"
            >


            <div class="form-buttons">

                <button type="submit" class="submit-btn">

                    <i class="fas fa-paper-plane"></i>

                    Submit Request

                </button>

                <a href="dashboard.php" class="cancel-btn">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

<script>
    const neighborhoodInput = document.getElementById('pickup-neighborhood');
    const locationMap = document.getElementById('pickup-location-map');
    let mapUpdateTimer;

    neighborhoodInput.addEventListener('input', function () {
        clearTimeout(mapUpdateTimer);

        mapUpdateTimer = setTimeout(function () {
            const neighborhood = neighborhoodInput.value.trim();
            const query = neighborhood
                ? neighborhood + ', Wolaita Sodo, Ethiopia'
                : 'Wolaita Sodo, Ethiopia';

            locationMap.src = 'https://maps.google.com/maps?q=' +
                encodeURIComponent(query) + '&output=embed';
        }, 600);
    });
</script>
</body>
</html>
