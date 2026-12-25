<?php
include 'connection.php';
$username = require_login();

if (form_sent('listings.php')) {
    $id = (int) post('delete');
    if (query('SELECT id FROM listings WHERE id = ? AND username = ?', [$id, $username])) {
        delete_listing($id);
        flash('The listing was deleted.');
    }
    redirect('listings.php');
}

$listings = query(LISTING_SQL . ' WHERE l.username = ? ORDER BY l.id DESC', [$username]);
page_start('My Listings');
?>
<p><a class="button" href="addlisting.php">+ Add New Listing</a></p>
<?php if (!$listings): ?><p>You have no listings yet. Press the button above to add your first one.</p><?php endif; ?>
<?php foreach ($listings as $listing): ?>
    <div class="row">
        <img src="<?= h($listing['img_url'] ?: "images/{$listing['category']}.svg") ?>" alt="">
        <div class="grow">
            <h3><a href="viewlisting.php?id=<?= $listing['id'] ?>"><?= h($listing['title']) ?></a> <span class="badge <?= $listing['status'] ?>"><?= $listing['status'] ?></span></h3>
            <p><?= money($listing['price']) ?> / <?= $listing['price_per'] ?></p>
        </div>
        <a class="button" href="editlisting.php?id=<?= $listing['id'] ?>">Edit</a>
        <form method="post" onsubmit="return confirm('Delete this listing with its photos and bookings? This cannot be undone.');">
            <?= csrf_field() ?>
            <button class="danger" name="delete" value="<?= $listing['id'] ?>">Delete</button>
        </form>
    </div>
<?php endforeach; ?>
<?php page_end();
