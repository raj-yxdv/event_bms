<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../../../db/db-config.php');

$response = array('success' => false, 'message' => '');

$subCategoryId = $_POST['subCategoryId'] ?? '';
$parentCategory = $_POST['parentCategory'] ?? '';
$subCategoryName = trim($_POST['subCategoryName'] ?? '');

$errors = array();

// Validation
if (empty($subCategoryId)) {
    $response['message'] = 'Sub category ID is missing';
    echo json_encode($response);
    exit;
}

if (empty($parentCategory)) {
    $errors['parentCategory'] = 'Category is required';
}

if (empty($subCategoryName)) {
    $errors['subCategoryName'] = 'Sub category name is required';
}

if (!empty($errors)) {
    $response['errors'] = $errors;
    echo json_encode($response);
    exit;
}

// Check if sub category exists with the same name under the same parent (excluding current record)
$query = "SELECT COUNT(*) FROM sub_categories WHERE sub_category_name = ? AND category_id = ? AND id != ? AND is_deleted = 'N'";
$stmt = $conn->prepare($query);
$stmt->bind_param("sii", $subCategoryName, $parentCategory, $subCategoryId);
$stmt->execute();
$stmt->bind_result($count);
$stmt->fetch();
$stmt->close();

if ($count > 0) {
    $response['message'] = 'Sub category already exists under this parent category';
    echo json_encode($response);
    exit;
}

// Check if the sub category is deleted
$query = "SELECT is_deleted FROM sub_categories WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $subCategoryId);
$stmt->execute();
$stmt->bind_result($isDeleted);
$stmt->fetch();
$stmt->close();

if ($isDeleted === 'Y') {
    $response['message'] = 'Cannot update a deleted sub category';
    echo json_encode($response);
    exit;
}

// Update the sub category
$query = "UPDATE sub_categories SET sub_category_name = ?, category_id = ?, updated_at = NOW() WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("sii", $subCategoryName, $parentCategory, $subCategoryId);

if ($stmt->execute()) {
    $response['success'] = true;
    $response['message'] = 'Sub category updated successfully';
} else {
    $response['message'] = 'Failed to update sub category';
}

$stmt->close();
$conn->close();
echo json_encode($response);
