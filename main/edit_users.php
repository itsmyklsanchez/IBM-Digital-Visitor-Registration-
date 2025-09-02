<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ibm";

// Create database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check if selected users are passed in the query string
if (isset($_GET['selected_users'])) {
    $selectedUsers = explode(',', $_GET['selected_users']); // Convert user IDs to array
    $userIds = implode(",", array_map('intval', $selectedUsers)); // Sanitize IDs for SQL query
    $sql = "SELECT id, username, full_name, email FROM users WHERE id IN ($userIds)"; // Query for user data
    
    // Execute query and fetch user details
    $result = $conn->query($sql);
    $users = [];
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }

    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Users</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
        }

        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 15px;
            background-color: white;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        h1 {
            font-size: 22px;
            text-align: center;
            margin-bottom: 20px;
        }

        .user-edit {
            margin-bottom: 15px;
            padding: 10px;
            background-color: #fafafa;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        .user-edit label {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
            color: #333;
        }

        .user-edit input {
            width: 100%;
            padding: 6px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            background-color: #fafafa;
        }

        button {
            width: 100%;
            padding: 8px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }

        .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.6);
        animation: fadeIn 0.4s ease;
    }

    /* Modal content box */
    .modal-content {
        background-color: #fff;
        margin: 10% auto;
        padding: 30px;
        width: 80%;
        max-width: 400px;
        text-align: center;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        animation: slideUp 0.4s ease-out;
    }

    /* Modal close button */
    .close-btn {
        color: #aaa;
        font-size: 28px;
        font-weight: bold;
        position: absolute;
        top: 10px;
        right: 15px;
        cursor: pointer;
    }

    .close-btn:hover,
    .close-btn:focus {
        color: #000;
    }

    /* Modal heading */
    .modal-content h2 {
        font-size: 24px;
        color: #4CAF50;
        margin-bottom: 20px;
    }

    /* Modal text */
    .modal-content p {
        font-size: 16px;
        color: #555;
        margin-bottom: 20px;
    }

    /* Modal close button styling */
    .modal-btn {
        padding: 10px 20px;
        background-color: #4CAF50;
        color: white;
        border: none;
        border-radius: 4px;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .modal-btn:hover {
        background-color: #45a049;
    }

    /* Animations */
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    @keyframes slideUp {
        from {
            transform: translateY(50px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    /* Style for inactive/readonly fields */
input[readonly] {
    background-color: #f5f5f5; /* Light gray background */
    color: #777; /* Slightly darker text color */
    border: 1px solid #ccc; /* Light border to show it's inactive */
    cursor: not-allowed; /* Change cursor to indicate it's not editable */
}

input[readonly].inactive {
    background-color: #e0e0e0; /* Grayed-out background for better visibility */
    color: #aaa; /* Lighter text color */
    border: 1px solid #ddd; /* Lighter border */
    cursor: not-allowed; /* Prevent interaction */
}

    </style>
</head>
<body>

<div class="container">
    <h1>Edit User Details</h1>
    <form method="POST" action="save_change.php">
        <input type="hidden" name="selected_users" value="<?php echo implode(',', $selectedUsers); ?>" />
       <?php foreach ($users as $user): ?>
    <div class="user-edit">
        <label for="username_<?php echo $user['id']; ?>">Username:</label>
        <input type="text" name="username_<?php echo $user['id']; ?>" value="<?php echo htmlspecialchars($user['username']); ?>" readonly />

        <label for="full_name_<?php echo $user['id']; ?>">Full Name:</label>
        <input type="text" name="full_name_<?php echo $user['id']; ?>" value="<?php echo htmlspecialchars($user['full_name']); ?>" />

        <label for="email_<?php echo $user['id']; ?>">Email:</label>
        <input type="email" name="email_<?php echo $user['id']; ?>" value="<?php echo htmlspecialchars($user['email']); ?>" readonly />
    </div>
<?php endforeach; ?>

        <button type="submit">Save Changes</button>
    </form>
</div>

<!-- Modal -->
<div id="successModal" class="modal">
    <div class="modal-content">
        <span class="close-btn">&times;</span>
        <h2>Update Successful</h2>
        <p>The user details have been updated successfully.</p>
       
    </div>
</div>

<script>
    window.onload = function() {
        // Check if the 'status' query parameter is 'success'
        const urlParams = new URLSearchParams(window.location.search);
        const status = urlParams.get('status');

        if (status === 'success') {
            document.getElementById("successModal").style.display = "block";
        }

        // Close the modal when the close button is clicked
        document.querySelector(".close-btn").onclick = function() {
            document.getElementById("successModal").style.display = "none";
        }

        // Close the modal if the user clicks outside of it
        window.onclick = function(event) {
            if (event.target === document.getElementById("successModal")) {
                document.getElementById("successModal").style.display = "none";
            }
        }
    }
    
</script>

</body>
</html>
