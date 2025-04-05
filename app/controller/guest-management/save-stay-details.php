<?php
require_once(__DIR__ . '/../../../db/db-config.php');

header('Content-Type: application/json');
// Get raw POST data
$input = file_get_contents('php://input');
$data = json_decode($input, true);
if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid input data']);
    exit;
}

$eventId = $data['event_id'];
$memberId = $data['member_id'];
$familyMemberId = $data['family_member_id'] ?? null;
$hotelDetails = $data['hotel_details'];
$applyToAll = $data['apply_to_all'];

// Function to save stay details
function saveStayDetails($conn, $eventId, $memberId, $familyId, $details) {
    $stmt = $conn->prepare("
        INSERT INTO stay_details 
        (event_id, member_id, family_member_id, hotel_name, hotel_room_no, hotel_address, check_in_date, check_out_date)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    foreach ($details as $detail) {
        $stmt->bind_param("iissssss", 
            $eventId,
            $memberId,
            $familyId,
            $detail['hotelName'],
            $detail['hotelRoomNo'],
            $detail['hotelAddress'],
            $detail['checkInDate'],
            $detail['checkOutDate']
        );
        $stmt->execute();
    }
}

try {
    // Start a transaction
    $conn->begin_transaction();

    if ($applyToAll && !$familyMemberId) {
        // Get all family members for this main member
        $stmt = $conn->prepare("SELECT id FROM family_members WHERE member_id = ?");
        $stmt->bind_param("i", $memberId);
        $stmt->execute();
        $result = $stmt->get_result();
        $familyMembers = $result->fetch_all(MYSQLI_ASSOC);

        // Save for main member
        saveStayDetails($conn, $eventId, $memberId, null, $hotelDetails);

        // Save for all family members
        foreach ($familyMembers as $fam) {
            saveStayDetails($conn, $eventId, $memberId, $fam['id'], $hotelDetails);
        }
    } else {
        // Save only for the selected member/family member
        saveStayDetails($conn, $eventId, $memberId, $familyMemberId, $hotelDetails);
    }

    // Commit the transaction
    $conn->commit();
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    // Rollback the transaction in case of error
    $conn->rollback();
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
