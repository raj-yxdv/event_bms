<?php

require_once(__DIR__ . '/../../db/db-config.php');

$event_id = $_POST['event_id'];
$member_id = $_POST['member_id'];
$family_member_id = $_POST['family_member_id']; // this might be null



// Step 1: Retrieve the current member_ids and family_member_ids for the given event_id
$sql = "SELECT member_id, family_member_id FROM invited_members WHERE event_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $event_id);
$stmt->execute();
$stmt->bind_result($member_ids, $family_member_ids);
$stmt->fetch();
$stmt->close();

// Step 2: If member_id is provided, remove it from the member_ids list
if ($member_id) {
    $member_ids_array = explode(',', $member_ids);
    $member_ids_array = array_diff($member_ids_array, [$member_id]); // Remove the member_id
    $member_ids = implode(',', $member_ids_array); // Convert back to string
}

// Step 3: If family_member_id is provided, remove it from the family_member_ids list
if ($family_member_id) {
    $family_member_ids_array = explode(',', $family_member_ids);
    $family_member_ids_array = array_diff($family_member_ids_array, [$family_member_id]); // Remove the family_member_id
    $family_member_ids = implode(',', $family_member_ids_array); // Convert back to string
}

// Step 4: Check if both member_ids and family_member_ids are empty. If so, delete the event row.
if (empty($member_ids) && empty($family_member_ids)) {
    // Both lists are empty, delete the event row
    $sql = "DELETE FROM invited_members WHERE event_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $stmt->close();
} else {
    // At least one list is non-empty, update the row with modified lists
    $sql = "UPDATE invited_members SET member_id = ?, family_member_id = ? WHERE event_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $member_ids, $family_member_ids, $event_id);
    $stmt->execute();
    $stmt->close();
}

$conn->close();

// Respond to the client
echo json_encode(["success" => true, "message" => "Member(s) uninvited successfully"]);
?>
