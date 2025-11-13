<?php
require_once "config.php";
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

// Fetch ALL products from the database
$products = [];
$sql = "SELECT id, name, category, price, image_url FROM products ORDER BY category, name";
if ($result = mysqli_query($link, $sql)) {
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
    mysqli_free_result($result);
}

// Get all product IDs this user has wishlisted
$wishlisted_ids = [];
$sql_wishlist = "SELECT product_id FROM wishlist WHERE user_id = ?";
if($stmt_wishlist = mysqli_prepare($link, $sql_wishlist)){
    mysqli_stmt_bind_param($stmt_wishlist, "i", $_SESSION["id"]);
    if(mysqli_stmt_execute($stmt_wishlist)){
        $result_wishlist = mysqli_stmt_get_result($stmt_wishlist);
        while($row_wishlist = mysqli_fetch_assoc($result_wishlist)){
            $wishlisted_ids[] = $row_wishlist['product_id'];
        }
    }
    mysqli_stmt_close($stmt_wishlist);
}

// --- NEW: Get all product IDs this user has in their cart ---
$cart_ids = [];
$sql_cart = "SELECT product_id FROM cart WHERE user_id = ?";
if($stmt_cart = mysqli_prepare($link, $sql_cart)){
    mysqli_stmt_bind_param($stmt_cart, "i", $_SESSION["id"]);
    if(mysqli_stmt_execute($stmt_cart)){
        $result_cart = mysqli_stmt_get_result($stmt_cart);
        while($row_cart = mysqli_fetch_assoc($result_cart)){
            $cart_ids[] = $row_cart['product_id'];
        }
    }
    mysqli_stmt_close($stmt_cart);
}
?>

<?php include 'header.php'; ?>

<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">All Products</h1>
    <p class="text-lg text-gray-600">Browse our entire collection from all categories.</p>
</div>

<div class="bg-white shadow-md rounded-lg p-6">
    <?php if (!empty($products)): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            
            <?php foreach ($products as $product): ?>
                <div class="border border-gray-200 rounded-lg shadow-sm overflow-hidden flex flex-col justify-between">
                    
                    <div>
                        <img class="w-full h-48 object-cover" src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        
                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-gray-800"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="text-sm text-gray-500 mt-1"><?php echo htmlspecialchars($product['category']); ?></p>

                            <div class="flex justify-between items-center mt-4">
                                <span class="text-lg font-bold text-gray-900">₹<?php echo number_format($product['price']); ?></span>
                                
                                <form action="wishlist_action.php" method="POST" class="inline">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <?php $is_wishlisted = in_array($product['id'], $wishlisted_ids); ?>
                                    <?php if ($is_wishlisted): ?>
                                        <input type="hidden" name="action" value="remove">
                                        <button type="submit" class="text-red-500" title="Remove from Wishlist">
                                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" stroke="currentColor"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                                        </button>
                                    <?php else: ?>
                                        <input type="hidden" name="action" value="add">
                                        <button type="submit" class="text-gray-400 hover:text-red-500" title="Add to Wishlist">
                                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                                        </button>
                                    <?php endif; ?>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-4 pt-0">
                        <?php 
                        // Check if the current product ID is in our cart array
                        $is_in_cart = in_array($product['id'], $cart_ids);
                        ?>

                        <?php if ($is_in_cart): ?>
                            <button class="w-full bg-gray-400 text-white font-bold py-2 px-4 rounded cursor-not-allowed" disabled>
                                In Cart
                            </button>
                        <?php else: ?>
                            <form action="cart_action.php" method="POST">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="action" value="add">
                                <button type="submit" class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Add to Cart
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    <?php else: ?>
        <div class="text-center py-10">
            <h2 class="text-xl font-semibold text-gray-700">No Products Found</h2>
            <p class="text-gray-500 mt-2">There are currently no products available in the store.</p>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>