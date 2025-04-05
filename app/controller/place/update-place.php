<?php
require_once(__DIR__ . '/../../../db/db-config.php');

$data = $_POST;
$placeId = $data['placeId'];
$placeName = trim($data['eventPlace']);
$placeType = $data['placeType'];
$contact = $data['placeContact'];
// print_r($data);
// exit;

// Validate Event Name
if (empty($placeName) || strlen($placeName) < 3) {
    echo json_encode(['success' => false, 'message' => 'Event Name is required and must be at least 3 characters long.']);
    exit;
}

// Validate Place Type
if (empty($placeType)) {
    echo json_encode(['success' => false, 'message' => 'Place Type is required.']);
    exit;
}
if (empty($contact)) {
    echo json_encode(['success' => false, 'message' => 'Place Contact is required.']);
    exit;
}

// Update in database
$sql = "UPDATE places SET place_name = '$placeName', place_type_id = '$placeType',place_contact = '$contact' WHERE id = $placeId";
// echo $sql;

if ($conn->query($sql) === TRUE) {
    echo json_encode(['success' => true, 'message' => 'Place update Sucessfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update the place.']);
}
