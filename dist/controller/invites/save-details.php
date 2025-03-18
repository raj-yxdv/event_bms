<?php
header('Content-Type: application/json');

// Include database connection
require_once(__DIR__ . '/../../db/db-config.php');

// Check if connection exists
if (!$conn) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

// Get the JSON data from the request
$jsonData = file_get_contents('php://input');
$data = json_decode($jsonData, true);

if (!$data) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid JSON data']);
    exit;
}

// Extract data from the request
$eventId = $data['event_id'] ?? null;
$memberId = $data['memberId'] ?? null;
$familyMemberId = $data['familyMemberId'] ?? null;
$places = $data['places'] ?? [];
$arrivalDetails = $data['arrivalDetails'] ?? [];
// print_r($arrivalDetails);exit;
$departureDetails = $data['departureDetails'] ?? [];
$tiffinRequired = $data['tiffinRequired'] ?? false;
$gift = $data['gift'] ?? null;
$stay_count = $data['placeCount'];

// Basic validation
if (!$memberId || !$eventId || !is_array($places) || empty($places)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Event ID, Member ID, and non-empty places array are required']);
    exit;
}

// Aggregate places data into comma-separated strings
$placeIds = implode(',', array_column($places, 'place_id'));
$roomNos = implode(',', array_column($places, 'roomNo'));
$addresses = implode(',', array_column($places, 'address'));
$checkIns = implode(',', array_column($places, 'checkIn'));
$checkOuts = implode(',', array_column($places, 'checkOut'));

// Check if record exists based on family_member_id presence
if ($familyMemberId) {
    $sql_check = "SELECT id FROM guest_management WHERE event_id = ? AND member_id = ? AND family_member_id = ?";
    $stmt_check = mysqli_prepare($conn, $sql_check);
    mysqli_stmt_bind_param($stmt_check, 'iis', $eventId, $memberId, $familyMemberId);
} else {
    $sql_check = "SELECT id FROM guest_management WHERE event_id = ? AND member_id = ? AND (family_member_id ='' OR family_member_id IS NULL)";
    $stmt_check = mysqli_prepare($conn, $sql_check);
    mysqli_stmt_bind_param($stmt_check, 'ii', $eventId, $memberId);
}

mysqli_stmt_execute($stmt_check);
mysqli_stmt_store_result($stmt_check);

// If record exists, update it; otherwise, insert a new record
if (mysqli_stmt_num_rows($stmt_check) > 0) {
    // Update logic
    if ($familyMemberId) {
        $sql_update = "UPDATE guest_management SET 
                arrival_transport_mode = ?,
                arrival_flight_no = ?,
                arrival_flight_name = ?, 
                arrival_airport = ?,
                arrival_terminal = ?,
                arrival_air_toa = ?,
                arrival_train_no = ?,
                arrival_train_name = ?, 
                arrival_station = ?, 
                arrival_train_toa = ?,
                arrival_road_type = ?,
                arrival_bus_no = ?, 
                arrival_bus_name = ?,
                arrival_bus_stop = ?,
                arrival_bus_toa = ?,
                arrival_toa = ?, 
                departure_transport_mode = ?,
                departure_flight_no = ?, 
                departure_flight_name = ?, 
                departure_airport = ?,
                departure_terminal = ?,
                departure_air_tod = ?, 
                departure_train_no = ?, 
                departure_train_name = ?, 
                departure_station = ?,
                departure_train_tod = ?,
                departure_road_type = ?,
                departure_bus_no = ?, 
                departure_bus_name = ?, 
                departure_bus_stop = ?,
                departure_bus_tod = ?, 
                departure_tod = ?, 
                place_type_id = ?,
                place_room_no = ?,
                place_address = ?,
                check_in_date = ?, 
                check_out_date = ?, 
                tiffin = ?, 
                gift_id = ?,
                stay_count = ?,
                family_member_id = ?
                WHERE event_id = ? AND member_id = ? AND family_member_id = ?";
        $typeString_update = "sssssssssssssssssssssssssssssssssssssssssiis";

        $stmt_update = mysqli_prepare($conn, $sql_update);
        //  print_r($sql_update);

        //  print_r($stmt_update);

        // exit;

        if (!$stmt_update) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to prepare update statement: ' . mysqli_error($conn)]);
            exit;
        }

        $params_update = [
            $arrivalDetails['mode'] ?? null,
            $arrivalDetails['flightNumber'] ?? null,
            $arrivalDetails['flightName'] ?? null,
            $arrivalDetails['airport'] ?? null,
            $arrivalDetails['arrivalTerminal'] ?? null,
            $arrivalDetails['arrivalTimeAir'] ?? null,
            $arrivalDetails['trainNumber'] ?? null,
            $arrivalDetails['trainName'] ?? null,
            $arrivalDetails['station'] ?? null,
            $arrivalDetails['arrivalTimeTrain'] ?? null,
            $arrivalDetails['roadMode'] ?? null,
            $arrivalDetails['busNo'] ?? null,
            $arrivalDetails['busName'] ?? null,
            $arrivalDetails['busStop'] ?? null,
            $arrivalDetails['arrivalTimeBus'] ?? null,
            $arrivalDetails['arrivalTimeSelf'] ?? null,
            $departureDetails['mode'] ?? null,
            $departureDetails['flightNumber'] ?? null,
            $departureDetails['flightName'] ?? null,
            $departureDetails['airport'] ?? null,
            $departureDetails['departureTerminal'] ?? null,
            $departureDetails['departureTimeAir'] ?? null,
            $departureDetails['trainNumber'] ?? null,
            $departureDetails['trainName'] ?? null,
            $departureDetails['station'] ?? null,
            $departureDetails['departureTimeTrain'] ?? null,
            $departureDetails['roadMode'] ?? null,
            $departureDetails['busNo'] ?? null,
            $departureDetails['busName'] ?? null,
            $departureDetails['busStop'] ?? null,
            $departureDetails['departureTimeBus'] ?? null,
            $departureDetails['departureTimeSelf'] ?? null,
            $placeIds,
            $roomNos,
            $addresses,
            $checkIns,
            $checkOuts,
            $tiffinRequired ? 'Yes' : 'No',
            $gift,
            $stay_count,
            $familyMemberId, // Will be null if not provided
            $eventId,
            $memberId
        ];
    } else {
        $sql_update = "UPDATE guest_management SET 
                arrival_transport_mode = ?,
                arrival_flight_no = ?,
                arrival_flight_name = ?, 
                arrival_airport = ?,
                arrival_terminal =?,
                arrival_air_toa = ?,
                arrival_train_no = ?,
                arrival_train_name = ?, 
                arrival_station = ?,
                arrival_train_toa = ?,
                arrival_road_type = ?,
                arrival_bus_no = ?, 
                arrival_bus_name = ?,
                arrival_bus_stop = ?,
                arrival_bus_toa = ?,
                arrival_toa = ?, 
                departure_transport_mode = ?,
                departure_flight_no = ?,
                departure_flight_name = ?, 
                departure_airport = ?,
                departure_terminal = ?,
                departure_air_tod = ?,
                departure_train_no = ?,
                departure_train_name = ?, 
                departure_station = ?,
                departure_train_tod = ?,
                departure_road_type = ?,
                departure_bus_no = ?, 
                departure_bus_name = ?,
                departure_bus_stop = ?,
                departure_bus_tod = ?, 
                departure_tod = ?, 
                place_type_id = ?,
                place_room_no = ?,
                place_address = ?,
                check_in_date = ?, 
                check_out_date = ?, 
                tiffin = ?, 
                gift_id = ?,
                stay_count = ?, 
                family_member_id = NULL
                WHERE event_id = ? AND member_id = ? AND (family_member_id ='' OR family_member_id IS NULL)";
        $typeString_update = "sssssssssssssssssssssssssssssssssssssssiis";
        $stmt_update = mysqli_prepare($conn, $sql_update);
        // print_r($sql_update);
        // print_r($stmt_update);

        // exit;

        if (!$stmt_update) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to prepare update statement: ' . mysqli_error($conn)]);
            exit;
        }

        $params_update = [
            $arrivalDetails['mode'] ?? null,
            $arrivalDetails['flightNumber'] ?? null,
            $arrivalDetails['flightName'] ?? null,
            $arrivalDetails['airport'] ?? null,
            $arrivalDetails['arrivalTerminal'] ?? null,
            $arrivalDetails['arrivalTimeAir'] ?? null,
            $arrivalDetails['trainNumber'] ?? null,
            $arrivalDetails['trainName'] ?? null,
            $arrivalDetails['station'] ?? null,
            $arrivalDetails['arrivalTimeTrain'] ?? null,
            $arrivalDetails['roadMode'] ?? null,
            $arrivalDetails['busNo'] ?? null,
            $arrivalDetails['busName'] ?? null,
            $arrivalDetails['busStop'] ?? null,
            $arrivalDetails['arrivalTimeBus'] ?? null,
            $arrivalDetails['arrivalTimeSelf'] ?? null,
            $departureDetails['mode'] ?? null,
            $departureDetails['flightNumber'] ?? null,
            $departureDetails['flightName'] ?? null,
            $departureDetails['airport'] ?? null,
            $departureDetails['departureTerminal'] ?? null,
            $departureDetails['departureTimeAir'] ?? null,
            $departureDetails['trainNumber'] ?? null,
            $departureDetails['trainName'] ?? null,
            $departureDetails['station'] ?? null,
            $departureDetails['departureTimeTrain'] ?? null,
            $departureDetails['roadMode'] ?? null,
            $departureDetails['busNo'] ?? null,
            $departureDetails['busName'] ?? null,
            $departureDetails['busStop'] ?? null,
            $departureDetails['departureTimeBus'] ?? null,
            $departureDetails['departureTimeSelf'] ?? null,
            $placeIds,
            $roomNos,
            $addresses,
            $checkIns,
            $checkOuts,
            $tiffinRequired ? 'Yes' : 'No',
            $gift,
            $stay_count,
            $eventId,
            $memberId
        ];

    }


    if ($familyMemberId) {
        $params_update[] = $familyMemberId; // Add family_member_id to WHERE clause
    }

    mysqli_stmt_bind_param($stmt_update, $typeString_update, ...$params_update);

    if (!mysqli_stmt_execute($stmt_update)) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Failed to update details: ' . mysqli_error($conn)]);
        exit;
    }

    mysqli_stmt_close($stmt_update);
    http_response_code(200);
    echo json_encode(['status' => 'success', 'message' => 'Details updated successfully']);
} else {
    // Insert logic
    $sql_insert = "INSERT INTO guest_management (
            event_id,
            member_id,
            family_member_id, 
            arrival_transport_mode,
            arrival_flight_no,
            arrival_flight_name,
            arrival_airport,
            arrival_terminal,
            arrival_air_toa,
            arrival_train_no,
            arrival_train_name,
            arrival_station,
            arrival_train_toa,
            arrival_road_type,
            arrival_bus_no,
            arrival_bus_name,
            arrival_bus_stop,
            arrival_bus_toa,
            arrival_toa,
            departure_transport_mode,
            departure_flight_no,
            departure_flight_name,
            departure_airport,
            departure_terminal,
            departure_air_tod,
            departure_train_no,
            departure_train_name,
            departure_station,
            departure_train_tod,
            departure_road_type,
            departure_bus_no,
            departure_bus_name,
            departure_bus_stop,
            departure_bus_tod,
            departure_tod,
            place_type_id,
            place_room_no,
            place_address,
            check_in_date,
            check_out_date,
            tiffin,
            gift_id,
            stay_count
        ) VALUES (
        ?,
         ?,
          ?,
           ?,
            ?,
             ?,
              ?,
               ?,
                ?,
                 ?,
        ?,
         ?,
          ?,
           ?,
            ?,
             ?,
              ?,
               ?,
                ?,
                 ?,
        ?,
         ?,
          ?,
           ?,
            ?,
             ?,
              ?,
               ?,
                ?,
                 ?, 
        ?,
         ?,
          ?,
           ?,
            ?,
             ?,
              ?,
               ?,
                ?,
                 ?,
                  ?,
                   ?,
                    ?)";
    $stmt_insert = mysqli_prepare($conn, $sql_insert);
    if (!$stmt_insert) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Failed to prepare insert statement: ' . mysqli_error($conn)]);
        exit;
    }

    $params_insert = [
        $eventId,
        $memberId,
        $familyMemberId ?? null,
        $arrivalDetails['mode'] ?? null,
        $arrivalDetails['flightNumber'] ?? null,
        $arrivalDetails['flightName'] ?? null,
        $arrivalDetails['airport'] ?? null,
        $arrivalDetails['arrivalTerminal'] ?? null,
        $arrivalDetails['arrivalTimeAir'] ?? null,
        $arrivalDetails['trainNumber'] ?? null,
        $arrivalDetails['trainName'] ?? null,
        $arrivalDetails['station'] ?? null,
        $arrivalDetails['arrivalTimeTrain'] ?? null,
        $arrivalDetails['roadMode'] ?? null,
        $arrivalDetails['busNo'] ?? null,
        $arrivalDetails['busName'] ?? null,
        $arrivalDetails['busStop'] ?? null,
        $arrivalDetails['arrivalTimeBus'] ?? null,
        $arrivalDetails['arrivalTimeSelf'] ?? null,
        $departureDetails['mode'] ?? null,
        $departureDetails['flightNumber'] ?? null,
        $departureDetails['flightName'] ?? null,
        $departureDetails['airport'] ?? null,
        $departureDetails['departureTerminal'] ?? null,
        $departureDetails['departureTimeAir'] ?? null,
        $departureDetails['trainNumber'] ?? null,
        $departureDetails['trainName'] ?? null,
        $departureDetails['station'] ?? null,
        $departureDetails['departureTimeTrain'] ?? null,
        $departureDetails['roadMode'] ?? null,
        $departureDetails['busNo'] ?? null,
        $departureDetails['busName'] ?? null,
        $departureDetails['busStop'] ?? null,
        $departureDetails['departureTimeBus'] ?? null,
        $departureDetails['departureTimeSelf'] ?? null,
        $placeIds,
        $roomNos,
        $addresses,
        $checkIns,
        $checkOuts,
        $tiffinRequired ? 'Yes' : 'No',
        $gift,
        $stay_count
    ];

    $typeString_insert = "iisssssssssssssssssssssssssssssssssssssssss";
    mysqli_stmt_bind_param($stmt_insert, $typeString_insert, ...$params_insert);

    if (!mysqli_stmt_execute($stmt_insert)) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Failed to insert details: ' . mysqli_error($conn)]);
        exit;
    }

    mysqli_stmt_close($stmt_insert);
    http_response_code(200);
    echo json_encode(['status' => 'success', 'message' => 'Details inserted successfully']);
}

// Close connection
mysqli_stmt_close($stmt_check);
mysqli_close($conn);
?>