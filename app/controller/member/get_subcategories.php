<?php
require_once(__DIR__ . '/../../../db/db-config.php');

$category_id = isset($_POST['category_id']) ? $_POST['category_id'] : '';

// Base SQL query
$sql = "SELECT * FROM sub_categories";

// Add WHERE clause if category_id is provided
if (!empty($category_id)) {
    $sql .= " WHERE category_id = ? AND is_deleted = 'N'";   
}
else {
    echo json_encode([
    'status' => 'error',
    'message' => 'not category_id'
]);

}
$sql .= " ORDER BY sub_category_name ASC";

$stmt = $conn->prepare($sql);

// Bind parameter if category_id is provided
if (!empty($category_id)) {
    $stmt->bind_param("i", $category_id);
}

$stmt->execute();
$result = $stmt->get_result();

$subcategories = array();
while ($row = $result->fetch_assoc()) {
    // Include all fields from the row
    $subcategories[] = $row;
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode([
    'status' => 'success',
    'data' => $subcategories
]);

$stmt->close();
$conn->close();
?>