
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once "config.php";
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) { header("location: index.php"); exit; }

$products = [];
if (isset($_GET['use_default'])) {
    $user_default_category = '';
    $sql_fetch = "SELECT default_category FROM users WHERE id = ?"; //
    if ($stmt_fetch = mysqli_prepare($link, $sql_fetch)) {
        mysqli_stmt_bind_param($stmt_fetch, "i", $_SESSION["id"]);
        if (mysqli_stmt_execute($stmt_fetch)) {
            mysqli_stmt_bind_result($stmt_fetch, $db_category);
            if (mysqli_stmt_fetch($stmt_fetch)) {
                $user_default_category = $db_category;
            }
        }
        mysqli_stmt_close($stmt_fetch);
    }
    //
    $sql_vulnerable = "SELECT name, category FROM products WHERE category = '" . $user_default_category . "'";
    $result = mysqli_query($link, $sql_vulnerable);
    
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $products[] = $row;
        }
    }
}
?>

<?php include 'header.php'; ?>

<div class="bg-white p-6 sm:p-8 rounded-lg shadow-md w-full">
    
    <div class="text-center border-b pb-4 mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Product Search</h1>
        <p class="text-gray-600 mt-2">Use your saved preferences to find products you'll love.</p>
    </div>
    
    <div class="text-center my-6">
        <p class="mb-4 text-gray-700">Ready to find items based on your favorite category?</p>
        <a href="search.php?use_default=1" class="inline-block bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg text-lg focus:outline-none focus:shadow-outline cursor-pointer transition duration-300 ease-in-out transform hover:scale-105">
            Find Items in My Favorite Category
        </a>
    </div>

    <?php if (isset($_GET['use_default'])): ?>
        <div class="mt-8 border-t pt-6">
            <h3 class="text-2xl font-bold text-gray-800 mb-4">Search Results</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="py-3 px-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Product Name / User</th>
                            <th class="py-3 px-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Category / Password</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700">
                        <?php if (!empty($products)): ?>
                            <?php foreach ($products as $product): ?>
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-3 px-4"><?php echo htmlspecialchars($product['name']??''); ?></td>
                                    <td class="py-3 px-4"><?php echo htmlspecialchars($product['category']??''); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="2" class="py-4 px-4 text-center text-gray-500">No results found for your saved category.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>