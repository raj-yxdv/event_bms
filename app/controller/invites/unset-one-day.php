<?php

require_once(__DIR__ . '/../../../db/db-config.php');

$event_id = $_POST['event_id'] ?? null;
$family_member_id = $_POST['family_member_id'] ?? null; // Safely handle missing key

// Retrieve the current oneday_family_member_ids for the given event_id
$sql = "SELECT oneday_family_member_id FROM invited_members WHERE event_id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(["success" => false, "message" => "Database query preparation failed"]);
    $conn->close();
    exit;
}
$stmt->bind_param("i", $event_id);
$stmt->execute();
$stmt->bind_result( $family_member_ids);
$stmt->fetch();
$stmt->close();

if ($family_member_ids) {
    $family_member_ids_array = explode(',', $family_member_ids);
    $family_member_ids_array = array_diff($family_member_ids_array, [$family_member_id]); // Remove the family_member_id
    $family_member_ids = implode(',', $family_member_ids_array); // Convert back to string

    // Update the database with the new family_member_id list
    $sql = "UPDATE invited_members SET oneday_family_member_id = ? WHERE event_id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(["success" => false, "message" => "Database update preparation failed"]);
        $conn->close();
        exit;
    }
    $stmt->bind_param("si", $family_member_ids, $event_id);
    $success = $stmt->execute();
    $stmt->close();

    if ($success) {
        echo json_encode(["success" => true, "message" => "Family member reverted successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to update the database"]);
    }
}


// Close the connection
$conn->close();
?>