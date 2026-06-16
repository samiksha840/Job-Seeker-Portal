<?php
session_start();
require_once 'database/db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (!empty($name) && !empty($email) && !empty($password)) {
        try {
            // 1. Check if the email already exists
            $checkSql = "SELECT id FROM users WHERE email = :email";
            $checkStmt = $conn->prepare($checkSql);
            $checkStmt->execute([':email' => $email]);

            if ($checkStmt->rowCount() > 0) {
                $message = "<p style='color: red; font-weight: bold;'>Error: Email already registered.</p>";
            } else {
                // 2. Hash the password securely using standard PHP hashing
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

                // 3. Insert into the database matching your exact column names
                $insertSql = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
                $insertStmt = $conn->prepare($insertSql);
                
                if ($insertStmt->execute([
                    ':name' => $name,
                    ':email' => $email,
                    ':password' => $hashedPassword
                ])) {
                    $message = "<p style='color: green; font-weight: bold;'>Registration successful! <a href='login.php'>Click here to login</a></p>";
                }
            }
        } catch (PDOException $e) {
            $message = "<p style='color: red;'>Database Error: " . $e->getMessage() . "</p>";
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
    <title>Job Seeker Registration</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 50px; }
        .reg-container { max-width: 400px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); text-align: center; }
        input[type="text"], input[type="email"], input[type="password"] { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        input[type="submit"] { background-color: #008CBA; color: white; padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; }
        input[type="submit"]:hover { background-color: #0077A0; }
        .login-link { margin-top: 15px; display: block; color: #555; text-decoration: none; }
    </style>
</head>
<body>

<div class="reg-container">
    <h2>Job Seeker Registration</h2>
    <?php echo $message; ?>
    
    <form action="register.php" method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" value="Register">
    </form>
    
    <a class="login-link" href="login.php">Already have an account? Login here</a>
</div>

</body>
</html>