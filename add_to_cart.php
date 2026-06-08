<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])) {
    // Cast to integer for security
    $product_id = (int)$_POST['product_id'];
    
    // Check if the product is already inside the cart table
    $check_sql = "SELECT * FROM cart WHERE product_id = $product_id";
    $check_result = $conn->query($check_sql);
    
    if ($check_result && $check_result->num_rows > 0) {
        // If it exists, increment the quantity column by 1
        $update_sql = "UPDATE cart SET quantity = quantity + 1 WHERE product_id = $product_id";
        $conn->query($update_sql);
    } else {
        // If it is a new item, insert a fresh row
        $insert_sql = "INSERT INTO cart (product_id, quantity) VALUES ($product_id, 1)";
        $conn->query($insert_sql);
    }
    
    // Redirect back to the main shop page smoothly
    header("Location: index.php");
    exit();
}
?>