<?php
require_once(__DIR__ . '/../../../db/db-config.php');
header('Content-Type: application/json');

$input = json_decode($_POST['invites'], true);
if (!$input || !is_array($input)) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid data']);
    exit;
}

// Collect all member_ids and family_member_ids into arrays
$member_ids = [];
$family_member_ids = [];

foreach ($input as $invite) {
    if (!empty($invite['member_id'])) {
        $member_ids[] = $invite['member_id'];
    }
    if (!empty($invite['family_member_id'])) {
        $family_member_ids[] = $invite['family_member_id'];
    }
}

// Remove duplicate member_ids and family_member_ids from the new input
$member_ids = array_unique($member_ids);
$family_member_ids = array_unique($family_member_ids);

// Convert arrays to comma-separated strings, or NULL if empty
$member_id_string = !empty($member_ids) ? implode(',', $member_ids) : null;
$family_member_id_string = !empty($family_member_ids) ? implode(',', $family_member_ids) : null;

// Assuming all invites share the same event_id
$event_id = $input[0]['event_id'];

// Check if the event_id already exists in the invited_members table
$query = "SELECT member_id, family_member_id FROM invited_members WHERE event_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $event_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Event ID exists, append only new member_ids to the existing ones
    $existing_data = $result->fetch_assoc();
    
    // Get existing member_id and family_member_id values
    $existing_member_ids = $existing_data['member_id'];
    $existing_family_member_ids = $existing_data['family_member_id'];

    // Convert existing member_ids to an array for comparison
    $existing_member_ids_array = $existing_member_ids ? explode(',', $existing_member_ids) : [];
    
    // Filter out member_ids that already exist
    $new_member_ids_array = array_diff($member_ids, $existing_member_ids_array);
    
    // Combine existing and new unique member_ids
    $final_member_ids_array = array_merge($existing_member_ids_array, $new_member_ids_array);
    $new_member_ids = !empty($final_member_ids_array) ? implode(',', array_unique($final_member_ids_array)) : null;

    // Append new family_member_ids to existing ones (keeping duplicates allowed for family members if desired)
    $new_family_member_ids = $existing_family_member_ids ? $existing_family_member_ids . ',' . $family_member_id_string : $family_member_id_string;

    // Update the database with the new values
    $update_query = "UPDATE invited_members 
                     SET member_id = ?, family_member_id = ? 
                     WHERE event_id = ?";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param("sss", $new_member_ids, $new_family_member_ids, $event_id);
    
    $success = $update_stmt->execute();
    $update_stmt->close();
} else {
    // Event ID doesn't exist, perform an insert with the unique member_ids
    $insert_query = "INSERT INTO invited_members (event_id, member_id, family_member_id) 
                     VALUES (?, ?, ?)";
    $insert_stmt = $conn->prepare($insert_query);
    $insert_stmt->bind_param("sss", $event_id, $member_id_string, $family_member_id_string);
    
    $success = $insert_stmt->execute();
    $insert_stmt->close();
}

$stmt->close();
$conn->close();

echo json_encode($success ? ['status' => 'success'] : ['status' => 'error', 'message' => 'Operation failed']);
?>