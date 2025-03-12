<?php
require_once(__DIR__ . '/../../db/db-config.php');

// Fetch data
$data = $_POST;
$placeName = trim($data['eventPlace']);
$placeType = $data['placeType'];

// Basic Validation
if (empty($placeName) || strlen($placeName) < 3) {
    echo json_encode(['success' => false, 'message' => 'Event Name is required and must be at least 3 characters long.']);
    exit;
}

if (empty($placeType)) {
    echo json_encode(['success' => false, 'message' => 'Place Type is required.']);
    exit;
}

// Prepare the SQL statement using prepared statements to prevent SQL injection
$stmt = $conn->prepare("INSERT INTO places (place_name, place_type_id) VALUES (?, ?)");
$stmt->bind_param("si", $placeName, $placeType);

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
?>
