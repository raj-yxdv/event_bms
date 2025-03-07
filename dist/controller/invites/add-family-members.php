<?php
require_once(__DIR__ . '/../../db/db-config.php');

header('Content-Type: application/json');

try {
    // Get the raw POST data
    $jsonData = file_get_contents('php://input');
    $data = json_decode($jsonData, true);

    if (!isset($data['memberid']) || !isset($data['family_count'])) {
        throw new Exception('Missing required fields');
    }

    $memberId = $data['memberid'];
    $familyCount = $data['family_count'];
    $familyMembers = $data['family_members'] ?? []; // Assuming family member details are sent in this array
    
    // Start transaction
    $conn->begin_transaction();

    // Insert family members if any
    if (!empty($familyMembers)) {
        $stmt = $conn->prepare("INSERT INTO family_members (member_id, name, mobile_no) VALUES (?, ?, ?)");
        
        foreach ($familyMembers as $member) {
            $name = $member['name'];
            $mobile = $member['mobile_no'];
            
            $stmt->bind_param("sss", $memberId, $name, $mobile);
            if (!$stmt->execute()) {
                throw new Exception("Failed to insert family member: " . $stmt->error);
            }
        }
        $stmt->close();
    }

    // Update family_count in members table
    $updateStmt = $conn->prepare("UPDATE members SET family_count = ? WHERE id = ?");
    $updateStmt->bind_param("is", $familyCount, $memberId);
    
    if (!$updateStmt->execute()) {
        throw new Exception("Failed to update family count: " . $updateStmt->error);
    }
    $updateStmt->close();

    // Fetch the updated family members list
    $fetchStmt = $conn->prepare("SELECT id, name, mobile_no AS contact FROM family_members WHERE member_id = ?");
    $fetchStmt->bind_param("s", $memberId);
    $fetchStmt->execute();
    $result = $fetchStmt->get_result();
    $familyMembersList = $result->fetch_all(MYSQLI_ASSOC);
    $fetchStmt->close();

    // Commit transaction
    $conn->commit();

    echo json_encode([
        'status' => 'success',
        'message' => 'Family members added and count updated successfully',
        'family_members' => $familyMembersList
    ]);

} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
} finally {
    $conn->close();
}
?>