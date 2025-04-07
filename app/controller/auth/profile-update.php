<?php

session_start();
require_once(__DIR__ . '/../../../db/db-config.php');
require_once(__DIR__ . '/../../config/config.php');
header('Content-Type: application/json');

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

// Initialize errors array
$errors = [];

// Check for empty fields
if (empty($username)) {
    $errors['username'] = "Username is required.";
}

if (empty($email)) {
    $errors['email'] = "Email is required.";
}

if (empty($password)) {
    $errors['password'] = "Password is required.";
}

// If there are errors, send them back to the frontend
if (!empty($errors)) {
    echo json_encode(["status" => "error", "errors" => $errors]);
    exit;
}

// Hash the password before saving to the database
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// Handle image upload
$image = '';
$imagePath = __DIR__ . '/../../../assets/img/users/';

if (!empty($_FILES['image']['name'])) {
    // Validate the image file
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
    $imageName = $_FILES['image']['name'];
    $imageTmpName = $_FILES['image']['tmp_name'];
    $imageSize = $_FILES['image']['size'];
    $imageError = $_FILES['image']['error'];
    
    // Get file extension
    $imageExt = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
    
    // Validate file extension
    if (!in_array($imageExt, $allowedExtensions)) {
        echo json_encode(["status" => "error", "message" => "Invalid file type. Only JPG, JPEG, PNG, GIF allowed."]);
        exit;
    }
    
    // Validate file size (e.g., max size 5MB)
    if ($imageSize > 5 * 1024 * 1024) {
        echo json_encode(["status" => "error", "message" => "File size exceeds limit of 5MB."]);
        exit;
    }
    
    // Generate a unique name for the image
    $imageNewName = uniqid('', true) . '.' . $imageExt;
    
    // Move the uploaded image to the desired path
    $imageDestination = $imagePath . $imageNewName;
    if (move_uploaded_file($imageTmpName, $imageDestination)) {
        $image = $imageNewName; // Store the image name to insert into the DB
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to upload image."]);
        exit;
    }
}

// Update database with image if uploaded
if ($image != '') {
    $sql = "UPDATE users SET username = ?, email = ?, password = ?, image = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $username, $email, $hashedPassword, $image, $_POST['userId']);
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Profile updated successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to update profile."]);
    }
} else {
    if (isset($_POST['userId'])) {
        $sql = "UPDATE users SET username = ?, email = ?, password = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $username, $email, $hashedPassword, $_POST['userId']);
        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Profile updated successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to update profile."]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "User ID Not Found."]);
    }
}
?>
