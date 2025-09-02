<?php
session_start(); // Start the session

// Check if the admin is logged in
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    // If not logged in, redirect to the login page
    header("Location: login.php");
    exit();
}

$servername = "localhost";  
$username = "root";         
$password = "";             
$dbname = "ibm";  

$conn = new mysqli($servername, $username, $password, $dbname); 

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


// Initialize modal-related variables
$showAddModal = false;
$showDeleteModal = false;
$message = "";
$message_type = "";

// DELETE Selected Purposes
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_ids'])) {
    if (!empty($_POST['delete_ids'])) {
        $delete_ids = implode(',', array_map('intval', $_POST['delete_ids'])); // sanitize input
        
        // SQL to delete multiple rows
        $delete_query = "DELETE FROM vst_reason WHERE id IN ($delete_ids)";
        if (mysqli_query($conn, $delete_query)) {
            $message = "Selected purposes have been deleted successfully.";
            $message_type = "success";
            $showDeleteModal = true; // Show delete success modal
        } else {
            $message = "Error deleting purposes: " . mysqli_error($conn);
            $message_type = "error";
        }
    }
}

// ADD a New Purpose
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_purpose'])) {
    $new_purpose = mysqli_real_escape_string($conn, $_POST['new_purpose']);
    
    if (!empty($new_purpose)) {
        $insert_query = "INSERT INTO vst_reason (purpose) VALUES ('$new_purpose')";
        if (mysqli_query($conn, $insert_query)) {
            $_SESSION['add_success'] = true;  // Store success flag in session
            header("Location: " . $_SERVER['PHP_SELF']);  // Redirect to avoid resubmission
            exit();
        } else {
            $message = "Error adding purpose: " . mysqli_error($conn);
            $message_type = "error";
        }
    }
}

// Fetch purposes from the database
$query = "SELECT * FROM vst_reason ORDER BY ID DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    $message = "Error fetching purposes: " . mysqli_error($conn);
    $message_type = "error";
}

// Check if the add success flag is set in session
$showAddModal = isset($_SESSION['add_success']) && $_SESSION['add_success'] === true;
if ($showAddModal) {
    unset($_SESSION['add_success']);  // Unset the session variable after showing the modal
}

?>


<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Form</title>
    <link rel="stylesheet" href="edit_form.css">
    <style>
      
    </style>
</head>
<body>

<div class="sidebar">
    <h3>Admin Panel</h3>
    <a href="main.php?section=users">Users</a>
    <a href="main.php?section=visits">Visit Logs</a>
    <a href="edit_form.php">Edit Form</a>
    <a href="admin_tab.php">Admin</a>
    <button class="btn" onclick="window.location.href='logout.php'">Logout</button>
</div>

<div class="content">
<h2>List of Purpose Description</h2>
    <div class="table-container">
        <form id="deleteForm" method="POST">
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th></th>
                            <th>Purpose Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><input type="checkbox" name="delete_ids[]" class="checkbox" value="<?php echo $row['id']; ?>"></td>
                                    <td><?php echo htmlspecialchars($row['purpose']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="2" style="text-align: center;">No purposes found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </form>
        
        <!-- Add New Purpose Section -->
<form method="POST">
    <div class="input-container">
        <input type="text" name="new_purpose" placeholder="Insert new purpose" required>
        <div class="btn-group">
        <button type="submit" class="btn">Add Purpose</button></div>
    </div>
</form>

<!-- Delete Selected Button Section -->
<div class="btn-group">
    <button type="submit" class="btn btn-danger" id="deleteSelectedBtn">Delete Selected</button>


    </div>
  <!-- Success Modal for Add -->
<div id="AddSuccessModal" class="modal" style="display: <?php echo $showAddModal ? 'block' : 'none'; ?>">
  <div class="modal-content modal-success">
    <h3><span class="section-icon">✅</span> Added Successfully!</h3>
    <p>Your new purpose has been added successfully.</p>
    <button class="btn" id="closeAddSuccess">Close</button>
  </div>
</div>

<!-- Success Modal for Delete -->
<div id="DeleteSuccessModal" class="modal" style="display: <?php echo $showDeleteModal ? 'block' : 'none'; ?>">
  <div class="modal-content modal-success">
    <h3><span class="section-icon">✅</span> Deleted Successfully!</h3>
    <p>Your selected purposes have been deleted successfully.</p>
    <button class="btn" id="closeDeleteSuccess">Close</button>
  </div>
</div>





<script>
    // Modal Control
    const DeleteSuccessModal = document.getElementById('DeleteSuccessModal');
    const AddSuccessModal = document.getElementById('AddSuccessModal');

    <?php if ($showDeleteModal): ?>
        DeleteSuccessModal.style.display = 'flex';
    <?php endif; ?>
    <?php if ($showAddModal): ?>
        AddSuccessModal.style.display = 'flex';
    <?php endif; ?>

    document.getElementById('closeDeleteSuccess').onclick = function() {
        DeleteSuccessModal.style.display = 'none';
    }

    document.getElementById('closeAddSuccess').onclick = function() {
        AddSuccessModal.style.display = 'none';
    }

    window.onclick = function(event) {
        if (event.target == DeleteSuccessModal) {
            DeleteSuccessModal.style.display = "none";
        } else if (event.target == AddSuccessModal) {
            AddSuccessModal.style.display = "none";
        }
    }

    // Trigger delete action
    document.getElementById('deleteSelectedBtn').addEventListener('click', function() {
        const checkboxes = document.querySelectorAll('input[name="delete_ids[]"]:checked');
        if (checkboxes.length > 0) {
            document.getElementById('deleteForm').submit();
        } else {
            alert("Please select at least one purpose to delete.");
        }
    });
</script>

</body>
</html>
