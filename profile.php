<?php
include 'connection.php';
$username = require_login();
$user = user();
$error = '';

if (form_sent('profile.php')) {
    $current = is_string($_POST['current_password'] ?? null) ? $_POST['current_password'] : '';
    $new = is_string($_POST['new_password'] ?? null) ? $_POST['new_password'] : '';
    foreach (['firstname', 'lastname', 'email'] as $field) {
        $user[$field] = post($field);
    }
    if (!password_verify($current, $user['password'])) {
        $error = 'Your current password is wrong.';
    } elseif ($user['firstname'] === '' || mb_strlen($user['firstname']) > 100 || mb_strlen($user['lastname']) > 100 || !filter_var($user['email'], FILTER_VALIDATE_EMAIL) || strlen($user['email']) > 100) {
        $error = 'Please enter your name and a valid email address.';
    } elseif (query('SELECT id FROM login WHERE email = ? AND username <> ?', [$user['email'], $username])) {
        $error = 'Another account already uses that email address.';
    } elseif ($new !== '' && strlen($new) < 8) {
        $error = 'Please use a new password with at least 8 characters.';
    } else {
        query('UPDATE login SET firstname = ?, lastname = ?, email = ?, password = ? WHERE username = ?', [$user['firstname'], $user['lastname'], $user['email'], $new === '' ? $user['password'] : password_hash($new, PASSWORD_DEFAULT), $username]);
        flash('Your profile was saved.');
        redirect('profile.php');
    }
}
page_start('Profile');
?>
<?php if ($error): ?><p class="notice notice-error" role="alert"><?= h($error) ?></p><?php endif; ?>
<form method="post" class="form">
    <?= csrf_field() ?>
    <p><strong>Username:</strong> <?= h($username) ?></p>
    <label>First Name <input type="text" name="firstname" maxlength="100" value="<?= h($user['firstname']) ?>" required></label>
    <label>Last Name <input type="text" name="lastname" maxlength="100" value="<?= h($user['lastname']) ?>"></label>
    <label>Email <input type="email" name="email" maxlength="100" value="<?= h($user['email']) ?>" required></label>
    <label>New Password (leave empty to keep the old one) <input type="password" name="new_password" minlength="8" autocomplete="new-password"></label>
    <label>Current Password (needed to save) <input type="password" name="current_password" autocomplete="current-password" required></label>
    <button>Save Profile</button>
</form>
<?php page_end();
