<?php
require_once(__DIR__ . '/../../../db/db-config.php');

header("Content-Type: application/json");

$response = array();

try {
    $sql = "SELECT 
            c.id,
            c.category_name AS category_name,
            'Main Category' AS category_type,
            NULL AS parent_category_id
        FROM categories c
        WHERE c.is_deleted = 'N'
        UNION
        SELECT 
            sc.id,
            sc.sub_category_name AS category_name,
            'Sub Category' AS category_type,
            sc.category_id AS parent_category_id
        FROM sub_categories sc
        WHERE sc.is_deleted = 'N'
        ORDER BY category_name ASC";

    
    $result = $conn->query($sql);
    // print_r($result);exit;
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $response[] = array(
                'id' => $row['id'],
                'category_name' => $row['category_name'],
                'category_type' => $row['category_type'],
                'parent_category_id' => $row['parent_category_id']
            );

        }
        // print_r($response);exit;
        $result->free();
    } else {
        throw new Exception('Query failed: ' . $mysqli->error);
    }
    
} catch (Exception $e) {
    // In a production environment, you might want to handle this differently
    $response = array('error' => $e->getMessage());
}

$conn->close();
echo json_encode($response);
?>