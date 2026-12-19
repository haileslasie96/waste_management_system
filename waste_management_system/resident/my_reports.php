<?php
require_once '../config/auth.php';
requireRole('resident');

$stmt = $pdo->prepare("
    SELECT *
    FROM dumping_reports
    WHERE user_id = ?
    ORDER BY created_at DESC
");

$stmt->execute([$_SESSION['user_id']]);

$reports = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Reports | EcoSodo</title>

    <link rel="stylesheet" href="../assets/resident.css">

    <style>
        .reports-container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 20px;
        }

        .report-card {
            background: white;
            padding: 20px;
            margin-bottom: 18px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .report-card img {
            width: 180px;
            max-width: 100%;
            border-radius: 8px;
            margin-top: 12px;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            background: #fef3c7;
            color: #92400e;
            border-radius: 20px;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="reports-container">

    <h2>My Illegal Dumping Reports</h2>

    <p>View your submitted reports and their current status.</p>

    <br>

    <a href="report_dumping.php">+ Submit New Report</a>

    <br><br>

    <?php if (count($reports) > 0): ?>

        <?php foreach ($reports as $report): ?>

            <div class="report-card">

                <h3>
                    <?= htmlspecialchars($report['neighborhood']) ?>
                </h3>

                <p>
                    <?= htmlspecialchars($report['description']) ?>
                </p>

                <p>
                    <strong>Status:</strong>

                    <span class="status">
                        <?= htmlspecialchars(ucfirst($report['status'])) ?>
                    </span>
                </p>

                <p>
                    <strong>Submitted:</strong>
                    <?= htmlspecialchars($report['created_at']) ?>
                </p>

                <?php if (!empty($report['image'])): ?>

                    <img
                        src="../uploads/dumping_reports/<?= rawurlencode($report['image']) ?>"
                        alt="Dumping report evidence"
                    >

                <?php endif; ?>

                <p>
                    <strong>Location:</strong>
                    <?= htmlspecialchars($report['latitude']) ?>,
                    <?= htmlspecialchars($report['longitude']) ?>
                </p>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>You have not submitted any illegal dumping reports yet.</p>

    <?php endif; ?>

</div>

</body>
</html>
