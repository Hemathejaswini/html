<?php
require_once "config.php";
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: index.php");
    exit;
}

// Check if all required data is present
if (isset($_POST['product_id']) && isset($_POST['action']) && isset($_SESSION['id'])) {
    
    $product_id = $_POST['product_id'];
    $action = $_POST['action'];
    $user_id = $_SESSION['id'];

    if ($action === 'add') {
        // --- ADD TO WISHLIST ---
        // Use IGNORE to prevent errors if the user double-clicks
        // (the UNIQUE key in the DB already prevents duplicates)
        $sql = "INSERT IGNORE INTO wishlist (user_id, product_id) VALUES (?, ?)";
        
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "ii", $user_id, $product_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }

    } elseif ($action === 'remove') {
        // --- REMOVE FROM WISHLIST ---
        $sql = "DELETE FROM wishlist WHERE user_id = ? AND product_id = ?";
        
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "ii", $user_id, $product_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }
}

// --- Go back to the page the user came from ---
// This is a nice trick to make it work for both dashboard and products page
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;