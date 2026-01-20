<?php
require_once(__DIR__ . '/../../../db/db-config.php');

header("Content-Type: application/json");

$response = [];

// Fetch all data without pagination
$sql = "SELECT 
    places.*, 
    place_types.id AS pt_id, 
    place_types.place_type AS place_type_name, 
    events.event_name AS event_name,
    events.start_date AS event_start_date
FROM places 
LEFT JOIN place_types ON places.place_type_id = place_types.id 
LEFT JOIN events ON places.event_id = events.id
WHERE places.is_deleted = 'N'
ORDER BY places.id DESC;
";
$result = $conn->query($sql);
if ($result) {
    $data = $result->fetch_all(MYSQLI_ASSOC);
    // Prepare the response
    $response = [
        "data" => $data  // The actual data
    ];

    echo json_encode($response);
} else {
    echo json_encode(["error" => "Failed to fetch places"]);
}
