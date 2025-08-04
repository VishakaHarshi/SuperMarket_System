<?php
session_start();

// Database connection
$server = "localhost";
$username = "root";
$password = "";
$dbname = "aa";

$connection = mysqli_connect($server, $username, $password, $dbname);

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $input_username = mysqli_real_escape_string($connection, $_POST['username']);
    $input_password = mysqli_real_escape_string($connection, $_POST['password']);

    // Query to fetch user details by username
    $query = "SELECT users.id, users.username, users.password, roles.role_name 
              FROM users 
              JOIN roles ON users.role_id = roles.id 
              WHERE users.username = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param("s", $input_username);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($user_id, $db_username, $db_password, $role_name);
    $stmt->fetch();

    // Check if username exists and password matches
    if ($stmt->num_rows > 0 && $input_password == $db_password) {
        // Valid credentials, start session and redirect
        $_SESSION['user_id'] = $user_id;
        $_SESSION['username'] = $db_username;
        $_SESSION['role'] = $role_name;

        if ($role_name == 'admin') {
            header("Location: ../report/report.php");
            exit();
        } elseif ($role_name == 'employee') {
            header("Location: ../index.php");
            exit();
        }
    } else {
        // Invalid username or password
        $error_message = "Invalid username or password!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

    <div class="container">
        <div class="login-box">
            <h2>Login</h2>
            <form method="POST" action="login.php">
                <div class="input-box">
                    <input type="text" name="username" required>
                    <label>Username</label>
                </div>

                <div class="input-box">
                    <input type="password" name="password" required>
                    <label>Password</label>
                </div>

                <div class="forgot-pass">
                    <a href="#">Forgot your password?</a>
                </div>

                <button type="submit" class="btn">Login</button>

                <div class="signup-link">
                    <a href="#">Signup</a>
                </div>

                <?php if (isset($error_message)) { ?>
                    <div class="error-message" style="color: red;">
                        <?php echo $error_message; ?>
                    </div>
                <?php } ?>
     

  </form>
</div>
<span style="--i:0;"></span>
<span style="--i:1;"></span>
<span style="--i:2;"></span>
<span style="--i:3;"></span>
<span style="--i:4;"></span>
<span style="--i:5;"></span>
<span style="--i:6;"></span>
<span style="--i:7;"></span>
<span style="--i:8;"></span>
<span style="--i:9;"></span>
<span style="--i:10;"></span>
<span style="--i:11;"></span>
<span style="--i:12;"></span>
<span style="--i:13;"></span>
<span style="--i:14;"></span>
<span style="--i:15;"></span>
<span style="--i:16;"></span>
<span style="--i:17;"></span>
<span style="--i:18;"></span>
<span style="--i:19;"></span>
<span style="--i:20;"></span>
<span style="--i:21;"></span>
<span style="--i:22;"></span>
<span style="--i:23;"></span>
<span style="--i:24;"></span>
<span style="--i:25;"></span>
<span style="--i:26;"></span>
<span style="--i:27;"></span>
<span style="--i:28;"></span>
<span style="--i:29;"></span>
<span style="--i:30;"></span>
<span style="--i:31;"></span>
<span style="--i:32;"></span>
<span style="--i:33;"></span>
<span style="--i:34;"></span>
<span style="--i:35;"></span>
<span style="--i:36;"></span>
<span style="--i:37;"></span>
<span style="--i:38;"></span>
<span style="--i:39;"></span>
<span style="--i:40;"></span>
<span style="--i:41;"></span>
<span style="--i:42;"></span>
<span style="--i:43;"></span>
<span style="--i:44;"></span>
<span style="--i:45;"></span>
<span style="--i:46;"></span>
<span style="--i:47;"></span>
<span style="--i:48;"></span>
<span style="--i:49;"></span>
   </div> 
</body>
</html>
