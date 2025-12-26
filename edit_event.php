<?php
require 'db_connection.php';

if (!isset($_GET['id'])) {
    echo "Event ID not found.";
    exit();
}

$id = $_GET['id'];
$sql = "SELECT * FROM events WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$event = $result->fetch_assoc();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Event – EventEase</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    body {
      background: #f1f3f6;
      font-family: 'Poppins', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .form-box {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      width: 420px;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    input, textarea, button {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 14px;
    }
    button {
      background: #6c5ce7;
      color: white;
      font-weight: bold;
      cursor: pointer;
      border: none;
      transition: 0.3s;
    }
    button:hover {
      background: #5a4bd1;
    }
    small {
      color: #888;
      font-size: 12px;
    }
  </style>
</head>
<body>
  <div class="form-box">
    <h2>Edit Event</h2>
    <form action="update_event.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= $event['id'] ?>">
      
      <input type="text" name="name" value="<?= htmlspecialchars($event['name']) ?>" required>
      <input type="date" name="date" value="<?= $event['date'] ?>" required>
      <input type="text" name="venue" value="<?= htmlspecialchars($event['venue']) ?>" required>
      <textarea name="description" rows="4" required><?= htmlspecialchars($event['description']) ?></textarea>
      <input type="url" name="registration_link" value="<?= htmlspecialchars($event['registration_link']) ?>" placeholder="Google Form / Registration Link">
      
      <label>Current Poster:</label>
      <?php if (!empty($event['poster'])): ?>
        <img src="<?= $event['poster'] ?>" alt="Poster" style="width:100%; height:180px; object-fit:cover; border-radius:10px; margin-bottom:10px;">
      <?php else: ?>
        <small>No poster uploaded yet.</small>
      <?php endif; ?>

      <input type="file" name="poster" accept="image/*">
      <small>Upload new image (optional)</small>

      <button type="submit">Update Event</button>
    </form>
  </div>
</body>
</html>
