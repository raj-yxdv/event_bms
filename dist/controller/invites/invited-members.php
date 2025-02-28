<?php
require_once(__DIR__ . '/../../db/db-config.php');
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

// Remove duplicate member_ids and family_member_ids
$member_ids = array_unique($member_ids);
$family_member_ids = array_unique($family_member_ids);

// Convert arrays to comma-separated strings, or NULL if empty
$member_id_string = !empty($member_ids) ? implode(',', $member_ids) : null;
$family_member_id_string = !empty($family_member_ids) ? implode(',', $family_member_ids) : null;

// Assuming all invites share the same event_id
$event_id = $input[0]['event_id'];

// Prepare and execute the insert statement
$stmt = $conn->prepare("INSERT INTO invited_members (event_id, member_id, family_member_id) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $event_id, $member_id_string, $family_member_id_string);

$success = $stmt->execute();

$stmt->close();
$conn->close();

echo json_encode($success ? ['status' => 'success'] : ['status' => 'error', 'message' => 'Insert failed']);
