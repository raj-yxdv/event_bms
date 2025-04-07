<?php
// Start the session
session_start();
require_once(__DIR__ . '/../../../db/db-config.php');
require_once(__DIR__ . '/../../config/config.php');

header("Content-Type: application/json");

// Check if the session has timed out
$timeout_duration = 1800;  // 30 minutes in seconds
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout_duration) {
    // Session has expired, destroy the session
    session_unset();
    session_destroy();
    echo json_encode(["status" => "error", "message" => "Session has expired, please log in again."]);
    exit;
}

// Update last activity time
$_SESSION['last_activity'] = time();  // Update the last activity time

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    echo json_encode([
        "status" => "success",
        "message" => "Already logged in",
        "redirect" => PAGE_URL . "/index.php", // The URL to redirect to
        "session_data" => [
            "user_id" => $_SESSION['user_id'],
            "username" => $_SESSION['username'],
            "email" => $_SESSION['email']
        ]
    ]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login_id = trim($_POST['login_id']);
    $password = $_POST['password'];

    if (empty($login_id) || empty($password)) {
        echo json_encode(["status" => "error", "message" => "All fields are required."]);
        exit;
    }

    // No need to hash password manually, use password_verify for verification
    $stmt = $conn->prepare("SELECT id, username, email, password FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $login_id, $login_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($userId, $username, $email, $storedPassword);
        $stmt->fetch();

        // Verify if the entered password matches the stored hashed password
        if (password_verify($password, $storedPassword)) {
            // Regenerate session ID for security
            session_regenerate_id(true);

            $_SESSION['user_id'] = $userId;
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $email;
            $_SESSION['last_activity'] = time(); // Optional: for session timeout

            // Return success message with session data and redirect URL
            echo json_encode([
                "status" => "success",
                "message" => "Login Successful",
                "redirect" => PAGE_URL . "/index.php", // The URL to redirect to
                "session_data" => [
                    "user_id" => $_SESSION['user_id'],
                    "username" => $_SESSION['username'],
                    "email" => $_SESSION['email']
                ]
            ]);
        } else {
            echo json_encode(["status" => "error", "message" => "Invalid password."]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "User not found."]);
    }

    $stmt->close();
    $conn->close();
}
?>
