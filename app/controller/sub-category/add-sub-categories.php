<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../../../db/db-config.php');

$response = array('success' => false, 'message' => '');


// Validate inputs
$errors = array();

$parentCategory = $_POST['parentCategory'] ?? '';
$subCategoryName = trim($_POST['subCategoryName'] ?? '');

if (empty($parentCategory)) {
    $errors['parentCategory'] = 'Parent category is required';
}

if (empty($subCategoryName)) {
    $errors['subCategoryName'] = 'Sub category name is required';
}

if (!empty($errors)) {
    $response['errors'] = $errors;
    echo json_encode($response);
    exit;
}

// Check if sub category already exists
$stmt = $conn->prepare("SELECT COUNT(*) FROM sub_categories WHERE sub_category_name = ? AND category_id = ?");
$stmt->bind_param("si", $subCategoryName, $parentCategory);
$stmt->execute();
$stmt->bind_result($count);
$stmt->fetch();
$stmt->close();

if ($count > 0) {
    $response['message'] = 'Sub category already exists under this parent category';
    echo json_encode($response);
    exit;
}

// Insert new sub category
// Modify the INSERT statement to include is_deleted
$stmt = $conn->prepare("INSERT INTO sub_categories (sub_category_name, category_id, is_deleted) VALUES (?, ?, 'N')");
$stmt->bind_param("si", $subCategoryName, $parentCategory);

if ($stmt->execute()) {
    $response['success'] = true;
    $response['message'] = 'Sub category added successfully';
} else {
    $response['message'] = 'Failed to add sub category';
}

$stmt->close();
$conn->close();
echo json_encode($response);