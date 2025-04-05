<?php
require_once(__DIR__ . '/../../../db/db-config.php');

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id'])) {
    $eventId = intval($_POST['id']);
    
    // Update query to set is_deleted to 'Y'
    $update = "UPDATE events SET is_deleted = 'Y' WHERE id = ?";
    $stmt = $conn->prepare($update);
    $stmt->bind_param("i", $eventId);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Event marked as deleted successfully."]);
    } else {
        echo json_encode(["error" => true, "message" => "Failed to mark the event as deleted."]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(["success" => false, "message" => "Invalid request."]);
}
?>
