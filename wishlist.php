<?php
require_once "config.php";
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: index.php");
    exit;
}

// --- NEW: Fetch all products in the user's wishlist ---
$products = [];
// We JOIN wishlist and products tables to get all details for the items
// this user has saved.
$sql = "SELECT p.id, p.name, p.category, p.price, p.image_url
        FROM wishlist AS w
        JOIN products AS p ON w.product_id = p.id
        WHERE w.user_id = ?";

if ($stmt = mysqli_prepare($link, $sql)) {
    mysqli_stmt_bind_param($stmt, "i", $_SESSION["id"]);
    
    if (mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        while ($row = mysqli_fetch_assoc($result)) {
            $products[] = $row;
        }
    } else {
        echo "Oops! Something went wrong. Please try again later.";
    }
    mysqli_stmt_close($stmt);
}
?>

<?php include 'header.php'; ?>

<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">My Wishlist</h1>
    <p class="text-lg text-gray-600">Products you've saved for later.</p>
</div>

<div class="bg-white shadow-md rounded-lg p-6">
    <?php if (!empty($products)): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            
            <?php foreach ($products as $product): ?>
                <div class="border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                    
                    <img class="w-full h-48 object-cover" src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-800"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="text-sm text-gray-500 mt-1"><?php echo htmlspecialchars($product['category']); ?></p>

                        <div class="flex justify-between items-center mt-4">
                            <span class="text-lg font-bold text-gray-900">₹<?php echo number_format($product['price']); ?></span>
                            
                            <form action="wishlist_action.php" method="POST" class="inline">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="action" value="remove">
                                <button type="submit" class="text-red-500" title="Remove from Wishlist">
                                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" stroke="currentColor">
                                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                    </svg>
                                </button>
                            </form>
                            
                        </div>
                        
                        <button class="mt-4 w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" disabled>
                            Add to Cart
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    <?php else: ?>
        <div class="text-center py-10">
            <h2 class="text-xl font-semibold text-gray-700">Your Wishlist is Empty</h2>
            <p class="text-gray-500 mt-2">Start browsing and click the heart icon on any product to save it here.</p>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>