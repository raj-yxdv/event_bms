<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../../../db/db-config.php');

// Get the POST data
$member_id = isset($_POST['member_id']) ? intval($_POST['member_id']) : null;
$family_member_id = isset($_POST['family_member_id']) ? intval($_POST['family_member_id']) : null;
$event_id = isset($_POST['event_id']) ? intval($_POST['event_id']) : null;

if (!$member_id || !$event_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid input data']);
    exit;
}

// Prepare the SQL query
if ($family_member_id) {
    // Query for family member
    $sql = "SELECT * FROM guest_management 
            WHERE member_id = ? AND family_member_id = ? AND event_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iii", $member_id, $family_member_id, $event_id);
} else {
    // Query for main member
    $sql = "SELECT * FROM guest_management 
            WHERE member_id = ? AND event_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $member_id, $event_id);
}

// Execute the query
if ($stmt->execute()) {
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode([
            'success' => true,
            'data' => $row
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'No data found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Query execution failed']);
}

// Close the connection
$stmt->close();
$conn->close();
?>