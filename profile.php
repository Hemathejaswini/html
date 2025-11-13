<?php
require_once "config.php";
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) { header("location: login.php"); exit; }

$success_msg = "";
$error_msg = "";
$email_err = "";

// --- NEW: Fetch all user data, not just category ---
$current_category = '';
$current_email = '';
$current_phone = '';

$sql_fetch = "SELECT default_category, email, phone_number FROM users WHERE id = ?";
if($stmt_fetch = mysqli_prepare($link, $sql_fetch)){
    mysqli_stmt_bind_param($stmt_fetch, "i", $_SESSION["id"]);
    if(mysqli_stmt_execute($stmt_fetch)){
        // --- UPDATED: Bind all 3 results ---
        mysqli_stmt_bind_result($stmt_fetch, $db_category, $db_email, $db_phone);
        if(mysqli_stmt_fetch($stmt_fetch)){ 
            $current_category = $db_category;
            $current_email = $db_email;
            $current_phone = $db_phone;
        }
    }
    mysqli_stmt_close($stmt_fetch);
}


// --- NEW: Updated POST logic to handle all fields ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get all form data
    $new_email = trim($_POST["email"]);
    $new_phone = trim($_POST["phone_number"]);
    $new_category = $_POST["category"]; // The vulnerable field - NOT trimmed

    // Validate email
    if (empty($new_email)) {
        $email_err = "Email cannot be empty.";
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $email_err = "Please enter a valid email address.";
    } else {
        // Check if new email is taken by *another* user
        $sql = "SELECT id FROM users WHERE email = ? AND id != ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "si", $param_email, $param_id);
            $param_email = $new_email;
            $param_id = $_SESSION["id"];
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    $email_err = "This email is already taken by another user.";
                }
            } else {
                $error_msg = "Oops! Something went wrong.";
            }
            mysqli_stmt_close($stmt);
        }
    }

    // If email is valid, proceed with update
    if (empty($email_err)) {
        $sql = "UPDATE users SET email = ?, phone_number = ?, default_category = ? WHERE id = ?";
        
        if ($stmt = mysqli_prepare($link, $sql)) {
            // --- UPDATED: Bind all 3 new values ---
            mysqli_stmt_bind_param($stmt, "sssi", $param_email, $param_phone, $param_category, $param_id);
            
            $param_email = $new_email;
            $param_phone = $new_phone;
            $param_category = $new_category; // The payload is saved here
            $param_id = $_SESSION["id"];
            
            if (mysqli_stmt_execute($stmt)) {
                $success_msg = "Your profile preferences have been saved!";
                // --- NEW: Refresh the displayed values ---
                $current_email = $new_email;
                $current_phone = $new_phone;
                $current_category = $new_category;
            } else {
                $error_msg = "Oops! Something went wrong. Please try again.";
            }
            mysqli_stmt_close($stmt);
        }
    } else {
        // If email validation fails, set the error
        $error_msg = $email_err;
    }
}
?>

<?php include 'header.php'; ?>

<div class="bg-white p-8 rounded-lg shadow-md w-full max-w-2xl mx-auto">
    
    <div class="mb-6 border-b pb-4">
        <h2 class="text-2xl font-bold text-gray-800">Account Settings</h2>
        <p class="text-gray-600">Update your profile preferences here.</p>
    </div>

    <?php 
    // Styled success message
    if(!empty($success_msg)){ 
        echo '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">' . $success_msg . '</div>'; 
    }
    // Styled error message
    if(!empty($error_msg)){ 
        echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">' . $error_msg . '</div>'; 
    } 
    ?>
    
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        
        <h3 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-4">Personal Information</h3>
        
        <div class="mb-4">
            <label for="full_name" class="block text-gray-700 text-sm font-bold mb-2">Full Name</label>
            <input type="text" name="full_name" id="full_name" class="shadow appearance-none border border-gray-300 rounded w-full py-2 px-3 text-gray-700 bg-gray-200 leading-tight focus:outline-none focus:shadow-outline" value="<?php echo htmlspecialchars($_SESSION["username"]); ?>" disabled>
            <p class="text-gray-500 text-xs mt-1">Your username is used as your full name.</p>
        </div>

        <div class="mb-4">
            <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email Address</label>
            <input type="email" name="email" id="email" class="shadow appearance-none border <?php echo (!empty($email_err)) ? 'border-red-500' : 'border-gray-300'; ?> rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?php echo htmlspecialchars($current_email); ?>">
            <span class="text-red-500 text-xs italic"><?php echo $email_err; ?></span>
        </div>

        <div class="mb-4">
            <label for="phone_number" class="block text-gray-700 text-sm font-bold mb-2">Phone Number</label>
            <input type="tel" name="phone_number" id="phone_number" class="shadow appearance-none border border-gray-300 rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?php echo htmlspecialchars($current_phone); ?>" placeholder="+1 (555) 123-4567">
        </div>

        <h3 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-4 mt-8">Shopping Preferences</h3>

        <div class="mb-4">
            <label for="category" class="block text-gray-700 text-sm font-bold mb-2">Favorite Shopping Category</LAbel>
            <p class="text-gray-500 text-xs mb-2">Set this to quickly search for products you love.</p>
            <input type="text" name="category" id="category" class="shadow appearance-none border border-gray-300 rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?php echo htmlspecialchars($current_category); ?>">
        </div>

        <div class="mt-8">
            <input type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline cursor-pointer" value="Save Preferences">
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>