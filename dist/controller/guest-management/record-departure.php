<?php
require_once(__DIR__ . '/../../db/db-config.php');
// print_r($_POST);exit;
// Get POST data with corrected keys
$event_id = $_POST['event_id'];
$member_id = $_POST['member_id'] ?? null;
$family_member_id = $_POST['family_member_id'] ?? null;
$departure_notes = $_POST['departure_notes'] ?? '';  // Departure notes
$transport_mode = $_POST['transport_mode'] ?? '';
$transport_details_json = $_POST['transport_details'] ?? null;

// Validate required fields
if (empty($event_id) && (empty($member_id) || empty($family_member_id))) {
    die(json_encode(['error' => 'Missing Data fields']));
}

// Decode transport details if provided
$transport_details = json_decode($transport_details_json, true);

// Departure transport fields (initially set to null)
$departure_flight_no = $departure_flight_name = $departure_airport = $departure_air_tod = null;
$departure_train_no = $departure_train_name = $departure_station = $departure_train_tod = null;
$departure_road_type = $departure_bus_no = $departure_bus_name = $departure_bus_stop = $departure_bus_tod = $departure_self_toa = null;

switch ($transport_mode) {
    case 'air':
        if (is_array($transport_details)) {
            // Departure data
            $departure_flight_no = $transport_details['flightNo'] ?? null;
            $departure_flight_name = $transport_details['flightName'] ?? null;
            $departure_airport = $transport_details['airport'] ?? null;
            $departure_air_tod = $transport_details['air_tod'] ?? null;
        }
        break;
    case 'train':
        if (is_array($transport_details)) {
            // Departure data
            $departure_train_no = $transport_details['trainNo'] ?? null;
            $departure_train_name = $transport_details['trainName'] ?? null;
            $departure_station = $transport_details['station'] ?? null;
            $departure_train_tod = $transport_details['train_tod'] ?? null;  // Correctly set departure_train_tod
        }
        break;
    case 'road':
        if (is_array($transport_details)) {
            // Departure data
            $departure_road_type = $transport_details['roadType'] ?? null;
            if ($departure_road_type === 'bus' || isset($transport_details['busNo'])) {
                $departure_bus_no = $transport_details['busNo'] ?? null;
                $departure_bus_name = $transport_details['busName'] ?? null;
                $departure_bus_stop = $transport_details['busStop'] ?? null;
                $departure_bus_tod = $transport_details['bus_tod'] ?? null;
            } elseif ($departure_road_type === 'self' || isset($transport_details['self_tod'])) {
                $departure_self_toa = $transport_details['self_tod'] ?? null;
            }
        }
        break;
}

// Check for existing entry before inserting or updating
$check_query = "SELECT id FROM guest_management WHERE event_id = ? AND ((member_id = ? AND family_member_id IS NULL) OR (family_member_id = ?))";
$check_stmt = $conn->prepare($check_query);
$check_stmt->bind_param("iii", $event_id, $member_id, $family_member_id);
$check_stmt->execute();
$check_stmt->store_result();

if ($check_stmt->num_rows > 0) {
    // Data exists, so update the existing record
    $check_stmt->bind_result($existing_id);
    $check_stmt->fetch();

    $update_query = "UPDATE guest_management SET 
        departure_notes = ?, departure_transport_mode = ?, 
        departure_flight_no = ?, departure_flight_name = ?, departure_airport = ?, departure_air_tod = ?, 
        departure_train_no = ?, departure_train_name = ?, departure_station = ?, departure_train_tod = ?, 
        departure_road_type = ?, departure_bus_no = ?, departure_bus_name = ?, departure_bus_stop = ?, departure_bus_tod = ?, departure_tod = ?
        WHERE id = ?";

    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param(
        "ssssssssssssssssi",
        $departure_notes,
        $transport_mode,
        $departure_flight_no,
        $departure_flight_name,
        $departure_airport,
        $departure_air_tod,
        $departure_train_no,
        $departure_train_name,
        $departure_station,
        $departure_train_tod,   // Correctly include departure_train_tod
        $departure_road_type,
        $departure_bus_no,
        $departure_bus_name,
        $departure_bus_stop,
        $departure_bus_tod,
        $departure_self_toa,
        $existing_id
    );

    if ($update_stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Departure data updated successfully',
            'id' => $existing_id
        ]);
    } else {
        echo json_encode([
            'error' => 'Failed to update departure data: ' . $conn->error
        ]);
    }

    $update_stmt->close();
} else {
    // No existing data, insert new record
    $insert_query = "INSERT INTO guest_management (
        event_id, member_id, family_member_id, departure_notes, departure_transport_mode,
        departure_flight_no, departure_flight_name, departure_airport, departure_air_tod,
        departure_train_no, departure_train_name, departure_station, departure_train_tod,
        departure_road_type, departure_bus_no, departure_bus_name, departure_bus_stop, departure_bus_tod, departure_tod
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $insert_stmt = $conn->prepare($insert_query);
    $insert_stmt->bind_param(
        "iiissssssssssssssss",  // Ensure this matches the number of params
        $event_id,
        $member_id,
        $family_member_id,
        $departure_notes,
        $transport_mode,
        $departure_flight_no,
        $departure_flight_name,
        $departure_airport,
        $departure_air_tod,
        $departure_train_no,
        $departure_train_name,
        $departure_station,
        $departure_train_tod,  // Correctly include departure_train_tod
        $departure_road_type,
        $departure_bus_no,
        $departure_bus_name,
        $departure_bus_stop,
        $departure_bus_tod,
        $departure_self_toa
    );

    if ($insert_stmt->execute()) {
        $new_id = $conn->insert_id;
        echo json_encode([
            'success' => true,
            'message' => 'Departure data saved successfully',
            'id' => $new_id
        ]);
    } else {
        echo json_encode([
            'error' => 'Failed to save departure data: ' . $conn->error
        ]);
    }

    $insert_stmt->close();
}

$check_stmt->close();
$conn->close();
