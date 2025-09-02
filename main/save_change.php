<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ibm";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check for connection errors
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selectedUsers = explode(',', $_POST['selected_users']);
    $errors = [];

    // Iterate over each selected user ID
    foreach ($selectedUsers as $userId) {
        $userId = intval($userId);  // Convert to integer

        // Collect update fields
        $updateFields = [];
        $params = []; // Initialize an empty array for parameters
        $types = '';   // Initialize types string

        // Check for username update
        if (isset($_POST["username_$userId"])) {
            $username = $conn->real_escape_string($_POST["username_$userId"]);
            $updateFields[] = "username = ?";
            $params[] = $username;
            $types .= 's'; // String for username
        }

        // Check for full_name update
        if (isset($_POST["full_name_$userId"])) {
            $fullName = $conn->real_escape_string($_POST["full_name_$userId"]);
            $updateFields[] = "full_name = ?";
            $params[] = $fullName;
            $types .= 's'; // String for full_name
        }

        // Check for email update and validate it
        if (isset($_POST["email_$userId"])) {
            $email = $conn->real_escape_string($_POST["email_$userId"]);
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Invalid email format for user ID " . $userId;
            } else {
                $updateFields[] = "email = ?";
                $params[] = $email;
                $types .= 's'; // String for email
            }
        }

        // If there are no validation errors, proceed with the update
        if (empty($errors)) {
            // Build the SQL update query with placeholders
            $updateQuery = "UPDATE users SET " . implode(', ', $updateFields) . " WHERE id = ?";

            if ($stmt = $conn->prepare($updateQuery)) {
                // Add the user ID to parameters as it's required for the WHERE clause
                $params[] = $userId;
                $types .= 'i'; // Integer for user ID

                // Bind the parameters
                $stmt->bind_param($types, ...$params);

                // Execute the query and check for success
                if ($stmt->execute()) {
                    // Update successful, no action needed here
                } else {
                    // Error during update
                    $errors[] = "Error updating user with ID $userId: " . $stmt->error;
                }

                // Close the statement
                $stmt->close();
            } else {
                // Error preparing query
                $errors[] = "Error preparing the query for user ID $userId: " . $conn->error;
            }
        }
    }

    // If there are no errors, return success
    if (empty($errors)) {
       header('Location: edit_users.php?selected_users=' . implode(',', $selectedUsers) . '&status=success');
    } else {
        // If there are errors, return them
        echo json_encode(['status' => 'error', 'message' => implode(", ", $errors)]);
    }
}

$conn->close();
?>
