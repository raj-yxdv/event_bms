<?php
require_once(__DIR__ . '/../../../db/db-config.php');
header('Content-Type: application/json');


// Get POST data
$action = $_POST['action'] ?? '';
$gift_name = trim($_POST['gift_name'] ?? '');
$gift_id = $_POST['id'] ?? null;
$event_id = $_POST['select_event'] ?? null;
// print_r($event_id);exit; 
// Validation for add/update
$response = [];
if (($action === 'add_gift' || $action === 'update_gift') && (empty($gift_name) || strlen($gift_name) < 3)) {
    $response = [
        'success' => false,
        'message' => 'Gift name must be at least 3 characters long'
    ];
    echo json_encode($response);
    exit;
}

if ($action === 'add_gift') {
    // Insert new gift
    $stmt = $conn->prepare("INSERT INTO gifts (gift_name, event_id) VALUES(?, ?)");
    $stmt->bind_param("si", $gift_name, $event_id); // 'si' - string, integer
    $success = $stmt->execute();

    if ($success) {
        $response = [
            'success' => true,
            'message' => 'Gift added successfully'
        ];
    } else {
        $response = [
            'success' => false,
            'message' => 'Failed to add gift: ' . $conn->error
        ];
    }
    $stmt->close(); // Close the statement
} elseif ($action === 'update_gift') {
    // Update existing gift
    if (empty($gift_id)) {
        $response = [
            'success' => false,
            'message' => 'Gift ID is required for update'
        ];
        echo json_encode($response);
        exit;
    }

    $stmt = $conn->prepare("UPDATE gifts SET gift_name = ?, event_id = ? WHERE id = ?");
    $stmt->bind_param("sii", $gift_name, $event_id, $gift_id); // 'sii' - string, integer, integer
    $success = $stmt->execute();

    if ($success) {
        $response = [
            'success' => true,
            'message' => 'Gift updated successfully'
        ];
    } else {
        $response = [
            'success' => false,
            'message' => 'Failed to update gift: ' . $conn->error
        ];
    }
    $stmt->close(); // Close the statement
} elseif ($action === 'delete_gift') {
    // Delete gift
    // print_r($gift_id);exit;
    if (empty($gift_id)) {
        $response = [
            'success' => false,
            'message' => 'Gift ID is required for deletion'
        ];
        echo json_encode($response);
        exit;
    }

    $stmt = $conn->prepare("UPDATE gifts SET is_deleted = 'Y' WHERE id = ?");
    $stmt->bind_param("i", $gift_id); // 'i' - integer
    $success = $stmt->execute();

    if ($success) {
        $response = [
            'success' => true,
            'message' => 'Gift deleted successfully'
        ];
    } else {
        $response = [
            'success' => false,
            'message' => 'Failed to delete gift: ' . $conn->error
        ];
    }
    $stmt->close(); // Close the statement
} else {
    $response = [
        'success' => false,
        'message' => 'Invalid action specified'
    ];
}

echo json_encode($response);
$conn->close(); // Close the connection
exit;
