<?php
require_once '../config/auth.php';
requireRole('worker');

$workerId = $_SESSION['user_id'];
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCSRFToken()) {
        $message = "Invalid request. Refresh the page.";
    } else {

        $assignmentId = filter_input(
            INPUT_POST,
            'assignment_id',
            FILTER_VALIDATE_INT
        );

        $newStatus = $_POST['status'] ?? '';

        if (
            !$assignmentId ||
            !in_array($newStatus, ['in_progress', 'completed'], true)
        ) {
            $message = "Invalid task information.";
        } else {

            try {

                $pdo->beginTransaction();

                // Find this worker's assignment
                $stmt = $pdo->prepare("
                    SELECT request_id, status
                    FROM assignments
                    WHERE assignment_id = ?
                    AND worker_id = ?
                    FOR UPDATE
                ");

                $stmt->execute([$assignmentId, $workerId]);

                $task = $stmt->fetch();

                if (!$task) {
                    throw new Exception("Task not found.");
                }

                // Check valid status transition
                $validTransition =
                    ($task['status'] === 'assigned' &&
                     $newStatus === 'in_progress') ||
                    ($task['status'] === 'in_progress' &&
                     $newStatus === 'completed');

                if (!$validTransition) {
                    throw new Exception(
                        "This task cannot be updated to that status."
                    );
                }

                // Update assignment
                $update = $pdo->prepare("
                    UPDATE assignments
                    SET status = ?
                    WHERE assignment_id = ?
                    AND worker_id = ?
                ");

                $update->execute([
                    $newStatus,
                    $assignmentId,
                    $workerId
                ]);

                // Keep the resident-visible request status in sync with the task.
                $requestUpdate = $pdo->prepare("
                    UPDATE waste_requests
                    SET status = ?
                    WHERE request_id = ? AND status = ?
                ");
                $expectedRequestStatus = $newStatus === 'in_progress'
                    ? 'assigned'
                    : 'in_progress';
                $requestUpdate->execute([
                    $newStatus,
                    $task['request_id'],
                    $expectedRequestStatus
                ]);

                if ($requestUpdate->rowCount() !== 1) {
                    throw new Exception('The pickup request status could not be updated.');
                }

                $pdo->commit();

                $message = "Task status updated successfully!";

            } catch (Exception $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                error_log($e->getMessage());
                $message = $e->getMessage();
            }
        }
    }
}

// Get tasks assigned to this worker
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

    <title>My Tasks | EcoSodo</title>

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
            padding: 22px;
            border-radius: 12px;
            margin-top: 20px;
        }

        .task {
            border: 1px solid #e5e7eb;
            padding: 18px;
            margin-bottom: 18px;
            border-radius: 10px;
        }

        .task h3 {
            color: #166534;
        }

        button {
            background: #15803d;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 7px;
            cursor: pointer;
        }

        .message {
            background: #dcfce7;
            padding: 12px;
            border-radius: 7px;
            margin-top: 15px;
        }

        .status {
            font-weight: bold;
            color: #166534;
        }

    </style>

</head>

<body>

<h1>My Assigned Tasks</h1>

<a href="dashboard.php">← Back to Dashboard</a>

<div class="container">

    <?php if ($message): ?>

        <div class="message">
            <?= htmlspecialchars($message) ?>
        </div>

    <?php endif; ?>

    <?php if (count($tasks) > 0): ?>

        <?php foreach ($tasks as $task): ?>

            <div class="task">

                <h3>
                    Task #<?= (int)$task['assignment_id'] ?>
                </h3>

                <p>
                    <strong>Waste Type:</strong>
                    <?= htmlspecialchars($task['waste_type']) ?>
                </p>

                <p>
                    <strong>Neighborhood:</strong>
                    <?= htmlspecialchars($task['neighborhood']) ?>
                </p>

                <p>
                    <strong>Description:</strong>
                    <?= htmlspecialchars($task['description']) ?>
                </p>

                <p>
                    <strong>Collection Date:</strong>
                    <?= htmlspecialchars($task['preferred_date']) ?>
                </p>

                <p>
                    <strong>Status:</strong>

                    <span class="status">
                        <?= htmlspecialchars(ucwords(str_replace('_', ' ', $task['status']))) ?>
                    </span>

                </p>

                <?php if ($task['status'] === 'assigned'): ?>

                    <form method="POST">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(generateCSRFToken()) ?>"
                        >

                        <input
                            type="hidden"
                            name="assignment_id"
                            value="<?= (int)$task['assignment_id'] ?>"
                        >

                        <button
                            type="submit"
                            name="status"
                            value="in_progress"
                        >
                            Start Task
                        </button>

                    </form>

                <?php elseif ($task['status'] === 'in_progress'): ?>

                    <form method="POST">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(generateCSRFToken()) ?>"
                        >

                        <input
                            type="hidden"
                            name="assignment_id"
                            value="<?= (int)$task['assignment_id'] ?>"
                        >

                        <button
                            type="submit"
                            name="status"
                            value="completed"
                        >
                            Mark as Completed
                        </button>

                    </form>

                <?php else: ?>

                    <p><strong>Task completed successfully!</strong></p>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>You currently have no assigned tasks.</p>

    <?php endif; ?>

</div>

</body>
</html>
