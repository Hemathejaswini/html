<?php
require_once "config.php";

$wishlist_count = 0;
$cart_count = 0;

if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    if (isset($link)) {
        $sql_count = "SELECT COUNT(id) AS count FROM wishlist WHERE user_id = ?";
        if ($stmt_count = mysqli_prepare($link, $sql_count)) {
            mysqli_stmt_bind_param($stmt_count, "i", $_SESSION["id"]);
            if (mysqli_stmt_execute($stmt_count)) {
                $result_count = mysqli_stmt_get_result($stmt_count);
                $row_count = mysqli_fetch_assoc($result_count);
                $wishlist_count = $row_count['count'];
            }
            mysqli_stmt_close($stmt_count);
        }
        
        
        $sql_cart_count = "SELECT SUM(quantity) AS count FROM cart WHERE user_id = ?";
        if ($stmt_cart_count = mysqli_prepare($link, $sql_cart_count)) {
            mysqli_stmt_bind_param($stmt_cart_count, "i", $_SESSION["id"]);
            if (mysqli_stmt_execute($stmt_cart_count)) {
                $result_cart_count = mysqli_stmt_get_result($stmt_cart_count);
                $row_cart_count = mysqli_fetch_assoc($result_cart_count);
                $cart_count = (int)$row_cart_count['count'];
            }
            mysqli_stmt_close($stmt_cart_count);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>E-Shop Demo</title> 
    
    <link href="tailwind.css" rel="stylesheet">
    
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-gray-100">

    <nav class="bg-gray-800 shadow-md">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <a class="text-2xl font-bold text-white" href="dashboard.php">E-Shop</a> 
                    </div>
                    <div class="hidden md:block">
                        <ul class="ml-10 flex items-baseline space-x-4">
                            <?php if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
                                <li><a href="dashboard.php" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium">Dashboard</a></li>
                                <li><a href="products.php" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium">All Products</a></li>
                                <li><a href="search.php" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium">Search</a></li>
                                <li><a href="activity.php" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium">Activity Log</a></li>
                            <?php else: ?>
                                <li><a href="index.php" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium">Login</a></li>
                                <li><a href="register.php" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium">Register</a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>

                <div class="hidden md:block">
                    <ul class="ml-4 flex items-center space-x-4">
                        <?php if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
                            <li>
                                <a href="profile.php" class="flex items-center text-gray-300 hover:text-white rounded-md px-3 py-2 text-sm font-medium">
                                    Hi, <b class="font-medium text-white ml-1"><?php echo htmlspecialchars($_SESSION["username"]); ?></b>
                                </a>
                            </li>
                            
                            <li>
                                <a href="wishlist.php" class="relative text-gray-300 hover:text-white p-2 rounded-full hover:bg-gray-700" title="Wishlist">
                                    <span class="sr-only">View wishlist</span>
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                    </svg>
                                    <?php if ($wishlist_count > 0): ?>
                                        <span class="absolute top-4 right-1 flex h-5 w-5 items-center justify-center rounded-full bg-red-600 text-xs font-bold text-white">
                                            <?php echo $wishlist_count; ?>
                                        </span>
                                    <?php endif; ?>
                                </a>
                            </li>

                            <li>
                                <a href="cart.php" class="relative text-gray-300 hover:text-white p-2 rounded-full hover:bg-gray-700" title="Cart">
                                    <span class="sr-only">View cart</span>
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                                    </svg>
                                    
                                    <?php if ($cart_count > 0): ?>
                                        <span class="absolute top-4 right-1 flex h-5 w-5 items-center justify-center rounded-full bg-red-600 text-xs font-bold text-white">
                                            <?php echo $cart_count; ?>
                                        </span>
                                    <?php endif; ?>
                                    
                                </a>
                            </li>
                            <li><a href="logout.php" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium">Logout</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                
            </div>
        </div>
    </nav>

    <div class="mx-auto max-w-7xl py-6 px-4 sm:px-6 lg:px-8">