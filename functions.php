<?php
const CATEGORIES = ['property' => 'Property', 'vehicle' => 'Vehicle', 'equipment' => 'Equipment'];

/** Escapes text for HTML. */
function h($text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

function redirect(string $to): never
{
    header("Location: $to");
    exit;
}

/** Trimmed text from a form, or from the address bar with get(). Never fails on odd input. */
function post(string $name): string
{
    return is_string($_POST[$name] ?? null) ? trim($_POST[$name]) : '';
}

function get(string $name): string
{
    return is_string($_GET[$name] ?? null) ? trim($_GET[$name]) : '';
}

/** Runs a prepared query. Returns the rows of a SELECT, or an empty list. */
function query(string $sql, array $params = []): array
{
    global $con;
    $result = $con->execute_query($sql, $params);
    return $result instanceof mysqli_result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

/** The signed-in user's row, or null. Read from the database, so a deleted account stops working at once. */
function user(): ?array
{
    static $user = false;
    if ($user === false) {
        $user = isset($_SESSION['username']) ? (query('SELECT * FROM login WHERE username = ?', [$_SESSION['username']])[0] ?? null) : null;
    }
    return $user;
}

function is_admin(): bool
{
    return (user()['role'] ?? '') === 'admin';
}

/** Only signed-in people may continue. Returns their username. */
function require_login(): string
{
    if (!user()) {
        redirect('login.html');
    }
    return user()['username'];
}

function flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = [$type, $message];
}

/** Hidden field that proves a form was sent from this website. */
function csrf_field(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

/** True when a genuine form was submitted. A form without a valid token goes back to $back. */
function form_sent(string $back): bool
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return false;
    }
    if (!hash_equals($_SESSION['csrf'] ?? '-', post('csrf'))) {
        flash('Your session expired. Please try again.', 'error');
        redirect($back);
    }
    return true;
}

function money($amount): string
{
    return '৳' . number_format((float) $amount);
}

function options(array $choices, string $selected): string
{
    $html = '';
    foreach ($choices as $value => $label) {
        $html .= '<option value="' . h($value) . '"' . ($value === $selected ? ' selected' : '') . '>' . h($label) . '</option>';
    }
    return $html;
}

/** Sends an email when a sender address is configured (MAIL_FROM). The website works the same without it. */
function notify(string $username, string $subject, string $message): void
{
    $from = getenv('MAIL_FROM');
    $to = query('SELECT email FROM login WHERE username = ?', [$username])[0]['email'] ?? '';
    if ($from && $to && !@mail($to, $subject, $message, ['From' => $from, 'Content-Type' => 'text/plain; charset=UTF-8'])) {
        error_log('An email could not be sent. Check the mail settings in php.ini.');
    }
}

/** Saves the photos chosen in the "images[]" field. Returns [paths, error]. */
function save_images(): array
{
    $files = $_FILES['images'] ?? null;
    $paths = [];
    foreach (is_array($files['tmp_name'] ?? null) ? $files['tmp_name'] : [] as $i => $tmp) {
        if ($files['error'][$i] === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        // Decide by the file's contents, never by the name the visitor gave it
        $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif'];
        $extension = $files['error'][$i] === UPLOAD_ERR_OK && $files['size'][$i] <= 5 * 1024 * 1024 ? ($types[@getimagesize($tmp)[2] ?? 0] ?? null) : null;
        $path = 'images/uploads/' . bin2hex(random_bytes(16)) . ".$extension";
        if (!$extension || count($paths) >= 8 || !move_uploaded_file($tmp, __DIR__ . "/$path")) {
            array_map('delete_image', $paths);
            return [[], 'Please choose up to 8 JPG, PNG or GIF photos, each smaller than 5 MB.'];
        }
        $paths[] = $path;
    }
    return [$paths, ''];
}

function delete_image(string $path): void
{
    $file = __DIR__ . '/images/uploads/' . basename($path);
    if (str_starts_with($path, 'images/uploads/') && is_file($file)) {
        unlink($file);
    }
}

/** Deletes a listing with its photos and bookings. */
function delete_listing(int $id): void
{
    $images = query('SELECT img_url FROM img_multiple WHERE listing_id = ?', [$id]);
    query('DELETE FROM listings WHERE id = ?', [$id]);
    array_map('delete_image', array_column($images, 'img_url'));
}

/** SELECT for listing cards. The first photo is the cover. */
const LISTING_SQL = 'SELECT l.*, (SELECT img_url FROM img_multiple WHERE listing_id = l.id ORDER BY id LIMIT 1) AS img_url FROM listings l';

function listing_cards(array $listings): string
{
    if (!$listings) {
        return '<p>No listings found.</p>';
    }
    $html = '<div class="cards">';
    foreach ($listings as $listing) {
        $html .= '<article class="card"><img src="' . h($listing['img_url'] ?: 'images/' . $listing['category'] . '.svg') . '" alt="" loading="lazy"><div class="details">
            <h3>' . h($listing['title']) . '</h3><p>' . CATEGORIES[$listing['category']] . ' in ' . h($listing['location']) . '</p>
            <p class="price">' . money($listing['price']) . ' / ' . $listing['price_per'] . '</p>
            <a class="button" href="viewlisting.php?id=' . $listing['id'] . '">View Details</a></div></article>';
    }
    return $html . '</div>';
}

function page_start(string $title): void
{
    $links = ['home.html' => 'Home', 'browse.php' => 'Browse'];
    $links += user()
        ? ['dashboard.php' => 'Dashboard', 'listings.php' => 'My Listings', 'rentals.php' => 'Rentals', 'profile.php' => 'Profile'] + (is_admin() ? ['admin.php' => 'Admin'] : []) + ['contact.html' => 'Support', 'logout.php' => 'Logout']
        : ['contact.html' => 'Contact', 'login.html' => 'Login / Register'];
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>' . h($title) . ' - Rental NUB</title><link rel="stylesheet" href="app.css"></head><body>
        <header><h1>' . h($title) . '</h1></header><nav>';
    foreach ($links as $file => $label) {
        echo '<a href="' . $file . '"' . ($file === basename($_SERVER['SCRIPT_NAME']) ? ' class="active"' : '') . '>' . $label . '</a>';
    }
    echo '</nav><main class="container">';
    if (isset($_SESSION['flash'])) {
        [$type, $message] = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<p class="notice notice-' . $type . '" role="status">' . h($message) . '</p>';
    }
}

function page_end(): void
{
    echo '</main><footer><p>&copy; ' . date('Y') . ' Rental NUB. <a href="privacy.html">Privacy</a> <a href="terms.html">Terms</a> <a href="faq.html">FAQ</a></p></footer></body></html>';
}
