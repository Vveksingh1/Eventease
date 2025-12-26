<?php
require 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];

    // Optional: delete image file also
    $stmt = $conn->prepare("SELECT poster FROM events WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        if (!empty($row['poster']) && file_exists('../' . $row['poster'])) {
            unlink('../' . $row['poster']);
        }
    }

    $stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Event deleted successfully.'); window.location.href='admin_dashboard.php';</script>";
    } else {
        echo "Error deleting event.";
    }

    $stmt->close();
}

$conn->close();
?>
