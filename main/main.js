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
 // Check if the section is 'visits' and hide the button
 if (window.location.href.indexOf('section=visits') !== -1) {
    document.getElementById('editBtn').style.display = 'none';
   
}

if (window.location.href.indexOf('section=users') !== -1) {
    document.getElementById('filterBtn').style.display = 'none';

}  