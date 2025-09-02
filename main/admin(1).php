<?php
session_start();
include 'db_connection.php'; // Assuming this file contains your DB connection details

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Handle login attempt
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = $_POST['username'];
  $password = $_POST['password'];

  // Prepare and bind the query to avoid SQL injection
  $stmt = $conn->prepare("SELECT * FROM admin_users WHERE username = ?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $result = $stmt->get_result();

  // Check if the user exists in the database
  if ($result->num_rows > 0) {
      // Fetch the user data
      $user = $result->fetch_assoc();
      
      // Debugging: Print user data
    

      // Check if the password is correct
      if ($password === $user['password']) {
          // Check if the admin_key is 0, but still allow login
          // No need to block login here, as we want admins with admin_key = 0 to log in
          $_SESSION['admin_logged_in'] = true; // Set session variable to indicate the admin is logged in
          $_SESSION['admin_key'] = $user['admin_key']; 
          header("Location: main.php"); // Redirect to admin panel
          exit;
      } else {
        error_log("User Data: " . print_r($user, true));
          $error = "Invalid username or password!";
      }
  } else {
      $error = "Invalid username or password!";
  }

  // Close the statement
  $stmt->close();
}

?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin Login</title>
   
  </head>
  <style>
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        color: #1a1f36;
        font-family: -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Helvetica Neue, Ubuntu, sans-serif;
      }
      
      body {
        background-color: #f4f4f4;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        position: relative;
      }

      .login-form {
    min-height: 44px;
    margin: 10px 0;
    width: 100%;
    line-height: 28px;
    max-width: 448px;
    padding: 50px;
    background-color: white;
    border-radius: 8px;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    display: flex;             /* Enable Flexbox */
    flex-direction: column;    /* Stack children vertically */
    align-items: center;       /* Center items horizontally */
    justify-content: center;   /* Center items vertically */
}
      .logo {
        text-align: center;
        margin-bottom: 20px;
      }

      .logo img {
        max-width: 100px;
      }

      h2 {
        text-align: center;
        margin-bottom: 10px;
      }

      input {
        width: 100%;
        font-size: 16px;
        padding: 8px 10px;
        margin: 8px 0;
        border: 1px solid #ddd;
        border-radius: 6px;
        outline: none;
        transition: border-color 0.2s;
      }

      input:focus {
        border-color: #5469d4;
        box-shadow: 0 0 0 2px rgba(84, 105, 212, 0.2);
      }

      button {
        width: 100%;
        padding: 10px;
        background-color: #5469d4;
        color: #fff;
        font-weight: 600;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        cursor: pointer;
        transition: background-color 0.3s;
      }
   .login-form .back-btn {
    width: 50%;                 
    padding: 10px;             
    background-color: #5469d4;     
    color: #fff;                
    font-weight: 600;          
    border: none;               
    border-radius: 6px;       
    font-size: 14px;            /* Font size */
    cursor: pointer;           /* Pointer cursor */
    transition: background-color 0.3s; /* Smooth background transition */
    margin-top: 5px;            /* Space between buttons */
    text-align: center;         /* Center text inside the button */
}

.login-form .back-btn:hover {
  background-color: #3b57a5;
}

      button:hover {
        background-color: #3b57a5;
      }

      .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.8);
        justify-content: center;
        align-items: center;
        z-index: 1001;
        font-family: 'Arial', sans-serif;
        animation: fadeIn 0.3s ease-out;
      }

      .modal-content {
        background-color: #ffffff;
        padding: 40px;
        border-radius: 12px;
        width: 90%;
        max-width: 450px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
        font-size: 16px;
        line-height: 1.6;
        color: #333;
        animation: slideUp 0.4s ease-out;
        max-height: 80vh;
        overflow-y: auto;
      }

      .modal-content h3 {
        text-align: center;
        font-size: 26px;
        color: #2c3e50;
        margin-bottom: 20px;
        font-weight: 600;
      }

      .modal-content p {
        font-size: 16px;
        color: #555;
        margin-bottom: 15px;
      }

      .close-btn {
        display: inline-block;
        padding: 12px 25px;
        background-color: #5469d4;
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        text-align: center;
        margin-top: 20px;
        transition: background-color 0.3s ease;
      }

      .close-btn:hover {
        background-color: #3b57a5;
      }

      @keyframes fadeIn {
        0% { opacity: 0; }
        100% { opacity: 1; }
      }

      @keyframes slideUp {
        0% { transform: translateY(20px); }
        100% { transform: translateY(0); }
      }
    </style>
  <body>
    <div class="login-form">
      <div class="logo">
        <img src="https://upload.wikimedia.org/wikipedia/commons/5/51/IBM_logo.svg" alt="IBM Logo">
      </div>
      <h2>Admin Login</h2>
      
      <!-- Login Form -->
      <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
      </form>
      <button class="back-btn" type="button" onclick="goBack()">Back</button>
    </div>

    <!-- Modal -->
    <div id="loginModal" class="modal">
      <div class="modal-content">
        <h3>⚠️ Login Error</h3>
        <p><?php echo isset($error) ? $error : ''; ?></p>
        <button class="close-btn" onclick="closeModal()">Close</button>
      </div>
    </div>

    <script>
      // Show modal if error exists
      <?php if (isset($error)): ?>
        document.getElementById('loginModal').style.display = 'flex';
      <?php endif; ?>

      // Close the modal
      function closeModal() {
        document.getElementById('loginModal').style.display = 'none';
      }

    
  // Back button functionality
  function goBack() {
    window.history.back(); // Takes the user back to the previous page
  }


    </script>
  </body>
</html>
