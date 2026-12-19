<?php
require_once '../config/auth.php';
requireRole('resident');

$user_id = $_SESSION['user_id'];

// Mark notification as read
if (isset($_GET['read'])) {
    $notification_id = (int) $_GET['read'];

    $stmt = $pdo->prepare("
        UPDATE notifications
        SET is_read = 1
        WHERE notification_id = ? AND user_id = ?
    ");
    $stmt->execute([$notification_id, $user_id]);

    header("Location: notifications.php");
    exit;
}

// Get notifications
$stmt = $pdo->prepare("
    SELECT *
    FROM notifications
    WHERE user_id = ?
    ORDER BY created_at DESC
");
$stmt->execute([$user_id]);
$notifications = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Notifications | EcoSodo</title>

<link rel="stylesheet" href="../assets/resident.css">

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f1f5f3;
    color: #1e293b;
}
.container {
    max-width: 900px;
    margin: 40px auto;
    padding: 25px;
}
h1 {
    color: #166534;
}
.notification {
    background: white;
    padding: 20px;
    margin-bottom: 15px;
    border-radius: 10px;
    border-left: 5px solid #16a34a;
    box-shadow: 0 3px 10px rgba(0,0,0,.05);
}
.unread {
    background: #dcfce7;
}
.date {
    color: #64748b;
    font-size: 13px;
}
.button {
    display: inline-block;
    margin-top: 10px;
    background: #15803d;
    color: white;
    padding: 8px 13px;
    text-decoration: none;
    border-radius: 5px;
}
.back {
    display: inline-block;
    margin-bottom: 20px;
    color: #15803d;
    text-decoration: none;
}
.empty {
    background: white;
    padding: 25px;
    border-radius: 10px;
}
</style>
</head>

<body>
<div class="container">

<a class="back" href="dashboard.php">← Back to Dashboard</a>

<h1>My Notifications 🔔</h1>
<p>Stay updated about your waste collection requests and reports.</p>

<?php if (count($notifications) > 0): ?>

    <?php foreach ($notifications as $notification): ?>

        <div class="notification <?= $notification['is_read'] == 0 ? 'unread' : '' ?>">

            <h3>
                <?= htmlspecialchars($notification['is_read'] == 0 ? '● New Notification' : 'Notification') ?>
            </h3>

            <p>
                <?= htmlspecialchars($notification['message']) ?>
            </p>

            <div class="date">
                <?= htmlspecialchars($notification['created_at']) ?>
            </div>

            <?php if ($notification['is_read'] == 0): ?>
                <a class="button"
                   href="notifications.php?read=<?= (int)$notification['notification_id'] ?>">
                   Mark as Read
                </a>
            <?php endif; ?>

        </div>

    <?php endforeach; ?>

<?php else: ?>

    <div class="empty">
        <h3>No notifications yet.</h3>
        <p>New updates will appear here.</p>
    </div>

<?php endif; ?>

</div>
</body>
</html>
