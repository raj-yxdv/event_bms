<?php

require_once(__DIR__ . '/../../db/db-config.php');

header("Content-Type: application/json");

// print_r("hello");exit;
$sql = "SELECT id, event_name, start_date, end_date FROM events ORDER BY start_date DESC";
$result = $conn->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// Ensure no prior output before JSON encoding
echo json_encode(["data" => $data]);
?>
