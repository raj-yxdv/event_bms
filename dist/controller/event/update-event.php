<?php
require_once(__DIR__ . '/../../db/db-config.php');

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id'], $_POST['eventName'], $_POST['eventStartDate'], $_POST['eventEndDate'])) {
    $eventId = intval($_POST['id']);
    $eventName = $_POST['eventName'];
    $startDate = $_POST['eventStartDate'];
    $endDate = $_POST['eventEndDate']; 
    
    // Modified SQL query to include updated_at with NOW()
    $sql = "UPDATE events SET event_name = ?, start_date = ?, end_date = ?, updated_at = NOW() WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $eventName, $startDate, $endDate, $eventId);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Event updated successfully."]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to update event."]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(["success" => false, "message" => "Invalid request."]);
}
?>