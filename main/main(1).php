<?php

include 'maintry.php';
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {

  header("Location: login.php");
  exit();
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel</title>

<link rel="stylesheet" href="main.css">

  <style>
  /* Shared Styles */
* {
  padding: 0;
  margin: 0;
  box-sizing: border-box;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
.btn-secondary {
    padding: 10px 20px;
    font-size: 14px;
    background-color: #6c757d; /* Grey color for secondary button */
    color: white;
    border: 1px solid #6c757d; /* Same grey color as background */
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s ease, border-color 0.3s ease;
}

.btn-secondary:hover {
    background-color: #5a6268; /* Darker grey when hovered */
    border-color: #545b62; /* Darker border color when hovered */
}

.btn-secondary:active {
    background-color: #4e555b; /* Even darker grey on click */
    border-color: #4e555b; /* Matching active border color */
}

.btn-secondary:disabled {
    background-color: #e2e6ea; /* Light grey when disabled */
    border-color: #dae0e5;
    color: #6c757d; /* Greyed-out text when disabled */
    cursor: not-allowed;
}
.header-container {
  display: flex;
  align-items: center; 
  justify-content: space-between; 
  width: 50%; 
}


  </style>


</head>
<body>
  <div class="sidebar">
    <h3>Admin Panel</h3>
    <a href="?section=users" class="<?php echo $section === 'users' ? 'active' : ''; ?>">Users</a>
    <a href="?section=visits" class="<?php echo $section === 'visits' ? 'active' : ''; ?>">Visit Logs</a>
    <a href="edit_form.php"> Edit Form</a>
    <a href="admin_tab.php"> Admin</a>
    <button class="btn" onclick="window.location.href='logout.php'">Logout</button>
  </div>
 
  <div class="content">
  
<form action="" method="POST">
<div class="header-container">
 
  <button type="button" id="printBtn" class="btn btn-secondary" style="padding: 10px 5px; font-size: 14px; cursor: pointer; background-color:#000000;">Print</button>
  <h2><?php echo ucfirst($section); ?></h2>
</div>

  <table class="table">
    <thead>
      <tr>
        <th></th>
        <?php if ($section === 'users'): ?>
          <th>Username</th>
          <th>Full Name</th>
          <th>Email</th>
          <th>Status</th> 
        <?php elseif ($section === 'visits'): ?>
          <th>Username</th> 
          <th>Full Name</th>
          <th>Visit Time</th>
          <th>Visit Purpose</th>
          <th>Email</th>
        <?php endif; ?>
      </tr>
    </thead>
    <tbody>
      <?php if ($section === 'users'): ?>
        <?php foreach ($users as $user): ?>
          <tr>
            <td><input type="checkbox" name="delete_ids[]" value="<?php echo $user['id']; ?>" class="checkbox"></td>
            <td><?php echo $user['username']; ?></td>
            <td><?php echo $user['full_name']; ?></td>
            <td><?php echo $user['email']; ?></td>
            <td>
            <?php if (isset($user['account_locked']) && (int)$user['account_locked'] === 1): ?>
              <!-- Button to unlock the account -->
              <button class="btn btn-danger lock-account" data-username="<?php echo $user['username']; ?>">Unlock Account</button>
            <?php else: ?>
              <!-- Show that the account is not locked -->
              <span>Unlocked</span>
            <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php elseif ($section === 'visits'): ?>
        <?php foreach ($visits as $visit): ?>
          <tr>
            <td><input type="checkbox" name="delete_ids[]" value="<?php echo $visit['visit_id']; ?>" class="checkbox"></td>
            <td><?php echo $visit['username']; ?></td>
            <td><?php echo $visit['full_name']; ?></td>
            <td><?php echo $visit['visit_time']; ?></td>
            <td><?php echo $visit['visit_purpose']; ?></td>
            <td><?php echo $visit['email']; ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>

  <div class="btn-group">
  <?php if ($section !== 'users'): ?>
  <button type="button" class="btn" id="filterBtn">Filter Data</button>
  <?php endif; ?>   <?php if ($section !== 'users'): ?>
    <button type="reset" id="Reset" class="btn btn-secondary" style="padding: 10px 20px; font-size: 14px; cursor: pointer;">Reset</button> <?php endif; ?> 
    <button type="button" class="btn btn-warning" id="editBtn">Edit Selected</button>
    <button type="submit" class="btn btn-danger deleteBtn">Delete Selected</button>
  </div>
</form>

<!-- Pagination -->
<div class="pagination">
  <?php for ($i = 1; $i <= $total_pages; $i++): ?>
    <a href="?section=<?php echo $section; ?>&page=<?php echo $i; ?>" class="<?php echo ($i === $page) ? 'active' : ''; ?>"><?php echo $i; ?></a>
  <?php endfor; ?>
</div>


  <!-- Iframe Modal -->
<div id="iframeModal" class="modal">
  <div class="modal-content">
  
    <span class="close">&times;</span>
    <h3>Edit Information</h3>
    <iframe id="iframeContent" width="100%" height="400px" frameborder="0"></iframe>
    <div class="btn-group">
    <button id="closemodalbtn" class="btn btn-danger">Close</button>
    </div>
  </div>
  
</div>

  <!-- Modal -->
  <div id="deleteModal" class="modal">
    <div class="modal-content">
      <span class="close">&times;</span>
      <h3>Confirm Deletion</h3>
      <p>Are you sure you want to delete the selected items?</p>
      <div class="btn-group">
        <button id="confirmDelete" class="btn btn-warning">Yes, Delete</button>
        <button id="cancelDelete" class="btn btn-danger" >Cancel</button>
      </div>
    </div>
  </div>
<!-- Edit Confirmation Modal -->
<div id="editModal" class="modal">
  <div class="modal-content">
    <span class="close">&times;</span>
    <h3>Confirm Edit</h3>
    <p>Are you sure you want to edit the selected items?</p>
    <div class="btn-group">
      <button id="confirmEdit" class="btn btn-warning">Yes, Edit</button>
      <button id="cancelEdit" class="btn btn-danger">Cancel</button>
    </div>
  </div>
</div>

  <!-- Filter Modal -->
  <div id="filterModal" class="modal" style="display: none; justify-content: center; align-items: center;">
    <div class="modal-content" style="width: 100%; max-width: 600px; padding: 20px; border-radius: 10px; background-color: white;">
        <span class="close" style="cursor: pointer; font-size: 20px;">&times;</span>
        <h3>Filter Data</h3>
        <form id="filterForm" method="POST" style="display: flex; flex-wrap: wrap; justify-content: space-between; gap: 20px;">
            <div style="flex: 1;">
                <label for="minDate" style="font-weight: bold;">Start Date:</label>
                <input type="date" id="minDate" name="start_date" value="<?php echo $start_date; ?>" style="padding: 5px; width: 100%;">
            </div>
            <div style="flex: 1;">
                <label for="maxDate" style="font-weight: bold;">End Date:</label>
                <input type="date" id="maxDate" name="end_date" value="<?php echo $end_date; ?>" style="padding: 5px; width: 100%;">
            </div>
            <div style="flex: 1; display: flex; justify-content: space-between; align-items: center;">
            <button type="submit" class="btn btn-warning" style="padding: 10px 20px; font-size: 14px; cursor: pointer;">Apply Filter</button> 
            <button type="button" class="btn btn-danger" id="cancelFilterBtn" style="padding: 10px 20px; font-size: 14px; cursor: pointer;">Cancel</button>
            </div>
        </form>
    </div>
</div>




      <script src="main.js" defer></script>
      <script src="main_filter.js" defer></script>
      <script src="main_print.js" defer></script>
    
</body>
</html>
