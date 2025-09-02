<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ibm";


$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);  
}

$sql = "SELECT user_visits.visit_id, user_visits.visit_time, user_visits.visit_purpose, 
               users.full_name, users.email, users.username
        FROM user_visits
        LEFT JOIN users ON user_visits.username = users.username"; // Corrected join on username
$result = $conn->query($sql);

$userVisitRecords = [];

if ($result && $result->num_rows > 0) {
   
    while ($row = $result->fetch_assoc()) {
        $userVisitRecords[] = $row;
    }
} else {
    $userVisitRecords = []; // Ensure array is empty if no records are found
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Visit Records</title>
  
  <!-- Load Bootstrap from CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <style>
    body {
      font-family: 'IBM Plex Sans', sans-serif;
      background-color: #F4F4F4;
    }
    .container {
      margin-top: 50px;
    }
    .table th, .table td {
      text-align: center;
    }
    .card {
      border: none;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
  </style>
</head>
<body>

<div class="container">
  <!-- User Visit Records Section -->
  <div class="card p-4">
    <h3 class="text-center">User Visit Records</h3>
    <table class="table table-striped">
      <thead>
        <tr>
          <th>#</th>
          <th>Full Name</th>
          <th>Email</th>
          <th>Username</th>
          <th>Time of Visit</th>
          <th>Purpose of Visit</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($userVisitRecords)): ?>
          <?php foreach ($userVisitRecords as $record): ?>
            <tr>
              <td><?php echo htmlspecialchars($record['visit_id']); ?></td>
              <td><?php echo htmlspecialchars($record['full_name']); ?></td>
              <td><?php echo htmlspecialchars($record['email']); ?></td>
              <td><?php echo htmlspecialchars($record['username']); ?></td>
              <td><?php echo htmlspecialchars($record['visit_time']); ?></td>
              <td><?php echo htmlspecialchars($record['visit_purpose']); ?></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>x 
          <tr>
            <td colspan="6">No visit records found.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
