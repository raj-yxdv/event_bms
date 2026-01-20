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
                                fm.member_id AS familymember_id, 
                                fm.id AS family_member_table_id,
                                fm.name AS family_member_name,
                                fm.mobile_no AS family_member_mobile_no,
                                m.last_name,
                                m.station,
                                m.road,
                                m.city_name,
                                m.state_id,
                                m.category_id,
                                m.sub_category_id,
                                s.name AS state_name,
                                c.category_name,
                                sc.sub_category_name,
                                gm.*,
                                gm.id AS guest_management_id,
                                gm.member_id AS guest_management_member_id,

                                DATE_FORMAT(gm.arrival_air_date, '%d-%m-%Y') AS arrival_air_date,
                                DATE_FORMAT(gm.arrival_train_date, '%d-%m-%Y') AS arrival_train_date,
                                DATE_FORMAT(gm.arrival_bus_date, '%d-%m-%Y') AS arrival_bus_date,
                                DATE_FORMAT(gm.arrival_date, '%d-%m-%Y') AS arrival_date,
                                DATE_FORMAT(gm.departure_air_date, '%d-%m-%Y') AS departure_air_date,
                                DATE_FORMAT(gm.departure_train_date, '%d-%m-%Y') AS departure_train_date,
                                DATE_FORMAT(gm.departure_bus_date, '%d-%m-%Y') AS departure_bus_date,
                                DATE_FORMAT(gm.departure_date, '%d-%m-%Y') AS departure_date,

                                GROUP_CONCAT(DISTINCT p.place_name
                                            ORDER BY FIND_IN_SET(p.id, gm.place_type_id)
                                            SEPARATOR ', ') AS place_names,

                                GROUP_CONCAT(DISTINCT pt.place_type
                                            ORDER BY FIND_IN_SET(p.id, gm.place_type_id)
                                            SEPARATOR ', ') AS place_category_names,

                                GROUP_CONCAT(DISTINCT g.gift_name SEPARATOR ', ') AS gift_names,
                                e.event_place AS event_place,
                                CONCAT_WS(' ', m.first_name, m.middle_name, m.last_name) AS full_family_name

                            FROM family_members fm
                            LEFT JOIN members m ON m.id = fm.member_id
                            LEFT JOIN states s ON s.id = m.state_id
                            LEFT JOIN categories c ON c.id = m.category_id
                            LEFT JOIN sub_categories sc ON sc.id = m.sub_category_id
                            LEFT JOIN guest_management gm ON gm.family_member_id = fm.id AND gm.event_id = ?
                            LEFT JOIN places p ON FIND_IN_SET(p.id, gm.place_type_id) > 0
                            LEFT JOIN place_types pt ON p.place_type_id = pt.id
                            LEFT JOIN gifts g ON FIND_IN_SET(g.id, gm.gift_id) > 0
                            JOIN events e ON e.id = ?
                            WHERE fm.id = ?
                            GROUP BY gm.id, fm.id;
                        ";
                    $stmt = $conn->prepare($sql);
                    if (!$stmt) {
                        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
                        exit;
                    }
                    $stmt->bind_param("iii", $event_id, $event_id, $family_id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    if ($result->num_rows > 0) {
                        $row = $result->fetch_assoc();
                        if (!empty($row['check_in_date'])) {
                            $dates = explode(',', $row['check_in_date']);
                            $formatted = [];
                            foreach ($dates as $d) {
                                $d = trim($d);
                                if ($d) {
                                    $formatted[] = date('d-m-Y', strtotime($d));
                                }
                            }
                            $row['check_in_date'] = implode(', ', $formatted);
                        }

                        if (!empty($row['check_out_date'])) {
                            $dates = explode(',', $row['check_out_date']);
                            $formatted = [];
                            foreach ($dates as $d) {
                                $d = trim($d);
                                if ($d) {
                                    $formatted[] = date('d-m-Y', strtotime($d));
                                }
                            }
                            $row['check_out_date'] = implode(', ', $formatted);
                        }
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
