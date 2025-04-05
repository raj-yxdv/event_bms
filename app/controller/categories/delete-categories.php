<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../../../db/db-config.php');

$response = array('success' => false, 'message' => '');

$id = $_POST['id'] ?? '';

if (empty($id)) {
    $response['message'] = 'Category ID is required';
    echo json_encode($response);
    exit;
}

// Update the is_deleted flag instead of deleting the record
$stmt = $conn->prepare("UPDATE categories SET is_deleted = 'Y' WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $response['success'] = true;
    $response['message'] = 'Category marked as deleted successfully';
} else {
    $response['message'] = 'Failed to update category';
}

$stmt->close();
$conn->close();

echo json_encode($response);
exit;
