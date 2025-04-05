<?php
require_once(__DIR__ . '/../../../db/db-config.php');

header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if event_id is passed in the POST request
    if (!isset($_POST['event_id']) || empty($_POST['event_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Event ID is required']);
        exit;
    }

    // Get the event_id from the POST request
    $event_id = (int)$_POST['event_id'];

    // Modified query to fetch members and family members, and check if they are invited
    $sql = "SELECT 
                members.*, 
                family_members.id AS family_member_id, 
                family_members.name AS family_member_name,
                family_members.mobile_no AS family_member_mobile_no,
                states.name AS state,    
                categories.category_name AS category, 
                sub_categories.sub_category_name AS sub_cat_name,
                -- Adding a check to see if the member is invited
                IF(EXISTS (
                    SELECT 1
                    FROM invited_members
                    WHERE invited_members.event_id = ?
                    AND FIND_IN_SET(members.id, TRIM(invited_members.member_id)) > 0
                    ), 'true', 'false') AS checked
            FROM members 
            LEFT JOIN states ON members.state_id = states.id 
            LEFT JOIN categories ON members.category_id = categories.id
            LEFT JOIN sub_categories ON members.sub_category_id = sub_categories.id
            LEFT JOIN family_members ON members.id = family_members.member_id
            WHERE members.is_deleted != 'Y'
            AND NOT EXISTS (
                SELECT 1 
                FROM invited_members 
                WHERE invited_members.event_id = ? 
                AND (
                    FIND_IN_SET(members.id, TRIM(invited_members.member_id)) > 0
                    AND (
                        -- Check if there is a family member, and if so, also check the family_member_id in invited_members
                        (family_members.id IS NOT NULL AND FIND_IN_SET(family_members.id, TRIM(invited_members.family_member_id)) > 0)
                        OR
                        -- If no family member, only check the member_id
                        family_members.id IS NULL
                    )
                )
            )
            OR NOT EXISTS (
                SELECT 1
                FROM invited_members
                WHERE invited_members.event_id = ?
                AND FIND_IN_SET(family_members.id, TRIM(invited_members.family_member_id)) > 0
            )";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
        exit;
    }

    // Bind the event_id parameter to the query (three times for the different parts of the query)
    $stmt->bind_param("iii", $event_id, $event_id, $event_id);

    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $members = [];
        while ($row = $result->fetch_assoc()) {
            $members[] = $row;
        }
        echo json_encode(['status' => 'success', 'data' => $members]);
    } else {
        echo json_encode(['status' => 'success', 'data' => []]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
