<?php
require_once '../config/auth.php';
requireRole('admin');

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCSRFToken()) {
        $message = "Invalid request. Please refresh the page.";
    } else {

        $reportId = filter_input(INPUT_POST, 'report_id', FILTER_VALIDATE_INT);
        $status = $_POST['status'] ?? '';

        $allowedStatuses = [
            'investigating',
            'resolved',
            'rejected'
        ];

        if (!$reportId || !in_array($status, $allowedStatuses, true)) {
            $message = "Invalid report information.";
        } else {

            $stmt = $pdo->prepare("
                UPDATE dumping_reports
                SET status = ?
                WHERE report_id = ? AND status != 'rejected'
            ");

            $stmt->execute([$status, $reportId]);

            if ($stmt->rowCount() > 0) {
                $message = "Dumping report updated successfully.";
            } else {
                $message = "Report was not found or could not be updated.";
            }
        }
    }
}

$stmt = $pdo->query("
    SELECT d.*, u.full_name, u.phone
    FROM dumping_reports d
    JOIN users u ON d.user_id = u.user_id
    ORDER BY d.created_at DESC
");

$reports = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Dumping Reports | EcoSodo</title>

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

        img {
            width: 100px;
            border-radius: 8px;
        }

        select {
            padding: 8px;
            border-radius: 6px;
        }

        button {
            padding: 8px 12px;
            background: #15803d;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .message {
            background: #dcfce7;
            padding: 12px;
            margin-top: 15px;
            border-radius: 8px;
        }
    </style>

</head>

<body>

<h1>Manage Illegal Dumping Reports</h1>

<a href="dashboard.php">← Back to Dashboard</a>

<?php if ($message): ?>
    <div class="message">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<div class="container">

<table>

    <tr>
        <th>Resident</th>
        <th>Phone</th>
        <th>Neighborhood</th>
        <th>Description</th>
        <th>Photo</th>
        <th>Status</th>
        <th>Update</th>
    </tr>

    <?php foreach ($reports as $report): ?>

        <tr>

            <td><?= htmlspecialchars($report['full_name']) ?></td>

            <td><?= htmlspecialchars($report['phone']) ?></td>

            <td><?= htmlspecialchars($report['neighborhood']) ?></td>

            <td><?= htmlspecialchars($report['description']) ?></td>

            <td>
                <?php if (!empty($report['image'])): ?>

                    <a
                        href="../uploads/dumping_reports/<?= rawurlencode($report['image']) ?>"
                        target="_blank"
                    >
                        <img
                            src="../uploads/dumping_reports/<?= rawurlencode($report['image']) ?>"
                            alt="Dumping report photo"
                        >
                    </a>

                <?php else: ?>
                    No photo
                <?php endif; ?>
            </td>

            <td><?= htmlspecialchars(ucfirst($report['status'])) ?></td>

            <td>

                <?php if ($report['status'] !== 'rejected'): ?>

                    <form method="POST">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(generateCSRFToken()) ?>"
                        >

                        <input
                            type="hidden"
                            name="report_id"
                            value="<?= (int)$report['report_id'] ?>"
                        >

                        <select name="status">

                            <option value="investigating">
                                Investigating
                            </option>

                            <option value="resolved">
                                Resolved
                            </option>

                            <option value="rejected">
                                Rejected
                            </option>

                        </select>

                        <button type="submit">
                            Update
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