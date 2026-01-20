<?php
require_once(__DIR__ . '/../../../db/db-config.php');
header('Content-Type: application/json');

$input = json_decode($_POST['oneDayInvites'], true);
if (!$input || !is_array($input)) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid data']);
    exit;
}

// Validate event_id
$event_id = $input[0]['event_id'] ?? null;
if (!$event_id) {
    echo json_encode(['status' => 'error', 'message' => 'Missing event_id']);
    exit;
}

// Collect all family_member_ids into arrays
$family_member_ids = [];

foreach ($input as $invite) {
    if (!empty($invite['oneday_family_member_id'])) {
        $family_member_ids[] = $invite['oneday_family_member_id'];
    }
}

// Remove duplicate family_member_ids from the new input
$family_member_ids = array_unique($family_member_ids);
if (empty($family_member_ids)) {
    echo json_encode(['status' => 'error', 'message' => 'No valid family member IDs provided']);
    exit;
}

// Convert arrays to comma-separated strings, or NULL if empty
$family_member_id_string = !empty($family_member_ids) ? implode(',', $family_member_ids) : null;

// Check if the event_id already exists in the invited_members table
$query = "SELECT oneday_family_member_id FROM invited_members WHERE event_id = ?";
$stmt = $conn->prepare($query);
if (!$stmt) {
    echo json_encode(['status' => 'error', 'message' => 'Database query preparation failed']);
    $conn->close();
    exit;
}
$stmt->bind_param("s", $event_id);
if (!$stmt->execute()) {
    echo json_encode(['status' => 'error', 'message' => 'Database query execution failed']);
    $stmt->close();
    $conn->close();
    exit;
}
$result = $stmt->get_result();

if ($result->num_rows > 0) {

    // Event ID exists, append only new member_ids to the existing ones
    $existing_data = $result->fetch_assoc();
    
    // Get existing member_id and family_member_id values
    $existing_oneday_family_member_ids = $existing_data['oneday_family_member_id'];

    // Convert existing family_member_ids to an array for comparison
    $existing_oneday_family_member_ids_array = $existing_oneday_family_member_ids ? explode(',', $existing_oneday_family_member_ids) : [];
    
    // Filter out family_member_ids that already exist
    $new_oneday_family_member_ids_array = array_diff($family_member_ids, $existing_oneday_family_member_ids_array);
    
    // Combine existing and new unique member_ids
    $final_oneday_family_member_ids_array = array_merge($existing_oneday_family_member_ids_array, $new_oneday_family_member_ids_array);
    $new_oneday_family_member_ids = !empty($final_oneday_family_member_ids_array) ? implode(',', array_unique($final_oneday_family_member_ids_array)) : null;

    // Update the database with the new values
    $update_query = "UPDATE invited_members 
                     SET oneday_family_member_id = ? 
                     WHERE event_id = ?";
    $update_stmt = $conn->prepare($update_query);
    if (!$update_stmt) {
        echo json_encode(['status' => 'error', 'message' => 'Database update preparation failed']);
        $stmt->close();
        $conn->close();
        exit;
    }
    $update_stmt->bind_param("ss",$new_oneday_family_member_ids, $event_id);
    
    $success = $update_stmt->execute();
    $update_stmt->close();
}

$stmt->close();
$conn->close();

echo json_encode($success ? ['status' => 'success'] : ['status' => 'error', 'message' => 'Operation failed']);
?>