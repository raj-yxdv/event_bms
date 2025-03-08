<?php

require_once(__DIR__ . '/../../db/db-config.php');

$event_id = $_POST['event_id'];
$member_id = $_POST['member_id']; // This might be used later if you plan to uninvite a member (for now it's not used in this code)
$family_member_id = $_POST['family_member_id']; // this might be null

// Step 1: Retrieve the current member_ids and family_member_ids for the given event_id
$sql = "SELECT member_id, family_member_id FROM invited_members WHERE event_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $event_id);
$stmt->execute();
$stmt->bind_result($member_ids, $family_member_ids);
$stmt->fetch();
$stmt->close();

// Check if the member_id and family_member_id are provided for removal
if (!empty($member_id) && !empty($family_member_id)) {
    if ($family_member_ids) {
        $family_member_ids_array = explode(',', $family_member_ids);
        $family_member_ids_array = array_diff($family_member_ids_array, [$family_member_id]); // Remove the family_member_id
        $family_member_ids = implode(',', $family_member_ids_array); // Convert back to string
    }
    // Update the database with the new family_member_id list
    $sql = "UPDATE invited_members SET family_member_id = ? WHERE event_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $family_member_ids, $event_id);
    $stmt->execute();
    $stmt->close();
    echo json_encode(["success" => true, "message" => "Family member uninvited successfully"]);
} elseif (!empty($member_id) && empty($family_member_id)) {
    if ($member_ids) {
        $member_ids_array = explode(',', $member_ids);
        $member_ids_array = array_diff($member_ids_array, [$member_id]); 
        $member_ids = implode(',', $member_ids_array); 
    }
    // Update the database with the new member_id list
    $sql = "UPDATE invited_members SET member_id = ? WHERE event_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $member_ids, $event_id);
    $stmt->execute();
    $stmt->close();
    echo json_encode(["success" => true, "message" => "Member uninvited successfully"]);
}

// Close the connection
$conn->close();
?>
