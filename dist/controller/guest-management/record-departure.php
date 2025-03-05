<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../../db/db-config.php');

try {
    // Get POST data
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $event_id = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);
    $departure_time = filter_input(INPUT_POST, 'departure_time', FILTER_SANITIZE_STRING);
    $notes = filter_input(INPUT_POST, 'notes', FILTER_SANITIZE_STRING);
    $transport_mode = filter_input(INPUT_POST, 'transport_mode', FILTER_SANITIZE_STRING);
    $transport_details_raw = filter_input(INPUT_POST, 'transport_details', FILTER_SANITIZE_STRING);
    $transport_details = $transport_details_raw ? json_decode($transport_details_raw, true) : null;

    // Validate required fields
    if (!$id || !$event_id) {
        throw new Exception('Missing required fields: id or event_id');
    }
    if ($departure_time === null) {
        throw new Exception('Departure time is required');
    }

    // Determine if this is a guest or family member
    $isFamilyMember = strpos((string)$id, '-') !== false; // Cast to string to handle integer IDs
    $member_id = $isFamilyMember ? null : $id;
    $family_member_id = $isFamilyMember ? $id : null;

    // Prepare transport-specific fields
    $road_type = $flight_no = $flight_name = $airport = $flight_tod = null;
    $train_no = $train_name = $station = $train_tod = null;
    $bus_no = $bus_name = $bus_stop = $bus_tod = $self_tod = null;

    if ($transport_mode && is_array($transport_details)) {
        switch ($transport_mode) {
            case 'air':
                $flight_no = $transport_details['flightNo'] ?? null;
                $flight_name = $transport_details['flightName'] ?? null;
                $airport = $transport_details['airport'] ?? null;
                $flight_tod = $transport_details['airTOD'] ?? null; // Match frontend key
                break;
            case 'train':
                $train_no = $transport_details['trainNo'] ?? null;
                $train_name = $transport_details['trainName'] ?? null;
                $station = $transport_details['station'] ?? null;
                $train_tod = $transport_details['trainTOD'] ?? null; // Match frontend key
                break;
            case 'road':
                $road_type = $transport_details['roadType'] ?? null;
                if ($road_type === 'bus') {
                    $bus_no = $transport_details['busNo'] ?? null;
                    $bus_name = $transport_details['busName'] ?? null;
                    $bus_stop = $transport_details['busStop'] ?? null;
                    $bus_tod = $transport_details['busTOD'] ?? null; // Match frontend key
                } elseif ($road_type === 'self') {
                    $self_tod = $transport_details['selfTOD'] ?? null; // Match frontend key
                }
                break;
            default:
                throw new Exception('Invalid transport mode provided');
        }
    }

    // Check if record exists
    $checkSql = "SELECT id FROM guest_management WHERE (member_id = :member_id OR family_member_id = :family_member_id) AND event_id = :event_id";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->execute([
        ':member_id' => $member_id,
        ':family_member_id' => $family_member_id,
        ':event_id' => $event_id
    ]);
    $existingId = $checkStmt->fetchColumn();

    if ($existingId) {
        // Update existing record
        $sql = "
            UPDATE guest_management 
            SET 
                departure_time = :departure_time,
                departure_notes = :notes,
                transport_mode = :transport_mode,
                road_type = :road_type,
                flight_no = :flight_no,
                flight_name = :flight_name,
                airport = :airport,
                flight_tod = :flight_tod,
                train_no = :train_no,
                train_name = :train_name,
                station = :station,
                train_tod = :train_tod,
                bus_no = :bus_no,
                bus_name = :bus_name,
                bus_stop = :bus_stop,
                bus_tod = :bus_tod,
                self_tod = :self_tod
            WHERE id = :id
        ";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':departure_time' => $departure_time,
            ':notes' => $notes ?: null,
            ':transport_mode' => $transport_mode ?: null,
            ':road_type' => $road_type,
            ':flight_no' => $flight_no,
            ':flight_name' => $flight_name,
            ':airport' => $airport,
            ':flight_tod' => $flight_tod,
            ':train_no' => $train_no,
            ':train_name' => $train_name,
            ':station' => $station,
            ':train_tod' => $train_tod,
            ':bus_no' => $bus_no,
            ':bus_name' => $bus_name,
            ':bus_stop' => $bus_stop,
            ':bus_tod' => $bus_tod,
            ':self_tod' => $self_tod,
            ':id' => $existingId
        ]);
    } else {
        // Insert new record
        $sql = "
            INSERT INTO guest_management (
                member_id, family_member_id, event_id, departure_time, departure_notes, 
                transport_mode, road_type, flight_no, flight_name, airport, flight_tod,
                train_no, train_name, station, train_tod, bus_no, bus_name, bus_stop, bus_tod, self_tod
            ) VALUES (
                :member_id, :family_member_id, :event_id, :departure_time, :notes,
                :transport_mode, :road_type, :flight_no, :flight_name, :airport, :flight_tod,
                :train_no, :train_name, :station, :train_tod, :bus_no, :bus_name, :bus_stop, :bus_tod, :self_tod
            )
        ";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':member_id' => $member_id,
            ':family_member_id' => $family_member_id,
            ':event_id' => $event_id,
            ':departure_time' => $departure_time,
            ':notes' => $notes ?: null,
            ':transport_mode' => $transport_mode ?: null,
            ':road_type' => $road_type,
            ':flight_no' => $flight_no,
            ':flight_name' => $flight_name,
            ':airport' => $airport,
            ':flight_tod' => $flight_tod,
            ':train_no' => $train_no,
            ':train_name' => $train_name,
            ':station' => $station,
            ':train_tod' => $train_tod,
            ':bus_no' => $bus_no,
            ':bus_name' => $bus_name,
            ':bus_stop' => $bus_stop,
            ':bus_tod' => $bus_tod,
            ':self_tod' => $self_tod
        ]);
    }

    echo json_encode([
        'success' => true,
        'message' => $existingId ? 'Departure updated successfully' : 'Departure recorded successfully'
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Database error: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>