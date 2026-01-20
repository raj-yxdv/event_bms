<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../../../db/db-config.php');

// Prepare the query to get data from 'gifts' table
$stmt = $conn->prepare("SELECT gifts.*, 
    events.event_name AS event_name, 
    events.start_date AS event_start_date  
FROM gifts
LEFT JOIN events ON gifts.event_id = events.id
WHERE gifts.is_deleted != 'Y'
ORDER BY gifts.id DESC
LIMIT 25;"); 
// Selecting specific columns
$stmt->execute();
$result = $stmt->get_result();

// Check if there are any results
if ($result->num_rows > 0) {
    // Fetch all the results as an associative array
    $gifts = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode([
        'success' => true,
        "data" => $gifts  // Wrapping the result into 'data' for DataTable
    ]);
} else {
    // No data found
    echo json_encode(['success' => false, "data" => []]);
}
