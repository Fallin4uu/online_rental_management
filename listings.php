<?php
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION["username"])) {
    header("Location: login2.html");
    exit();
}

// Include the database connection
include('connection.php');

// Handle delete action
if (isset($_GET['delete'])) {
    $id = intval(value: $_GET['delete']);
    $delete_sql = "DELETE FROM listings WHERE id = $id";
    if (mysqli_query($con, $delete_sql)) {
        echo "<script>alert('Listing deleted successfully!');</script>";
    } else {
        echo "<script>alert('Error deleting listing.');</script>";
    }
}

// Fetch listings from the database
$sql = "SELECT * FROM listings WHERE username = '{$_SESSION['username']}'";
$result = mysqli_query($con, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Listings</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        header {
            background-color: #007bff;
            color: white;
            padding: 15px;
            text-align: center;
        }
        .container {
            max-width: 800px;
            margin: 20px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .listing {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #ddd;
            padding: 10px 0;
        }
        .listing img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 20px;
        }
        .listing-details {
            flex-grow: 1;
        }
        .listing-actions a {
            margin-left: 10px;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            background-color: #007bff;
            border-radius: 4px;
        }
        .listing-actions a.delete {
            background-color: #dc3545;
        }
        .add-listing {
            display: block;
            margin: 20px 0;
            text-align: center;
        }
        .add-listing a {
            color: white;
            text-decoration: none;
            background-color: #28a745;
            padding: 10px 20px;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Manage Listings</h1>
        <p>Welcome, <?php echo $_SESSION['username']; ?>! Here are your listings:</p>
    </header>

    <div class="container">
        <div class="add-listing">
            <a href="addlisting.php">+ Add New Listing</a>
        </div>
        <div class="container">
                <a href="logout.php" style="float: right;">Logout</a>
                <a href="listings.php" style="float: right; margin-right: 10px;">My Listings</a>
                <a href="editprofile.php" style="float: right; margin-right: 10px;">Edit Profile</a>
                <a href="settings.php" style="float: right; margin-right: 10px;">Settings</a>
                <a href="dashboard.php" style="float: right; margin-right: 10px;">Home</a>
                
            </div>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="listing">
                    <img src="<?php echo $row['image_url'];?>" alt="Listing Image">
                    <div class="listing-details">
                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                        <p><?php echo htmlspecialchars($row['description']); ?></p>
                        <p><strong>Price:</strong> $<?php echo htmlspecialchars($row['price']); ?></p>
                    </div>
                    <div class="listing-actions">
                        <a href="editlisting.php?id=<?php echo $row['id']; ?>">Edit</a>
                        <a href="listings.php?delete=<?php echo $row['id']; ?>" class="delete" onclick="return confirm('Are you sure you want to delete this listing?');">Delete</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No listings found. Click the button above to add your first listing!</p>
        <?php endif; ?>
    </div>
</body>
</html>
