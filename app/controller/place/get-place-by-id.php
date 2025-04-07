<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../../../db/db-config.php');

$eventId = $_POST['event_id'];

// Check if event_id is set and valid
if (isset($eventId) && is_numeric($eventId)) {
    $stmt = $conn->prepare("SELECT places.*, events.event_name AS event_name, place_types.place_type AS place_type_name
    FROM places
    LEFT JOIN events ON places.event_id = events.id
    LEFT JOIN place_types ON places.place_type_id = place_types.id 
    WHERE places.is_deleted != 'Y' AND events.id = ?
    LIMIT 25");

    // Bind the eventId parameter
    $stmt->bind_param("i", $eventId);

    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $places = $result->fetch_all(MYSQLI_ASSOC);
        echo json_encode(['success' => true, 'data' => $places]);
    } else {
        echo json_encode(['success' => false, 'message' => 'No data found']);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid event ID']);
}
?>
