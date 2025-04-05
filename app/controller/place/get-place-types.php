<?php
require_once(__DIR__ . '/../../../db/db-config.php');

header("Content-Type: application/json");
$response = [];

$sql = "SELECT * FROM place_types";
$result = $conn->query($sql);
// print_r($results);exit;
if ($result) {
    $places = $result->fetch_all(MYSQLI_ASSOC);
    foreach ($places as $place) {
        // print_r($place);
        $response[] = $place;
    }
    echo json_encode($response);

}else {
    echo json_encode(["error" => "Failed to fetch places"]);
}