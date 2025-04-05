<?php
require_once(__DIR__ . '/../../../db/db-config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']); // Sanitize ID

    // Update query to set is_deleted to 'Y'
    $query = "UPDATE members SET is_deleted = 'Y' WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to soft delete member."]);
    }

    $stmt->close();
    $conn->close();
}
?>
