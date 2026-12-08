<?php
require_once __DIR__.'/config/config.php';
if (current_user()) go('dashboard.php');
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    check_csrf();
    $username=trim($_POST['username']??''); $password=$_POST['password']??'';
    $stmt=db()->prepare('SELECT id, username, password_hash, role, student_id, teacher_id FROM users WHERE username=? LIMIT 1');
    $stmt->execute([$username]); $user=$stmt->fetch();
    if ($user && password_verify($password,$user['password_hash'])) {
        session_regenerate_id(true); unset($user['password_hash']); $_SESSION['user']=$user; go('dashboard.php');
    }
    $error='Incorrect username or password.';
}
$pageTitle='Login'; require __DIR__.'/includes/header.php'; ?>
<section class="auth-wrap"><form class="auth-card" method="post"><span class="eyebrow">WELCOME BACK</span><h1>Sign in</h1><p class="muted">Use your registered USMS account.</p><?php if($error): ?><div class="alert"><?=e($error)?></div><?php endif; ?><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Username<input name="username" required autocomplete="username"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button class="btn full">Login</button><p class="form-foot">New here? <a href="register.php">Create an account</a></p></form></section>
<?php require __DIR__.'/includes/footer.php'; ?>
