<?php
require 'db_connection.php';

$id = $_POST['id'];
$name = $_POST['name'];
$date = $_POST['date'];
$venue = $_POST['venue'];
$desc = $_POST['description'];
$reg_link = isset($_POST['registration_link']) ? $_POST['registration_link'] : '';

// Optional: Image upload
$poster_path = '';
if (isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {
    $upload_dir = 'uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    $filename = uniqid() . '_' . basename($_FILES['poster']['name']);
    $target_file = $upload_dir . $filename;

    if (move_uploaded_file($_FILES['poster']['tmp_name'], $target_file)) {
        $poster_path = $target_file;
    }
}

// Update query depending on poster
if (!empty($poster_path)) {
    $sql = "UPDATE events SET name=?, date=?, venue=?, description=?, registration_link=?, poster=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssi", $name, $date, $venue, $desc, $reg_link, $poster_path, $id);
} else {
    $sql = "UPDATE events SET name=?, date=?, venue=?, description=?, registration_link=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $name, $date, $venue, $desc, $reg_link, $id);
}

if ($stmt->execute()) {
    echo "<script>alert('Event updated successfully!'); window.location.href='admin_dashboard.php';</script>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
