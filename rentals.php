<?php
include 'connection.php';
$username = require_login();

if (form_sent('rentals.php')) {
    $booking = query('SELECT b.*, l.title, l.username AS owner FROM bookings b JOIN listings l ON l.id = b.listing_id WHERE b.id = ?', [(int) post('id')])[0] ?? null;
    $status = ['confirm' => 'confirmed', 'decline' => 'declined', 'cancel' => 'cancelled'][post('action')] ?? '';
    $is_owner = $booking && $booking['owner'] === $username;
    $is_renter = $booking && $booking['username'] === $username;
    // The owner answers a waiting request. Either side can cancel a booking that has not started.
    $allowed = $status === 'cancelled'
        ? ($is_owner || $is_renter) && ($booking['status'] === 'pending' || ($booking['status'] === 'confirmed' && $booking['start_date'] > date('Y-m-d')))
        : $status && $is_owner && $booking['status'] === 'pending';
    if ($allowed) {
        $con->begin_transaction();
        query('SELECT id FROM listings WHERE id = ? FOR UPDATE', [$booking['listing_id']]);
        if ($status === 'confirmed' && query("SELECT id FROM bookings WHERE listing_id = ? AND status = 'confirmed' AND start_date <= ? AND end_date >= ?", [$booking['listing_id'], $booking['end_date'], $booking['start_date']])) {
            $allowed = false;
        } else {
            query('UPDATE bookings SET status = ? WHERE id = ?', [$status, $booking['id']]);
        }
        $con->commit();
    }
    if ($allowed) {
        notify($is_owner ? $booking['username'] : $booking['owner'], "Booking $status", "The booking of \"{$booking['title']}\" from {$booking['start_date']} to {$booking['end_date']} was $status.");
        flash("The booking was $status.");
    } else {
        flash('That booking could not be changed. Another booking may already use those days.', 'error');
    }
    redirect('rentals.php');
}

$sql = 'SELECT b.*, l.title, p.firstname, p.email FROM bookings b JOIN listings l ON l.id = b.listing_id JOIN login p ON p.username = ';
$groups = [
    'Requests for My Listings' => query($sql . "b.username WHERE l.username = ? ORDER BY b.status = 'pending' DESC, b.id DESC", [$username]),
    'My Bookings' => query($sql . 'l.username WHERE b.username = ? ORDER BY b.id DESC', [$username]),
];
page_start('Rentals');
foreach ($groups as $title => $bookings): ?>
    <h2><?= $title ?></h2>
    <?php if (!$bookings): ?><p>Nothing here yet.</p><?php endif; ?>
    <?php foreach ($bookings as $booking): ?>
        <div class="row">
            <div class="grow">
                <h3><a href="viewlisting.php?id=<?= $booking['listing_id'] ?>"><?= h($booking['title']) ?></a> <span class="badge <?= $booking['status'] ?>"><?= $booking['status'] ?></span></h3>
                <p><?= date('M j, Y', strtotime($booking['start_date'])) ?> to <?= date('M j, Y', strtotime($booking['end_date'])) ?>, total <?= money($booking['total']) ?></p>
                <p><?= $title === 'My Bookings' ? 'Owner' : 'Renter' ?>: <?= h($booking['firstname']) ?>
                    <?php if ($booking['status'] === 'confirmed'): ?>, <a href="mailto:<?= h($booking['email']) ?>"><?= h($booking['email']) ?></a><?php endif; ?></p>
                <?php if ($booking['note'] !== ''): ?><p><em><?= nl2br(h($booking['note'])) ?></em></p><?php endif; ?>
            </div>
            <form method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= $booking['id'] ?>">
                <?php if ($title !== 'My Bookings' && $booking['status'] === 'pending'): ?>
                    <button name="action" value="confirm">Confirm</button>
                    <button name="action" value="decline" class="danger">Decline</button>
                <?php elseif ($booking['status'] === 'pending' || ($booking['status'] === 'confirmed' && $booking['start_date'] > date('Y-m-d'))): ?>
                    <button name="action" value="cancel" class="danger">Cancel</button>
                <?php endif; ?>
            </form>
        </div>
    <?php endforeach;
endforeach;
page_end();
