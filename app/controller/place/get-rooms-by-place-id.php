<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../../../db/db-config.php');

// Validate input
if (!isset($_POST['place_type_id']) || !is_numeric($_POST['place_type_id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid place type ID']);
    exit;
}

$placeTypeId = (int) $_POST['place_type_id'];
$existingRoomNo = isset($_POST['existing_room_no']) ? trim($_POST['existing_room_no']) : null;

try {
    $stmt = $conn->prepare("
        SELECT 
            r.id,
            r.place_id,
            r.room_number,
            r.capacity,
            (r.capacity - COUNT(g.id)) AS available_capacity
        FROM rooms r
        LEFT JOIN guest_management g 
            ON FIND_IN_SET(r.place_id, g.place_type_id) > 0
            AND FIND_IN_SET(r.room_number, g.place_room_no) > 0
            AND g.is_deleted != 'Y'
        WHERE r.is_deleted != 'Y'
        AND r.place_id = ?
        GROUP BY r.id, r.place_id, r.room_number, r.capacity
        HAVING (r.capacity - COUNT(g.id)) > 0
        ORDER BY r.room_number ASC;
    ");

    $stmt->bind_param("i", $placeTypeId);
    $stmt->execute();
    $result = $stmt->get_result();

    $rooms = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    // If existing room provided, fetch it if not already included (even if capacity <= 0)
    if ($existingRoomNo) {
        $found = false;
        foreach ($rooms as $room) {
            if ($room['room_number'] === $existingRoomNo) {
                $found = true;
                break;
            }
        }

        if (!$found) {
            $stmtExisting = $conn->prepare("
                SELECT 
                    r.id,
                    r.place_id,
                    r.room_number,
                    r.capacity,
                    (r.capacity - COUNT(g.id)) AS available_capacity
                FROM rooms r
                LEFT JOIN guest_management g 
                    ON FIND_IN_SET(r.place_id, g.place_type_id) > 0
                    AND FIND_IN_SET(r.room_number, g.place_room_no) > 0
                    AND g.is_deleted != 'Y'
                WHERE r.is_deleted != 'Y'
                AND r.place_id = ?
                AND r.room_number = ?
                GROUP BY r.id, r.place_id, r.room_number, r.capacity;
            ");

            $stmtExisting->bind_param("is", $placeTypeId, $existingRoomNo);
            $stmtExisting->execute();
            $resultExisting = $stmtExisting->get_result();

            if ($resultExisting->num_rows > 0) {
                $existingRoom = $resultExisting->fetch_assoc();
                $rooms[] = $existingRoom;

                // Sort the rooms array by room_number
                usort($rooms, function($a, $b) {
                    return strcmp($a['room_number'], $b['room_number']);
                });
            }

            $stmtExisting->close();
        }
    }

    if (!empty($rooms)) {
        echo json_encode(['success' => true, 'data' => $rooms]);
    } else {
        echo json_encode(['success' => false, 'message' => 'No rooms are available.']);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>