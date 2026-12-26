<?php
include 'connection.php';
$username = require_login();
if (!is_admin()) {
    redirect('dashboard.php');
}

if (form_sent('admin.php')) {
    $id = (int) post('id');
    switch (post('action')) {
        case 'approve':
        case 'reject':
            $status = post('action') === 'approve' ? 'approved' : 'rejected';
            query('UPDATE listings SET status = ? WHERE id = ?', [$status, $id]);
            flash("The listing was $status.");
            break;
        case 'delete_listing':
            delete_listing($id);
            flash('The listing was deleted.');
            break;
        case 'delete_user':
            $target = query("SELECT username FROM login WHERE id = ? AND role <> 'admin'", [$id])[0]['username'] ?? null;
            if ($target) {
                array_map('delete_listing', array_column(query('SELECT id FROM listings WHERE username = ?', [$target]), 'id'));
                query('DELETE FROM login WHERE id = ?', [$id]);
                flash('The user was deleted.');
            }
            break;
        case 'delete_message':
            query('DELETE FROM messages WHERE id = ?', [$id]);
            flash('The message was deleted.');
    }
    redirect('admin.php');
}

/** A small form with one button per action, for example ['approve' => 'Approve']. */
function admin_buttons($id, array $actions): string
{
    $html = '<form method="post" onsubmit="return !event.submitter.value.startsWith(\'delete\') || confirm(\'Delete this for good?\');">' . csrf_field() . '<input type="hidden" name="id" value="' . $id . '">';
    foreach ($actions as $action => $label) {
        $html .= '<button name="action" value="' . $action . '"' . ($action === 'approve' ? '' : ' class="danger"') . '>' . $label . '</button> ';
    }
    return $html . '</form>';
}

$listings = query("SELECT * FROM listings ORDER BY status = 'pending' DESC, id DESC");
$users = query('SELECT * FROM login ORDER BY id DESC');
$messages = query('SELECT * FROM messages ORDER BY id DESC');
page_start('Admin Panel');
?>
<h2>Listings (<?= count($listings) ?>)</h2>
<?php foreach ($listings as $listing): ?>
    <div class="row">
        <div class="grow">
            <h3><a href="viewlisting.php?id=<?= $listing['id'] ?>"><?= h($listing['title']) ?></a> <span class="badge <?= $listing['status'] ?>"><?= $listing['status'] ?></span></h3>
            <p><?= h($listing['username']) ?>, <?= money($listing['price']) ?> / <?= $listing['price_per'] ?></p>
        </div>
        <?= admin_buttons($listing['id'], array_diff_key(['approve' => 'Approve', 'reject' => 'Reject', 'delete_listing' => 'Delete'], [['approved' => 'approve', 'rejected' => 'reject'][$listing['status']] ?? '' => 1])) ?>
    </div>
<?php endforeach; ?>
<h2>Users (<?= count($users) ?>)</h2>
<?php foreach ($users as $user): ?>
    <div class="row">
        <div class="grow"><strong><?= h($user['username']) ?></strong> (<?= h("{$user['firstname']} {$user['lastname']}") ?>, <?= h($user['email']) ?>)</div>
        <?= $user['role'] === 'admin' ? '<span class="badge">admin</span>' : admin_buttons($user['id'], ['delete_user' => 'Delete']) ?>
    </div>
<?php endforeach; ?>
<h2>Messages (<?= count($messages) ?>)</h2>
<?php foreach ($messages as $message): ?>
    <div class="row">
        <div class="grow">
            <strong><?= h($message['name']) ?></strong>, <a href="mailto:<?= h($message['email']) ?>"><?= h($message['email']) ?></a>, <?= date('M j, Y', strtotime($message['time'])) ?>
            <p><?= nl2br(h($message['message'])) ?></p>
        </div>
        <?= admin_buttons($message['id'], ['delete_message' => 'Delete']) ?>
    </div>
<?php endforeach; ?>
<?php page_end();
