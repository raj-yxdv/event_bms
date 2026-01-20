<?php

require_once(__DIR__ . '/../../../db/db-config.php');

$event_id = $_POST['event_id'] ?? null;
$member_id = $_POST['member_id'] ?? null;
$family_member_id = $_POST['family_member_id'] ?? null; // Safely handle missing key

// Step 1: Retrieve the current member_ids and family_member_ids for the given event_id
$sql = "SELECT member_id, family_member_id, oneday_family_member_id FROM invited_members WHERE event_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $event_id);
$stmt->execute();
$stmt->bind_result($member_ids, $family_member_ids, $oneday_family_member_ids);
$stmt->fetch();
$stmt->close();

// Check if the member_id and family_member_id are provided for removal
if (!empty($member_id) && !empty($family_member_id)) {
    // Case 1: Uninviting a specific family member
    if ($family_member_ids) {
        $family_member_ids_array = explode(',', $family_member_ids);
        $family_member_ids_array = array_diff($family_member_ids_array, [$family_member_id]); // Remove the family_member_id
        $family_member_ids = implode(',', $family_member_ids_array); // Convert back to string
        
        // Update the database with the new family_member_id list
        $sql = "UPDATE invited_members SET family_member_id = ? WHERE event_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $family_member_ids, $event_id);
        $stmt->execute();
        $stmt->close();
        
        if($oneday_family_member_ids) {
            $oneday_family_member_ids_array = explode(',', $oneday_family_member_ids);
            $oneday_family_member_ids_array = array_diff($oneday_family_member_ids_array, [$family_member_id]); // Remove the family_member_id
            $oneday_family_member_ids = implode(',', $oneday_family_member_ids_array); // Convert back to string
            
            // Update the database with the new family_member_id list
            $sql = "UPDATE invited_members SET oneday_family_member_id = ? WHERE event_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $oneday_family_member_ids, $event_id);
            $stmt->execute();
            $stmt->close();
        }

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
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            '',
            '',
            '',
            '',
            '',
            'No',
            '',
            '1',
            $family_member_id,
            $event_id,
            $member_id,
            $family_member_id
        ];

        mysqli_stmt_bind_param($stmt_update, $typeString_update, ...$params_update);
        if (!mysqli_stmt_execute($stmt_update)) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to uninvite family member: ' . mysqli_error($conn)]);
            exit;
        }

        mysqli_stmt_close($stmt_update);

        echo json_encode(["success" => true, "message" => "Family member uninvited successfully"]);
    }
} elseif (!empty($member_id) && empty($family_member_id)) {
    // Case 2: Uninviting a member and all their family members
    if ($member_ids) {
        $member_ids_array = explode(',', $member_ids);
        $member_ids_array = array_diff($member_ids_array, [$member_id]); 
        $member_ids = implode(',', $member_ids_array); 
        
        // When uninviting a member, clear all family_member_ids
        $family_member_ids = ''; // Set to empty string to remove all family members
        
        // Update the database with both new member_id list and cleared family_member_ids
        $sql = "UPDATE invited_members SET member_id = ?, family_member_id = ? WHERE event_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $member_ids, $family_member_ids, $event_id);
        $stmt->execute();
        $stmt->close();
        
        echo json_encode(["success" => true, "message" => "Member and all family members uninvited successfully"]);
    }
}

// Close the connection
$conn->close();
?>