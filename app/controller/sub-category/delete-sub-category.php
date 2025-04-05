<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../../../db/db-config.php');

$response = array('success' => false, 'message' => '');


$subCategoryId = $_POST['subCategoryId'] ?? '';

if (empty($subCategoryId)) {
    $response['message'] = 'Sub category ID is missing';
    echo json_encode($response);
    exit;
}

// Check if already deleted
$stmt = $conn->prepare("SELECT is_deleted FROM sub_categories WHERE id = ?");
$stmt->bind_param("i", $subCategoryId);
$stmt->execute();
$stmt->bind_result($isDeleted);
$stmt->fetch();
$stmt->close();

if ($isDeleted === 'Y') {
    $response['message'] = 'Sub category is already marked as deleted';
    echo json_encode($response);
    exit;
}

// Update sub category to mark as deleted
$stmt = $conn->prepare("UPDATE sub_categories SET is_deleted = 'Y' WHERE id = ?");
$stmt->bind_param("i", $subCategoryId);

if ($stmt->execute()) {
    $response['success'] = true;
    $response['message'] = 'Sub category marked as deleted successfully';
} else {
    $response['message'] = 'Failed to mark sub category as deleted';
}

$stmt->close();
$conn->close();
echo json_encode($response);