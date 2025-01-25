<?php


// Include the database connection
include('connection.php');

// Fetch all listings from the database
$sql = "SELECT l.id, l.title, l.description, l.price, l.time, u.username, 
        (SELECT img_url FROM img_multiple WHERE id = l.id LIMIT 1) AS img_url 
        FROM listings l
        JOIN login u ON l.id = u.id
        ORDER BY l.time DESC";
$result = mysqli_query($con, $sql);
$listings = mysqli_fetch_all($result, MYSQLI_BOTH);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Listings</title>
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
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
        }
        .listing-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 20px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .listing-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .listing-card .details {
            padding: 15px;
        }
        .listing-card .details h3 {
            margin: 0 0 10px;
            font-size: 20px;
        }
        .listing-card .details p {
            margin: 5px 0;
            color: #555;
        }
        .listing-card .details .price {
            font-size: 18px;
            color: #28a745;
            font-weight: bold;
        }
        .listing-card .details .renter {
            font-size: 14px;
            color: #777;
        }
    </style>
</head>
<body>
    
</body>
</html>
