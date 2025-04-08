<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../../../db/db-config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['event_id']) || empty($_POST['event_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Event ID is required']);
        exit;
    }

    $event_id = $_POST['event_id'];

    if ($event_id === "all") {
        $sql = "SELECT 
                    members.*, 
                    guest_management.*,
                    family_members.id AS family_member_id, 
                    family_members.name AS family_member_name,
                    family_members.mobile_no AS family_member_mobile_no,
                    states.name AS state,    
                    categories.category_name AS category, 
                    sub_categories.sub_category_name AS sub_cat_name,
                    GROUP_CONCAT(places.place_name SEPARATOR ', ') AS place_names,
                    GROUP_CONCAT(places.place_contact SEPARATOR ', ') AS place_contacts,
                    GROUP_CONCAT(place_types.place_type SEPARATOR ', ') AS place_category_names,
                    GROUP_CONCAT(DISTINCT gifts.gift_name SEPARATOR ', ') AS gift_names,
                    events.event_place AS event_place,  -- Add the event place from the events table
                    'false' AS checked,
                    'false' AS family_member_checked
                FROM members 
                LEFT JOIN states ON members.state_id = states.id 
                LEFT JOIN categories ON members.category_id = categories.id
                LEFT JOIN sub_categories ON members.sub_category_id = sub_categories.id
                LEFT JOIN family_members ON members.id = family_members.member_id 
                LEFT JOIN guest_management ON family_members.id = guest_management.family_member_id
                LEFT JOIN places ON FIND_IN_SET(places.id, guest_management.place_type_id) > 0
                LEFT JOIN place_types ON places.place_type_id = place_types.id
                LEFT JOIN gifts ON FIND_IN_SET(gifts.id, guest_management.gift_id) > 0  
                LEFT JOIN events ON guest_management.event_id = events.id  -- JOIN events table
                WHERE members.is_deleted != 'Y'
                GROUP BY guest_management.id, members.id, family_members.id";

        $result = $conn->query($sql);
        if (!$result) {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
            exit;
        }
    } else {
        $event_id = (int) $event_id;

        $sql = "SELECT 
                    members.*, 
                    guest_management.*,
                    family_members.id AS family_member_id, 
                    family_members.name AS family_member_name,
                    family_members.mobile_no AS family_member_mobile_no,
                    states.name AS state,    
                    categories.category_name AS category, 
                    sub_categories.sub_category_name AS sub_cat_name,
                    GROUP_CONCAT(places.place_name SEPARATOR ', ') AS place_names,
                    GROUP_CONCAT(places.place_contact SEPARATOR ', ') AS place_contacts,
                    GROUP_CONCAT(place_types.place_type SEPARATOR ', ') AS place_category_names,
                    GROUP_CONCAT(DISTINCT gifts.gift_name SEPARATOR ', ') AS gift_names,
                    events.event_place AS event_place,  -- Add the event place from the events table
                    IF(EXISTS (
                        SELECT 1
                        FROM invited_members
                        WHERE invited_members.event_id = ?
                        AND FIND_IN_SET(members.id, TRIM(invited_members.member_id)) > 0
                    ), 'true', 'false') AS checked,
                    IF(family_members.id IS NOT NULL AND EXISTS (
                        SELECT 1
                        FROM invited_members
                        WHERE invited_members.event_id = ?
                        AND FIND_IN_SET(family_members.id, TRIM(invited_members.family_member_id)) > 0
                    ), 'true', 'false') AS family_member_checked
                FROM members 
                LEFT JOIN states ON members.state_id = states.id 
                LEFT JOIN categories ON members.category_id = categories.id
                LEFT JOIN sub_categories ON members.sub_category_id = sub_categories.id
                LEFT JOIN family_members ON members.id = family_members.member_id 
                LEFT JOIN guest_management ON family_members.id = guest_management.family_member_id
                LEFT JOIN places ON FIND_IN_SET(places.id, guest_management.place_type_id) > 0
                LEFT JOIN place_types ON places.place_type_id = place_types.id
                LEFT JOIN gifts ON FIND_IN_SET(gifts.id, guest_management.gift_id) > 0  
                LEFT JOIN events ON guest_management.event_id = events.id  -- JOIN events table
                WHERE members.is_deleted != 'Y'
                AND guest_management.event_id = ?
                GROUP BY guest_management.id, members.id, family_members.id";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
            exit;
        }

        $stmt->bind_param("iii", $event_id, $event_id, $event_id);
        $stmt->execute();
        $result = $stmt->get_result();
    }

    $members = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $members[] = $row;
        }
    }

    echo json_encode(['status' => 'success', 'data' => $members]);

    if (isset($stmt)) {
        $stmt->close();
    }
    $conn->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
