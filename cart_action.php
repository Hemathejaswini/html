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
        // --- ADD TO CART ---
        // This query will add the item, or IF it already exists,
        // it will increase the 'quantity' by 1.
        $sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)
                ON DUPLICATE KEY UPDATE quantity = quantity + 1";
        
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "ii", $user_id, $product_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }

    } elseif ($action === 'remove') {
        // --- REMOVE FROM CART ---
        $sql = "DELETE FROM cart WHERE user_id = ? AND product_id = ?";
        
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "ii", $user_id, $product_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    
    } elseif ($action === 'update' && isset($_POST['quantity'])) {
        // --- UPDATE QUANTITY ---
        $quantity = (int)$_POST['quantity'];
        
        // If quantity is 0 or less, remove the item
        if ($quantity <= 0) {
            $sql = "DELETE FROM cart WHERE user_id = ? AND product_id = ?";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "ii", $user_id, $product_id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        } else {
            // Otherwise, update to the new quantity
            $sql = "UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "iii", $quantity, $user_id, $product_id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        }
    }
}

// --- Go back to the page the user came from ---
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;