<?php
require_once __DIR__ . '/config/config.php';
require_login();

$user = current_user();
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    try {
        $pdo = db();
        $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = ?");
        $stmt->execute([$user['id']]);
        $account = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$account || !password_verify($current, $account['password_hash'])) {
            $error = 'Current password is incorrect.';
        } elseif (strlen($new) < 8) {
            $error = 'New password must be at least 8 characters.';
        } elseif ($new !== $confirm) {
            $error = 'New passwords do not match.';
        } else {
            $hash = password_hash($new, PASSWORD_DEFAULT);
            $update = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
            $update->execute([$hash, $user['id']]);
            $message = 'Password changed successfully.';
        }
    } catch (PDOException $e) {
        $error = 'Database error. Please check your database connection.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Change Password - USMS</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
.change-password-card{max-width:460px;margin:55px auto;padding:30px;background:#fff;border-radius:14px;box-shadow:0 5px 24px rgba(0,0,0,.10)}
.change-password-card h2{margin-top:0}
.change-password-card label{display:block;margin:14px 0 6px;font-weight:600}
.change-password-card input{width:100%;box-sizing:border-box;padding:12px;border:1px solid #ccd2dc;border-radius:8px}
.change-password-card button{width:100%;margin-top:20px;padding:12px;border:0;border-radius:8px;background:#3157a4;color:white;cursor:pointer}
.change-password-message{color:#16803c}
.change-password-error{color:#c62828}
.change-password-back{display:inline-block;margin-top:18px}
</style>
</head>
<body>
<main class="change-password-card">
<h2>Change Password</h2>
<p>Enter your current password and choose a new password.</p>
<?php if ($message !== ''): ?>
<p class="change-password-message"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<?php if ($error !== ''): ?>
<p class="change-password-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<form method="POST" action="">
<label for="current_password">Current Password</label>
<input id="current_password" type="password" name="current_password" required autocomplete="current-password">
<label for="new_password">New Password</label>
<input id="new_password" type="password" name="new_password" required minlength="8" autocomplete="new-password">
<label for="confirm_password">Confirm New Password</label>
<input id="confirm_password" type="password" name="confirm_password" required minlength="8" autocomplete="new-password">
<button type="submit">Update Password</button>
</form>
<a class="change-password-back" href="dashboard.php">Back to Dashboard</a>
</main>
</body>
</html>
