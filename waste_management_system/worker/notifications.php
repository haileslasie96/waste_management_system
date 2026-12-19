<?php
require_once '../config/auth.php';
requireRole('worker');

$user_id = $_SESSION['user_id'];
$message = "";

// Mark notification as read
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCSRFToken()) {
        $message = "Invalid request. Please refresh the page.";
    } else {

        $notification_id = filter_input(
            INPUT_POST,
            'notification_id',
            FILTER_VALIDATE_INT
        );

        if ($notification_id) {

            $stmt = $pdo->prepare("
                UPDATE notifications
                SET is_read = 1
                WHERE notification_id = ?
                AND user_id = ?
            ");

            $stmt->execute([$notification_id, $user_id]);

            header("Location: notifications.php");
            exit;
        }
    }
}

// Get worker notifications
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

<title>Worker Notifications | EcoSodo</title>

<style>

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f0fdf4;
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
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
}

.unread {
    background: #dcfce7;
}

.date {
    color: #64748b;
    font-size: 13px;
}

button {
    background: #15803d;
    color: white;
    border: none;
    padding: 9px 14px;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 10px;
}

.back {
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

<a class="back" href="dashboard.php">
    ← Back to Dashboard
</a>

<h1>My Notifications 🔔</h1>

<p>Stay updated about your assigned waste collection tasks.</p>

<?php if ($message): ?>
    <p><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<?php if (count($notifications) > 0): ?>

    <?php foreach ($notifications as $notification): ?>

        <div class="notification
            <?= $notification['is_read'] == 0 ? 'unread' : '' ?>">

            <h3>
                <?= $notification['is_read'] == 0
                    ? '● New Notification'
                    : 'Notification' ?>
            </h3>

            <p>
                <?= htmlspecialchars($notification['message']) ?>
            </p>

            <div class="date">
                <?= htmlspecialchars($notification['created_at']) ?>
            </div>

            <?php if ($notification['is_read'] == 0): ?>

                <form method="POST">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars(generateCSRFToken()) ?>"
                    >

                    <input
                        type="hidden"
                        name="notification_id"
                        value="<?= (int)$notification['notification_id'] ?>"
                    >

                    <button type="submit">
                        Mark as Read
                    </button>

                </form>

            <?php endif; ?>

        </div>

    <?php endforeach; ?>

<?php else: ?>

    <div class="empty">
        <h3>No notifications yet.</h3>
        <p>New task assignments will appear here.</p>
    </div>

<?php endif; ?>

</div>

</body>
</html>