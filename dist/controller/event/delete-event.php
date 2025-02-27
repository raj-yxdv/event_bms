<?php
require_once(__DIR__ . '/../../db/db-config.php');

header("Content-Type: application/json");
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id'])) {
    $eventId = intval($_POST['id']);
    
    $delete = "DELETE FROM events WHERE id= ?";
    $stmt = $conn->prepare($delete);
    $stmt->bind_param("i", $eventId);

    if($stmt->execute()){
        echo json_encode(["success" => true , "message" => "Event Deleted Successfylly."]);
    }else{
        echo json_encode(["error" => true , "message" => "Failed to delete event."]);
    }
    $stmt->close();
    $conn->close();
}else {
    echo json_encode(["success" => false, "message" => "Invalid request."]);
}

?>