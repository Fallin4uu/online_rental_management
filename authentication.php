<?php
include 'connection.php';

$user = query('SELECT username, password FROM login WHERE email = ? OR username = ?', [post('username_email'), post('username_email')])[0] ?? null;
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$user || !password_verify((string) (is_string($_POST['password'] ?? null) ? $_POST['password'] : ''), $user['password'])) {
    redirect('login.html?status=invalid');
}

session_regenerate_id(true);
$_SESSION['username'] = $user['username'];
redirect('dashboard.php');
