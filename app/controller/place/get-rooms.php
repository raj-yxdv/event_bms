<?php
require_once(__DIR__ . '/../../../db/db-config.php');

// Fetch place_id from GET
$placeId = $_GET['place_id'] ?? '';

if (empty($placeId)) {
    echo json_encode(['success' => false, 'message' => 'Place ID is required.']);
    exit;
}

// Prepare the query to fetch rooms
$stmt = $conn->prepare("SELECT 
                                    r.room_number,
                                    r.capacity,
                                    COUNT(gm.id) AS assigned_count,
                                    GROUP_CONCAT(fm.name ORDER BY fm.name SEPARATOR ', ') AS family_members
                                FROM rooms r
                                LEFT JOIN guest_management gm 
                                    ON gm.is_deleted = 'N'
                                    AND FIND_IN_SET(?, gm.place_type_id)
                                    AND FIND_IN_SET(r.room_number, gm.place_room_no)
                                LEFT JOIN family_members fm 
                                    ON fm.id = gm.family_member_id
                                WHERE r.place_id = ? 
                                AND r.is_deleted = 'N'
                                GROUP BY r.id, r.room_number, r.capacity
                                ");
$stmt->bind_param("ii", $placeId, $placeId);
$stmt->execute();
$result = $stmt->get_result();

$rooms = [];
while ($row = $result->fetch_assoc()) {
    $rooms[] = [
        'room_number' => $row['room_number'],
        'capacity' => $row['capacity'],
        'assigned_count' => (int)$row['assigned_count'], 
        'family_members' => $row['family_members']
    ];
}
$stmt->close();
$conn->close();

echo json_encode(['success' => true, 'data' => $rooms]);
?>