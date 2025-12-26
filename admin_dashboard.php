<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.html");
    exit();
}
$name = $_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard – EventEase</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <style>
    * {
      margin: 0; padding: 0; box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }
    body {
      display: flex; height: 100vh; background: #f0f4f8;
    }
    .sidebar {
      width: 240px;
      background: linear-gradient(180deg, #0052D4, #4364F7, #6FB1FC);
      color: #fff;
      padding: 30px 20px;
    }
    .sidebar h2 { margin-bottom: 40px; }
    .sidebar a {
      display: block; color: #fff;
      text-decoration: none;
      margin: 15px 0;
      font-size: 16px;
      transition: 0.3s;
    }
    .sidebar a:hover { text-decoration: underline; }
    .main {
      flex: 1;
      padding: 30px;
      overflow-y: auto;
    }
    .topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 40px;
    }
    .topbar h1 { font-size: 26px; }
    .logout-btn {
      padding: 10px 16px;
      background: #ff5f6d;
      color: #fff;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
    }
    .event-card {
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      margin-bottom: 20px;
      max-width: 600px;
      position: relative;
    }
    .event-card img {
      width: 100%;
      max-height: 300px;
      object-fit: contain;
      border-radius: 10px;
      margin-bottom: 10px;
      background-color: #f8f8f8;
    }
    .event-card h3 { margin-bottom: 5px; font-size: 20px; }
    .event-card p { font-size: 14px; color: #444; }

    .register-btn, .share-btn {
      display: inline-block;
      margin-top: 10px;
      padding: 8px 14px;
      text-decoration: none;
      border-radius: 6px;
      font-size: 14px;
      font-weight: 600;
    }
    .register-btn {
      background: #00b894;
      color: white;
    }
    .register-btn:hover { background: #019875; }

    .share-btn {
      background: #25D366;
      color: white;
      margin-left: 10px;
    }
    .share-btn:hover { background: #1ebe5d; }

    .edit-btn, .delete-btn {
      position: absolute;
      top: 15px;
      right: 15px;
      margin-left: 10px;
      padding: 6px 10px;
      font-size: 12px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      color: white;
      font-weight: 600;
    }
    .edit-btn {
      background-color: #0984e3;
      right: 80px;
    }
    .edit-btn:hover { background-color: #0c6ec2; }

    .delete-btn { background-color: #d63031; }
    .delete-btn:hover { background-color: #b71c1c; }
  </style>
</head>
<body>
  <div class="sidebar">
    <h2>EventEase</h2>
    <a href="#">Dashboard</a>
    <a href="manage_events.php">Manage Events</a>
    <a href="#">All Participants</a>
    <a href="add_event.html">Add New Event</a>
    <a href="#">Settings</a>
    <form action="php/logout.php" method="POST" style="margin-top: 30px;">
      <button class="logout-btn">Logout</button>
    </form>
  </div>

  <div class="main">
    <div class="topbar">
      <h1>Welcome, Admin <?= htmlspecialchars($name) ?> 👋</h1>
    </div>

    <?php
    require 'db_connection.php';
    $sql = "SELECT * FROM events ORDER BY date ASC";
    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {
      $eventId = $row['id'];
      $shareUrl = "http://localhost/eventease/view_event.php?id=" . $eventId;
    ?>
      <div class="event-card">
        <?php if (!empty($row['poster'])) { ?>
          <img src="<?= $row['poster'] ?>" alt="Event Poster">
        <?php } else { ?>
          <img src="assets/default-poster.jpg" alt="Default Poster">
        <?php } ?>
        <h3><?= htmlspecialchars($row['name']) ?></h3>
        <p>Date: <?= $row['date'] ?><br>Venue: <?= htmlspecialchars($row['venue']) ?></p>
        <p><?= htmlspecialchars($row['description']) ?></p>

        <?php if (!empty($row['registration_link'])) { ?>
          <a class="register-btn" href="<?= htmlspecialchars($row['registration_link']) ?>" target="_blank">View Registration Form</a>
        <?php } ?>

        <!-- ✅ WhatsApp Share Button -->
        <a class="share-btn" target="_blank" href="https://wa.me/?text=Check%20out%20this%20event%20on%20EventEase!%0A<?= urlencode($shareUrl) ?>">
          📲 Share on WhatsApp
        </a>
      </div>
    <?php } $conn->close(); ?>
  </div>
</body>
</html>
