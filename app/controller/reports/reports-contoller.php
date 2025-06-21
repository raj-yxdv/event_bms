<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../../../db/db-config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['event_id']) || empty($_POST['event_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Event ID is required']);
        exit;
    }

    $event_id = $_POST['event_id'];

    // Sanitize and convert event_id to an integer
    $event_id = (int) $event_id;

    // $sql = "SELECT invited_members.id AS invited_table_id,
    // invited_members.event_id AS invited_members_event_id,
    // invited_members.member_id AS invited_members_member_id,
    // invited_members.family_member_id AS invited_members_family_member_id,
    // guest_management.*
    // FROM invited_members
    // LEFT JOIN guest_management ON guest_management.event_id = invited_members.event_id
    // LEFT JOIN places ON FIND_IN_SET(places.id, guest_management.place_type_id) > 0
    // LEFT JOIN place_types ON places.place_type_id = place_types.id
    // WHERE invited_members.event_id = ?";

    $sql = "SELECT * FROM invited_members WHERE event_id = ?";

    // Prepare the SQL statement
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
        exit;
    }

    // Bind parameters and execute query
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $data = [];
    if ($result->num_rows > 0) {

        while ($row = $result->fetch_assoc()) {
            // $data[] = $row;
            // print_r($row);exit;
            // $memeber_ids = explode(',', $row['member_id']);

            $family_ids = explode(',', $row['family_member_id']);
            foreach ($family_ids as $family_id) {
                $family_id = trim($family_id);
                if (!empty($family_id)) {
                    $sql = "SELECT 
                        family_members.member_id AS familymember_id, 
                        family_members.id AS family_member_table_id,
                        family_members.name AS family_member_name,
                        family_members.mobile_no AS family_member_mobile_no,
                        members.last_name,
                        members.station,
                        members.road,
                        members.city_name,
                        members.state_id,
                        members.category_id,
                        members.sub_category_id,
                        states.name AS state_name,
                        categories.category_name,
                        sub_categories.sub_category_name,
                        guest_management.*,
                        guest_management.id AS guest_management_id,
                        guest_management.member_id AS guest_management_member_id,
                        GROUP_CONCAT(places.place_name SEPARATOR ', ') AS place_names,
                        GROUP_CONCAT(place_types.place_type SEPARATOR ', ') AS place_category_names,
                        GROUP_CONCAT(DISTINCT gifts.gift_name SEPARATOR ', ') AS gift_names,
                        events.event_place AS event_place
                    FROM family_members 
                    LEFT JOIN members ON members.id = family_members.member_id
                    LEFT JOIN states ON states.id = members.state_id
                    LEFT JOIN categories ON categories.id = members.category_id
                    LEFT JOIN sub_categories ON sub_categories.id = members.sub_category_id
                    LEFT JOIN guest_management ON guest_management.family_member_id = family_members.id
                    LEFT JOIN places ON FIND_IN_SET(places.id, guest_management.place_type_id) > 0
                    LEFT JOIN place_types ON places.place_type_id = place_types.id
                    LEFT JOIN gifts ON FIND_IN_SET(gifts.id, guest_management.gift_id) > 0 
                    LEFT JOIN events ON guest_management.event_id = events.id                  
                    WHERE family_members.id = ?";
                    $stmt = $conn->prepare($sql);
                    if (!$stmt) {
                        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
                        exit;
                    }
                    $stmt->bind_param("i", $family_id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    if ($result->num_rows > 0) {
                        $row = $result->fetch_assoc();
                        $data[] = $row;
                    }
                }
            }
        }
    }

    // Return the result as a JSON response
    echo json_encode(['status' => 'success', 'data' => $data]);

    // Close the statement and connection
    if (isset($stmt)) {
        $stmt->close();
    }
    $conn->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
