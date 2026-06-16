<?php
session_start();
require_once 'database/db.php';

// Route protection: Must be logged in to apply
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$job_id = isset($_GET['job_id']) ? intval($_GET['job_id']) : 0;
$message = "";

if ($job_id > 0) {
    try {
        // 1. Verify the job actually exists
        $jobCheck = $conn->prepare("SELECT title, company FROM jobs WHERE id = :job_id");
        $jobCheck->execute([':job_id' => $job_id]);
        $job = $jobCheck->fetch(PDO::FETCH_ASSOC);

        if ($job) {
            // 2. Check if this user has already applied to this specific job
            $appCheck = $conn->prepare("SELECT id FROM applications WHERE user_id = :user_id AND job_id = :job_id");
            $appCheck->execute([':user_id' => $user_id, ':job_id' => $job_id]);

            if ($appCheck->rowCount() > 0) {
                $message = "<div class='alert error'>You have already submitted an application for this position!</div>";
            } else {
                // 3. Insert the application record
                $insert = $conn->prepare("INSERT INTO applications (user_id, job_id) VALUES (:user_id, :job_id)");
                $insert->execute([':user_id' => $user_id, ':job_id' => $job_id]);
                
                $message = "<div class='alert success'>
                                Application submitted successfully for <strong>" . htmlspecialchars($job['title']) . "</strong> at " . htmlspecialchars($job['company']) . "! 🎉
                            </div>";
            }
        } else {
            $message = "<div class='alert error'>Job posting not found.</div>";
        }
    } catch (PDOException $e) {
        $message = "<div class='alert error'>Database Error: " . $e->getMessage() . "</div>";
    }
} else {
    $message = "<div class='alert error'>No job selected to apply for.</div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Application Status</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f6f9; text-align: center; padding: 50px; }
        .status-container { max-width: 500px; margin: 0 auto; background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .alert { padding: 15px; border-radius: 4px; font-weight: 500; margin-bottom: 25px; line-height: 1.6; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .back-btn { background-color: #008CBA; color: white; padding: 12px 24px; text-decoration: none; border-radius: 4px; font-weight: bold; display: inline-block; }
        .back-btn:hover { background-color: #0077A0; }
    </style>
</head>
<body>

<div class="status-container">
    <h2>Application Status</h2>
    <?php echo $message; ?>
    <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>

</body>
</html>