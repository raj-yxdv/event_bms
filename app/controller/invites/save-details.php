<?php
header('Content-Type: application/json');

// Include database connection
require_once(__DIR__ . '/../../../db/db-config.php');

function sanitizeDateTime($value) {
    return (empty(trim($value)) || $value === '') ? null : $value;
}

// Check if connection exists
if (!$conn) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

// Get the JSON data from the request
$jsonData = file_get_contents('php://input');
$data = json_decode($jsonData, true);

// print_r($data);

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
$departureDetails = $data['departureDetails'] ?? [];
$tiffinRequired = $data['tiffinRequired'] ?? false;
$arrivalNA = $data['arrivalNA'] ?? false;
$departureNA = $data['departureNA'] ?? false;
$tiffinNA = $data['tiffinNA'] ?? false;
$stayNA = $data['stayNA'] ?? false;
$giftNA = $data['giftNA'] ?? false;
$gifts = $data['gifts'] ?? [];
$stay_count = $data['placeCount'];

// Helper function to validate a date string (YYYY-MM-DD format)
function isValidDate($dateStr) {
    if (empty(trim($dateStr))) {
        return false;  // Empty is invalid if required
    }
    $d = DateTime::createFromFormat('Y-m-d', $dateStr);
    return $d && $d->format('Y-m-d') === $dateStr;
}

// Helper function to validate a time string (HH:MM format, optional seconds)
function isValidTime($timeStr) {
    if (empty(trim($timeStr))) {
        return false;  // Empty is invalid if required
    }
    $t = DateTime::createFromFormat('H:i', $timeStr);  // Adjust if you use H:i:s
    return $t && $t->format('H:i') === $timeStr;
}

function isValidGiftIds($str) {
    $str = trim($str);
    // Allow empty (no gifts selected)
    if ($str === '') {
        return true;
    }
    // Reject only commas like "," ",,"
    if (preg_match('/^,+$/', $str)) {
        return false;
    }
    // Split by comma
    $parts = explode(',', $str);
     // Validate each part
    foreach ($parts as $p) {
        $p = trim($p);
        // Must be a positive integer (or allow zero if needed)
        if (!ctype_digit($p)) {
            return false;
        }
    }
    return true;
}


// Validate arrival details if a mode is selected
if (!empty($arrivalDetails['mode'])) {
    switch ($arrivalDetails['mode']) {
        case 'air':
            if (!isValidDate($arrivalDetails['arrivalDateAir'] ?? '')) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Please fill all Arrival Details.']);
                exit;
            }
            if (!isValidTime($arrivalDetails['arrivalTimeAir'] ?? '')) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Please fill all Arrival Details.']);
                exit;
            }
            break;
        case 'train':
            if (!isValidDate($arrivalDetails['arrivalDateTrain'] ?? '')) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Please fill all Arrival Details.']);
                exit;
            }
            if (!isValidTime($arrivalDetails['arrivalTimeTrain'] ?? '')) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Please fill all Arrival Details.']);
                exit;
            }
            break;
        case 'road':
            if ($arrivalDetails['roadMode'] === 'bus') {
                if (!isValidDate($arrivalDetails['arrivalDateBus'] ?? '')) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Please fill all Arrival Details.']);
                    exit;
                }
                if (!isValidTime($arrivalDetails['arrivalTimeBus'] ?? '')) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Please fill all Arrival Details.']);
                    exit;
                }
            } elseif ($arrivalDetails['roadMode'] === 'self') {
                if (!isValidDate($arrivalDetails['arrivalDateSelf'] ?? '')) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Please fill all Arrival Details.']);
                    exit;
                }
                if (!isValidTime($arrivalDetails['arrivalTimeSelf'] ?? '')) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Please fill all Arrival Details.']);
                    exit;
                }
            }
            break;
    }
}

// Validate departure details if a mode is selected (your scenario: road/self with empty dates)
if (!empty($departureDetails['mode'])) {
    switch ($departureDetails['mode']) {
        case 'air':
            if (!isValidDate($departureDetails['departureDateAir'] ?? '')) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Please fill all Departure Details.']);
                exit;
            }
            if (!isValidTime($departureDetails['departureTimeAir'] ?? '')) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Please fill all Departure Details.']);
                exit;
            }
            break;
        case 'train':
            if (!isValidDate($departureDetails['departureDateTrain'] ?? '')) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Please fill all Departure Details.']);
                exit;
            }
            if (!isValidTime($departureDetails['departureTimeTrain'] ?? '')) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Please fill all Departure Details.']);
                exit;
            }
            break;
        case 'road':
            if ($departureDetails['roadMode'] === 'bus') {
                if (!isValidDate($departureDetails['departureDateBus'] ?? '')) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Please fill all Departure Details.']);
                    exit;
                }
                if (!isValidTime($departureDetails['departureTimeBus'] ?? '')) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Please fill all Departure Details.']);
                    exit;
                }
            } elseif ($departureDetails['roadMode'] === 'self') {
                if (!isValidDate($departureDetails['departureDateSelf'] ?? '')) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Please fill all Departure Details.']);
                    exit;
                }
                if (!isValidTime($departureDetails['departureTimeSelf'] ?? '')) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Please fill all Departure Details.']);
                    exit;
                }
            }
            break;
    }
}

// Basic validation
if (!$memberId || !$eventId) {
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
$giftIds = is_array($gifts) ? implode(',', $gifts) : '';

if (!isValidGiftIds($giftIds ?? '')) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid Gift Selection'
    ]);
    exit;
}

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
                arrival_notes = ?,
                departure_notes = ?,
                stay_notes = ?,
                gift_notes = ?,
                arrival_transport_mode = ?,
                arrival_flight_no = ?,
                arrival_flight_name = ?, 
                arrival_airport = ?,
                arrival_terminal = ?,
                arrival_air_date = ?,
                arrival_air_toa = ?,
                arrival_train_no = ?,
                arrival_train_name = ?, 
                arrival_station = ?,
                arrival_train_date = ?, 
                arrival_train_toa = ?,
                arrival_road_type = ?,
                arrival_bus_no = ?, 
                arrival_bus_name = ?,
                arrival_bus_stop = ?,
                arrival_bus_date = ?,
                arrival_bus_toa = ?,
                arrival_date = ?,
                arrival_toa = ?, 
                departure_transport_mode = ?,
                departure_flight_no = ?, 
                departure_flight_name = ?, 
                departure_airport = ?,
                departure_terminal = ?,
                departure_air_date = ?,
                departure_air_tod = ?, 
                departure_train_no = ?, 
                departure_train_name = ?, 
                departure_station = ?,
                departure_train_date = ?,
                departure_train_tod = ?,
                departure_road_type = ?,
                departure_bus_no = ?, 
                departure_bus_name = ?, 
                departure_bus_stop = ?,
                departure_bus_date = ?,
                departure_bus_tod = ?,
                departure_date = ?, 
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
        $typeString_update = "sssssssssssssssssssssssssssssssssssssssssssssssssssssiis";

        $stmt_update = mysqli_prepare($conn, $sql_update);
        if (!$stmt_update) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to prepare update statement: ' . mysqli_error($conn)]);
            exit;
        }

        $params_update = [
            $arrivalNA ? 'N/A' : null,
            $departureNA ? 'N/A' : null,
            $stayNA ? 'N/A' : null,
            $giftNA ? 'N/A' : null,
            $arrivalDetails['mode'] ?? null,
            $arrivalDetails['flightNumber'] ?? null,
            $arrivalDetails['flightName'] ?? null,
            $arrivalDetails['airport'] ?? null,
            $arrivalDetails['arrivalTerminal'] ?? null,
            $arrivalDetails['arrivalDateAir'] ?? null,
            $arrivalDetails['arrivalTimeAir'] ?? null,
            $arrivalDetails['trainNumber'] ?? null,
            $arrivalDetails['trainName'] ?? null,
            $arrivalDetails['station'] ?? null,
            $arrivalDetails['arrivalDateTrain'] ?? null,
            $arrivalDetails['arrivalTimeTrain'] ?? null,
            $arrivalDetails['roadMode'] ?? null,
            $arrivalDetails['busNo'] ?? null,
            $arrivalDetails['busName'] ?? null,
            $arrivalDetails['busStop'] ?? null,
            $arrivalDetails['arrivalDateBus'] ?? null,
            $arrivalDetails['arrivalTimeBus'] ?? null,
            $arrivalDetails['arrivalDateSelf'] ?? null,
            $arrivalDetails['arrivalTimeSelf'] ?? null,
            $departureDetails['mode'] ?? null,
            $departureDetails['flightNumber'] ?? null,
            $departureDetails['flightName'] ?? null,
            $departureDetails['airport'] ?? null,
            $departureDetails['departureTerminal'] ?? null,
            $departureDetails['departureDateAir'] ?? null,
            $departureDetails['departureTimeAir'] ?? null,
            $departureDetails['trainNumber'] ?? null,
            $departureDetails['trainName'] ?? null,
            $departureDetails['station'] ?? null,
            $departureDetails['departureDateTrain'] ?? null,
            $departureDetails['departureTimeTrain'] ?? null,
            $departureDetails['roadMode'] ?? null,
            $departureDetails['busNo'] ?? null,
            $departureDetails['busName'] ?? null,
            $departureDetails['busStop'] ?? null,
            $departureDetails['departureDateBus'] ?? null,
            $departureDetails['departureTimeBus'] ?? null,
            $departureDetails['departureDateSelf'] ?? null,
            $departureDetails['departureTimeSelf'] ?? null,
            $placeIds,
            $roomNos,
            $addresses,
            $checkIns,
            $checkOuts,
            // $tiffinRequired ? 'Yes' : 'No',
            $tiffinValue = $tiffinRequired ? 'Yes' : ($tiffinNA ? 'N/A' : 'No'),
            $giftIds,
            $stay_count,
            $familyMemberId,
            $eventId,
            $memberId,
            $familyMemberId
        ];
    } else {
        $sql_update = "UPDATE guest_management SET
                arrival_notes = ?,
                departure_notes = ?,
                stay_notes = ?,
                gift_notes = ?,
                arrival_transport_mode = ?,
                arrival_flight_no = ?,
                arrival_flight_name = ?, 
                arrival_airport = ?,
                arrival_terminal = ?,
                arrival_air_date = ?,
                arrival_air_toa = ?,
                arrival_train_no = ?,
                arrival_train_name = ?, 
                arrival_station = ?,
                arrival_train_date = ?,
                arrival_train_toa = ?,
                arrival_road_type = ?,
                arrival_bus_no = ?, 
                arrival_bus_name = ?,
                arrival_bus_stop = ?,
                arrival_bus_date = ?,
                arrival_bus_toa = ?,
                arrival_date = ?,
                arrival_toa = ?, 
                departure_transport_mode = ?,
                departure_flight_no = ?, 
                departure_flight_name = ?, 
                departure_airport = ?,
                departure_terminal = ?,
                departure_air_date = ?,
                departure_air_tod = ?, 
                departure_train_no = ?, 
                departure_train_name = ?, 
                departure_station = ?,
                departure_train_date = ?,
                departure_train_tod = ?,
                departure_road_type = ?,
                departure_bus_no = ?, 
                departure_bus_name = ?, 
                departure_bus_stop = ?,
                departure_bus_date = ?,
                departure_bus_tod = ?,
                departure_date = ?, 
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
        $typeString_update = "ssssssssssssssssssssssssssssssssssssssssssssssssssssssiis";

        $stmt_update = mysqli_prepare($conn, $sql_update);
        if (!$stmt_update) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to prepare update statement: ' . mysqli_error($conn)]);
            exit;
        }

        $params_update = [
            $arrivalNA ? 'N/A' : null,
            $departureNA ? 'N/A' : null,
            $stayNA ? 'N/A' : null,
            $giftNA ? 'N/A' : null,
            $arrivalDetails['mode'] ?? null,
            $arrivalDetails['flightNumber'] ?? null,
            $arrivalDetails['flightName'] ?? null,
            $arrivalDetails['airport'] ?? null,
            $arrivalDetails['arrivalTerminal'] ?? null,
            $arrivalDetails['arrivalDateAir'] ?? null,
            $arrivalDetails['arrivalTimeAir'] ?? null,
            $arrivalDetails['trainNumber'] ?? null,
            $arrivalDetails['trainName'] ?? null,
            $arrivalDetails['station'] ?? null,
            $arrivalDetails['arrivalDateTrain'] ?? null,
            $arrivalDetails['arrivalTimeTrain'] ?? null,
            $arrivalDetails['roadMode'] ?? null,
            $arrivalDetails['busNo'] ?? null,
            $arrivalDetails['busName'] ?? null,
            $arrivalDetails['busStop'] ?? null,
            $arrivalDetails['arrivalDateBus'] ?? null,
            $arrivalDetails['arrivalTimeBus'] ?? null,
            $arrivalDetails['arrivalDateSelf'] ?? null,
            $arrivalDetails['arrivalTimeSelf'] ?? null,
            $departureDetails['mode'] ?? null,
            $departureDetails['flightNumber'] ?? null,
            $departureDetails['flightName'] ?? null,
            $departureDetails['airport'] ?? null,
            $departureDetails['departureTerminal'] ?? null,
            $departureDetails['departureDateAir'] ?? null,
            $departureDetails['departureTimeAir'] ?? null,
            $departureDetails['trainNumber'] ?? null,
            $departureDetails['trainName'] ?? null,
            $departureDetails['station'] ?? null,
            $departureDetails['departureDateTrain'] ?? null,
            $departureDetails['departureTimeTrain'] ?? null,
            $departureDetails['roadMode'] ?? null,
            $departureDetails['busNo'] ?? null,
            $departureDetails['busName'] ?? null,
            $departureDetails['busStop'] ?? null,
            $departureDetails['departureDateBus'] ?? null,
            $departureDetails['departureTimeBus'] ?? null,
            $departureDetails['departureDateSelf'] ?? null,
            $departureDetails['departureTimeSelf'] ?? null,
            $placeIds,
            $roomNos,
            $addresses,
            $checkIns,
            $checkOuts,
            // $tiffinRequired ? 'Yes' : 'No',
            $tiffinValue = $tiffinRequired ? 'Yes' : ($tiffinNA ? 'N/A' : 'No'),
            $giftIds,
            $stay_count,
            $eventId,
            $memberId
        ];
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
            arrival_notes,
            departure_notes,
            stay_notes,
            gift_notes,
            arrival_transport_mode,
            arrival_flight_no,
            arrival_flight_name,
            arrival_airport,
            arrival_terminal,
            arrival_air_date,
            arrival_air_toa,
            arrival_train_no,
            arrival_train_name,
            arrival_station,
            arrival_train_date,
            arrival_train_toa,
            arrival_road_type,
            arrival_bus_no,
            arrival_bus_name,
            arrival_bus_stop,
            arrival_bus_date,
            arrival_bus_toa,
            arrival_date,
            arrival_toa,
            departure_transport_mode,
            departure_flight_no,
            departure_flight_name,
            departure_airport,
            departure_terminal,
            departure_air_date,
            departure_air_tod,
            departure_train_no,
            departure_train_name,
            departure_station,
            departure_train_date,
            departure_train_tod,
            departure_road_type,
            departure_bus_no,
            departure_bus_name,
            departure_bus_stop,
            departure_bus_date,
            departure_bus_tod,
            departure_date,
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
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
        )";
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
        $arrivalNA ? 'N/A' : null,
        $departureNA ? 'N/A' : null,
        $stayNA ? 'N/A' : null,
        $giftNA ? 'N/A' : null,
        $arrivalDetails['mode'] ?? null,
        $arrivalDetails['flightNumber'] ?? null,
        $arrivalDetails['flightName'] ?? null,
        $arrivalDetails['airport'] ?? null,
        $arrivalDetails['arrivalTerminal'] ?? null,
        $arrivalDetails['arrivalDateAir'] ?? null,
        $arrivalDetails['arrivalTimeAir'] ?? null,
        $arrivalDetails['trainNumber'] ?? null,
        $arrivalDetails['trainName'] ?? null,
        $arrivalDetails['station'] ?? null,
        $arrivalDetails['arrivalDateTrain'] ?? null,
        $arrivalDetails['arrivalTimeTrain'] ?? null,
        $arrivalDetails['roadMode'] ?? null,
        $arrivalDetails['busNo'] ?? null,
        $arrivalDetails['busName'] ?? null,
        $arrivalDetails['busStop'] ?? null,
        $arrivalDetails['arrivalDateBus'] ?? null,
        $arrivalDetails['arrivalTimeBus'] ?? null,
        $arrivalDetails['arrivalDateSelf'] ?? null,
        $arrivalDetails['arrivalTimeSelf'] ?? null,
        $departureDetails['mode'] ?? null,
        $departureDetails['flightNumber'] ?? null,
        $departureDetails['flightName'] ?? null,
        $departureDetails['airport'] ?? null,
        $departureDetails['departureTerminal'] ?? null,
        $departureDetails['departureDateAir'] ?? null,
        $departureDetails['departureTimeAir'] ?? null,
        $departureDetails['trainNumber'] ?? null,
        $departureDetails['trainName'] ?? null,
        $departureDetails['station'] ?? null,
        $departureDetails['departureDateTrain'] ?? null,
        $departureDetails['departureTimeTrain'] ?? null,
        $departureDetails['roadMode'] ?? null,
        $departureDetails['busNo'] ?? null,
        $departureDetails['busName'] ?? null,
        $departureDetails['busStop'] ?? null,
        $departureDetails['departureDateBus'] ?? null,
        $departureDetails['departureTimeBus'] ?? null,
        $departureDetails['departureDateSelf'] ?? null,
        $departureDetails['departureTimeSelf'] ?? null,
        $placeIds,
        $roomNos,
        $addresses,
        $checkIns,
        $checkOuts,
        // $tiffinRequired ? 'Yes' : 'No',
        $tiffinValue = $tiffinRequired ? 'Yes' : ($tiffinNA ? 'N/A' : 'No'),
        $giftIds,
        $stay_count
    ];

    $typeString_insert = "iisssssssssssssssssssssssssssssssssssssssssssssssssssss";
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
