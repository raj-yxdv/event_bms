<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // echo json_encode([
    //     "status" => "error",
    //     "message" => "Not logged in",
    // ]);
  echo "<script>window.location.href = '../../pages/login.php'</script>";
    exit;
}

// Logout process
// if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Unset all session variables
    $_SESSION = array();
    
    // Delete the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], 
            $params["domain"],
            $params["secure"], 
            $params["httponly"]
        );
    }
    
    // Destroy the session
    session_destroy();
    
    // Regenerate session ID for security
    // session_regenerate_id(true);
    
    // echo json_encode([
    //     "status" => "success",
    //     "message" => "Logged out successfully",
    // ]);
    echo "<script>window.location.href = '../../pages/login.php'</script>";

// } else {
//     echo json_encode([
//         "status" => "error",
//         "message" => "Invalid request method"
//     ]);
// }

exit;