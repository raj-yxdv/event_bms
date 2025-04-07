<?php
require_once(__DIR__ . '/../../../db/db-config.php');
header('Content-Type: application/json');

$user_id = $_POST['user_id'];

// Validate user ID input
if (empty($user_id) || !is_numeric($user_id)) {
    echo json_encode(["status" => "error", "message" => "Invalid user ID."]);
    exit;
}

$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);

// Error handling for SQL query preparation
if ($stmt === false) {
    echo json_encode(["status" => "error", "message" => "Failed to prepare the SQL query."]);
    exit;
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Check if user is found
if ($result->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "User not found."]);
    exit;
}

$user = $result->fetch_assoc();
echo json_encode(["status" => "success", "message" => "Profile fetched successfully.", "user" => $user]);
exit;

