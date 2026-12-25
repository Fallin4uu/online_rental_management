<?php
include 'connection.php';

// Every filter is optional
$where = ["l.status = 'approved'"];
$params = [];
if (get('q') !== '') {
    $where[] = '(l.title LIKE ? OR l.description LIKE ?)';
    array_push($params, '%' . get('q') . '%', '%' . get('q') . '%');
}
if (get('location') !== '') {
    $where[] = 'l.location LIKE ?';
    $params[] = '%' . get('location') . '%';
}
if (isset(CATEGORIES[get('category')])) {
    $where[] = 'l.category = ?';
    $params[] = get('category');
}
foreach (['min' => '>=', 'max' => '<='] as $name => $sign) {
    if (is_numeric(get($name))) {
        $where[] = "l.price $sign ?";
        $params[] = get($name);
    }
}
$listings = query(LISTING_SQL . ' WHERE ' . implode(' AND ', $where) . ' ORDER BY l.id DESC LIMIT 100', $params);
page_start('Browse Rentals');
?>
<form method="get" class="filters">
    <label>Search <input type="search" name="q" value="<?= h(get('q')) ?>"></label>
    <label>Category <select name="category"><?= options(['all' => 'All Categories'] + CATEGORIES, get('category')) ?></select></label>
    <label>Location <input type="text" name="location" value="<?= h(get('location')) ?>"></label>
    <label>Lowest price <input type="number" name="min" min="0" value="<?= h(get('min')) ?>"></label>
    <label>Highest price <input type="number" name="max" min="0" value="<?= h(get('max')) ?>"></label>
    <button>Search</button>
</form>
<?= listing_cards($listings) ?>
<?php page_end();
