<?php

require_once(__DIR__ . '/../../../db/db-config.php');

header("Content-Type: application/json");

$response = array(
    'success' => false,
    'data' => array(),
    'message' => ''
);

if (isset($_POST['parent_category_id'])) {
    $id = $_POST['parent_category_id'];

    // Fetch all categories
    $sql = "SELECT * FROM categories";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        die("SQL error " . $conn->error);
    }

    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $categories = array();

        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }

        if (!empty($categories)) {
            $response['success'] = true;
            $response['categories'] = $categories;
            $response['selected_category_id'] = $id; // Send selected category ID separately
        } else {
            $response['success'] = false;
            $response['message'] = 'No categories found';
        }
    } else {
        $response['success'] = false;
        $response['message'] = 'Query execution failed';
    }

    $stmt->close();
    $conn->close();
} else {
    $response['success'] = false;
    $response['message'] = 'parent_category_id not provided';
}

echo json_encode($response);
?>