<?php
// Database connection
$host = 'localhost';
$dbname = 'IBM';
$username = 'root';
$password = '';
$pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

function deleteInactiveUsers($pdo) {
    // 6 months ago from the current date
    $sixMonthsAgo = date('Y-m-d H:i:s', strtotime('-6 months'));

    // Fetch users and their last visit time
    $sql = "SELECT u.id, u.username, MAX(v.visit_time) AS last_visit_time
            FROM users u
            LEFT JOIN user_visits v ON u.id = v.user_id
            GROUP BY u.id";
    $stmt = $pdo->query($sql);
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($users as $user) {
        // Check if the user has logged in within the last 6 months
        if ($user['last_visit_time'] < $sixMonthsAgo || $user['last_visit_time'] === null) {


            
            // Delete visit logs for this user
            $deleteLogsSql = "DELETE FROM user_visits WHERE user_id = :user_id";
            $deleteLogsStmt = $pdo->prepare($deleteLogsSql);
            $deleteLogsStmt->bindParam(':user_id', $user['id']);
            $deleteLogsStmt->execute();

            // Delete the user from the users table
            $deleteUserSql = "DELETE FROM users WHERE id = :user_id";
            $deleteUserStmt = $pdo->prepare($deleteUserSql);
            $deleteUserStmt->bindParam(':user_id', $user['id']);
            $deleteUserStmt->execute();

            echo "User {$user['username']} and their logs have been deleted.\n";
        }
    }
}


// Function to delete visit logs older than 3 months
function deleteOldVisitLogs($pdo) {
    // 3 months ago from the current date
    $threeMonthsAgo = date('Y-m-d H:i:s', strtotime('-3 months'));
    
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
