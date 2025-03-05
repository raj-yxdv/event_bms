<?php
require_once(__DIR__ . '/../../db/db-config.php');
header('Content-Type: application/json');

$event_id = $_POST['event_id'] ?? null;
if (!$event_id) {
    echo json_encode(["error" => "Event ID is missing"]);
    exit;
}

$sql = "
    SELECT 
        im.id AS invited_id,
        im.event_id,
        im.member_id AS member_ids,
        im.family_member_id AS family_member_ids,
        m.id AS member_id,
        m.first_name,
        m.middle_name,
        m.last_name,
        m.contact_1 AS member_contact,
        fm.id AS family_member_id,
        fm.name AS family_name,
        fm.mobile_no AS family_contact
    FROM invited_members im
    LEFT JOIN members m ON FIND_IN_SET(m.id, im.member_id)
    LEFT JOIN family_members fm ON FIND_IN_SET(fm.id, im.family_member_id) AND fm.member_id = m.id
    WHERE im.event_id = ?
    ORDER BY m.id, fm.id
";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(["error" => "Prepare failed: " . $conn->error]);
    exit;
}

$stmt->bind_param("i", $event_id);
if (!$stmt->execute()) {
    echo json_encode(["error" => "Execute failed: " . $stmt->error]);
    exit;
}

$result = $stmt->get_result();
if (!$result) {
    echo json_encode(["error" => "Get result failed: " . $stmt->error]);
    exit;
}

$rows = $result->fetch_all(MYSQLI_ASSOC);
if (empty($rows)) {
    echo json_encode(["error" => "No data found for event ID: " . $event_id]);
    exit;
}

$data = [];
$members = [];

foreach ($rows as $row) {
    $memberId = $row['member_id'];
    if (!$memberId) {
        continue;
    }

    if (!isset($members[$memberId])) {
        $fullName = trim(
            $row['first_name'] . ' ' .
                ($row['middle_name'] ? $row['middle_name'] . ' ' : '') .
                $row['last_name']
        );
        $members[$memberId] = [
            "name" => $fullName,
            "contact_name" => $fullName,
            "contact_no" => $row['member_contact'],
            "family_members" => []
        ];
    }

    if ($row['family_member_id']) {
        $members[$memberId]["family_members"][] = [
            "name" => $row['family_name'],
            "contact" => $row['family_contact']
        ];
    }
}

$data = array_values($members);
echo json_encode($data);

$stmt->close();
$conn->close();
