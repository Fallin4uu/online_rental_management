<?php
// The form shared by addlisting.php and editlisting.php. Those pages set $listing (empty for a new one).
$id = (int) ($listing['id'] ?? 0);
$self = $id ? "editlisting.php?id=$id" : 'addlisting.php';
$error = '';

if (form_sent($self)) {
    if (post('delete_image') !== '') {
        $image = query('SELECT id, img_url FROM img_multiple WHERE id = ? AND listing_id = ?', [(int) post('delete_image'), $id])[0] ?? null;
        if ($image) {
            query('DELETE FROM img_multiple WHERE id = ?', [$image['id']]);
            delete_image($image['img_url']);
            flash('The photo was removed.');
        }
        redirect($self);
    }

    foreach (['title', 'category', 'location', 'description', 'price', 'price_per'] as $field) {
        $listing[$field] = post($field);
    }
    if ($listing['title'] === '' || mb_strlen($listing['title']) > 255 || $listing['location'] === '' || mb_strlen($listing['location']) > 150 || $listing['description'] === '' || mb_strlen($listing['description']) > 5000) {
        $error = 'Please fill in the title, location and description.';
    } elseif (!isset(CATEGORIES[$listing['category']]) || !in_array($listing['price_per'], ['day', 'month'], true)) {
        $error = 'Please choose a category and a price period.';
    } elseif (!is_numeric($listing['price']) || $listing['price'] <= 0 || $listing['price'] > 99999999) {
        $error = 'Please enter a valid price.';
    } else {
        [$paths, $error] = save_images();
        if (!$error && !$id && !$paths) {
            $error = 'Please add at least one photo.';
        }
    }
    if (!$error) {
        // New and changed listings wait for an admin, except the admin's own
        $status = is_admin() ? 'approved' : 'pending';
        $values = [$listing['title'], $listing['category'], $listing['location'], $listing['description'], $listing['price'], $listing['price_per'], $status];
        if ($id) {
            query('UPDATE listings SET title = ?, category = ?, location = ?, description = ?, price = ?, price_per = ?, status = ? WHERE id = ?', [...$values, $id]);
        } else {
            query('INSERT INTO listings (title, category, location, description, price, price_per, status, username) VALUES (?, ?, ?, ?, ?, ?, ?, ?)', [...$values, $username]);
            $id = $con->insert_id;
        }
        foreach ($paths as $path) {
            query('INSERT INTO img_multiple (listing_id, username, img_url) VALUES (?, ?, ?)', [$id, $listing['username'] ?? $username, $path]);
        }
        flash($status === 'approved' ? 'Your listing was saved.' : 'Your listing was saved. It becomes public after an admin approves it.');
        redirect('listings.php');
    }
}

$images = $id ? query('SELECT * FROM img_multiple WHERE listing_id = ? ORDER BY id', [$id]) : [];
page_start($id ? 'Edit Listing' : 'Add New Listing');
?>
<?php if ($error): ?><p class="notice notice-error" role="alert"><?= h($error) ?></p><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="form">
    <?= csrf_field() ?>
    <label>Listing Title <input type="text" name="title" maxlength="255" value="<?= h($listing['title'] ?? '') ?>" required></label>
    <label>Category <select name="category" required><?= options(['' => 'Choose one'] + CATEGORIES, $listing['category'] ?? '') ?></select></label>
    <label>Location <input type="text" name="location" maxlength="150" value="<?= h($listing['location'] ?? '') ?>" required></label>
    <label>Description <textarea name="description" rows="5" maxlength="5000" required><?= h($listing['description'] ?? '') ?></textarea></label>
    <label>Price (BDT) <input type="number" name="price" min="1" step="0.01" value="<?= h($listing['price'] ?? '') ?>" required></label>
    <label>Price is per <select name="price_per"><?= options(['day' => 'Day', 'month' => 'Month (30 days)'], $listing['price_per'] ?? 'day') ?></select></label>
    <label><?= $id ? 'Add Photos' : 'Photos' ?> <input type="file" name="images[]" accept="image/jpeg,image/png,image/gif" multiple <?= $id ? '' : 'required' ?>></label>
    <button>Save Listing</button>
</form>
<?php if ($images): ?>
    <h2>Photos</h2>
    <div class="images">
        <?php foreach ($images as $image): ?>
            <form method="post" onsubmit="return confirm('Remove this photo?');">
                <?= csrf_field() ?>
                <img src="<?= h($image['img_url']) ?>" alt="Photo of this listing"><br>
                <button class="danger" name="delete_image" value="<?= $image['id'] ?>">Remove</button>
            </form>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php page_end();
