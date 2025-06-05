<?php
require_once(__DIR__ . '/../../../db/db-config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']); // Sanitize ID

    // Get all family member IDs associated with the member
    $getAllFamilyMembersId = "SELECT id FROM family_members WHERE member_id = ?";
    $stmtFamily = $conn->prepare($getAllFamilyMembersId);
    $stmtFamily->bind_param("i", $id);
    $stmtFamily->execute();
    $resultFamily = $stmtFamily->get_result();
    $familyMembers = $resultFamily->fetch_all(MYSQLI_ASSOC);
    $stmtFamily->close();

    // Extract IDs from the result
    $familyMemberIds = array_column($familyMembers, 'id');

    if (!empty($familyMemberIds)) {
        // Build a dynamic placeholders string like '?, ?, ?, ...'
        $placeholders = implode(',', array_fill(0, count($familyMemberIds), '?'));

        // Prepare the update query using WHERE id IN (...)
        $queryUpdateFamily = "UPDATE family_members SET is_deleted = 'Y' WHERE id IN ($placeholders)";
        $stmtUpdateFamily = $conn->prepare($queryUpdateFamily);

        // Dynamically bind the parameters
        $types = str_repeat('i', count($familyMemberIds)); // e.g., 'iiiiii'
        $stmtUpdateFamily->bind_param($types, ...$familyMemberIds);
        $stmtUpdateFamily->execute();
        $stmtUpdateFamily->close();
    }

    // Also mark the main member as deleted
    $query = "UPDATE members SET is_deleted = 'Y' WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to soft delete member."]);
    }

    $stmt->close();
    $conn->close();
}
