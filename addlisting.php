<?php
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION["username"])) {
    header("Location: login2.html");
    exit();
}
$username = $_SESSION["username"]; // Update the session variable
// Include the database connection
include('connection.php');

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($con, $_POST["title"]);
    $description = mysqli_real_escape_string($con, $_POST["description"]);
    $price = mysqli_real_escape_string($con, $_POST["price"]);
    $user_id = $_SESSION["username"]; // Assuming username is stored in the session

    // Handle image upload
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        $target_dir = "images/";
        $image_name = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . time() . "_" . $image_name; // Add timestamp for uniqueness

        // Check file type
        $allowed_types = ["image/jpeg", "image/png", "image/gif", "image/jpg", ];
        $file_type = mime_content_type($_FILES["image"]["tmp_name"]);
        if (!in_array($file_type, $allowed_types)) {
            echo "<script>alert('Only JPG, PNG, and GIF files are allowed.');</script>";
        } elseif (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // Insert the listing into the database
            $sql = "INSERT INTO listings (id, username, title, description, price, img_url) 
                    VALUES ('$user_id', '$username', '$title', '$description', '$price', '$target_file')";
            if (mysqli_query($con, $sql)) {
                echo "<script>alert('Listing added successfully!');</script>";
                echo "<meta http-equiv='refresh' content='0;url=listings.php'>";
            } else {
                echo "<script>alert('Error adding listing.');</script>";
            }
        } else {
            echo "<script>alert('Error uploading image.');</script>";
        }
    } else {
        echo "<script>alert('Please upload an image for the listing.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Listing</title>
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
    </style>
</head>
<body>
    <header>
        <h1>Add New Listing</h1>
    </header>

    <div class="container">
        <form action="addlisting.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">Listing Title</label>
                <input type="text" id="title" name="title" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" required></textarea>
            </div>
            <div class="form-group">
                <label for="price">Price (BDT)</label>
                <input type="number" id="price" name="price" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="image">Upload Image</label>
                <input type="file" id="image" name="image" accept="image/*" required>
            </div>
            <div class="form-group">
                <button type="submit">Add Listing</button>
            </div>
            <
        </form>
    </div>
</body>
</html>