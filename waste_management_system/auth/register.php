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
    header("Location: ../index.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!verifyCSRFToken()) {
        $error = "Invalid form submission. Please try again.";
    } else {

        $name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if ($name === "" || $email === "" || $phone === ""
            || $password === "" || $confirm === "") {

            $error = "Please fill in all fields.";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $error = "Please enter a valid email address.";

        } elseif (!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {

            $error = "Please enter a valid phone number.";

        } elseif (strlen($password) < 8) {

            $error = "Password must contain at least 8 characters.";

        } elseif ($password !== $confirm) {

            $error = "Passwords do not match.";

        } else {

            try {

                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $sql = "INSERT INTO users
                    (full_name, email, phone, password, role)
                    VALUES (?, ?, ?, ?, 'resident')";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    $name,
                    $email,
                    $phone,
                    $hashedPassword
                ]);

                $success = "Registration successful! You can now login.";

            } catch (PDOException $e) {

                if ($e->getCode() == 23000) {
                    $error = "This email is already registered.";
                } else {
                    error_log($e->getMessage());
                    $error = "Registration failed. Please try again.";
                }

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

<title>Register | EcoSodo</title>

<link rel="stylesheet" href="../assets/auth.css">

</head>

<body>

<div class="auth-container">

    <div class="auth-left">

        <h1>Join EcoSodo</h1>

        <p>
            Together, we can make Wolaita Sodo
            cleaner, greener and healthier.
        </p>

        <div class="auth-icon">♻</div>

    </div>

    <div class="auth-right">

       
          
            <h2>Create Account</h2>

        <p class="subtitle">Register as a resident</p>

        <?php if ($error): ?>

            <div class="error-message">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>

        <?php if ($success): ?>

            <div class="success-message">
                <?= htmlspecialchars($success) ?>
                <a href="login.php<?= htmlspecialchars($nextParam) ?>">Login here</a>
            </div>

        <?php endif; ?>

        <form method="POST">

            <input type="hidden" name="next" value="<?= htmlspecialchars($next) ?>">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= htmlspecialchars(generateCSRFToken()) ?>">

            <label>Full Name</label>

            <input type="text"
                   name="full_name"
                   placeholder="Enter your full name"
                   maxlength="100"
                   required>

            <label>Email Address</label>

            <input type="email"
                   name="email"
                   placeholder="example@gmail.com"
                   maxlength="100"
                   required>

            <label>Phone Number</label>

            <input type="tel"
                   name="phone"
                   placeholder="Enter phone number"
                   maxlength="20"
                   required>

            <label>Password</label>

            <input type="password"
                   name="password"
                   placeholder="Minimum 8 characters"
                   minlength="8"
                   required>

            <label>Confirm Password</label>

            <input type="password"
                   name="confirm_password"
                   placeholder="Confirm your password"
                   required>

            <button type="submit">
                Create Account
            </button>

        </form>

        <p class="auth-footer">
            Already have an account?
            <a href="login.php<?= htmlspecialchars($nextParam) ?>">Login</a>
        </p>

        <a href="../index.php" class="back-home">
            ← Back to Home
        </a>

    </div>

</div>

</body>
</html>
