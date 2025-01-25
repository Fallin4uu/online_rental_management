<?php
session_start();
include("connection.php");

// Redirect to login if the session is not set
if (!isset($_SESSION["username"]) || !isset($_SESSION["email"])) {
    header("location: login2.html");
    exit;
}

$username = $_SESSION["username"];
$email = $_SESSION["email"];


// Fetch all listings for global display
$sql = "SELECT l.id, l.title, l.description, l.price, l.time, u.username, 
           GROUP_CONCAT(li.img_url) AS images 
    FROM listings l
    JOIN login u ON l.username = u.username
    LEFT JOIN img_multiple li ON l.id = li.id
    GROUP BY l.id
";
$result = mysqli_query($con, $sql);
$listings = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $listings[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" type="text/css" href="dashboard.css">
</head>
<body>

<header>
    <h1>Welcome Back to Rental Services!</h1>
</header>

<nav>
    <div>
        <a href="index.html">Home</a>
        <a href="services.html">Services</a>
        <a href="contact.html">Contact</a>
    </div>
    <a href="home.html">Logout</a>
</nav>

<section class="welcome">
    <div class="dashboard">
        <div class="header">
            Dashboard - Welcome, <?php echo htmlspecialchars($username); ?>!
        </div>
        
        <div class="content-section">
            <h3>Profile Information</h3>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($username); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
        </div>
    </div>
</section>

<section class="dashboard-actions">
    <div class="action">
        <h3>Manage Listings</h3>
        <p><a href="listings.php">View and manage your property listings</a></p>
    </div>
    <div class="action">
        <h3>Your Rentals</h3>
        <p>View and manage your current rentals.</p>
        <a href="rentals.html">View your Rentals</a>
    </div>
    <div class="action">
        <h3>Browse Services</h3>
        <p>Find more properties, vehicles, or equipment to rent.</p>
        <a href="services.html">Browse Now</a>
    </div>
    <div class="action">
        <h3>Update Profile</h3>
        <p>Keep your account details up to date.</p>
        <a href="profile.html">Update Profile</a>
    </div>
    <div class="action">
        <h3>Support</h3>
        <p>Need help? Get in touch with our support team.</p>
        <a href="support.html">Contact Support</a>
    </div>
</section>

<section class="rental-listings">
    <header>
        <h1>Available Listings</h1>
        <p>Explore rental items posted by users</p>
    </header>

    <div class="container">
        <?php if (count($listings) > 0): ?>
            <?php foreach ($listings as $listing): ?>
                <div class="listing-card">
                    <?php
                    $images = !empty($listing['images']) ? explode(',', $listing['images']) : [];
                    $image = count($images) > 0 ? htmlspecialchars($images[0]) : "default-image.jpg";
                    ?>
                    <img src="<?php echo $image; ?>" alt="Listing Image" style="width: 200px; height: auto;">
                    <div class="details">
                        <h3><?php echo htmlspecialchars($listing['title']); ?></h3>
                        <p><?php echo htmlspecialchars(substr($listing['description'], 0, 255)); ?>...</p>
                        <p class="price">$<?php echo number_format($listing['price']); ?></p>
                        <p class="renter">Posted by: <?php echo htmlspecialchars($listing['username']); ?></p>
                        <p class="renter">Posted on: <?php echo htmlspecialchars(date('F j, Y, g:i a', strtotime($listing['time']))); ?></p>
                        <a href="viewlisting.php?id=<?php echo $listing['id']; ?>">View Details</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No listings available at the moment. Check back later!</p>
        <?php endif; ?>
    </div>
</section>

<footer>
    <p>&copy; 2025 Rental Services. All rights reserved.</p>
</footer>

</body>
</html>
