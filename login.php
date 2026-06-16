<?php
session_start();
require_once 'database/db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (!empty($email) && !empty($password)) {
        try {
            // Fetch user records mapping exactly to your table schema
            $sql = "SELECT id, name, email, password FROM users WHERE email = :email";
            $stmt = $conn->prepare($sql);
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verify password using safe modern decryption validation checks
            if ($user && password_verify($password, $user['password'])) {
                // Assign persistent login tokens across dashboard routing maps
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];

                header("Location: dashboard.php");
                exit();
            } else {
                $message = "<p style='color: red; font-weight: bold;'>Error: Invalid email or password.</p>";
            }
        } catch (PDOException $e) {
            $message = "<p style='color: red;'>Database Query Error: " . $e->getMessage() . "</p>";
        }
    } else {
        $message = "<p style='color: red; font-weight: bold;'>Please fill in all fields.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Job Seeker Login</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 50px; }
        .login-container { max-width: 400px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); text-align: center; }
        input[type="email"], input[type="password"] { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        input[type="submit"] { background-color: #008CBA; color: white; padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; }
        input[type="submit"]:hover { background-color: #0077A0; }
        .reg-link { margin-top: 15px; display: block; color: #555; text-decoration: none; }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Job Seeker Login</h2>
    <?php echo $message; ?>
    
    <form action="login.php" method="POST">
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" value="Login">
    </form>
    
    <a class="reg-link" href="register.php">Don't have an account? Register here</a>
</div>

</body>
</html>