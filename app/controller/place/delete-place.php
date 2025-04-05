<?php
require_once(__DIR__ . '/../../../db/db-config.php');
// print_r($_POST);exit;
header("Content-Type: application/json");
$placeId = $_POST['id'];

if (!empty($placeId)) {
    $sql = "UPDATE places SET is_deleted = 'Y' WHERE id = $placeId";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(['success' => true, 'message' => 'Place deleted Sucessfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete the place.']);
    }
}
