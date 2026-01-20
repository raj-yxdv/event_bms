<?php
require_once(__DIR__ . '/../../../db/db-config.php');

// Fetch and sanitize data
$data = $_POST;
$placeId = $data['placeId'] ?? '';
$placeName = trim($data['eventPlace'] ?? '');
$placeType = $data['placeType'] ?? '';
$roomCount = $data['room_count'] ?? 'NULL';
$rooms = $data['rooms'] ?? [];

// print_r($data);
// exit;

// Validations
if (empty($placeId)) {
    echo json_encode(['success' => false, 'message' => 'Place ID is required.']);
    exit;
}

if (empty($placeName)) {
    echo json_encode(['success' => false, 'message' => 'Place Name is required.']);
    exit;
}

if (empty($placeType)) {
    echo json_encode(['success' => false, 'message' => 'Place Type is required.']);
    exit;
}

if (empty($roomCount)) {
    echo json_encode(['success' => false, 'message' => 'Room Count is required.']);
    exit;
}

if (empty($rooms)) {
    echo json_encode(['success' => false, 'message' => 'Please add Room Number and Capacity. At least one room is required.']);
    exit;
}

// Start a transaction
$conn->begin_transaction();

try {
    // Update places table
    $stmt = $conn->prepare("UPDATE places SET place_name = ?, place_type_id = ?, room_count = ? WHERE id = ?");
    $stmt->bind_param("siii", $placeName, $placeType, $roomCount, $placeId);
    if (!$stmt->execute()) {
        throw new Exception('Failed to update place.');
    }
    $stmt->close();

    // Delete existing rooms for the place
    $stmt = $conn->prepare("DELETE FROM rooms WHERE place_id = ?");
    $stmt->bind_param("i", $placeId);
    if (!$stmt->execute()) {
        throw new Exception('Failed to delete existing rooms.');
    }
    $stmt->close();

    // Insert new rooms if place_type_id is 1 (hotel)
    if (!empty($rooms)) {
        $stmt = $conn->prepare("INSERT INTO rooms (place_id, room_number, capacity) VALUES (?, ?, ?)");
        foreach ($rooms as $room) {
            $roomNumber = trim($room['room_number'] ?? '');
            $capacity = (int)($room['capacity'] ?? 0);
            if (empty($roomNumber) || $capacity < 1 || $capacity > 100) {
                throw new Exception('Invalid room number or capacity.');
            }
            $stmt->bind_param("isi", $placeId, $roomNumber, $capacity);
            if (!$stmt->execute()) {
                throw new Exception('Failed to add room.');
            }
        }
        $stmt->close();
    }

    // Commit the transaction
    $conn->commit();
    echo json_encode(['success' => true, 'message' => 'Place and rooms updated successfully.']);
} catch (Exception $e) {
    // Rollback on error
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

// Close the connection
$conn->close();
?>