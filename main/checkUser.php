<?php
// Database configuration
$host = 'localhost';
$db = 'your_database_name';
$user = 'your_database_user';
$password = 'your_database_password';

try {
    // Create a connection to the database
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if the request is a POST request
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Collect and sanitize input
        $username = htmlspecialchars($_POST['username'], ENT_QUOTES, 'UTF-8');
        $email = htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8');

        // Query to check if the username or email already exists
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = :username OR email = :email");
        $stmt->execute(['username' => $username, 'email' => $email]);
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            // Respond with 'exists' if the username/email is already taken
            echo 'exists';
        } else {
            // If unique, insert the user into the database
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash the password
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, username, password) VALUES (:full_name, :email, :username, :password)");
            $stmt->execute([
                'full_name' => $_POST['fullName'],
                'email' => $email,
                'username' => $username,
                'password' => $password
            ]);
            // Respond with 'available' after successful registration
            echo 'available';
        }
    }
} catch (PDOException $e) {
    // Handle errors
    echo 'Database error: ' . $e->getMessage();
}
?>
