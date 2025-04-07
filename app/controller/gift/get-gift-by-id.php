<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../../../db/db-config.php');

$event_id = $_POST['event_id'];
if (isset($event_id) && is_numeric($event_id)) {
    $stmt = $conn->prepare("SELECT gifts.*, events.event_name AS event_name
FROM gifts
LEFT JOIN events ON gifts.event_id = events.id
WHERE gifts.is_deleted != 'Y' && events.id = ?
LIMIT 0, 25;");
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $gifts = $result->fetch_all(MYSQLI_ASSOC);
        echo json_encode(['success' => true, 'data' => $gifts]);
    } else {
        echo json_encode(['success' => false, 'message' => 'No data found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid event ID']);
}

$stmt->close();
