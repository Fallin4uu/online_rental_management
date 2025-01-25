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

// Check if a listing ID is provided in the URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<h1>Invalid Listing ID</h1>";
    exit();
}

$listing_id = $_GET['id'];

// Fetch the listing details from the database
$sql = "SELECT * FROM listings WHERE id = '$listing_id'";
$result = mysqli_query($con, $sql);
$listing = mysqli_fetch_assoc($result);

if (!$listing) {
    echo "<h1>Listing not found</h1>";
    exit();
}

// Fetch all images for the listing
$image_sql = "SELECT * FROM img_multiple WHERE id = '$listing_id'";
$image_result = mysqli_query($con, $image_sql);
$images = mysqli_fetch_all($image_result, MYSQLI_ASSOC);

// Handle form submission for updating the listing
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($con, $_POST["title"]);
    $description = mysqli_real_escape_string($con, $_POST["description"]);
    $price = mysqli_real_escape_string($con, $_POST["price"]);

    // Update the listing details
    $sql = "UPDATE listings SET title='$title', description='$description', price='$price' WHERE id='$listing_id'";

    if (mysqli_query($con, $sql)) {
        // Handle multiple image uploads
        if (isset($_FILES["images"]) && !empty($_FILES["images"]["name"][0])) {
            $target_dir = "images/";

            foreach ($_FILES["images"]["tmp_name"] as $key => $tmp_name) {
                $image_name = basename($_FILES["images"]["name"][$key]);
                $target_file = $target_dir . time() . "_" . $image_name;

                // Validate file type
                $allowed_types = ["image/jpeg", "image/png", "image/gif"];
                $file_type = mime_content_type($_FILES["images"]["tmp_name"][$key]);
                if (!in_array($file_type, $allowed_types)) {
                    echo "<script>alert('Only JPG, PNG, and GIF files are allowed.');</script>";
                    continue;
                }

                if (move_uploaded_file($tmp_name, $target_file)) {
                    // Save image URL in the database
                    $image_sql = "INSERT INTO img_multiple (img_url) VALUES ('$target_file')";
                    mysqli_query($con, $image_sql);
                }
            }
        }

        echo "<script>alert('Listing updated successfully!');</script>";
        echo "<meta http-equiv='refresh' content='0;url=listings.php'>";
        exit();
    } else {
        echo "<script>alert('Error updating listing.');</script>";
    }
}

// Handle image deletion
if (isset($_GET['delete_image_id'])) {
    $image_id = $_GET['delete_image_id'];

    // Fetch the image URL to delete the file from the server
    $delete_sql = "SELECT img_url FROM img_multiple WHERE id = '$image_id'";
    $delete_result = mysqli_query($con, $delete_sql);
    $image = mysqli_fetch_assoc($delete_result);

    if ($image) {
        // Delete the file from the server
        if (file_exists($image['img_url'])) {
            unlink($image['img_url']);
        }

        // Delete the image from the database
        $delete_sql = "DELETE FROM img_multiple WHERE id = '$image_id'";
        mysqli_query($con, $delete_sql);

        echo "<script>alert('Image deleted successfully!');</script>";
        echo "<meta http-equiv='refresh' content='0;url=edit_listing.php?id=$listing_id'>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Listing</title>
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
            max-width: 600px;
            margin: 30px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input, 
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .form-group textarea {
            resize: vertical;
        }
        .form-group button {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .form-group button:hover {
            background-color: #218838;
        }
        .images {
            margin-top: 20px;
        }
        .images img {
            width: 100%;
            margin-bottom: 10px;
            border-radius: 4px;
        }
        .images a {
            color: red;
            text-decoration: none;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Edit Listing</h1>
    </header>

    <div class="container">
        <form action="editlisting.php?id=<?php echo $listing_id; ?>" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">Listing Title</label>
                <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($listing['title']); ?>" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" required><?php echo htmlspecialchars($listing['description']); ?></textarea>
            </div>
            <div class="form-group">
                <label for="price">Price ($)</label>
                <input type="number" id="price" name="price" step="0.01" value="<?php echo htmlspecialchars($listing['price']); ?>" required>
            </div>
            <div class="form-group">
                <label for="images">Upload New Images</label>
                <input type="file" id="images" name="images[]" accept="image/*" multiple>
            </div>
            <div class="form-group">
                <button type="submit">Update Listing</button>
            </div>
        </form>

        <div class="images">
            <h3>Existing Images</h3>
            <?php foreach ($images as $image): ?>
                <div>
                    <img src="<?php echo $image['image_url']; ?>" alt="Image">
                    <a href="editlisting.php?id=<?php echo $listing_id; ?>&delete_image_id=<?php echo $image['id']; ?>" onclick="return confirm('Are you sure you want to delete this image?')">Remove</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
