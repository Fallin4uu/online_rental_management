<?php
// Saves an email address from the newsletter form on home.html
include 'connection.php';

if (!filter_var(post('email'), FILTER_VALIDATE_EMAIL) || strlen(post('email')) > 100) {
    redirect('home.html?status=missing');
}
query('INSERT IGNORE INTO subscribers (email) VALUES (?)', [post('email')]);
redirect('home.html?status=subscribed');
