<?php
require_once(__DIR__ . '/../../../db/db-config.php');
header('Content-Type: application/json');

$event_id = $_POST['event_id'] ?? null;
$is_default = $_POST['is_default'] ?? null;

if (!$event_id || !$is_default) {
    echo json_encode(['status' => 'error', 'message' => 'Missing event_id or is_default']);
    exit;
}

// Start a transaction to ensure atomicity
$conn->begin_transaction();

try {
    // Step 1: Set all other events' is_active to "NO"
    $reset_query = "UPDATE events SET is_active = 'NO' WHERE id != ? AND is_active = 'YES'";
    $reset_stmt = $conn->prepare($reset_query);
    $reset_stmt->bind_param("i", $event_id);
    $reset_stmt->execute();
    $reset_stmt->close();

    // Step 2: Set the selected event's is_active to "YES"
    $update_query = "UPDATE events SET is_active = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param("si", $is_default, $event_id);
    $update_stmt->execute();
    $update_stmt->close();

    // Commit the transaction
    $conn->commit();

    echo json_encode(['status' => 'success']);
} catch (Exception $e) {
    // Rollback on error
    $conn->rollback();
    echo json_encode(['status' => 'error', 'message' => 'Failed to update event: ' . $e->getMessage()]);
}

$conn->close();
?>