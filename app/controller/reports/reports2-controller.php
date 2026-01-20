<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../../../db/db-config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty($_POST['event_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Event ID is required']);
        exit;
    }

    $event_id = (int) $_POST['event_id'];
    // $hotel_id = !empty($_POST['hotel_id']) ? (int) $_POST['hotel_id'] : null;
    // $room_no  = !empty($_POST['room_no']) ? trim($_POST['room_no']) : null;

    $sql = "
            WITH RECURSIVE seq AS (
            SELECT 1 AS n
            UNION ALL
            SELECT n + 1 FROM seq WHERE n < 10  -- adjust max pairs if needed
            )
            SELECT 
                gm.id AS guest_management_id,
                gm.event_id,
                TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(gm.place_type_id, ',', seq.n), ',', -1)) AS place_type_id,
                TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(gm.place_room_no, ',', seq.n), ',', -1)) AS place_room_no,
                gm.family_member_id,

                DATE_FORMAT(
                    TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(gm.check_in_date, ',', seq.n), ',', -1)),
                    '%d-%m-%Y'
                ) AS check_in_date,

                DATE_FORMAT(
                    TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(gm.check_out_date, ',', seq.n), ',', -1)),
                    '%d-%m-%Y'
                ) AS check_out_date,

                pt.place_type AS place_type,
                p.place_name AS place_name,
                r.room_number,
                r.capacity,

                (r.capacity - (
                    SELECT COUNT(g2.id)
                    FROM guest_management g2
                    WHERE FIND_IN_SET(r.place_id, g2.place_type_id) > 0
                    AND FIND_IN_SET(r.room_number, g2.place_room_no) > 0
                    AND g2.is_deleted != 'Y'
                )) AS available_capacity,

                fm.name AS family_member_name,
                m.first_name,
                m.middle_name,
                m.last_name,
                CONCAT_WS(' ', m.first_name, m.middle_name, m.last_name) AS full_family_name,
                s.name AS state_name,
                c.category_name,
                sc.sub_category_name,
                e.event_place AS event_place

            FROM guest_management gm
            JOIN seq ON seq.n <= GREATEST(
                LENGTH(gm.place_type_id) - LENGTH(REPLACE(gm.place_type_id, ',', '')) + 1,
                LENGTH(gm.place_room_no) - LENGTH(REPLACE(gm.place_room_no, ',', '')) + 1
            )
            LEFT JOIN places p 
                ON p.id = TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(gm.place_type_id, ',', seq.n), ',', -1))
            LEFT JOIN rooms r 
                ON r.place_id = p.id 
            AND r.room_number = TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(gm.place_room_no, ',', seq.n), ',', -1))
            LEFT JOIN family_members fm ON fm.id = gm.family_member_id
            LEFT JOIN members m ON m.id = fm.member_id
            LEFT JOIN states s ON s.id = m.state_id
            LEFT JOIN place_types pt ON pt.id = p.place_type_id
            LEFT JOIN categories c ON c.id = m.category_id
            LEFT JOIN sub_categories sc ON sc.id = m.sub_category_id
            LEFT JOIN events e ON e.id = gm.event_id
            WHERE gm.event_id = ?
            AND gm.is_deleted != 'Y'
            AND TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(gm.place_type_id, ',', seq.n), ',', -1)) != ''
            AND TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(gm.place_room_no, ',', seq.n), ',', -1)) != '';
    ";

    // Dynamically add filters
    $types = "i";
    $params = [$event_id];

    // if ($hotel_id) {
    //     $sql .= " AND FIND_IN_SET(?, gm.place_type_id) > 0";
    //     $types .= "i";
    //     $params[] = $hotel_id;
    // }

    // if ($room_no) {
    //     $sql .= " AND FIND_IN_SET(?, gm.place_room_no) > 0";
    //     $types .= "s";
    //     $params[] = $room_no;
    // }

    // $sql .= " ORDER BY p.place_name, r.room_number, fm.name";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
        exit;
    }

    // Dynamically bind parameters
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();

    $data = [];
    while ($row = $result->fetch_assoc()) {
        // Handle multiple comma-separated check-in/out dates
        foreach (['check_in_date', 'check_out_date'] as $field) {
            if (!empty($row[$field]) && strpos($row[$field], ',') !== false) {
                $dates = array_map('trim', explode(',', $row[$field]));
                $formatted = [];
                foreach ($dates as $d) {
                    if ($d) $formatted[] = date('d-m-Y', strtotime($d));
                }
                $row[$field] = implode(', ', $formatted);
            }
        }
        $data[] = $row;
    }

    echo json_encode(['status' => 'success', 'data' => $data]);

    $stmt->close();
    $conn->close();

} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
