    <?php

    include 'db_connection.php';

    session_start(); // Start the session

    if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
        // If not logged in, redirect to the login page
        header("Location: login.php");
        exit();
    }


    $showAddModal = false;
    $showDeleteModal = false;
    $showPasswordChangeModal = false;
    $message = "";
    $message_type = "";

    // Fetch admins from the database
    $query = "SELECT * FROM admin_users ORDER BY admin_key DESC, id DESC";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        $message = "Error fetching admins: " . mysqli_error($conn);
        $message_type = "error";
    }

    // ADD a New Admin
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_full_name'], $_POST['new_username'], $_POST['password'])) {
        $new_full_name = mysqli_real_escape_string($conn, $_POST['new_full_name']);
        $new_username = mysqli_real_escape_string($conn, $_POST['new_username']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);
    
        // Default to 0 if not set, or 1 if the checkbox is checked
        $admin_key = isset($_POST['admin_key']) && $_POST['admin_key'] == '1' ? 1 : 0;
        
        if (!empty($new_full_name) && !empty($new_username) && !empty($password)) {
            // Insert into the database with the proper admin_key value
            $insert_query = "INSERT INTO admin_users (full_name, username, password, admin_key) 
                             VALUES ('$new_full_name', '$new_username', '$password', '$admin_key')";
            
            if (mysqli_query($conn, $insert_query)) {
                $_SESSION['add_success'] = true;
                header("Location: " . $_SERVER['PHP_SELF']);  // Redirect to avoid resubmission
                exit();
            } else {
                $message = "Error adding admin: " . mysqli_error($conn);
                $message_type = "error";
            }
        } else {
            $message = "Please fill in all required fields.";
            $message_type = "error";
        }
    }
    
    
    // Delete Admin
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_ids'])) {
        if (!empty($_POST['delete_ids'])) {
            $delete_ids = implode(',', array_map('intval', $_POST['delete_ids'])); // Sanitize input
            
            // SQL to delete multiple admins
            $delete_query = "DELETE FROM admin_users WHERE id IN ($delete_ids)";
            if (mysqli_query($conn, $delete_query)) {
                $message = "Selected admins have been deleted successfully.";
                $message_type = "success";
                $_SESSION['delete_success'] = true; // Store delete success flag in session
                header("Location: " . $_SERVER['PHP_SELF']);  // Redirect to avoid resubmission
                exit();
            } else {
                $message = "Error deleting admins: " . mysqli_error($conn);
                $message_type = "error";
            }
        } else {
            $message = "No admins selected for deletion.";
            $message_type = "error";
        }
    }

    // Check if the delete success flag is set in session
    $showDeleteModal = isset($_SESSION['delete_success']) && $_SESSION['delete_success'] === true;
    if ($showDeleteModal) {
        unset($_SESSION['delete_success']);  // Unset the session variable after showing the modal
    }

    // Check if the add success flag is set in session
    $showAddModal = isset($_SESSION['add_success']) && $_SESSION['add_success'] === true;
    if ($showAddModal) {
        unset($_SESSION['add_success']);  // Unset the session variable after showing the modal
    }

    // Update Password for selected admins
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_password'], $_POST['admin_ids'])) {
    $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);
    $admin_ids = explode(',', $_POST['admin_ids']); // Get selected admin IDs

    if (!empty($new_password)) {
       
        $admin_ids_imploded = implode(',', array_map('intval', $admin_ids));
        $update_query = "UPDATE admin_users SET password = '$new_password' WHERE id IN ($admin_ids_imploded)";
        
        if (mysqli_query($conn, $update_query)) {
            $message = "Password(s) updated successfully.";
            $message_type = "success";
            $showPasswordChangeModal = true; // Show password change success modal
        } else {
            $message = "Error updating password(s): " . mysqli_error($conn);
            $message_type = "error";
        }
    }
}


    ?>

    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Management</title>
        <!-- Custom CSS -->
        <link rel="stylesheet" href="edit_form.css">
        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
        <!-- DataTables CSS -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
        
        <!-- jQuery -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <!-- Popper.js -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
        <!-- Bootstrap JS -->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
        <!-- DataTables JS -->
        <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>


    </head>
    <style>
        * {
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;

        
}
        button[disabled] {
        background-color: #d3d3d3; /* Light gray background */
        color: #a0a0a0; /* Light gray text */
        border: 1px solid #d3d3d3; /* Same color border as background */
        cursor: not-allowed; /* Change the cursor to indicate it's disabled */
        pointer-events: none; /* Prevent any interaction with the button */
        }
        tr .highlight {
        background-color:rgb(101, 145, 184); /* Light blue background */
        color: white;
    
        
    }
    </style>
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
        <h2>List of Admins</h2>
        <div class="table-container">
            <form id="deleteForm" method="POST">
                <div class="table-wrapper">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Full Name</th>
                                <th>Username</th>
                                <th>Password</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <?php 
            $highlight = ($row['admin_key'] == 1) ? 'highlight' : '';  // Check for admin_key == 1
            ?>
            <td class="<?php echo $highlight; ?>">
    <input type="checkbox" name="delete_ids[]" class="checkbox" value="<?php echo $row['id']; ?>"
           style="display: <?php echo ($_SESSION['admin_key'] != 1) ? 'none' : 'center'; ?>;">
</td>

            <td class="<?php echo $highlight; ?>"><?php echo htmlspecialchars($row['full_name']); ?></td>
            <td class="<?php echo $highlight; ?>"><?php echo htmlspecialchars($row['username']); ?></td>
            <td class="<?php echo $highlight; ?>">********</td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="4" style="text-align: center;">No admins found.</td>
    </tr>
<?php endif; ?>

                        </tbody>
                    </table>
                </div>
            </form>
            
            <br>    

            <!-- Delete Selected Button Section -->
            <div class="custom-btn-group">
            <button type="submit" class="custom-btn custom-btn-danger" id="deleteSelectedBtn" style="display: 
            <?php echo ($_SESSION['admin_key'] != 1) ? 'none' : 'block'; ?>;">Delete Selected </button>

                <button type="button" class="custom-btn custom-btn-info" id="changePasswordBtn" style="display:
        <?php echo ($_SESSION['admin_key'] != 1) ? 'none' : 'block';?>;"> Change Password </button>
            </div>
        </div>
        
        <form method="POST" style="display: <?php echo ($_SESSION['admin_key'] != 1) ? 'none' : 'block'; ?>">
    <div class="input-container">
        <input type="text" name="new_full_name" placeholder="Full Name" required>
        <input type="text" name="new_username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>

        <input type="checkbox" id="yes" name="admin_key" value="1" style="width: 15px; height: 15px; cursor: pointer; margin-right: 2px; accent-color: #5469d4;">
<label for="yes" style="font-size: 16px; cursor: pointer; color: #333;">Grant Key</label>


        <div class="btn-group">
            <button type="submit" class="btn">Add Admin</button>
        </div>
    </div>
</form>




        <!-- Success Modal for Add -->
        <div id="AddSuccessModal" class="modal" style="display: <?php echo $showAddModal ? 'block' : 'none'; ?>">
            <div class="modal-content modal-success">
                <h3><span class="section-icon">✅</span> Added Successfully!</h3>
                <p>Your new admin has been added successfully.</p>
                <button class="btn" id="closeAddSuccess">Close</button>
            </div>
        </div>

            <!-- Change Password Modal -->
            <div id="ChangePasswordModal" class="modal" style="display: none;">
            <div class="modal-content">
                <h3><span class="section-icon">🔑</span> Change Password</h3>
                <form method="POST" id="changePasswordForm">
                    <input type="hidden" name="admin_ids" id="admin_ids" value="">
                    <input type="password" name="new_password" id="new_password" placeholder="New Password" required>
                    <button type="submit" class="btn">Change Password</button>
                    <button type="button" class="btn btn-danger" id="closeChangePasswordModal">Close</button>
                </form>
            </div>
        </div>

        <!-- Success Modal for Password Change -->
        <div id="PasswordChangeSuccessModal" class="modal" style="display: <?php echo $showPasswordChangeModal ? 'block' : 'none'; ?>">
            <div class="modal-content modal-success">
                <h3><span class="section-icon">✅</span> Password Changed Successfully!</h3>
                <p>The password for the selected admins has been updated.</p>
                <button class="btn" id="closePasswordModal">Close</button>
            </div>
        </div>

        <!-- Success Modal for Delete -->
        <div id="DeleteSuccessModal" class="modal" style="display: <?php echo $showDeleteModal ? 'block' : 'none'; ?>">
            <div class="modal-content modal-success">
                <h3><span class="section-icon">✅</span> Deleted Successfully!</h3>
                <p>Your selected admins have been deleted successfully.</p>
                <button class="btn" id="closeDeleteSuccess">Close</button>
            </div>
        </div>

        <script>
        $(document).ready(function() {
            // Initialize DataTables
            $('.table').DataTable({
                paging: true,          // Enable pagination
                searching: true,       // Enable search bar
                ordering: true,        // Enable column ordering
                info: true,            // Show table information
                lengthChange: true,    // Allow users to change page length
                language: {
                    emptyTable: "No admins available",
                    search: "Search Admins:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    infoEmpty: "No entries to show",
                    infoFiltered: "(filtered from _MAX_ total entries)"
                }
            });

            // Show modals based on conditions from PHP
            <?php if ($showDeleteModal): ?>
                $('#DeleteSuccessModal').modal('show');
            <?php endif; ?>
            <?php if ($showAddModal): ?>
                $('#AddSuccessModal').modal('show');
            <?php endif; ?>
            <?php if ($showPasswordChangeModal): ?>
                $('#PasswordChangeSuccessModal').modal('show');
            <?php endif; ?>
        });
    </script>


        <script>
        // Modal Control
        const DeleteSuccessModal = document.getElementById('DeleteSuccessModal');
        const AddSuccessModal = document.getElementById('AddSuccessModal');
        const PasswordChangeSuccessModal = document.getElementById('PasswordChangeSuccessModal');
        const ChangePasswordModal = document.getElementById('ChangePasswordModal');

        // Show modals based on conditions from PHP
        <?php if ($showDeleteModal): ?>
            DeleteSuccessModal.style.display = 'flex';
        <?php endif; ?>
        <?php if ($showAddModal): ?>
            AddSuccessModal.style.display = 'flex';
        <?php endif; ?>
        <?php if ($showPasswordChangeModal): ?>
            PasswordChangeSuccessModal.style.display = 'flex';
        <?php endif; ?>

        // ----- DELETE FUNCTION -----
        // Show success modal for Delete
        document.getElementById('closeDeleteSuccess').onclick = function() {
    
            DeleteSuccessModal.style.display = 'none';
            
        };

        // Trigger delete action
        document.getElementById('deleteSelectedBtn').addEventListener('click', function() {
            const checkboxes = document.querySelectorAll('input[name="delete_ids[]"]:checked');
            if (checkboxes.length > 0) {
                document.getElementById('deleteForm').submit(); 
                
            } else {
                alert("Please select at least one admin to delete.");
            }
        });

        

        // ----- ADD FUNCTION -----
        // Close button for Add Success Modal
        document.getElementById('closeAddSuccess').onclick = function() {
            AddSuccessModal.style.display = 'none';
        };

        // ----- PASSWORD CHANGE FUNCTION -----
        // Open the Change Password modal when button is clicked
        document.getElementById('changePasswordBtn').addEventListener('click', function() {
            const selectedAdmins = document.querySelectorAll('input[name="delete_ids[]"]:checked');
            if (selectedAdmins.length > 0) {
                const adminIds = Array.from(selectedAdmins).map(admin => admin.value);
                document.getElementById('admin_ids').value = adminIds.join(',');
                document.getElementById('ChangePasswordModal').style.display = 'flex';
            } else {
                alert("Please select at least one admin.");
            }
        });

        // Close Change Password Modal
        document.getElementById('closeChangePasswordModal').onclick = function() {
            ChangePasswordModal.style.display = 'none';
        }

        document.getElementById('closePasswordModal').onclick = function(event) {
            PasswordChangeSuccessModal.style.display = 'none';
        };

        // Close modal if clicked outside the modal content (Change Password Success)
        window.onclick = function(event) {
            if (event.target == PasswordChangeSuccessModal) {
                PasswordChangeSuccessModal.style.display = "none";
            }
        };
    </script>

    


    </body>
    </html>
