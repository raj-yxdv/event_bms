<?php

require_once(__DIR__ . '/../../../db/db-config.php');
header("Content-Type: application/json");

$response = ["success" => false, "errors" => []];

if ($_SERVER["REQUEST_METHOD"] === "POST" && $_POST['event'] === "addEvent") {
    $name = htmlspecialchars($_POST['eventName']);
    $place = htmlspecialchars($_POST['eventPlace']);
    $start_date = $_POST['eventStartDate'];
    $end_date = $_POST['eventEndDate'];

    // Basic validation
    if (empty($name)) {
        $response['errors']['eventName'] = "Event name is required.";
    }
    if (empty($place)) {
        $response['errors']['eventPlace'] = "Event Place is required.";
    }
    if (empty($start_date)) {
        $response['errors']['eventStartDate'] = "Start date is required.";
    }
    if (empty($end_date)) {
        $response['errors']['eventEndDate'] = "End date is required.";
    }

    if (empty($response['errors'])) {
        $stmt = $conn->prepare("INSERT INTO events (event_name, event_place, start_date, end_date) VALUES (?, ?,?, ?)");
        $stmt->bind_param("ssss", $name, $place, $start_date, $end_date);

        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = "Event added successfully!";
        } else {
            $response['errors']['general'] = "Database error: " . $conn->error;
        }

        $stmt->close();
    }
}

echo json_encode($response);
