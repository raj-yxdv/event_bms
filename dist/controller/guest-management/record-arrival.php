<?php
require_once(__DIR__ . '/../../db/db-config.php');
// print_r($_POST);exit;
// Get POST data with corrected keys
$event_id = $_POST['event_id'];
$member_id = $_POST['member_id'] ?? null;
$family_member_id = $_POST['family_member_id'] ?? null;
$arrival_notes = $_POST['arrival_notes'] ?? '';
$transport_mode = $_POST['transport_mode'] ?? '';
$transport_details_json = $_POST['transport_details'] ?? null;

// Validate required fields
if (empty($event_id) && (empty($member_id) || empty($family_member_id))) {
    die(json_encode(['error' => 'Missing Data fields']));
}

// Decode transport details if provided
$transport_details = json_decode($transport_details_json, true);

$flight_no = $flight_name = $airport = $air_toa = null;
$train_no = $train_name = $station = $train_toa = null;
$road_type = $bus_no = $bus_name = $bus_stop = $bus_toa = $self_toa = null;

switch ($transport_mode) {
    case 'air':
        if (is_array($transport_details)) {
            $flight_no = $transport_details['flightNo'] ?? null;
            $flight_name = $transport_details['flightName'] ?? null;
            $airport = $transport_details['airport'] ?? null;
            $air_toa = $transport_details['air_toa'] ?? null;
        }
        break;
    case 'train':
        if (is_array($transport_details)) {
            $train_no = $transport_details['trainNo'] ?? null;
            $train_name = $transport_details['trainName'] ?? null;
            $station = $transport_details['station'] ?? null;
            $train_toa = $transport_details['train_toa'] ?? null;
        }
        break;
    case 'road':
        if (is_array($transport_details)) {
            $road_type = $transport_details['roadType'] ?? null;
            if ($road_type === 'bus' || isset($transport_details['busNo'])) {
                $bus_no = $transport_details['busNo'] ?? null;
                $bus_name = $transport_details['busName'] ?? null;
                $bus_stop = $transport_details['busStop'] ?? null;
                $bus_toa = $transport_details['bus_toa'] ?? null;
            } elseif ($road_type === 'self' || isset($transport_details['self_toa'])) {
                $self_toa = $transport_details['self_toa'] ?? null;
            }
        }
        break;
}

// Check for existing entry
$check_query = "SELECT id FROM guest_management WHERE event_id = ? AND ((member_id = ? AND family_member_id IS NULL) OR (family_member_id = ?))";
$check_stmt = $conn->prepare($check_query);
$check_stmt->bind_param("iii", $event_id, $member_id, $family_member_id);
$check_stmt->execute();
$check_stmt->store_result();

if ($check_stmt->num_rows > 0) {
    // Entry exists, update the record
    $check_stmt->bind_result($existing_id);
    $check_stmt->fetch();

    // Prepare the update query
    $query = "UPDATE guest_management SET
        arrival_notes = ?, arrival_transport_mode = ?, arrival_flight_no = ?, arrival_flight_name = ?, arrival_airport = ?, arrival_air_toa = ?,
        arrival_train_no = ?, arrival_train_name = ?, arrival_station = ?, arrival_train_toa = ?, arrival_road_type = ?, arrival_bus_no = ?, arrival_bus_name = ?, arrival_bus_stop = ?, arrival_bus_toa = ?, arrival_toa = ?
        WHERE id = ?";

    $stmt = $conn->prepare($query);
    $stmt->bind_param(
        "ssssssssssssssssi",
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
        $self_toa,
        $existing_id
    );

    // Execute and return result
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Arrival data updated successfully',
            'id' => $existing_id
        ]);
    } else {
        echo json_encode([
            'error' => 'Failed to update arrival data: ' . $conn->error
        ]);
    }
} else {
    // No entry exists, insert a new one
    $query = "INSERT INTO guest_management (
        event_id, member_id, family_member_id, arrival_notes, arrival_transport_mode,
        arrival_flight_no, arrival_flight_name, arrival_airport, arrival_air_toa,
        arrival_train_no, arrival_train_name, arrival_station, arrival_train_toa,
        arrival_road_type, arrival_bus_no, arrival_bus_name, arrival_bus_stop, arrival_bus_toa, arrival_toa ) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($query);
    $stmt->bind_param(
        "iiissssssssssssssss",
        $event_id,
        $member_id,
        $family_member_id,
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
        $message = ($existing_id) ? 'Arrival data updated successfully' : 'Arrival data saved successfully';
        echo json_encode([
            'success' => true,
            'message' => $message,
            'id' => $existing_id ?: $new_id // return either the existing id (update case) or new id (insert case)
        ]);
    } else {
        echo json_encode([
            'error' => 'Failed to save arrival data: ' . $conn->error
        ]);
    }
}

$stmt->close();
$check_stmt->close();
$conn->close();
