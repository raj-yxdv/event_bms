<?php
session_start();
require_once(__DIR__ . '/../../../db/db-config.php');

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    echo json_encode([
        "status" => "success", 
        "message" => "Already logged in",
        "redirect" => "/../../pages/index.php"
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
    
    $hashed_password = md5($password);
    
    $stmt = $conn->prepare("SELECT id, username, email, password FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $login_id, $login_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($userId, $username, $email, $hashedPassword);
        $stmt->fetch();
        
        if ($hashed_password === $hashedPassword) {
            // Regenerate session ID for security
            session_regenerate_id(true);
            
            $_SESSION['user_id'] = $userId;
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $email;
            $_SESSION['last_activity'] = time(); // Optional: for session timeout
            
            echo json_encode([
                "status" => "success", 
                "message" => "Login Successful",
                "redirect" => "dashboard.php"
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