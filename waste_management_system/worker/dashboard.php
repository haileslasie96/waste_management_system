<?php
require_once '../config/auth.php';
requireRole('worker');

$workerId = $_SESSION['user_id'];

// Count assigned tasks
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM assignments
    WHERE worker_id = ? AND status = 'assigned'
");
$stmt->execute([$workerId]);
$assignedTasks = $stmt->fetchColumn();

// Count in-progress tasks
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM assignments
    WHERE worker_id = ? AND status = 'in_progress'
");
$stmt->execute([$workerId]);
$inProgressTasks = $stmt->fetchColumn();

// Count completed tasks
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM assignments
    WHERE worker_id = ? AND status = 'completed'
");
$stmt->execute([$workerId]);
$completedTasks = $stmt->fetchColumn();

// Get worker tasks
$stmt = $pdo->prepare("
    SELECT a.*, w.waste_type, w.neighborhood,
           w.description, w.preferred_date
    FROM assignments a
    JOIN waste_requests w ON a.request_id = w.request_id
    WHERE a.worker_id = ?
    ORDER BY a.assignment_id DESC
");

$stmt->execute([$workerId]);
$tasks = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Worker Dashboard | EcoSodo</title>

    <style>

        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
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
            padding: 14px;
            color: white;
            text-decoration: none;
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
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .card h3 {
            color: #64748b;
            font-size: 15px;
        }

        .card p {
            font-size: 30px;
            font-weight: bold;
            color: #166534;
        }

        .task-container {
            background: white;
            padding: 22px;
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
            padding: 6px 10px;
            border-radius: 20px;
            background: #fef3c7;
            color: #92400e;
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

    <h2>🌿 EcoSodo Worker</h2>

    <a href="dashboard.php">Dashboard</a>

    <a href="my_tasks.php">My Tasks</a>

    <a href="../auth/logout.php">Logout</a>

</div>

<div class="main">

    <div class="welcome">

        <h1>
            Welcome, <?= htmlspecialchars($_SESSION['full_name']) ?>!
        </h1>

        <p>
            Manage your assigned waste collection activities.
        </p>

    </div>

    <div class="cards">

        <div class="card">
            <h3>Assigned Tasks</h3>
            <p><?= $assignedTasks ?></p>
        </div>

        <div class="card">
            <h3>In Progress</h3>
            <p><?= $inProgressTasks ?></p>
        </div>

        <div class="card">
            <h3>Completed Tasks</h3>
            <p><?= $completedTasks ?></p>
        </div>

    </div>

    <div class="task-container">

        <h2>My Recent Tasks</h2>

        <table>

            <tr>
                <th>Task ID</th>
                <th>Waste Type</th>
                <th>Neighborhood</th>
                <th>Collection Date</th>
                <th>Status</th>
            </tr>

            <?php foreach ($tasks as $task): ?>

                <tr>

                    <td><?= (int)$task['assignment_id'] ?></td>

                    <td><?= htmlspecialchars($task['waste_type']) ?></td>

                    <td><?= htmlspecialchars($task['neighborhood']) ?></td>

                    <td><?= htmlspecialchars($task['preferred_date']) ?></td>

                    <td>
                        <span class="status">
                            <?= htmlspecialchars(ucwords(str_replace('_', ' ', $task['status']))) ?>
                        </span>
                    </td>

                </tr>

            <?php endforeach; ?>

        </table>

        <br>

        <a href="my_tasks.php">Manage My Tasks →</a>

    </div>

</div>

</body>
</html>