<?php

include 'maintry.php';

?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel</title>

<!-- Include Bootstrap CSS (remove your main.css if it's conflicting with Bootstrap) -->
<link rel="stylesheet" href="main.css"> <!-- Only if necessary, ensure it's after Bootstrap CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">


<!-- jQuery and Popper.js (required for Bootstrap 4) -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>



<style>
/* Shared Styles */
* {
  padding: 0;
  margin: 0;
  box-sizing: border-box;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

ul, ol {
  list-style: none; /* Remove bullets globally */
}

::marker {
  display: none; /* Hide markers */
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
<h2><?php echo ucfirst($section); ?></h2>
  <table class="table table-striped table-bordered" id="<?php echo $section; ?>Table">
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

  <div class="custom-btn-group">
    <button type="button" class="custom-btn custom-btn-warning" id="editBtn">Edit Selected</button>
    <button type="submit" class="custom-btn custom-btn-danger" id="deleteBtn">Delete Selected</button>
</div>

<div class="custom-btn-group">
<?php if ($section === 'visits'): ?>
    <div class="date-range">
        <form method="POST" action="main.php" class="date-filter-form">
            
            <button type="button" class="custom-btn custom-btn-info" data-toggle="modal" data-target="#filterModal">Filter</button>
          </form>

        <button type="button" class="custom-btn custom-btn-info" id="printBtn">Print</button>
    </div>
    <?php endif; ?>
        </div>


</form>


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

<!-- Modal -->
<div class="modal fade" id="filterModal" tabindex="-1" role="dialog" aria-labelledby="filterModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="filterModalLabel">Select Date Range</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="POST" action="main.php" class="date-filter-form">
          <div class="form-group">
            <label for="start_date">Start Date:</label>
            <input type="date" name="start_date" id="start_date" class="form-control">
          </div>
          
          <div class="form-group">
            <label for="end_date">End Date:</label>
            <input type="date" name="end_date" id="end_date" class="form-control">
          </div>
          
          <button type="submit" class="btn btn-info">Apply Filter</button>
        </form>
      </div>
    </div>
  </div>
</div>

  <script>
    $(document).ready(function () {
      // Initialize DataTable for Users and Visits
      $('#usersTable').DataTable({
        pageLength: 5, // Default rows per page
        order: [[1, 'asc']], // Default sorting on the Username column
        columnDefs: [
          { orderable: false, targets: 0 } // Disable sorting for the checkbox column
        ]
      });

      $('#visitsTable').DataTable({
        pageLength: 5,
        order: [[1, 'asc']],
        columnDefs: [
          { orderable: false, targets: 0 }
        ]
      });
    });
  </script>



<script>
  document.addEventListener('DOMContentLoaded', function () {
  const iframeModal = document.getElementById("iframeModal");
  const resetPasswordButtons = document.querySelectorAll('.reset-password');
  const unlockAccountButtons = document.querySelectorAll('.lock-account');
  const deleteModal = document.getElementById("deleteModal");
  const editModal = document.getElementById("editModal");
  const confirmDeleteBtn = document.getElementById("confirmDelete");
  const cancelDeleteBtn = document.getElementById("cancelDelete");
  const closeDeleteModal = document.querySelector(".close");
  const confirmEditBtn = document.getElementById("confirmEdit");
  const cancelEditBtn = document.getElementById("cancelEdit");
  const closeEditModal = document.querySelector(".close");
  const closeIframeModal = iframeModal.querySelector(".close");
  const closeModalBtn = document.getElementById('closemodalbtn'); // Correctly get the close button by ID  

  // Handle Unlock Account Button Click
  unlockAccountButtons.forEach(button => {
    button.addEventListener('click', function () {
      const username = this.getAttribute('data-username');
      if (confirm("Are you sure you want to unlock this account?")) {
        const formData = new FormData();
        formData.append('unlock_username', username);

        fetch('unlock_account.php', {
          method: 'POST',
          body: formData
        })
        .then(response => response.text())
        .then(data => alert(data)) // Display response from the server
        .catch(error => console.error('Error:', error));
      }
    });
  });

  // Handle Delete Button Click
  document.querySelectorAll(".deleteBtn").forEach((deleteBtn) => {
    deleteBtn.addEventListener("click", (event) => {
      event.preventDefault(); // Prevent form submission
      const form = deleteBtn.closest("form");
      const checkboxes = form.querySelectorAll("input[type='checkbox']:checked");

      // Ensure at least one checkbox is selected
      if (checkboxes.length === 0) {
        alert("Please select at least one item to delete.");
        return;
      }

      formToSubmit = form; // Store form for later submission
      actionType = 'delete'; // Set action type to 'delete'
      deleteModal.style.display = "flex"; // Show delete confirmation modal
    });
  });

  // Handle Edit Button Click
  document.getElementById("editBtn").addEventListener("click", (event) => {
    event.preventDefault(); // Prevent form submission
    const form = event.target.closest("form");
    const checkboxes = form.querySelectorAll("input[type='checkbox']:checked");

    // Ensure at least one checkbox is selected
    if (checkboxes.length === 0) {
      alert("Please select at least one item to edit.");
      return;
    }

    formToSubmit = form; // Store form for later submission
    actionType = 'edit'; // Set action type to 'edit'
    editModal.style.display = "flex"; // Show edit confirmation modal
  });

  // Confirm Deletion
  confirmDeleteBtn.addEventListener("click", () => {
    if (formToSubmit && actionType === 'delete') {
      formToSubmit.submit(); // Submit the form for deletion
    }
    deleteModal.style.display = "none"; // Hide delete modal
  });

  // Cancel Deletion
  cancelDeleteBtn.addEventListener("click", () => {
    deleteModal.style.display = "none"; // Hide delete modal
  });

  // Confirm Edit
  confirmEditBtn.addEventListener("click", () => {
    if (formToSubmit && actionType === 'edit') {
      showEditModal();
      editModal.style.display = "none";
    }
  });

  // Cancel Edit
  cancelEditBtn.addEventListener("click", () => {
    editModal.style.display = "none"; // Hide edit modal
  });

  // Close Modal on Clicking the Close Button
  closeDeleteModal.addEventListener("click", () => {
    deleteModal.style.display = "none"; // Hide delete modal
  });

  closeEditModal.addEventListener("click", () => {
    editModal.style.display = "none"; // Hide edit modal
  });

  closeIframeModal.addEventListener("click", () => {
    iframeModal.style.display = "none"; // Hide iframe modal
  });

  // Close modal and reload when the button is clicked
  closeModalBtn.addEventListener('click', () => {
    iframeModal.style.display = "none"; // Hide iframe modal
    location.reload(); // Reload the page
  });

  // Hide Modal When Clicking Outside of It
  window.addEventListener("click", (event) => {
    if (event.target === deleteModal) {
      deleteModal.style.display = "none"; // Hide delete modal
    }
    if (event.target === editModal) {
      editModal.style.display = "none"; // Hide edit modal
    }
    if (event.target === iframeModal) {
      iframeModal.style.display = "none"; // Hide iframe modal when clicked outside
    }
  });

  // Function to Show Edit Modal and Pass Selected User IDs to the Iframe
  function showEditModal() {
    const selectedUsers = document.querySelectorAll('input[name="delete_ids[]"]:checked'); // Get selected checkboxes for users
    if (selectedUsers.length > 0) {
      const userIds = Array.from(selectedUsers).map((checkbox) => checkbox.value); // Get the ID of each selected user

      const iframe = document.getElementById('iframeContent');
      iframe.src = 'edit_users.php?selected_users=' + userIds.join(','); // Pass selected user IDs as query parameters

      // Show the modal
      document.getElementById('iframeModal').style.display = 'flex';
    } else {
      alert('Please select at least one user to edit.');
    }
  }

  // Function to close modal and reload page
  function closeModalAndReload() {
      modal.style.display = 'none';
      location.reload(); // Reload the page
    }

    // Close modal and reload when the button is clicked
    closeModalBtn.addEventListener('click', closeModalAndReload);

    // Close modal and reload when the 'x' span is clicked
    const closeSpan = document.querySelector('.modal-content .close');
    if (closeSpan) {
      closeSpan.addEventListener('click', closeModalAndReload);
    }
});

</script>
<script>
    // Check if the section is 'visits' and hide the button
    if (window.location.href.indexOf('section=visits') !== -1) {
        document.getElementById('editBtn').style.display = 'none';
    }
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
  const printButton = document.getElementById('printBtn');
  if (printButton) {
    printButton.addEventListener('click', function () {
      const visitsTable = document.getElementById('visitsTable');
      const startDate = document.getElementById('startDate').value;
      const endDate = document.getElementById('endDate').value;

      if (visitsTable) {
        let filteredRows = [];

        // Loop through each row of the table and check if the date is within the selected range
        const rows = visitsTable.querySelectorAll('tbody tr');
        rows.forEach(row => {
          const visitTime = row.querySelector('td:nth-child(3)').textContent.trim(); // Assuming visit time is in the 3rd column
          const visitDate = visitTime.split(' ')[0]; // Extracts YYYY-MM-DD from "YYYY-MM-DD HH:MM:SS"

          // Format the selected range dates to YYYY-MM-DD
          const formattedStartDate = startDate ? new Date(startDate).toISOString().split('T')[0] : null;
          const formattedEndDate = endDate ? new Date(endDate).toISOString().split('T')[0] : null;

          // Check if visitDate is within the range
          if ((!formattedStartDate || visitDate >= formattedStartDate) &&
              (!formattedEndDate || visitDate <= formattedEndDate)) {
            filteredRows.push(row);
          }
        });

        // If no rows match the date range, alert the user
        if (filteredRows.length === 0) {
          alert('No visits found within the selected date range.');
          return;
        }

        // Create print content with filtered rows
        const printContent = `
          <html>
            <head>
              <title>Print Visit Logs</title>
              <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
              <style>
                body {
                  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                  margin: 20px;
                }
                h2 {
                  text-align: center;
                  margin-bottom: 20px;
                }
                table {
                  width: 100%;
                  border-collapse: collapse;
                }
                th, td {
                  border: 1px solid #ddd;
                  padding: 8px;
                  text-align: left;
                }
                th {
                  background-color: #f2f2f2;
                }
                .timestamp {
                  text-align: right;
                  font-size: 12px;
                  margin-bottom: 10px;
                  color: gray;
                }
              </style>
            </head>
            <body>
              <h2>Visit Logs</h2>
              <div class="timestamp">
                Printed on: ${new Date().toLocaleString()}
              </div>
              <table class="table table-striped table-bordered">
                <thead>
                  <tr>
                    <th>Username</th>
                    <th>Full Name</th>
                    <th>Visit Time</th>
                    <th>Visit Purpose</th>
                    <th>Email</th>
                  </tr>
                </thead>
                <tbody>
                  ${filteredRows.map(row => row.outerHTML).join('')}
                </tbody>
              </table>
            </body>
          </html>
        `;

        const newWindow = window.open('', '', 'width=800,height=600');
        newWindow.document.write(printContent);
        newWindow.document.close();
        newWindow.print();
      } else {
        alert('Visit logs table not found!');
      }
    });
  }
});

  </script>
</body>
</html>
