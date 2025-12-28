<?php
// ==============================
// Enable error reporting
// ==============================
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ==============================
// Start session
// ==============================
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// ==============================
// Include database connection
// ==============================
include("connection.php");

// ==============================
// Reset session variables for login
// ==============================
$_SESSION["user"] = "";
$_SESSION["usertype"] = "";

// ==============================
// Set timezone and date
// ==============================
date_default_timezone_set('Asia/Kolkata');
$date = date('Y-m-d');
$_SESSION["date"] = $date;

// ==============================
// Initialize error message
// ==============================
$error = '<label for="promter" class="form-label">&nbsp;</label>';

// ==============================
// Handle form submission
// ==============================
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['useremail'] ?? '';
    $password = $_POST['userpassword'] ?? '';

    // Check if user exists in webuser table
    $result = $database->query("SELECT * FROM webuser WHERE email='$email'");
    if (!$result) {
        die("Database query failed: " . $database->error);
    }

    if ($result->num_rows == 1) {

        $utype = $result->fetch_assoc()['usertype'];

        if ($utype == 'p') {
            $checker = $database->query("SELECT * FROM patient WHERE pemail='$email' AND ppassword='$password'");
            if (!$checker) {
                die("Database query failed: " . $database->error);
            }
            if ($checker->num_rows == 1) {
                $_SESSION['user'] = $email;
                $_SESSION['usertype'] = 'p';
                header('Location: patient/index.php');
                exit();
            } else {
                $error = '<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Wrong credentials: Invalid email or password</label>';
            }

        } elseif ($utype == 'a') {
            $checker = $database->query("SELECT * FROM admin WHERE aemail='$email' AND apassword='$password'");
            if (!$checker) {
                die("Database query failed: " . $database->error);
            }
            if ($checker->num_rows == 1) {
                $_SESSION['user'] = $email;
                $_SESSION['usertype'] = 'a';
                header('Location: admin/index.php');
                exit();
            } else {
                $error = '<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Wrong credentials: Invalid email or password</label>';
            }

        } elseif ($utype == 'd') {
            $checker = $database->query("SELECT * FROM doctor WHERE docemail='$email' AND docpassword='$password'");
            if (!$checker) {
                die("Database query failed: " . $database->error);
            }
            if ($checker->num_rows == 1) {
                $_SESSION['user'] = $email;
                $_SESSION['usertype'] = 'd';
                header('Location: doctor/index.php');
                exit();
            } else {
                $error = '<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Wrong credentials: Invalid email or password</label>';
            }
        }

    } else {
        $error = '<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">No account found for this email.</label>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/login.css">
    <title>Login</title>
</head>
<body>
    <center>
    <div class="container">
        <table border="0" style="margin: 0;padding: 0;width: 60%;">
            <tr>
                <td><p class="header-text">Welcome Back!</p></td>
            </tr>
            <tr>
                <td><p class="sub-text">Login with your details to continue</p></td>
            </tr>
            <tr>
                <td>
                    <form action="" method="POST">
                        <label for="useremail" class="form-label">Email: </label><br>
                        <input type="email" name="useremail" class="input-text" placeholder="Email Address" required><br><br>

                        <label for="userpassword" class="form-label">Password: </label><br>
                        <input type="password" name="userpassword" class="input-text" placeholder="Password" required><br><br>

                        <?php echo $error ?><br>

                        <input type="submit" value="Login" class="login-btn btn-primary btn"><br><br>

                        <label class="sub-text">Don't have an account? </label>
                        <a href="signup.php" class="hover-link1 non-style-link">Sign Up</a>
                    </form>
                </td>
            </tr>
        </table>
    </div>
    </center>
</body>
</html>
