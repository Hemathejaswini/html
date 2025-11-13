<?php
// --- ALL YOUR PHP LOGIC AT THE TOP REMAINS UNCHANGED ---
require_once "config.php";
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: dashboard.php");
    exit;
}
$username = $password = "";
$username_err = $password_err = $login_err = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty(trim($_POST["username"]))) { $username_err = "Please enter username."; } else { $username = trim($_POST["username"]); }
    if (empty(trim($_POST["password"]))) { $password_err = "Please enter your password."; } else { $password = trim($_POST["password"]); }
    if (empty($username_err) && empty($password_err)) {
        $sql = "SELECT id, username, password FROM users WHERE username = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $param_username);
            $param_username = $username;
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password);
                    if (mysqli_stmt_fetch($stmt)) {
                        if (password_verify($password, $hashed_password)) {
                            session_start();
                            $_SESSION["loggedin"] = true; $_SESSION["id"] = $id; $_SESSION["username"] = $username;
                            header("location: dashboard.php");
                        } else { $login_err = "Invalid username or password."; }
                    }
                } else { $login_err = "Invalid username or password."; }
            } else { echo "Oops! Something went wrong. Please try again later."; }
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
            <h2 class="text-2xl font-bold text-gray-800">Welcome Back!</h2>
            <p class="text-gray-600">Please sign in to your account.</p>
        </div>

        <?php 
        // Styled the main login error
        if(!empty($login_err)){ 
            echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">' . $login_err . '</div>'; 
        } 
        ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            
            <div class="mb-4">
                <label for="username" class="block text-gray-700 text-sm font-bold mb-2">Username</label>
                <input type="text" name="username" id="username" value="<?php echo $username; ?>" class="shadow appearance-none border <?php echo (!empty($username_err)) ? 'border-red-500' : 'border-gray-300'; ?> rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <span class="text-red-500 text-xs italic"><?php echo $username_err; ?></span>
            </div>
            
            <div class="mb-6">
                <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                <input type="password" name="password" id="password" class="shadow appearance-none border <?php echo (!empty($password_err)) ? 'border-red-500' : 'border-gray-300'; ?> rounded w-full py-2 px-3 text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline">
                <span class="text-red-500 text-xs italic"><?php echo $password_err; ?></span>
            </div>
            
            <div class="flex items-center justify-between">
                <input type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full cursor-pointer" value="Login">
            </div>

            <p class="text-center text-gray-600 text-sm mt-6">
                Don't have an account? <a class="font-bold text-blue-500 hover:text-blue-800" href="register.php">Sign up now</a>.
            </p>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>