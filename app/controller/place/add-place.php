<?php
require_once(__DIR__ . '/../../../db/db-config.php');

// Fetch data
$data = $_POST;
$placeName = trim($data['eventPlace']);
$placeType = $data['placeType'];
$eventId = $data['selectEvent'];
// Basic Validation
if (empty($placeName)) {
    echo json_encode(['success' => false, 'message' => 'Event Name is required.']);
    exit;
}

if (empty($placeType)) {
    echo json_encode(['success' => false, 'message' => 'Place Type is required.']);
    exit;
}

// Prepare the SQL statement using prepared statements to prevent SQL injection
$stmt = $conn->prepare("INSERT INTO places (place_name, place_type_id,  event_id) VALUES (?, ?, ?)");
$stmt->bind_param("sis", $placeName, $placeType,$eventId);

// Execute the query
if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Place added successfully.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to add the place. Please try again later.']);
}

// Close the prepared statement
$stmt->close();

// Close the connection
$conn->close();
