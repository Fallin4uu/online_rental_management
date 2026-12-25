<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('signup.html');
}

$username = post('username');
$email = post('email');
$password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

if (!preg_match('/^\w{3,50}$/', $username)) {
    redirect('signup.html?status=username');
}
if (post('firstname') === '' || mb_strlen(post('firstname')) > 100 || mb_strlen(post('lastname')) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
    redirect('signup.html?status=missing');
}
if (strlen($password) < 8) {
    redirect('signup.html?status=short');
}
if ($password !== ($_POST['password2'] ?? '')) {
    redirect('signup.html?status=mismatch');
}
if (query('SELECT id FROM login WHERE email = ? OR username = ?', [$email, $username])) {
    redirect('signup.html?status=exists');
}

query('INSERT INTO login (username, firstname, lastname, email, password) VALUES (?, ?, ?, ?, ?)', [$username, post('firstname'), post('lastname'), $email, password_hash($password, PASSWORD_DEFAULT)]);
redirect('login.html?status=registered');
