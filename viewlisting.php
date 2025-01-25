<?php
// Start the session
session_start();

// Include the database connection
include('connection.php');

// Check if the user is logged in
if (!isset($_SESSION["username"]) || !isset($_SESSION["email"])) {
    header("Location: login2.html");
    exit;
}

// Get the listing ID from the URL
if (!isset($_GET['id']) || empty($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<h1>Invalid Listing ID</h1>";
    exit;
}

$listing_id = intval($_GET['id']);
$username = $_SESSION["username"];

// Fetch the listing details from the database
$sql = "SELECT l.id, l.title, l.description, l.price, l.time, u.username, 
        GROUP_CONCAT(li.img_url) AS images 
        FROM listings l
        JOIN login u ON l.username = u.username
        LEFT JOIN img_multiple li ON l.id = li.id
        WHERE l.id = ?
        GROUP BY l.id";

$stmt = $con->prepare($sql);
$stmt->bind_param("i", $listing_id);
$stmt->execute();
$result = $stmt->get_result();
$listing = $result->fetch_assoc();

if (!$listing) {
    echo "<h1>Listing not found</h1>";
    exit;
}

// Split images into an array
$images = !empty($listing['images']) ? explode(',', $listing['images']) : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Listing - <?php echo htmlspecialchars($listing['title']); ?></title>
    <link rel="stylesheet" type="text/css" href="viewlisting.css">
</head>
<body>
    <header>
        <h1>Listing Details</h1>
    </header>

    <div class="container">
        <!-- Images Section -->
        <?php if (count($images) > 0): ?>
            <div class="images">
                <?php foreach ($images as $image): ?>
                    <img src="<?php echo htmlspecialchars($image); ?>" alt="Listing Image">
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>No images available for this listing.</p>
        <?php endif; ?>

        <!-- Listing Details Section -->
        <div class="details">
            <h1><?php echo htmlspecialchars($listing['title']); ?></h1>
            <p><?php echo nl2br(htmlspecialchars($listing['description'])); ?></p>
            <p class="price">$<?php echo number_format($listing['price'], 2); ?></p>
            <p class="renter">Posted by: <?php echo htmlspecialchars($listing['username']); ?></p>
            <p class="renter">Posted on: <?php echo htmlspecialchars(date('F j, Y, g:i a', strtotime($listing['time']))); ?></p>
        </div>

        <!-- Back Link -->
        <a href="dashboard.php" class="back-link">Back to Listings</a>
    </div>
</body>
</html>
