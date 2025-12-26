<?php
require 'db_connection.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Invalid event ID!";
    exit();
}

$event_id = $_GET['id'];
$sql = "SELECT * FROM events WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Event not found.";
    exit();
}

$event = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title><?= htmlspecialchars($event['name']) ?> – EventEase</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f8f9fa;
      padding: 40px;
    }
    .event-container {
      max-width: 700px;
      margin: auto;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .event-container img {
      width: 100%;
      max-height: 350px;
      object-fit: contain;
      border-radius: 10px;
      margin-bottom: 20px;
      background-color: #f0f0f0;
    }
    h2 {
      margin-bottom: 10px;
    }
    p {
      font-size: 16px;
      color: #444;
    }
    .register-btn {
      display: inline-block;
      margin-top: 20px;
      padding: 12px 20px;
      background: #00b894;
      color: #fff;
      text-decoration: none;
      font-weight: bold;
      border-radius: 6px;
    }
    .register-btn:hover {
      background: #019875;
    }
  </style>
</head>
<body>
  <div class="event-container">
    <img src="<?= $event['poster'] ?>" alt="Event Poster">
    <h2><?= htmlspecialchars($event['name']) ?></h2>
    <p><strong>Date:</strong> <?= $event['date'] ?></p>
    <p><strong>Venue:</strong> <?= htmlspecialchars($event['venue']) ?></p>
    <p><?= htmlspecialchars($event['description']) ?></p>

    <?php if (!empty($event['registration_link'])) { ?>
      <a class="register-btn" href="<?= $event['registration_link'] ?>" target="_blank">Register Now</a>
    <?php } ?>
  </div>
</body>
</html>
