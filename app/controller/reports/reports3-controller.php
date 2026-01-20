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

    // $sql = "
    //                 -- Expand guest allocations safely
    //     WITH expanded AS (
    //         SELECT 
    //             gm.id AS gm_id,
    //             gm.event_id,
    //             TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(gm.place_type_id, ',', n.n), ',', -1)) AS place_id,
    //             TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(gm.place_room_no, ',', n.n), ',', -1)) AS room_number,
    //             gm.family_member_id
    //         FROM guest_management gm
    //         CROSS JOIN (
    //             SELECT 1 n UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 
    //             UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 
    //             UNION ALL SELECT 9 UNION ALL SELECT 10
    //         ) n
    //         WHERE gm.event_id = ?
    //           AND gm.is_deleted = 'N'
    //           AND n.n <= 1 + LENGTH(gm.place_type_id) - LENGTH(REPLACE(gm.place_type_id, ',', ''))
    //     )

    //     SELECT
    //         p.id AS place_id,
    //         p.place_name,
    //         r.room_number,
    //         r.capacity,

    //         COUNT(e.family_member_id) AS assigned_count,

    //         GROUP_CONCAT(fm.name ORDER BY fm.name SEPARATOR ', ') AS assigned_members,

    //         (r.capacity - COUNT(e.family_member_id)) AS available_capacity

    //     FROM rooms r
    //     JOIN places p ON p.id = r.place_id AND p.is_deleted = 'N'

    //     LEFT JOIN expanded e 
    //         ON e.place_id = r.place_id
    //        AND e.room_number = r.room_number

    //     LEFT JOIN family_members fm 
    //         ON fm.id = e.family_member_id

    //     WHERE r.is_deleted = 'N'

    //     GROUP BY p.id, r.room_number, r.capacity
    //     HAVING available_capacity > 0
    //     ORDER BY p.place_name, r.room_number;
    // ";

    // $sql = "
    // WITH expanded AS (
    //         SELECT 
    //             gm.id AS gm_id,
    //             gm.event_id,
    //             TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(gm.place_type_id, ',', n.n), ',', -1)) AS place_id,
    //             TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(gm.place_room_no, ',', n.n), ',', -1)) AS room_number,
    //             gm.family_member_id
    //         FROM guest_management gm
    //         CROSS JOIN (
    //             SELECT 1 n UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 
    //             UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 
    //             UNION ALL SELECT 9 UNION ALL SELECT 10
    //         ) n
    //         WHERE gm.event_id = ?
    //           AND gm.is_deleted = 'N'
    //           AND n.n <= 1 + LENGTH(gm.place_type_id) - LENGTH(REPLACE(gm.place_type_id, ',', ''))
    //     ),
    //     places_for_event AS (
    //         SELECT DISTINCT place_id
    //         FROM expanded
    //         WHERE place_id <> ''
    //     )

    //     SELECT
    //         p.id AS place_id,
    //         p.place_name,
    //         r.room_number,
    //         r.capacity,

    //         COUNT(e.family_member_id) AS assigned_count,

    //         GROUP_CONCAT(fm.name ORDER BY fm.name SEPARATOR ', ') AS assigned_members,

    //         (r.capacity - COUNT(e.family_member_id)) AS available_capacity

    //     FROM rooms r

    //     -- 🔴 THIS is the important part: only rooms from places used in this event
    //     JOIN places_for_event pe 
    //         ON pe.place_id = r.place_id

    //     JOIN places p 
    //         ON p.id = r.place_id
    //        AND p.is_deleted = 'N'

    //     LEFT JOIN expanded e 
    //         ON e.place_id = r.place_id
    //        AND e.room_number = r.room_number

    //     LEFT JOIN family_members fm 
    //         ON fm.id = e.family_member_id

    //     WHERE r.is_deleted = 'N'

    //     GROUP BY p.id, r.room_number, r.capacity
    //     HAVING available_capacity > 0
    //     ORDER BY p.place_name, r.room_number;
    // ";

    $sql = "
    WITH nums AS (
            SELECT 1 n UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 
            UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 
            UNION ALL SELECT 9 UNION ALL SELECT 10 UNION ALL SELECT 11 UNION ALL SELECT 12
        ),
        expanded AS (
            SELECT 
                gm.id AS gm_id,
                gm.event_id,
                TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(gm.place_type_id, ',', nums.n), ',', -1)) AS place_id,
                TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(gm.place_room_no, ',', nums.n), ',', -1)) AS room_number,
                gm.family_member_id
            FROM guest_management gm
            CROSS JOIN nums
            WHERE gm.event_id = ?
            AND gm.is_deleted = 'N'
            AND nums.n <= 1 + LENGTH(gm.place_type_id) - LENGTH(REPLACE(gm.place_type_id, ',', ''))
        )

        SELECT
            p.id AS place_id,
            p.place_name,
            r.room_number,
            r.capacity,

            COUNT(e.family_member_id) AS assigned_count,
            GROUP_CONCAT(fm.name ORDER BY fm.name SEPARATOR ', ') AS assigned_members,

            (r.capacity - COUNT(e.family_member_id)) AS available_capacity

        FROM places p
        JOIN rooms r 
            ON r.place_id = p.id 
            AND r.is_deleted = 'N'

        LEFT JOIN expanded e
            ON e.place_id = p.id
            AND e.room_number = r.room_number

        LEFT JOIN family_members fm
            ON fm.id = e.family_member_id

        WHERE p.event_id = ?
        AND p.is_deleted = 'N'

        GROUP BY p.id, r.room_number, r.capacity
        HAVING available_capacity > 0

        ORDER BY p.place_name, r.room_number;
    ";


    // Dynamically add filters
    $types = "ii";
    $params = [$event_id, $event_id];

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
        $data[] = $row;
    }

    echo json_encode(['status' => 'success', 'data' => $data]);

    $stmt->close();
    $conn->close();

} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
