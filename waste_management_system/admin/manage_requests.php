```php
<?php
require_once '../config/auth.php';
requireRole('admin');

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCSRFToken()) {
        $message = "Invalid request. Please refresh the page.";
    } else {

        $requestId = filter_input(INPUT_POST, 'request_id', FILTER_VALIDATE_INT);
        $status = $_POST['status'] ?? '';

        $allowedStatuses = ['approved', 'rejected'];

        if (!$requestId || !in_array($status, $allowedStatuses, true)) {
            $message = "Invalid request information.";
        } else {

            try {
                $pdo->beginTransaction();

                // Find the resident who submitted the request
                $stmt = $pdo->prepare("
                    SELECT user_id
                    FROM waste_requests
                    WHERE request_id = ? AND status = 'pending'
                    FOR UPDATE
                ");

                $stmt->execute([$requestId]);
                $request = $stmt->fetch();

                if ($request) {

                    // Update pickup request status
                    $stmt = $pdo->prepare("
                        UPDATE waste_requests
                        SET status = ?
                        WHERE request_id = ? AND status = 'pending'
                    ");

                    $stmt->execute([$status, $requestId]);

                    if ($stmt->rowCount() > 0) {

                        // Prepare notification message
                        if ($status === 'approved') {
                            $notificationMessage =
                                "Good news! Your waste pickup request has been approved.";
                        } else {
                            $notificationMessage =
                                "Your waste pickup request has been rejected. Please contact the administrator for more information.";
                        }

                        // Insert resident notification
                        $stmt = $pdo->prepare("
                            INSERT INTO notifications (user_id, message, is_read, created_at)
                            VALUES (?, ?, 0, NOW())
                        ");

                        $stmt->execute([
                            $request['user_id'],
                            $notificationMessage
                        ]);

                        $pdo->commit();

                        $message = "Pickup request updated and resident notified successfully.";

                    } else {
                        $pdo->rollBack();
                        $message = "Request could not be updated.";
                    }

                } else {
                    $pdo->rollBack();
                    $message = "Request was not found or is no longer pending.";
                }

            } catch (PDOException $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                error_log($e->getMessage());
                $message = "An error occurred while updating the request.";
            }
        }
    }
}

$stmt = $pdo->query("
    SELECT w.*, u.full_name, u.phone, u.email
    FROM waste_requests w
    JOIN users u ON w.user_id = u.user_id
    ORDER BY w.created_at DESC
");

$requests = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Pickup Requests | EcoSodo</title>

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
            padding: 20px;
            border-radius: 12px;
            overflow-x: auto;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #dcfce7;
        }

        button {
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            color: white;
            cursor: pointer;
            margin: 3px;
        }

        .approve {
            background: #15803d;
        }

        .reject {
            background: #dc2626;
        }

        .message {
            background: #dcfce7;
            padding: 12px;
            margin-top: 15px;
            border-radius: 8px;
        }

        a {
            color: #15803d;
        }
    </style>
</head>

<body>

<h1>Manage Waste Pickup Requests</h1>

<a href="dashboard.php">← Back to Dashboard</a>

<?php if ($message): ?>
    <div class="message">
        <?= htmlspecialchars($message)  ?>
    </div>
<?php endif; ?>

<div class="container">

<table>

    <tr>
        <th>Resident</th>
        <th>Phone</th>
        <th>Waste Type</th>
        <th>Neighborhood</th>
        <th>Preferred Date</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php foreach ($requests as $request): ?>

        <tr>

            <td><?= htmlspecialchars($request['full_name']) ?></td>

            <td><?= htmlspecialchars($request['phone']) ?></td>

            <td><?= htmlspecialchars($request['waste_type']) ?></td>

            <td><?= htmlspecialchars($request['neighborhood']) ?></td>

            <td><?= htmlspecialchars($request['preferred_date']) ?></td>

            <td><?= htmlspecialchars(ucfirst($request['status'])) ?></td>

            <td>

                <?php if ($request['status'] === 'pending'): ?>

                    <form method="POST">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(generateCSRFToken()) ?>"
                        >

                        <input
                            type="hidden"
                            name="request_id"
                            value="<?= (int)$request['request_id'] ?>"
                        >

                        <button
                            type="submit"
                            name="status"
                            value="approved"
                            class="approve"
                        >
                            Approve
                        </button>

                        <button
                            type="submit"
                            name="status"
                            value="rejected"
                            class="reject"
                        >
                            Reject
                        </button>

                    </form>

                <?php else: ?>

                    No action available

                <?php endif; ?>

            </td>

        </tr>

    <?php endforeach; ?>

</table>

</div>

</body>
</html>
