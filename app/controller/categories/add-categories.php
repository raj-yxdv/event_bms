<?php
require_once(__DIR__ . '/../../../db/db-config.php');
header('Content-Type: application/json');

$response = array(
    'success' => false,
    'message' => '',
    'errors' => array()
);

// Validation
$categoriesName = trim($_POST['categoriesName'] ?? '');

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
    // Check if category already exists and is not deleted
    $stmt = $conn->prepare("SELECT is_deleted FROM categories WHERE category_name = ?");
    $stmt->bind_param("s", $categoriesName);
    $stmt->execute();
    $stmt->bind_result($isDeleted);
    $stmt->fetch();
    $stmt->close();

    if ($isDeleted === 'N') {
        // Category already exists and is not deleted
        $response['errors']['categoriesName'] = 'Category already exists';
    } elseif ($isDeleted === 'Y') {
        // Category exists but is deleted, undelete it
        $stmt = $conn->prepare("UPDATE categories SET is_deleted = 'N' WHERE category_name = ?");
        $stmt->bind_param("s", $categoriesName);

        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = "Category Created successfully!";
        } else {
            $response['errors']['general'] = "Database error: " . $conn->error;
        }

        $stmt->close();
    } else {
        // Category does not exist, so insert a new one
        $stmt = $conn->prepare("INSERT INTO categories (category_name, is_deleted) VALUES (?, 'N')");
        $stmt->bind_param("s", $categoriesName);

        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = "Category added successfully!";
        } else {
            $response['errors']['general'] = "Database error: " . $conn->error;
        }

        $stmt->close();
    }
}

echo json_encode($response);
exit;
?>
