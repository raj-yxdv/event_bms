<?php

require_once(__DIR__ . '/../../../db/db-config.php');

$event_id = $_POST['event_id'] ?? null;
$member_id = $_POST['member_id'] ?? null;
$family_member_id = $_POST['family_member_id'] ?? null; // Safely handle missing key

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
        
        echo json_encode(["success" => true, "message" => "Member and all associated family members uninvited successfully"]);
    }
}

// Close the connection
$conn->close();
?>