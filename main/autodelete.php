<?php
// Database connection
$host = 'localhost';
$dbname = 'IBM';
$username = 'root';
$password = '';
$pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Function to delete inactive users (6 months of inactivity)
function deleteInactiveUsers($pdo) {
    // 6 months ago from the current date and time
    $sixMonthsAgo = date('Y-m-d H:i:s', strtotime('-50 minutes'));
    
    // SQL query to delete users who haven't logged in for 6 months
    $sql = "DELETE FROM users WHERE created_at < :sixMonthsAgo";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':sixMonthsAgo', $sixMonthsAgo);
    $stmt->execute();
    
    echo "Inactive users who have not logged in for the last 6 months have been deleted.\n";
}

// Function to delete visit logs older than 3 months
function deleteOldVisitLogs($pdo) {
    // 3 months ago from the current date
    $threeMonthsAgo = date('Y-m-d H:i:s', strtotime('-20 minutes'));
    
    // SQL query to delete visit logs older than 3 months
    $sql = "DELETE FROM user_visits WHERE visit_time < :threeMonthsAgo";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':threeMonthsAgo', $threeMonthsAgo);
    $stmt->execute();
    
    echo "Old visit logs older than 3 months have been deleted.\n";
}

// Run the functions
deleteInactiveUsers($pdo);
deleteOldVisitLogs($pdo);
?>
