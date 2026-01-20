<?php
require_once(__DIR__ . '/../../../db/db-config.php');

header("Content-Type: application/json");

$sql = "SELECT id, place_name FROM places WHERE is_deleted != 'Y'";
$stmt = $conn->prepare($sql);
// $stmt->bind_param("i", $eventId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $places = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode(['status' => 'success', 'data' => $places]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No data found']);
}

$stmt->close();
$conn->close();