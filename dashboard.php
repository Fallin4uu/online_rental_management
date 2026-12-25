<?php
include 'connection.php';
$username = require_login();
$requests = query("SELECT COUNT(*) AS n FROM bookings b JOIN listings l ON l.id = b.listing_id WHERE l.username = ? AND b.status = 'pending'", [$username])[0]['n'];
page_start('Dashboard');
?>
<h2>Welcome, <?= h(user()['firstname']) ?>!</h2>
<p><strong>Username:</strong> <?= h($username) ?><br><strong>Email:</strong> <?= h(user()['email']) ?></p>
<div class="actions">
    <a href="listings.php"><h3>Manage Listings</h3>Add, change or remove what you rent out.</a>
    <a href="rentals.php"><h3>Rentals</h3><?= $requests ? "$requests booking request(s) waiting for you." : 'See your bookings and booking requests.' ?></a>
    <a href="browse.php"><h3>Browse</h3>Find properties, vehicles or equipment.</a>
    <a href="profile.php"><h3>Update Profile</h3>Keep your account details up to date.</a>
    <a href="contact.html"><h3>Support</h3>Need help? Send us a message.</a>
</div>
<h2>Newest Listings</h2>
<?= listing_cards(query(LISTING_SQL . " WHERE l.status = 'approved' ORDER BY l.id DESC LIMIT 6")) ?>
<?php page_end();
