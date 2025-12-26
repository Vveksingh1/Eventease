<?php
session_start();
require 'db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit();
}

$event_id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT name, email, team FROM registrations WHERE event_id=?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Participants – EventEase</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
<style>
body {font-family:'Poppins',sans-serif;background:#f4f4f4;margin:0;padding:0;}
.container {width:90%;max-width:800px;margin:50px auto;background:#fff;padding:20px;border-radius:12px;box-shadow:0 4px 10px rgba(0,0,0,0.1);}
h2{text-align:center;margin-bottom:20px;}
table{width:100%;border-collapse:collapse;}
th,td{border:1px solid #ddd;padding:12px;text-align:center;}
th{background:#23a6d5;color:white;}
</style>
</head>
<body>
<div class="container">
<h2>Participants List</h2>
<table>
<tr>
<th>Name</th>
<th>Email</th>
<th>Team</th>
</tr>
<?php while($row=$result->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($row['name']); ?></td>
<td><?= htmlspecialchars($row['email']); ?></td>
<td><?= htmlspecialchars($row['team']); ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>

<?php $conn->close(); ?>
