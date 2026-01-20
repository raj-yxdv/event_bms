<?php
require_once(__DIR__ . '/../../../db/db-config.php');

header("Content-Type: application/json");

try {
    // Get input data
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['event_id']) || !isset($data['memberId'])) {
        throw new Exception('Missing required parameters');
    }

    $event_id = $data['event_id'];
    $memberId = $data['memberId'];
    $familyMemberId = isset($data['familyMemberId']) ? $data['familyMemberId'] : null;

    // Prepare SQL query based on whether familyMemberId is provided
    if (!empty($familyMemberId)) {
        $sql = "SELECT * FROM guest_management WHERE event_id = ? AND member_id = ? AND family_member_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('iis', $event_id, $memberId, $familyMemberId);
    } elseif (empty($familyMemberId)) {
        $sql = "SELECT * FROM guest_management WHERE event_id = ? AND member_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ii', $event_id, $memberId);
    }

    // Execute query and get results
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Fetch all data
    $rows = [];
    $timeFields = [
        'arrival_air_toa',
        'arrival_train_toa',
        'arrival_bus_toa',
        'arrival_toa',
        'departure_air_tod',
        'departure_train_tod',
        'departure_bus_tod',
        'departure_tod'
    ];

    while ($row = $result->fetch_assoc()) {
        foreach ($timeFields as $field) {
            if (isset($row[$field]) && $row[$field] !== null && $row[$field] !== '') {
                // Try to parse and format time
                $time = date_create_from_format('H:i:s', $row[$field]);
                if ($time) {
                    $row[$field] = $time->format('H:i'); // Format to HH:MM
                } else {
                    // If not in H:i:s format, attempt other common formats
                    $time = date_create($row[$field]);
                    if ($time) {
                        $row[$field] = $time->format('H:i');
                    }
                }
            }
        }

        $rows[] = $row;
    }

    // Prepare response
    if (count($rows) > 0) {
        $response = [
            'success' => true,
            'data' => $rows,
            'total_records' => count($rows)
        ];
    } else {
        $response = [
            'success' => false,
            'message' => 'No records found'
        ];
    }

    // Output JSON response
    echo json_encode($response);

} catch (Exception $e) {
    // Error handling
    $response = [
        'success' => false,
        'message' => $e->getMessage()
    ];
    echo json_encode($response);
}

// Clean up
$stmt->close();
$conn->close();