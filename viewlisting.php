<?php
include 'connection.php';

$id = (int) get('id');
$self = "viewlisting.php?id=$id";
$listing = query('SELECT l.*, u.firstname FROM listings l JOIN login u ON u.username = l.username WHERE l.id = ?', [$id])[0] ?? null;
$is_owner = $listing && $listing['username'] === (user()['username'] ?? null);
// Listings waiting for approval are visible only to their owner and to admins
if (!$listing || ($listing['status'] !== 'approved' && !$is_owner && !is_admin())) {
    http_response_code(404);
    page_start('Listing not found');
    echo '<p><a href="browse.php">See all listings</a></p>';
    page_end();
    exit;
}

$error = '';
if (form_sent($self)) {
    $username = require_login();
    $start = DateTimeImmutable::createFromFormat('!Y-m-d', post('start_date'));
    $end = DateTimeImmutable::createFromFormat('!Y-m-d', post('end_date'));
    if ($is_owner || $listing['status'] !== 'approved') {
        $error = 'You cannot book this listing.';
    } elseif (!$start || !$end || $start < new DateTimeImmutable('today') || $end < $start || $end > $start->modify('+2 years')) {
        $error = 'Please choose a first day from today on, and a last day after it.';
    } else {
        // Lock the listing, so two people can't request the same days at the same moment
        $con->begin_transaction();
        query('SELECT id FROM listings WHERE id = ? FOR UPDATE', [$id]);
        $dates = [$end->format('Y-m-d'), $start->format('Y-m-d')];
        $taken = query("SELECT id FROM bookings WHERE listing_id = ? AND start_date <= ? AND end_date >= ? AND (status = 'confirmed' OR (status = 'pending' AND username = ?))", [$id, ...$dates, $username]);
        if ($taken) {
            $error = 'Those days are already booked. Please choose others.';
        } else {
            $days = $start->diff($end)->days + 1;
            $total = round($listing['price'] * ($listing['price_per'] === 'month' ? $days / 30 : $days), 2);
            query('INSERT INTO bookings (listing_id, username, start_date, end_date, total, note) VALUES (?, ?, ?, ?, ?, ?)', [$id, $username, $start->format('Y-m-d'), $end->format('Y-m-d'), $total, mb_substr(post('note'), 0, 1000)]);
        }
        $con->commit();
        if (!$taken) {
            notify($listing['username'], 'New booking request', "$username wants to rent \"{$listing['title']}\" from {$start->format('Y-m-d')} to {$end->format('Y-m-d')}. Log in to answer.");
            flash('Your booking request was sent. The owner will confirm or decline it.');
            redirect('rentals.php');
        }
    }
}

$images = query('SELECT img_url FROM img_multiple WHERE listing_id = ? ORDER BY id', [$id]);
$booked = query("SELECT start_date, end_date FROM bookings WHERE listing_id = ? AND status = 'confirmed' AND end_date >= CURDATE() ORDER BY start_date", [$id]);
page_start($listing['title']);
?>
<?php if ($error): ?><p class="notice notice-error" role="alert"><?= h($error) ?></p><?php endif; ?>
<?php if ($listing['status'] !== 'approved'): ?><p class="notice">This listing is <?= $listing['status'] ?> and not public.</p><?php endif; ?>
<div class="images">
    <?php foreach ($images ?: [['img_url' => "images/{$listing['category']}.svg"]] as $image): ?>
        <img src="<?= h($image['img_url']) ?>" alt="<?= h($listing['title']) ?>">
    <?php endforeach; ?>
</div>
<p class="price"><?= money($listing['price']) ?> / <?= $listing['price_per'] ?></p>
<p><?= CATEGORIES[$listing['category']] ?> in <?= h($listing['location']) ?>. Posted by <?= h($listing['firstname']) ?> on <?= date('F j, Y', strtotime($listing['time'])) ?>.</p>
<p><?= nl2br(h($listing['description'])) ?></p>
<?php if ($booked): ?>
    <h3>Already booked</h3>
    <ul>
        <?php foreach ($booked as $period): ?>
            <li><?= date('M j, Y', strtotime($period['start_date'])) ?> to <?= date('M j, Y', strtotime($period['end_date'])) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php if ($is_owner): ?>
    <p><a class="button" href="editlisting.php?id=<?= $id ?>">Edit Listing</a></p>
<?php elseif (!user()): ?>
    <p><a class="button" href="login.html">Log in to book</a></p>
<?php elseif ($listing['status'] === 'approved'): ?>
    <h2>Book this rental</h2>
    <form method="post" class="form">
        <?= csrf_field() ?>
        <label>First day <input type="date" name="start_date" min="<?= date('Y-m-d') ?>" value="<?= h(post('start_date')) ?>" required></label>
        <label>Last day <input type="date" name="end_date" min="<?= date('Y-m-d') ?>" value="<?= h(post('end_date')) ?>" required></label>
        <label>Message to the owner (optional) <textarea name="note" rows="3" maxlength="1000"><?= h(post('note')) ?></textarea></label>
        <button>Request Booking</button>
    </form>
<?php endif; ?>
<?php page_end();
