<?php
require_once '../config/auth.php';
requireRole('admin');

$message = "";

// Process worker assignment.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken()) {
        $message = 'Invalid request.';
    } else {
        $requestId = filter_input(INPUT_POST, 'request_id', FILTER_VALIDATE_INT);
        $workerId = filter_input(INPUT_POST, 'worker_id', FILTER_VALIDATE_INT);

        if (!$requestId || !$workerId) {
            $message = 'Invalid request or worker.';
        } else {
            try {
                $pdo->beginTransaction();

                $check = $pdo->prepare("
                    SELECT request_id, user_id, waste_type, neighborhood
                    FROM waste_requests
                    WHERE request_id = ? AND status = 'approved'
                    FOR UPDATE
                ");
                $check->execute([$requestId]);
                $request = $check->fetch(PDO::FETCH_ASSOC);
                if (!$request) {
                    throw new RuntimeException('Request is not available for assignment.');
                }

                $worker = $pdo->prepare("
                    SELECT user_id
                    FROM users
                    WHERE user_id = ? AND role = 'worker' AND status = 'active'
                ");
                $worker->execute([$workerId]);
                if (!$worker->fetchColumn()) {
                    throw new RuntimeException('Worker not found or inactive.');
                }

                $insert = $pdo->prepare("
                    INSERT INTO assignments (request_id, worker_id, assigned_date, status)
                    VALUES (?, ?, CURDATE(), 'assigned')
                ");
                $insert->execute([$requestId, $workerId]);

                $update = $pdo->prepare("
                    UPDATE waste_requests SET status = 'assigned' WHERE request_id = ?
                ");
                $update->execute([$requestId]);

                $notify = $pdo->prepare("
                    INSERT INTO notifications (user_id, message, is_read, created_at)
                    VALUES (?, ?, 0, NOW())
                ");
                $notify->execute([
                    $workerId,
                    'New task assigned! Pickup request #' . $requestId . ' for ' .
                        $request['waste_type'] . ' in ' . $request['neighborhood'] .
                        '. Please check your My Tasks page.'
                ]);
                $notify->execute([
                    $request['user_id'],
                    'Your waste pickup request #' . $requestId .
                        ' has been assigned to a collection worker.'
                ]);

                $pdo->commit();
                $message = 'Worker assigned successfully! Worker and resident notified.';
            } catch (Throwable $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                error_log('Worker assignment failed: ' . $e->getMessage());
                $message = $e instanceof PDOException
                    ? 'The assignment could not be saved. Check the database setup and try again.'
                    : $e->getMessage();
            }
        }
    }
}

// Get approved requests
$requests = $pdo->query("
    SELECT request_id, waste_type, neighborhood
    FROM waste_requests
    WHERE status = 'approved'
    ORDER BY created_at DESC
")->fetchAll();

// Get active workers
$workers = $pdo->query("
    SELECT user_id, full_name, phone
    FROM users
    WHERE role = 'worker'
    AND status = 'active'
    ORDER BY full_name
")->fetchAll();

// Get existing assignments
$assignments = $pdo->query("
    SELECT a.*, u.full_name AS worker_name,
           w.waste_type, w.neighborhood
    FROM assignments a
    JOIN users u ON a.worker_id = u.user_id
    JOIN waste_requests w ON a.request_id = w.request_id
    ORDER BY a.assignment_id DESC
")->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Assign Workers | EcoSodo</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0fdf4;
            padding: 25px;
        }

        h1 {
            color: #166534;
        }

        .container {
            background: white;
            padding: 25px;
            margin-top: 20px;
            border-radius: 12px;
        }

        select {
            padding: 12px;
            margin: 10px 0;
            width: 100%;
            border: 1px solid #ddd;
            border-radius: 7px;
        }

        button {
            background: #15803d;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 7px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #dcfce7;
        }

        .message {
            padding: 12px;
            background: #dcfce7;
            margin-top: 15px;
            border-radius: 7px;
        }
    </style>
</head>

<body>

<h1>Worker Assignment Management</h1>

<a href="dashboard.php">← Back to Dashboard</a>

<div class="container">

    <h2>Assign Approved Request</h2>

    <?php if ($message): ?>
        <div class="message">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <?php if (count($requests) > 0 && count($workers) > 0): ?>

        <form method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars(generateCSRFToken()) ?>"
            >

            <label>Select Pickup Request</label>

            <select name="request_id" required>

                <option value="">Choose Request</option>

                <?php foreach ($requests as $request): ?>

                    <option value="<?= $request['request_id'] ?>">

                        Request #<?= $request['request_id'] ?> -
                        <?= htmlspecialchars($request['waste_type']) ?> -
                        <?= htmlspecialchars($request['neighborhood']) ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <label>Select Worker</label>

            <select name="worker_id" required>

                <option value="">Choose Worker</option>

                <?php foreach ($workers as $worker): ?>

                    <option value="<?= $worker['user_id'] ?>">

                        <?= htmlspecialchars($worker['full_name']) ?> -
                        <?= htmlspecialchars($worker['phone']) ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit">
                Assign Worker
            </button>

        </form>

    <?php else: ?>

        <p>
            <?php if (count($requests) === 0): ?>
                There are no approved requests ready for assignment.
            <?php elseif (count($workers) === 0): ?>
                There are no active worker accounts available. Add or activate a worker account, then try again.
            <?php endif; ?>
        </p>

    <?php endif; ?>

</div>

<div class="container">

    <h2>Existing Assignments</h2>

    <table>

        <tr>
            <th>Assignment ID</th>
            <th>Worker</th>
            <th>Waste Type</th>
            <th>Neighborhood</th>
            <th>Assigned Date</th>
            <th>Status</th>
        </tr>

        <?php foreach ($assignments as $assignment): ?>

            <tr>

                <td><?= $assignment['assignment_id'] ?></td>

                <td><?= htmlspecialchars($assignment['worker_name']) ?></td>

                <td><?= htmlspecialchars($assignment['waste_type']) ?></td>

                <td><?= htmlspecialchars($assignment['neighborhood']) ?></td>

                <td><?= htmlspecialchars($assignment['assigned_date']) ?></td>

                <td><?= htmlspecialchars(ucfirst($assignment['status'])) ?></td>

            </tr>

        <?php endforeach; ?>

    </table>

</div>

</body>
</html>
