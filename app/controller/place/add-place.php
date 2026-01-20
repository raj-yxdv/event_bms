<?php
require_once(__DIR__ . '/../../../db/db-config.php');

// Fetch data
$data = $_POST;
$placeName = trim($data['eventPlace'] ?? '');
$placeType = $data['placeType'] ?? '';
$eventId = $data['selectEvent'] ?? '';
$roomCount = $data['room_count'] ?? 'NULL';
$rooms = $data['rooms'] ?? [];

// Basic Validation
if (empty($placeName)) {
    echo json_encode(['success' => false, 'message' => 'Place Name is required.']);
    exit;
}

if (empty($placeType)) {
    echo json_encode(['success' => false, 'message' => 'Place Type is required.']);
    exit;
}

if (empty($eventId)) {
    echo json_encode(['success' => false, 'message' => 'Event is required.']);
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
    // Insert into places table
    $stmt = $conn->prepare("INSERT INTO places (place_name, place_type_id, event_id, room_count) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sisi", $placeName, $placeType, $eventId, $roomCount);
    if (!$stmt->execute()) {
        throw new Exception('Failed to add place.');
    }
    $placeId = $conn->insert_id;
    $stmt->close();

    // Insert rooms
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
    echo json_encode(['success' => true, 'message' => 'Place and rooms added successfully.']);
} catch (Exception $e) {
    // Rollback on error
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

// Close the connection
$conn->close();
