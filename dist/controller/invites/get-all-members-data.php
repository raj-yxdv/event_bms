<?php
require_once(__DIR__ . '/../../db/db-config.php');

header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Modified to fetch all members instead of specific ID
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
        LEFT JOIN family_members ON members.id = family_members.member_id
        WHERE members.is_deleted != 'Y'";
        

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
        exit;
    }

    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $members = [];
        while ($row = $result->fetch_assoc()) {
            $members[] = $row;
        }

        $_SESSION['old_data'] = $members;
        echo json_encode(['status' => 'success', 'data' => $members]);
    } else {
        echo json_encode(['status' => 'success', 'data' => []]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}