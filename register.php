<?php
require_once "config.php";
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) { header("location: dashboard.php"); exit; }

$username = $password = $confirm_password = $email = $phone_number = "";
$username_err = $password_err = $confirm_password_err = $email_err = ""; // phone_number is optional

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    if (empty(trim($_POST["username"]))) { $username_err = "Please enter a username."; } else {
        $sql = "SELECT id FROM users WHERE username = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $param_username);
            $param_username = trim($_POST["username"]);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                if (mysqli_stmt_num_rows($stmt) == 1) { $username_err = "This username is already taken."; } else { $username = trim($_POST["username"]); }
            } else { echo "Oops! Something went wrong."; }
            mysqli_stmt_close($stmt);
        }
    }
    
    // --- NEW: Email Validation ---
    if (empty(trim($_POST["email"]))) {
        $email_err = "Please enter an email address.";
    } elseif (!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)) {
        $email_err = "Please enter a valid email address.";
    } else {
        // Check if email is already taken
        $sql = "SELECT id FROM users WHERE email = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $param_email);
            $param_email = trim($_POST["email"]);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    $email_err = "This email is already taken.";
                } else {
                    $email = trim($_POST["email"]);
                }
            } else { echo "Oops! Something went wrong."; }
            mysqli_stmt_close($stmt);
        }
    }

    // --- NEW: Phone Number (Optional, no validation) ---
    $phone_number = trim($_POST["phone_number"]);

    // --- Password Validation (unchanged) ---
    if (empty(trim($_POST["password"]))) { $password_err = "Please enter a password."; } elseif (strlen(trim($_POST["password"])) < 6) { $password_err = "Password must have at least 6 characters."; } else { $password = trim($_POST["password"]); }
    if (empty(trim($_POST["confirm_password"]))) { $confirm_password_err = "Please confirm password."; } else { $confirm_password = trim($_POST["confirm_password"]); if (empty($password_err) && ($password != $confirm_password)) { $confirm_password_err = "Passwords did not match."; } }
    
    // --- UPDATED: Check errors including email ---
    if (empty($username_err) && empty($password_err) && empty($confirm_password_err) && empty($email_err)) {
        
        // --- UPDATED: SQL Query to include new fields ---
        $sql = "INSERT INTO users (username, password, email, phone_number) VALUES (?, ?, ?, ?)";
         
        if ($stmt = mysqli_prepare($link, $sql)) {
            // --- UPDATED: Bind new params (ss -> ssss) ---
            mysqli_stmt_bind_param($stmt, "ssss", $param_username, $param_password, $param_email, $param_phone);
            
            $param_username = $username;
            $param_password = password_hash($password, PASSWORD_DEFAULT);
            $param_email = $email;
            $param_phone = $phone_number;
            
            if (mysqli_stmt_execute($stmt)) { header("location: index.php"); } else { echo "Something went wrong."; }
            mysqli_stmt_close($stmt);
        }
    }
    mysqli_close($link);
}
?>

<?php include 'header.php'; ?>

<div class="flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md mt-6">
        
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Create Your Account</h2>
            <p class="text-gray-600">Join E-Shop today to start shopping!</p>
        </div>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            
            <div class="mb-4">
                <label for="username" class="block text-gray-700 text-sm font-bold mb-2">Username</label>
                <input type="text" name="username" id="username" value="<?php echo $username; ?>" class="shadow appearance-none border <?php echo (!empty($username_err)) ? 'border-red-500' : 'border-gray-300'; ?> rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <span class="text-red-500 text-xs italic"><?php echo $username_err; ?></span>
            </div>

            <div class="mb-4">
                <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input type="email" name="email" id="email" value="<?php echo $email; ?>" class="shadow appearance-none border <?php echo (!empty($email_err)) ? 'border-red-500' : 'border-gray-300'; ?> rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <span class="text-red-500 text-xs italic"><?php echo $email_err; ?></span>
            </div>

            <div class="mb-4">
                <label for="phone_number" class="block text-gray-700 text-sm font-bold mb-2">Phone Number <span class="text-gray-500 font-normal">(Optional)</span></label>
                <input type="tel" name="phone_number" id="phone_number" value="<?php echo $phone_number; ?>" class="shadow appearance-none border border-gray-300 rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            
            <div class="mb-4">
                <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                <input type="password" name="password" id="password" class="shadow appearance-none border <?php echo (!empty($password_err)) ? 'border-red-500' : 'border-gray-300'; ?> rounded w-full py-2 px-3 text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline">
                <span class="text-red-500 text-xs italic"><?php echo $password_err; ?></span>
            </div>
            
            <div class="mb-6">
                <label for="confirm_password" class="block text-gray-700 text-sm font-bold mb-2">Confirm Password</label>
                <input type="password" name="confirm_password" id="confirm_password" class="shadow appearance-none border <?php echo (!empty($confirm_password_err)) ? 'border-red-500' : 'border-gray-300'; ?> rounded w-full py-2 px-3 text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline">
                <span class="text-red-500 text-xs italic"><?php echo $confirm_password_err; ?></span>
            </div>
            
            <div class="flex items-center justify-between">
                <input type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full cursor-pointer" value="Sign Up">
            </div>

            <p class="text-center text-gray-600 text-sm mt-6">
                Already have an account? <a class="font-bold text-blue-500 hover:text-blue-800" href="index.php">Login here</a>.
            </p>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>