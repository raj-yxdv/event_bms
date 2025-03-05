<?php
require_once(__DIR__ . '/../../db/db-config.php');

print_r($_POST);exit;
// Get POST data
$event_id = $_POST['event_id'];
$member_id = $_POST['member_id'] ?? null;
$family_member_id = $_POST['family_member_id'] ?? null;  
$arrival_notes = $_POST['arrivalNotes'] ?? '';
$transport_mode = $_POST['arrivalTransportMode'] ?? '';

// Validate required fields
if (empty($event_id) || (empty($member_id) && empty($family_member_id))) {
    die(json_encode(['error' => 'Missing required fields']));
}

// Prepare transport details
$flight_no = $flight_name = $airport = $air_toa = null;
$train_no = $train_name = $station = $train_toa = null;
$road_type = $bus_no = $bus_name = $bus_stop = $bus_toa = $self_toa = null;

switch ($transport_mode) {
    case 'air':
        $flight_no = $_POST['flightNo'] ?? null;
        $flight_name = $_POST['flightName'] ?? null;
        $airport = $_POST['airport'] ?? null;
        $air_toa = $_POST['airTOA'] ?? null;
        break;
    case 'train':
        $train_no = $_POST['trainNo'] ?? null;
        $train_name = $_POST['trainName'] ?? null;
        $station = $_POST['station'] ?? null;
        $train_toa = $_POST['trainTOA'] ?? null;
        break;
    case 'road':
        $road_type = $_POST['roadType'] ?? null;
        if ($road_type === 'bus') {
            $bus_no = $_POST['busNo'] ?? null;
            $bus_name = $_POST['busName'] ?? null;
            $bus_stop = $_POST['busStop'] ?? null;
            $bus_toa = $_POST['busTOA'] ?? null;
        } elseif ($road_type === 'self') {
            $self_toa = $_POST['selfTOA'] ?? null;
        }
        break;
}

// Always insert new record
$query = "INSERT INTO guest_management (
    event_id, member_id, family_member_id, arrival_notes, transport_mode,
    flight_no, flight_name, airport, air_toa,
    train_no, train_name, station, train_toa,
    road_type, bus_no, bus_name, bus_stop, bus_toa, self_toa
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($query);
$stmt->bind_param("iissssssssssssssssss",
    $event_id,
    $member_id,          // Will be NULL if not provided
    $family_member_id,   // Will be NULL if not provided
    $arrival_notes,
    $transport_mode,
    $flight_no,
    $flight_name,
    $airport,
    $air_toa,
    $train_no,
    $train_name,
    $station,
    $train_toa,
    $road_type,
    $bus_no,
    $bus_name,
    $bus_stop,
    $bus_toa,
    $self_toa
);

// Execute and return result
if ($stmt->execute()) {
    $new_id = $conn->insert_id;
    echo json_encode([
        'success' => true,
        'message' => 'Arrival data saved successfully',
        'id' => $new_id
    ]);
} else {
    echo json_encode([
        'error' => 'Failed to save arrival data: ' . $conn->error
    ]);
}

$stmt->close();
$conn->close();
?>