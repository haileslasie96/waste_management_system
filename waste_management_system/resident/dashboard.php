<?php

require_once '../config/auth.php';

requireRole('resident');

$user_id = $_SESSION['user_id'];

// Get total requests
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM waste_requests
    WHERE user_id = ?
");

$stmt->execute([$user_id]);

$total_requests = $stmt->fetchColumn();


// Get pending requests
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM waste_requests
    WHERE user_id = ? AND status = 'pending'
");

$stmt->execute([$user_id]);

$pending_requests = $stmt->fetchColumn();


// Get approved requests
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM waste_requests
    WHERE user_id = ? AND status = 'approved'
");

$stmt->execute([$user_id]);

$approved_requests = $stmt->fetchColumn();


// Get completed requests
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM waste_requests
    WHERE user_id = ? AND status = 'completed'
");

$stmt->execute([$user_id]);

$completed_requests = $stmt->fetchColumn();


// Get recent requests
$stmt = $pdo->prepare("
    SELECT *
    FROM waste_requests
    WHERE user_id = ?
    ORDER BY created_at DESC
    LIMIT 5
");

$stmt->execute([$user_id]);

$requests = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Resident Dashboard | EcoSodo</title>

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

        <li class="active">
            <a href="dashboard.php">
                <i class="fas fa-home"></i>
                Dashboard
            </a>
        </li>

        <li>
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
            <h2>Resident Dashboard</h2>
            <p>Waste Management Portal</p>
        </div>

        <div class="profile">

            <i class="fas fa-user-circle"></i>

            <span>
                <?= htmlspecialchars($_SESSION['full_name']) ?>
            </span>

        </div>

    </header>


    <section class="welcome">

        <div>

            <h1>
                Welcome back,
                <?= htmlspecialchars($_SESSION['full_name']) ?>!
            </h1>

            <p>
                Help us build a cleaner and greener Wolaita Sodo.
                Manage your waste collection requests here.
            </p>

        </div>

        <a href="pickup_request.php" class="new-request">

            <i class="fas fa-plus"></i>

            New Pickup Request

        </a>

    </section>


    <!-- STATISTICS -->

    <section class="stats">

        <div class="stat-card">

            <div class="stat-icon green">
                <i class="fas fa-clipboard-list"></i>
            </div>

            <div>
                <h3><?= $total_requests ?></h3>
                <p>Total Requests</p>
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon orange">
                <i class="fas fa-clock"></i>
            </div>

            <div>
                <h3><?= $pending_requests ?></h3>
                <p>Pending Requests</p>
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon blue">
                <i class="fas fa-check-circle"></i>
            </div>

            <div>
                <h3><?= $approved_requests ?></h3>
                <p>Approved Requests</p>
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon purple">
                <i class="fas fa-truck"></i>
            </div>

            <div>
                <h3><?= $completed_requests ?></h3>
                <p>Completed Requests</p>
            </div>

        </div>

    </section>


    <!-- RECENT REQUESTS -->

    <section class="recent-section">

        <div class="section-title">

            <h2>Recent Pickup Requests</h2>

            <a href="my_requests.php">View All</a>

        </div>


        <div class="table-container">

            <table>

                <thead>

                    <tr>
                        <th>Request ID</th>
                        <th>Waste Type</th>
                        <th>Neighborhood</th>
                        <th>Preferred Date</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                <?php if (count($requests) > 0): ?>

                    <?php foreach ($requests as $request): ?>

                    <tr>

                        <td>#<?= $request['request_id'] ?></td>

                        <td>
                            <?= htmlspecialchars($request['waste_type']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($request['neighborhood']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $request['preferred_date'] ?? 'Not specified'
                            ) ?>
                        </td>

                        <td>

                            <span class="status <?= htmlspecialchars($request['status']) ?>">

                                <?= ucfirst(htmlspecialchars($request['status'])) ?>

                            </span>

                        </td>

                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="5">
                            No pickup requests yet.
                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</div>

</body>
</html>
