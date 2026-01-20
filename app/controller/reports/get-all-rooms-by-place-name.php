<?php
require_once(__DIR__ . '/../../../db/db-config.php');

header("Content-Type: application/json");

if (!isset($_POST['place_name']) || empty(trim($_POST['place_name']))) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid or missing place_name parameter']);
    exit;
}

$placeName = trim($_POST['place_name']);

$sql = "SELECT r.id, r.room_number 
        FROM rooms r 
        INNER JOIN places p ON r.place_id = p.id 
        WHERE p.place_name = ? AND r.is_deleted != 'Y' AND p.is_deleted != 'Y'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $placeName);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $rooms = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode(['status' => 'success', 'data' => $rooms]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No data found']);
}

$stmt->close();
$conn->close();
?>