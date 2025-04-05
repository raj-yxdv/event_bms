<?php
header('Content-Type: application/json');
// printf("hello", $_POST);exit;
// Include the database configuration
require_once(__DIR__ . '/../../../db/db-config.php');

$response = array(
    'success' => false,
    'message' => '',
    'errors' => array()
);

$id = $_POST['categoryId'] ?? '';
$categoriesName = trim($_POST['categoriesName'] ?? '');

// Validation
if (empty($id)) {
    $response['errors']['id'] = 'Category ID is required';
}

if (empty($categoriesName)) {
    $response['errors']['categoriesName'] = 'Category name is required';
} elseif (strlen($categoriesName) < 2) {
    $response['errors']['categoriesName'] = 'Category name must be at least 2 characters';
} elseif (strlen($categoriesName) > 50) {
    $response['errors']['categoriesName'] = 'Category name cannot exceed 50 characters';
} elseif (!preg_match("/^[a-zA-Z0-9 ]*$/", $categoriesName)) {
    $response['errors']['categoriesName'] = 'Only letters, numbers, and spaces are allowed';
}

// If no validation errors
if (empty($response['errors'])) {
    // Assuming $conn is defined in db-config.php
    if (!isset($conn) || $conn->connect_error) {
        $response['message'] = 'Database connection failed';
    } else {
        $stmt = $conn->prepare("UPDATE categories SET category_name = ?, is_deleted = N WHERE id = ?");
        $stmt->bind_param("si", $categoriesName, $id);
        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Category updated successfully';
        } else {
            $response['message'] = 'Failed to update category';
        }
        $stmt->close();
    }
}

echo json_encode($response);
exit;
?>