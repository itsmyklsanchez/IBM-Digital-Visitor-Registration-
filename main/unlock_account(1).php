<?php
// Include the database connection
include 'db_connection.php';  // Use the correct file path if it's in a different folder

// Check if the username is passed via POST
if (isset($_POST['unlock_username'])) {
    $username = $_POST['unlock_username'];
    $newPassword = 'user123';
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT); // Hash the new password

    // SQL query to update the user's account status and password
    $query = "UPDATE users SET account_locked = 0, failed_attempts = 0, password = ? WHERE username = ?";

    if ($stmt = $conn->prepare($query)) {
        $stmt->bind_param('ss', $hashedPassword, $username);
        $stmt->execute();

        // Check if the update was successful
        if ($stmt->affected_rows > 0) {
            echo "Account unlocked successfully and password reset to 'user123'.";
        } else {
            echo "Error unlocking account or account not found.";
        }

        $stmt->close();
    } else {
        echo "Error preparing query: " . $conn->error;
    }
} else {
    echo "No username provided.";
}

// Close the database connection
$conn->close();
?>
