<?php
require_once "config.php";
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: index.php");
    exit;
}

// --- NEW: Fetch all products in the user's cart ---
$cart_items = [];
$subtotal = 0;

// We JOIN cart and products tables to get all details for the items
// this user has in their cart.
$sql = "SELECT p.id, p.name, p.price, p.image_url, c.quantity
        FROM cart AS c
        JOIN products AS p ON c.product_id = p.id
        WHERE c.user_id = ?";

if ($stmt = mysqli_prepare($link, $sql)) {
    mysqli_stmt_bind_param($stmt, "i", $_SESSION["id"]);
    
    if (mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        while ($row = mysqli_fetch_assoc($result)) {
            $cart_items[] = $row;
            // Calculate subtotal
            $subtotal += ($row['price'] * $row['quantity']);
        }
    } else {
        echo "Oops! Something went wrong. Please try again later.";
    }
    mysqli_stmt_close($stmt);
}
// Set a fake shipping cost to make it look real
$shipping_cost = ($subtotal > 0) ? 50 : 0;
$total = $subtotal + $shipping_cost;
?>

<?php include 'header.php'; ?>

<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Your Shopping Cart</h1>
</div>

<div class="flex flex-col lg:flex-row gap-8">

    <div class="w-full lg:w-2/3">
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            
            <?php if (!empty($cart_items)): ?>
                <ul class="divide-y divide-gray-200">
                    <?php foreach ($cart_items as $item): ?>
                        <li class="flex flex-col sm:flex-row items-center p-4">
                            <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="w-24 h-24 object-cover rounded-lg">
                            
                            <div class="flex-grow sm:ml-4 mt-4 sm:mt-0">
                                <h3 class="text-lg font-semibold text-gray-800"><?php echo htmlspecialchars($item['name']); ?></h3>
                                <p class="text-gray-600">Price: ₹<?php echo number_format($item['price']); ?></p>
                                <p class="text-gray-800 font-semibold mt-1">Item Total: ₹<?php echo number_format($item['price'] * $item['quantity']); ?></p>
                            </div>
                            
                            <div class="flex flex-col items-center sm:ml-4 mt-4 sm:mt-0">
                                <form action="cart_action.php" method="POST" class="flex items-center">
                                    <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                    <input type="hidden" name="action" value="update">
                                    <label for="quantity-<?php echo $item['id']; ?>" class="mr-2 text-sm font-medium text-gray-700">Qty:</label>
                                    <input type="number" name="quantity" id="quantity-<?php echo $item['id']; ?>" value="<?php echo $item['quantity']; ?>" class="w-16 p-1 border border-gray-300 rounded-md text-center" min="1">
                                    <button type="submit" class="ml-2 text-xs text-blue-500 hover:text-blue-700 font-medium">Update</button>
                                </form>
                                
                                <form action="cart_action.php" method="POST" class="mt-2">
                                    <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                    <input type="hidden" name="action" value="remove">
                                    <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-medium">Remove</button>
                                </form>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <div class="text-center p-10">
                    <h2 class="text-xl font-semibold text-gray-700">Your Cart is Empty</h2>
                    <p class="text-gray-500 mt-2">Start browsing and add items to your cart.</p>
                    <a href="dashboard.php" class="mt-4 inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Start Shopping
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="w-full lg:w-1/3">
        <div class="bg-white shadow-md rounded-lg p-6 sticky top-6">
            <h2 class="text-2xl font-bold text-gray-800 border-b pb-4 mb-4">Order Summary</h2>
            
            <div class="flex justify-between mb-2">
                <span class="text-gray-600">Subtotal</span>
                <span class="text-gray-800 font-semibold">₹<?php echo number_format($subtotal); ?></span>
            </div>
            
            <div class="flex justify-between mb-4">
                <span class="text-gray-600">Shipping</span>
                <span class="text-gray-800 font-semibold">₹<?php echo number_format($shipping_cost); ?></span>
            </div>
            
            <div class="flex justify-between border-t pt-4 mt-4">
                <span class="text-lg font-bold text-gray-900">Total</span>
                <span class="text-lg font-bold text-gray-900">₹<?php echo number_format($total); ?></span>
            </div>
            
            <button class="mt-6 w-full bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-4 rounded" <?php echo (empty($cart_items)) ? 'disabled' : ''; ?>>
                Proceed to Checkout
            </button>
        </div>
    </div>
    
</div>

<?php include 'footer.php'; ?>