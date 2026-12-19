<?php
require_once '../config/auth.php';
requireRole('admin');

// Count registered users
$totalResidents = $pdo->query("
    SELECT COUNT(*) FROM users WHERE role = 'resident'
")->fetchColumn();

$totalWorkers = $pdo->query("
    SELECT COUNT(*) FROM users WHERE role = 'worker'
")->fetchColumn();

// Count pickup requests
$totalRequests = $pdo->query("
    SELECT COUNT(*) FROM waste_requests
")->fetchColumn();

$pendingRequests = $pdo->query("
    SELECT COUNT(*) FROM waste_requests WHERE status = 'pending'
")->fetchColumn();

// Count dumping reports
$totalReports = $pdo->query("
    SELECT COUNT(*) FROM dumping_reports
")->fetchColumn();

$pendingReports = $pdo->query("
    SELECT COUNT(*) FROM dumping_reports WHERE status = 'pending'
")->fetchColumn();

// Recent pickup requests
$recentRequests = $pdo->query("
    SELECT waste_requests.*, users.full_name
    FROM waste_requests
    JOIN users ON waste_requests.user_id = users.user_id
    ORDER BY waste_requests.created_at DESC
    LIMIT 5
")->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | EcoSodo</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f0fdf4;
            color: #1f2937;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            position: fixed;
            background: #14532d;
            color: white;
            padding: 25px 18px;
        }

        .sidebar h2 {
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 14px;
            margin-bottom: 10px;
            border-radius: 8px;
        }

        .sidebar a:hover {
            background: #166534;
        }

        .main {
            margin-left: 240px;
            padding: 30px;
        }

        .welcome {
            background: #166534;
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .card h3 {
            font-size: 15px;
            color: #64748b;
            margin-bottom: 12px;
        }

        .card p {
            font-size: 30px;
            font-weight: bold;
            color: #166534;
        }

        .table-container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            background: #dcfce7;
        }

        .status {
            background: #fef3c7;
            color: #92400e;
            padding: 6px 10px;
            border-radius: 15px;
        }

        @media(max-width: 700px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">

    <h2>🌿 EcoSodo Admin</h2>

    <a href="dashboard.php">Dashboard</a>

    <a href="manage_requests.php">Pickup Requests</a>

    <a href="manage_reports.php">Dumping Reports</a>

    <a href="../auth/logout.php">Logout</a>

</div>

<div class="main">

    <div class="welcome">
        <h1>Welcome, <?= htmlspecialchars($_SESSION['full_name']) ?>!</h1>
        <p>Manage waste collection and environmental reports in Wolaita Sodo.</p>
    </div>

    <div class="cards">

        <div class="card">
            <h3>Total Residents</h3>
            <p><?= $totalResidents ?></p>
        </div>

        <div class="card">
            <h3>Total Workers</h3>
            <p><?= $totalWorkers ?></p>
        </div>

        <div class="card">
            <h3>Total Pickup Requests</h3>
            <p><?= $totalRequests ?></p>
        </div>

        <div class="card">
            <h3>Pending Requests</h3>
            <p><?= $pendingRequests ?></p>
        </div>

        <div class="card">
            <h3>Total Dumping Reports</h3>
            <p><?= $totalReports ?></p>
        </div>

        <div class="card">
            <h3>Pending Reports</h3>
            <p><?= $pendingReports ?></p>
        </div>

    </div>

    <div class="table-container">

        <h2>Recent Pickup Requests</h2>

        <table>

            <tr>
                <th>Resident</th>
                <th>Waste Type</th>
                <th>Neighborhood</th>
                <th>Date</th>
                <th>Status</th>
            </tr>

            <?php foreach ($recentRequests as $request): ?>

                <tr>
                    <td><?= htmlspecialchars($request['full_name']) ?></td>

                    <td><?= htmlspecialchars($request['waste_type']) ?></td>

                    <td><?= htmlspecialchars($request['neighborhood']) ?></td>

                    <td><?= htmlspecialchars($request['preferred_date']) ?></td>

                    <td>
                        <span class="status">
                            <?= htmlspecialchars(ucfirst($request['status'])) ?>
                        </span>
                    </td>
                </tr>

            <?php endforeach; ?>

        </table>

        <br>
                <a href="manage_reports.php"> manage Dumping Reports</a>
            <a href="manage_requests.php">Manage All Requests →</a>
        <a href="assign_workers.php">Assign Workers</a>
        <br>

       
    </div>

</div>

</body>
</html>
