<?php
// Saves the contact form (contact.html). Admins read the messages in admin.php.
include 'connection.php';

if (post('name') === '' || !filter_var(post('email'), FILTER_VALIDATE_EMAIL) || strlen(post('email')) > 100 || post('message') === '') {
    redirect('contact.html?status=missing');
}
query('INSERT INTO messages (name, email, message) VALUES (?, ?, ?)', [mb_substr(post('name'), 0, 100), post('email'), mb_substr(post('message'), 0, 5000)]);
redirect('contact.html?status=sent');
