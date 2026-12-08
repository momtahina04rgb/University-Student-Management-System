<?php
require_once __DIR__.'/config/config.php'; require_login();
$u=current_user(); $role=$u['role'];
if ($role==='student') go('student/dashboard.php');
if ($role==='teacher') go('teacher/dashboard.php');
if ($role==='admin') go('admin/dashboard.php');
http_response_code(403); exit('Unknown account role.');
