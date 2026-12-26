<?php
include 'connection.php';
$username = require_login();

// People can edit only their own listings
$listing = query('SELECT * FROM listings WHERE id = ? AND username = ?', [(int) get('id'), $username])[0] ?? null;
if (!$listing) {
    flash('That listing was not found.', 'error');
    redirect('listings.php');
}
include 'listingform.php';
