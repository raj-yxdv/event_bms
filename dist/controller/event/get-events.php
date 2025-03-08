<?php

require_once(__DIR__ . '/../../db/db-config.php');

header("Content-Type: application/json");

$sql = "SELECT id, event_name,event_place, start_date, end_date FROM events WHERE is_deleted != 'Y' ORDER BY start_date DESC";
$result = $conn->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// Ensure no prior output before JSON encoding
echo json_encode(["data" => $data]);
?>
