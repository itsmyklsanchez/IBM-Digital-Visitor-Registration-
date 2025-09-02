<?php
session_start();

// Check if user is logged in and authenticated
if (isset($_SESSION['authenticated']) && $_SESSION['authenticated'] === true) {
    header('Location: main.php'); // Redirect to admin panel
    exit;
}

$servername = "localhost";  
$username = "root";         
$password = "";             
$dbname = "ibm";  

$conn = new mysqli($servername, $username, $password, $dbname); 
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Pagination settings
$records_per_page = 10; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1; 
$offset = ($page - 1) * $records_per_page; 

// Set section to users by default
$section = isset($_GET['section']) ? $_GET['section'] : 'users';

// Handle record deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_ids'])) {
    $delete_ids = $_POST['delete_ids']; // IDs to delete
    $ids = implode(",", array_map('intval', $delete_ids));
    
    if ($section === 'users') {
        $sql = "DELETE FROM users WHERE id IN ($ids)";
    } elseif ($section === 'visits') {
        $sql = "DELETE FROM user_visits WHERE visit_id IN ($ids)";
    } elseif ($section === 'admin') {
        $sql = "DELETE FROM admin_users WHERE id IN ($ids)";
    }
    $conn->query($sql);
}

// Get filter date if provided
$start_date = isset($_POST['start_date']) ? $_POST['start_date'] : '';
$end_date = isset($_POST['end_date']) ? $_POST['end_date'] : '';

// Initialize data arrays
$users = [];
$visits = [];
$admins = []; // Admins data
$total_records = 0;

if ($section === 'users') {
    $sql = "SELECT id, username, full_name, email, account_locked FROM users";
    
    // Apply date filter for 'users' section (if required)
    if ($start_date && $end_date) {
        $sql .= " WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date'";
    } elseif ($start_date) {
        $sql .= " WHERE DATE(created_at) >= '$start_date'";
    } elseif ($end_date) {
        $sql .= " WHERE DATE(created_at) <= '$end_date'";
    }

    $sql .= " LIMIT $offset, $records_per_page";

    $result = $conn->query($sql);
    
    // Fetch user data
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
    } else {
        echo "No users found for the selected date range.<br>";  // Debugging output
    }
} elseif ($section === 'visits') {
    // Build SQL query for visits with date range filter
    $sql = "SELECT visit_id, uv.username, uv.visit_time, uv.visit_purpose, u.full_name, u.email 
            FROM user_visits uv
            LEFT JOIN users u ON uv.username = u.username";
    
    // Apply date filter for 'visits' section (if required)
    if ($start_date && $end_date) {
        $sql .= " WHERE DATE(uv.visit_time) BETWEEN '$start_date' AND '$end_date'"; 
    } elseif ($start_date) {
        $sql .= " WHERE DATE(uv.visit_time) >= '$start_date'"; 
    } elseif ($end_date) {
        $sql .= " WHERE DATE(uv.visit_time) <= '$end_date'"; 
    }

    $sql .= " LIMIT $offset, $records_per_page";

    $result = $conn->query($sql);
    
    // Fetch visit data
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $visits[] = $row;
        }
    } else {
        echo "No visits found for the selected date range.<br>";  // Debugging output
    }

    // Get total visit records with date filter
    $total_sql = "SELECT COUNT(*) AS total FROM user_visits uv";
    if ($start_date && $end_date) {
        $total_sql .= " WHERE DATE(uv.visit_time) BETWEEN '$start_date' AND '$end_date'";
    } elseif ($start_date) {
        $total_sql .= " WHERE DATE(uv.visit_time) >= '$start_date'";
    } elseif ($end_date) {
        $total_sql .= " WHERE DATE(uv.visit_time) <= '$end_date'";
    }

    $total_result = $conn->query($total_sql);
    $total_records = $total_result->fetch_assoc()['total'];
} elseif ($section === 'admin') {
    // Fetch the list of admins from the database
    $sql = "SELECT id, full_name, username FROM admin_users LIMIT $offset, $records_per_page";

    $result = $conn->query($sql);
    
    // Fetch admin data
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $admins[] = $row;
        }
    } else {
        echo "No admins found.<br>";  // Debugging output
    }

    // Get total admin records
    $total_sql = "SELECT COUNT(*) AS total FROM admin_users";
    $total_result = $conn->query($total_sql);
    $total_records = $total_result->fetch_assoc()['total'];
}

$total_pages = ceil($total_records / $records_per_page); // Calculate total pages
$conn->close();
?>
