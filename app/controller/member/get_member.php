<?php
require_once(__DIR__ . '/../../../db/db-config.php');
session_start(); // Start the session

header("Content-Type: application/json");

if (isset($_POST['id']) && is_numeric($_POST['id'])) {
    $member_id = (int)$_POST['id'];

    // Fetch the member data with city and state names from the database, excluding deleted members
    $sql = "SELECT 
                members.*, 
                family_members.id AS family_member_id, 
                family_members.name AS family_member_name,
                family_members.mobile_no AS family_member_mobile_no,
                states.name AS state,    
                categories.category_name AS category, 
                sub_categories.sub_category_name AS sub_cat_name
            FROM members 
            LEFT JOIN states ON members.state_id = states.id 
            LEFT JOIN categories ON members.category_id = categories.id
            LEFT JOIN sub_categories ON members.sub_category_id = sub_categories.id
            LEFT JOIN family_members 
                ON members.id = family_members.member_id 
                AND family_members.is_deleted = 'N'
            WHERE members.id = ? 
            AND members.is_deleted = 'N';
            ";  // Exclude deleted members

    // Prepare and execute the query
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
        exit;
    }

    $stmt->bind_param("i", $member_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $members = [];
        while ($row = $result->fetch_assoc()) {
            $members[] = $row; // Store each row in an array
        }

        $_SESSION['old_data'] = $members; // Store data in session
        echo json_encode(['status' => 'success', 'data' => $members]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Member not found or is deleted.']);
    }

    // Cleanup
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
}
