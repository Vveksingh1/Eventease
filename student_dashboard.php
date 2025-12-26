<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.html");
    exit();
}
$name = $_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Student Dashboard – EventEase</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    body { display: flex; height: 100vh; background: #f0f4f8; }

    .sidebar {
      width: 240px;
      background: linear-gradient(180deg, #00b09b, #96c93d);
      color: #fff;
      padding: 30px 20px;
    }
    .sidebar h2 { margin-bottom: 40px; }
    .sidebar a {
      display: block;
      color: #fff;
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
      background: #fff;
      padding: 20px;
      margin-bottom: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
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

    .event-card h3 { margin-bottom: 5px; }
    .event-card p { color: #555; font-size: 14px; }

    .register-btn, .share-btn {
      margin-top: 10px;
      display: inline-block;
      padding: 10px 16px;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      font-size: 14px;
      text-decoration: none;
      transition: 0.3s;
    }

    .register-btn {
      background: #00b09b;
      color: #fff;
    }
    .register-btn:hover { background: #02897a; }

    .share-btn {
      background: #25D366;
      color: white;
      margin-left: 10px;
    }
    .share-btn:hover {
      background: #1ebe5d;
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <h2>EventEase</h2>
    <a href="#">Dashboard</a>
    <a href="#">My Events</a>
    <a href="#">Register New Event</a>
    <a href="#">Settings</a>
    <form action="php/logout.php" method="POST" style="margin-top: 30px;">
      <button class="logout-btn">Logout</button>
    </form>
  </div>

  <div class="main">
    <div class="topbar">
      <h1>Welcome, <?= htmlspecialchars($name) ?> 👋</h1>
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
          <a class="register-btn" href="<?= $row['registration_link'] ?>" target="_blank">Register Now</a>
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
