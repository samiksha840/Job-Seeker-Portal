<?php
session_start();
require_once 'database/db.php';

// Route protection: Redirect to login if user isn't authenticated
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch all available job listings from the database
try {
    $sql = "SELECT * FROM jobs ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching jobs: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Candidate Dashboard</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 0; }
        .navbar { background-color: #008CBA; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .navbar h1 { margin: 0; font-size: 22px; }
        .logout-btn { background-color: #ff4d4d; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px; font-weight: bold; }
        .logout-btn:hover { background-color: #cc0000; }
        
        .container { max-width: 800px; margin: 30px auto; padding: 0 20px; }
        .welcome-msg { margin-bottom: 25px; color: #333; }
        
        .job-card { background: white; padding: 20px; margin-bottom: 20px; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border-left: 5px solid #008CBA; }
        .job-title { margin: 0 0 5px 0; color: #222; font-size: 20px; }
        .job-meta { font-size: 14px; color: #777; margin-bottom: 15px; }
        .job-meta span { margin-right: 15px; font-weight: 500; }
        .job-desc { color: #555; line-height: 1.5; margin-bottom: 15px; }
        
        .apply-btn { background-color: #4CAF50; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-size: 14px; font-weight: bold; text-decoration: none; display: inline-block; }
        .apply-btn:hover { background-color: #45a049; }
    </style>
</head>
<body>

<div class="navbar">
    <h1>Job Portal Board Layout</h1>
    <a class="logout-btn" href="logout.php">Logout</a>
</div>

<div class="container">
    <div class="welcome-msg">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! 👋</h2>
        <p>Browse the latest active openings and submit your application instantly.</p>
    </div>

    <h3>Available Job Postings</h3>
    
    <?php if (count($jobs) > 0): ?>
        <?php foreach ($jobs as $job): ?>
            <div class="job-card">
                <h4 class="job-title"><?php echo htmlspecialchars($job['title']); ?></h4>
                <div class="job-meta">
                    <span style="color: #008CBA;"><?php echo htmlspecialchars($job['company']); ?></span>
                    <span>📍 <?php echo htmlspecialchars($job['location']); ?></span>
                    <span>💰 <?php echo htmlspecialchars($job['salary']); ?></span>
                </div>
                <p class="job-desc"><?php echo htmlspecialchars($job['description']); ?></p>
                <a href="apply.php?job_id=<?php echo $job['id']; ?>" class="apply-btn">Apply Now</a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No job openings found at the moment. Check back soon!</p>
    <?php endif; ?>
</div>

</body>
</html>