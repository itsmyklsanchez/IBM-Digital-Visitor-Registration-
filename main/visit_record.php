<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get POST data
    $username = $_POST['username'];
    $password = $_POST['password'];
    $visitReason = $_POST['visitReason'];
    $otherReason = $_POST['otherReason'] ?? null;

    // Validation (e.g., if "Other" reason selected, otherReason is required)
    if ($visitReason === 'Other' && empty($otherReason)) {
        echo json_encode(['status' => 'error', 'message' => 'Other reason not specified']);
        exit;
    }

    // Database connection
    $conn = new mysqli('localhost', 'root', '', 'ibm');
    if ($conn->connect_error) {
        echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
        exit;
    }

    // Verify the username
    $stmt = $conn->prepare("SELECT id, password, failed_attempts, account_locked FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($userId, $storedPassword, $failedAttempts, $accountLocked);
        $stmt->fetch();

        // Check if account is locked
        if ($accountLocked) {
            echo json_encode(['status' => 'locked', 'message' => 'Account is locked due to multiple failed login attempts']);
            exit;
        }

        // Check password
        if (password_verify($password, $storedPassword)) {
            // Reset failed attempts on successful login
            $resetStmt = $conn->prepare("UPDATE users SET failed_attempts = 0 WHERE id = ?");
            $resetStmt->bind_param("i", $userId);
            $resetStmt->execute();
            $resetStmt->close();

            // Insert visit record
            $visitStmt = $conn->prepare("INSERT INTO user_visits (username, visit_time, visit_purpose) VALUES (?, NOW(), ?)");
            $visitPurpose = $visitReason === 'Other' ? $otherReason : $visitReason;
            $visitStmt->bind_param("ss", $username, $visitPurpose);

            if ($visitStmt->execute()) {
                echo json_encode(['status' => 'success', 'message' => 'Visit successfully recorded']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Error recording visit']);
            }

            $visitStmt->close();
        } else {
            // Increment failed attempts
            $failedAttempts++;
            $lockAccount = 0;

            if ($failedAttempts >= 3) { // Lock account after 3 failed attempts
                $lockAccount = 1;
            }

            $updateStmt = $conn->prepare("UPDATE users SET failed_attempts = ?, account_locked = ? WHERE id = ?");
            $updateStmt->bind_param("iii", $failedAttempts, $lockAccount, $userId);
            $updateStmt->execute();
            $updateStmt->close();

            if ($lockAccount) {
                echo json_encode(['status' => 'locked', 'message' => 'Account locked due to multiple failed login attempts']);
            } else {
                echo json_encode(['status' => 'user_not_found', 'message' => 'Invalid username or password']);
            }
        }
    } else {
        echo json_encode(['status' => 'user_not_found', 'message' => 'User not found']);
    }

    $stmt->close();
    $conn->close();
}
?>
