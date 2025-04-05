<?php
require_once(__DIR__ . '/../../../db/db-config.php');

header("Content-Type: application/json");

// Assuming $mysqli is your database connection from db-config.php
// If it's named differently, adjust accordingly

$response = array(
    'success' => false,
    'data' => array(),
    'message' => ''
);

try {
    $sql = "SELECT 
            sub_categories.*,
            sub_categories.id AS sub_id,
            categories.name AS category_name
        FROM sub_categories
        LEFT JOIN categories ON sub_categories.category_id = categories.id
        WHERE sub_categories.is_deleted = 'N'";

    $result = $mysqli->query($sql);

    if ($result) {
        $subCategories = array();

        while ($row = $result->fetch_assoc()) {
            $subCategories[] = array(
                'id' => $row['sub_id'],
                'name' => $row['name'],
                'category_id' => $row['category_id'],
                'category_name' => $row['category_name'],
                'updated_at' => $row['updated_at'],
                'is_deleted' => $row['is_deleted']
            );
        }

        $response['success'] = true;
        $response['data'] = $subCategories;
        $response['message'] = 'Sub-categories retrieved successfully';

        $result->free();
    } else {
        $response['message'] = 'Failed to fetch sub-categories: ' . $mysqli->error;
    }
} catch (Exception $e) {
    $response['message'] = 'Error: ' . $e->getMessage();
}

$mysqli->close();
echo json_encode($response);
