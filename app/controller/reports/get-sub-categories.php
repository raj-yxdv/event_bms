<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../../../db/db-config.php');

try {
    // Ensure the database connection is successful
    if ($conn->connect_error) {
        throw new Exception('Database connection failed: ' . $conn->connect_error);
    }

    $sql = "SELECT sub_category_name FROM sub_categories";
    $result = $conn->query($sql);

    if (!$result) {
        throw new Exception('Database error: ' . $conn->error);
    }

    $sub_categories = $result->fetch_all(MYSQLI_ASSOC);

    if (empty($sub_categories)) {
        echo json_encode(['status' => 'success', 'message' => 'No sub-categories found', 'data' => []]);
    } else {
        echo json_encode(['status' => 'success', 'data' => $sub_categories]);
    }
} catch (Exception $e) {
    error_log($e->getMessage());

    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    $conn->close();
}
