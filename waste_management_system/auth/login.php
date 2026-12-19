<?php

require_once '../config/auth.php';

$nextDestinations = [
    'pickup_request' => '../resident/pickup_request.php',
    'report_dumping' => '../resident/report_dumping.php',
];
$next = $_POST['next'] ?? $_GET['next'] ?? '';
$next = is_string($next) && isset($nextDestinations[$next]) ? $next : '';
$nextParam = $next !== '' ? '?next=' . rawurlencode($next) : '';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'resident' && $next !== '') {
        header('Location: ' . $nextDestinations[$next]);
    } elseif ($_SESSION['role'] === 'admin') {
        header('Location: ../admin/dashboard.php');
    } elseif ($_SESSION['role'] === 'worker') {
        header('Location: ../worker/dashboard.php');
    } else {
        header('Location: ../resident/dashboard.php');
    }
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!verifyCSRFToken()) {

        $error = "Invalid form submission.";

    } else {

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === "" || $password === "") {

            $error = "Please enter your email and password.";

        } else {

            $stmt = $pdo->prepare(
                "SELECT * FROM users WHERE email = ? LIMIT 1"
            );

            $stmt->execute([$email]);

            $user = $stmt->fetch();

            if (
                $user &&
                password_verify($password, $user['password']) &&
                $user['status'] === 'active'
            ) {

                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] === 'admin') {

                    header("Location: ../admin/dashboard.php");

                } elseif ($user['role'] === 'worker') {

                    header("Location: ../worker/dashboard.php");

                } else {

                    header('Location: ' . ($next !== ''
                        ? $nextDestinations[$next]
                        : '../resident/dashboard.php'));

                }

                exit;

            } else {

                $error = "Invalid email or password, or account inactive.";

            }

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login | EcoSodo</title>

<link rel="stylesheet" href="../assets/auth.css">

</head>

<body>

<div class="auth-container">

    <div class="auth-left">

        <h1>Welcome Back!</h1>

        <p>
            Access your EcoSodo account and
            participate in building a cleaner community.
        </p>

        <div class="auth-icon">🌱</div>

    </div>

    <div class="auth-right">

        <h2>Login</h2>

        <p class="subtitle">
            Enter your account information
        </p>

        <?php if ($error): ?>

            <div class="error-message">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= htmlspecialchars(generateCSRFToken()) ?>">

            <input type="hidden" name="next" value="<?= htmlspecialchars($next) ?>">

            <label>Email Address</label>

            <input type="email"
                   name="email"
                   placeholder="Enter your email"
                   required>

            <label>Password</label>

            <input type="password"
                   name="password"
                   placeholder="Enter your password"
                   required>

            <button type="submit">
                Login to Account
            </button>

        </form>

        <p class="auth-footer">
            Don't have an account?
            <a href="register.php<?= htmlspecialchars($nextParam) ?>">Register</a>
        </p>

        <a href="../index.php" class="back-home">
            ← Back to Home
        </a>

    </div>

</div>

</body>
</html>
