<?php
require_once __DIR__.'/config/config.php';
$error=''; $success='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    check_csrf();
    $role=$_POST['role']??''; $personId=trim($_POST['person_id']??''); $email=trim($_POST['email']??'');
    $username=trim($_POST['username']??''); $password=$_POST['password']??'';
    if (!in_array($role,['student','teacher'],true)) $error='Choose Student or Teacher.';
    elseif (!filter_var($email,FILTER_VALIDATE_EMAIL)) $error='Enter a valid email.';
    elseif (strlen($password)<8) $error='Password must be at least 8 characters.';
    elseif (!preg_match('/^[A-Za-z0-9_.-]{4,50}$/',$username)) $error='Username must be 4–50 letters, numbers, dots, dashes or underscores.';
    else {
        try {
            if ($role==='student') {
                $q=db()->prepare('SELECT Student_ID AS person_id, Email AS email FROM student WHERE Student_ID=? AND LOWER(Email)=LOWER(?)');
            } else {
                $q=db()->prepare('SELECT CAST(Teacher_ID AS CHAR) AS person_id, Email AS email FROM teacher WHERE CAST(Teacher_ID AS CHAR)=? AND LOWER(Email)=LOWER(?)');
            }
            $q->execute([$personId,$email]); $person=$q->fetch();
            if (!$person) $error='The ID and email do not match an existing university record. Contact the administrator if your record is missing.';
            else {
                $q=db()->prepare('SELECT id FROM users WHERE username=? OR (student_id IS NOT NULL AND student_id=?) OR (teacher_id IS NOT NULL AND teacher_id=?)');
                $q->execute([$username,$role==='student'?$personId:null,$role==='teacher'?$personId:null]);
                if ($q->fetch()) $error='This username or ID already has an account.';
                else {
                    $sql='INSERT INTO users (username,password_hash,role,student_id,teacher_id) VALUES (?,?,?,?,?)';
                    db()->prepare($sql)->execute([$username,password_hash($password,PASSWORD_DEFAULT),$role,$role==='student'?$personId:null,$role==='teacher'?$personId:null]);
                    $success='Registration successful. You can now sign in.';
                }
            }
        } catch (PDOException $ex) { $error='Could not complete registration. Please check the database setup.'; }
    }
}
$pageTitle='Register'; require __DIR__.'/includes/header.php'; ?>
<section class="auth-wrap"><form class="auth-card" method="post"><span class="eyebrow">JOIN THE PORTAL</span><h1>Create account</h1><p class="muted">Your ID and email must already exist in the university database.</p><?php if($error): ?><div class="alert"><?=e($error)?></div><?php endif; ?><?php if($success): ?><div class="success"><?=e($success)?> <a href="login.php">Login</a></div><?php endif; ?><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Account type<select name="role" required><option value="">Select role</option><option value="student">Student</option><option value="teacher">Teacher</option></select></label><label>Student ID / Teacher ID<input name="person_id" required></label><label>University email<input type="email" name="email" required></label><label>Username<input name="username" required minlength="4" maxlength="50"></label><label>Password (minimum 8 characters)<input type="password" name="password" required minlength="8"></label><button class="btn full">Register</button><p class="form-foot">Already registered? <a href="login.php">Login</a></p></form></section>
<?php require __DIR__.'/includes/footer.php'; ?>
