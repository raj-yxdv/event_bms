<?php
require_once(__DIR__ . '/../../../db/db-config.php');

header("Content-Type: application/json");

$response = ["success" => false, "errors" => []];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id'], $_POST['eventName'], $_POST['eventStartDate'], $_POST['eventEndDate'])) {
    $eventId = intval($_POST['id']);
    $eventName = htmlspecialchars($_POST['eventName']);
    $eventPlace = htmlspecialchars($_POST['eventPlace']);
    $startDate = $_POST['eventStartDate'];
    $endDate = $_POST['eventEndDate'];

    // Basic validation
    if (empty($eventName)) {
        $response['errors']['eventName'] = "Event name is required.";
    }
    if (empty($eventPlace)) {
        $response['errors']['eventPlace'] = "Event Place is required.";
    }
    if (empty($startDate)) {
        $response['errors']['eventStartDate'] = "Start date is required.";
    }
    if (empty($endDate)) {
        $response['errors']['eventEndDate'] = "End date is required.";
    }

    if (empty($response['errors'])) {
        $sql = "UPDATE events SET event_name = ?, event_place = ?, start_date = ?, end_date = ?, updated_at = NOW() WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $eventName, $eventPlace, $startDate, $endDate, $eventId);

        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = "Event updated successfully.";
        } else {
            $response['errors']['general'] = "Failed to update event. Database error: " . $conn->error;
        }

        $stmt->close();
    }
} else {
    $response['errors']['general'] = "Invalid request. Missing required fields.";
}

echo json_encode($response);
?>
