<?php
include 'db_connection.php';
// Fetch purposes from the database
$query = "SELECT id, purpose FROM vst_reason ORDER BY id DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Error fetching purposes: " . mysqli_error($conn));
}

$purposes = [];
while ($row = mysqli_fetch_assoc($result)) {
    $purposes[] = $row;
}

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Fetch user info
    $query = "SELECT id, password, active, login_attempts FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        if ($user['active'] == 0) {
            echo json_encode(['status' => 'error', 'message' => 'Your account is locked. Please contact the admin.']);
            exit;
        }

        if (password_verify($password, $user['password'])) {
            // Reset login attempts on successful login
            $resetAttemptsQuery = "UPDATE users SET login_attempts = 0 WHERE id = " . $user['id'];
            mysqli_query($conn, $resetAttemptsQuery);

            echo json_encode([
                'status' => 'success', 
                'message' => 'Login successful.',
                'purposes' => $purposes // Include purposes in the response
            ]);
        } else {
            // Increment login attempts
            $loginAttempts = $user['login_attempts'] + 1;

            if ($loginAttempts >= 3) {
                // Lock account
                $lockAccountQuery = "UPDATE users SET active = 0, login_attempts = $loginAttempts WHERE id = " . $user['id'];
                mysqli_query($conn, $lockAccountQuery);

                echo json_encode(['status' => 'error', 'message' => 'Account locked due to multiple failed attempts. Please contact the admin.']);
            } else {
                // Update login attempts
                $updateAttemptsQuery = "UPDATE users SET login_attempts = $loginAttempts WHERE id = " . $user['id'];
                mysqli_query($conn, $updateAttemptsQuery);

                echo json_encode(['status' => 'error', 'message' => 'Incorrect password. Attempt ' . $loginAttempts . ' of 3.']);
            }
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid username.']);
    }
}

// Close the database connection
mysqli_close($conn);
?>


<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Visitor Login</title>
  <style>
    * {
      padding: 0;
      margin: 0;
      color: #1a1f36;
      box-sizing: border-box;
      word-wrap: break-word;
      font-family: -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Helvetica Neue, Ubuntu, sans-serif;
    }
    body {
      min-height: 100%;
      background-color: #f4f4f4;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .login-form {
      width: 100%;
      max-width: 448px;
      padding: 48px;
      background: white;
      border-radius: 4px;
      box-shadow: rgba(60, 66, 87, 0.12) 0px 7px 14px 0px, rgba(0, 0, 0, 0.12) 0px 3px 6px 0px;
    }
    .login-form h2 {
      text-align: center;
      margin-bottom: 24px;
    }
    .login-form input,
    .login-form select,
    .login-form textarea {
      font-size: 16px;
      line-height: 28px;
      padding: 8px 16px;
      width: 100%;
      min-height: 44px;
      margin: 10px 0;
      border: unset;
      border-radius: 4px;
      outline-color: rgb(84 105 212 / 0.5);
      background-color: rgb(255, 255, 255);
      box-shadow: rgba(60, 66, 87, 0.16) 0px 0px 0px 1px;
    }
    .login-form button {
      background-color: rgb(84, 105, 212);
      box-shadow: rgb(84, 105, 212) 0px 0px 0px 1px, rgba(60, 66, 87, 0.08) 0px 2px 5px 0px;
      color: #fff;
      font-weight: 600;
      cursor: pointer;
      padding: 12px;
      border: none;
      border-radius: 4px;
      width: 100%;
      margin-top: 16px;
      font-size: 16px;
    }
    .login-form button:hover {
      background-color: #3b57a5;
      transition: background-color 0.3s;
    }
    .login-form .action-buttons {
      display: flex;
      justify-content: space-between;
      margin-top: 16px;
    }
    .login-form .action-buttons a {
      text-decoration: none;
      color: white;
      background-color: rgb(84, 105, 212);
      padding: 10px 16px;
      border-radius: 4px;
      text-align: center;
      width: 48%;
      display: inline-block;
      font-size: 14px;
      font-weight: 600;
      box-shadow: rgba(60, 66, 87, 0.16) 0px 2px 5px;
    }
    .login-form .action-buttons a:hover {
      background-color: #3b57a5;
    }
    .logo {
      display: flex;
      justify-content: center;
      margin-bottom: 24px;
    }
    .logo img {
      max-width: 100px;
    }
     /* Inactivity QR Overlay */
     .qr-overlay {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.5);
      justify-content: center;
      align-items: center;
      z-index: 1000;
    }
    .qr-overlay img {
      max-width: 200px;
      border-radius: 8px;
    }
    .modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.6);
    justify-content: center;
    align-items: center;
    z-index: 1000;
    animation: fadeIn 0.4s ease-in-out;
  }

  .modal-content {
    background-color: #ffffff;
    padding: 30px 50px;
    border-radius: 12px;
    max-width: 450px;
    width: 90%;
    text-align: center;
    box-shadow: 0px 15px 25px rgba(0, 0, 0, 0.1);
    transform: scale(0.9);
    animation: scaleUp 0.5s forwards;
  }

  .modal h3 {
    font-size: 22px;
    font-weight: 600;
    color: #333;
    margin-bottom: 16px;
    text-transform: uppercase;
  }

  .modal .message {
    font-size: 18px;
    line-height: 1.5;
    margin-bottom: 20px;
    font-family: 'Arial', sans-serif;
  }

  .modal .success-message {
    color: #28a745;
    font-weight: 600;
    font-size: 18px;
    text-align: center;
    margin-top: 20px;
  }

  .modal .error-message {
    color: #dc3545;
    font-weight: 600;
    font-size: 18px;
    text-align: center;
    margin-top: 20px;
  }

  .modal button {
    margin-top: 20px;
    padding: 15px 30px;
    background: linear-gradient(145deg, #007bff, #0056b3);
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 16px;
    box-shadow: 0px 6px 10px rgba(0, 0, 0, 0.1), 0px -4px 10px rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease;
    text-transform: uppercase;
  }

  .modal button:hover {
    background: linear-gradient(145deg, #0056b3, #007bff);
    transform: translateY(-2px);
    box-shadow: 0px 12px 20px rgba(0, 0, 0, 0.1), 0px -6px 12px rgba(255, 255, 255, 0.2);
  }

  .modal button:focus {
    outline: none;
  }

  /* Fade-in Animation */
  @keyframes fadeIn {
    from {
      opacity: 0;
    }
    to {
      opacity: 1;
    }
  }

  /* Scale Up Animation */
  @keyframes scaleUp {
    from {
      transform: scale(0.9);
    }
    to {
      transform: scale(1);
    }
  }
  </style>
</head>
<body>
  <!-- QR Code Inactivity Overlay -->
  <div class="qr-overlay" id="qrOverlay">
    <img src="qrlogin.png" alt="QR Code" width="180" height="180">
  </div>

  <div class="login-form">
    <div class="logo">
      <img src="https://upload.wikimedia.org/wikipedia/commons/5/51/IBM_logo.svg" alt="IBM Logo">
    </div>
    <h2>Visitor Login</h2>
    <form method="POST" action="visit_record.php">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>

        <!-- Dynamic Purpose Dropdown -->
        <select name="visitReason" id="visitReason" required>
            <?php
           // Loop through the purposes array and generate dropdown options
            foreach ($purposes as $purpose) {
              echo "<option value='" . htmlspecialchars($purpose['purpose']) . "'>" . htmlspecialchars($purpose['purpose']) . "</option>";
            }
            ?>
          <option value="Others">Other</option> <!-- Add the "Others" option -->
        </select>

        <textarea name="otherReason" id="otherReason" placeholder="Specify reason (if other)" rows="3" style="display: none;"></textarea>
        <button type="submit">Sign In</button>
    </form>
    <div class="action-buttons">
      <a href="admin.php">Admin Sign-In</a>
      <a href="IBM.php">Register</a>
    </div>
</div>  

    
  <!-- Modal for Success or Error -->
  <div class="modal" id="statusModal">
    <div class="modal-content">
      <div class="message"></div>
      <button onclick="closeModal()">Close</button>
    </div>
  </div>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    $(document).ready(function () {
        // Show or hide the textarea based on dropdown selection
        $('#visitReason').on('change', function () {
            if ($(this).val() === 'Others') {
                $('#otherReason').show().prop('required', true); // Show textarea and make it required
            } else {
                $('#otherReason').hide().prop('required', false); // Hide textarea and remove required
            }
        });
    });
</script>

<!-- Existing JavaScript and QR inactivity script -->
<script>
    $(document).ready(function () {
        // Handle form submission with AJAX
        $('form').on('submit', function (e) {
          e.preventDefault(); // Prevent default form submission

          const username = $('input[name="username"]').val();
          const password = $('input[name="password"]').val();
          let visitReason = $('select[name="visitReason"]').val(); // Get dropdown value
          const otherReason = $('textarea[name="otherReason"]').val(); // Get textarea value

          // If "Others" is selected, use the textarea value as the visit reason
          if (visitReason === 'Others') {
              visitReason = otherReason;
          }

          $.ajax({
              url: 'visit_record.php', // Backend script to handle the request
              method: 'POST',
              data: {
                  username: username,
                  password: password,
                  visitReason: visitReason, // Submit the updated visitReason
              },
              dataType: 'json',
              success: function (response) {
                  const statusModal = $('#statusModal');
                  const messageDiv = $('.modal .message');

                  if (response.status === 'success') {
                    
                        messageDiv.html('<p class="success-message">Your visit has been successfully recorded!</p>');
                   
                        $('input[name="username"]').val('');
                        $('input[name="password"]').val('');
                      
                      
                  } else if (response.status === 'error') {
                      messageDiv.html('<p class="error-message">Error recording your visit. Please try again.</p>');
                  } else if (response.status === 'user_not_found') {
                      messageDiv.html('<p class="error-message">Invalid username or wrong password. Please try again.</p>');
                  } else if (response.status === 'locked') {
                      messageDiv.html('<p class="error-message">Your account is locked due to multiple failed login attempts. Please contact support.</p>');
                  }

                  // Show the modal
                  statusModal.css('display', 'flex');
              },
              error: function () {
                  // Handle unexpected AJAX errors
                  const statusModal = $('#statusModal');
                  const messageDiv = $('.modal .message');
                  messageDiv.html('<p class="error-message">An unexpected error occurred. Please try again later.</p>');
                  statusModal.css('display', 'flex');
              }
          });
      });

        // Close the modal
        window.closeModal = function () {
            $('#statusModal').css('display', 'none');
        };

        // QR Inactivity Timer
        let inactivityTimer;
        const qrOverlay = $('#qrOverlay');
        const inactivityTimeLimit = 10000; // 10 seconds of inactivity

        function resetInactivityTimer() {
            clearTimeout(inactivityTimer);
            inactivityTimer = setTimeout(() => {
                qrOverlay.css('display', 'flex');
            }, inactivityTimeLimit);
        }

        $(document).on('mousemove keydown click focus blur', resetInactivityTimer);
        qrOverlay.on('click', function () {
            $(this).css('display', 'none');
        });

        resetInactivityTimer();
    });
</script>

</body>
</html>