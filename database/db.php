<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "job_portal";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e)  {
        die("Database Connection Failed: " . $e->getMessage());
}
?>