<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../../../db/db-config.php');

try {
    // Ensure the database connection is successful
    if ($conn->connect_error) {
        throw new Exception('Database connection failed: ' . $conn->connect_error);
    }

    $sql = "SELECT category_name  FROM categories";
    $result = $conn->query($sql);

    if (!$result) {
        throw new Exception('Database error: ' . $conn->error);
    }

    $categories = $result->fetch_all(MYSQLI_ASSOC);

    if (empty($categories)) {
        echo json_encode(['status' => 'success', 'message' => 'No sub-categories found', 'data' => []]);
    } else {
        echo json_encode(['status' => 'success', 'data' => $categories]);
    }
} catch (Exception $e) {
    // Log error (optional, for internal use)
    error_log($e->getMessage());

    // Return the error response in JSON format
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    // Always close the database connection
    $conn->close();
}
