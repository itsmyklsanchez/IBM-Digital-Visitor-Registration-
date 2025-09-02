<?php
// Database connection variables
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ibm";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize form inputs
    $fullName = $conn->real_escape_string(trim($_POST['fullName']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $username = $conn->real_escape_string(trim($_POST['username']));
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    // Validate passwords match
    if ($password !== $confirmPassword) {
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const emailUsernameExistModal = document.getElementById('passwordMismatchModal');
                    passwordMismatchModal.style.display = 'flex';
                });
            </script>
        </head>
        <body>
            " . file_get_contents('IBM.php') . "
        </body>
        </html>";
        exit();
    }

    // Check if username or email already exists
    $checkQuery = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    if (!$checkQuery) {
        die("Error preparing check query: " . $conn->error);
    }
    $checkQuery->bind_param("ss", $username, $email);
    $checkQuery->execute();
    $checkQuery->store_result();

    if ($checkQuery->num_rows > 0) {
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const emailUsernameExistModal = document.getElementById('emailUsernameExistModal');
                    emailUsernameExistModal.style.display = 'flex';
                });
            </script>
        </head>
        <body>
            " . file_get_contents('IBM.php') . "
        </body>
        </html>";
    } else {
        
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

       
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, username, password) VALUES (?, ?, ?, ?)");
        if (!$stmt) {
            die("Error preparing insert query: " . $conn->error);
        }
        $stmt->bind_param("ssss", $fullName, $email, $username, $hashedPassword);

        if ($stmt->execute()) {
            echo "
            <!DOCTYPE html>
            <html>
            <head>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const registrationSuccessModal = document.getElementById('registrationSuccessModal');
                        registrationSuccessModal.style.display = 'flex';
                    });
                </script>
            </head>
            <body>
                " . file_get_contents('IBM.php') . "
            </body>
            </html>";
        } else {
            echo "
            <!DOCTYPE html>
            <html>
            <head>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const registrationFailureModal = document.getElementById('registrationFailureModal');
                        registrationFailureModal.style.display = 'flex';
                    });
                </script>
            </head>
            <body>
                " . file_get_contents('IBM.php') . "
            </body>
            </html>";
        }

        // Close the prepared statement
        $stmt->close();
    }

    // Close the checkQuery statement and connection
    $checkQuery->close();
    $conn->close();
}
?>
