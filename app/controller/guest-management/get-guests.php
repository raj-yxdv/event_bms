<?php
require_once(__DIR__ . '/../../../db/db-config.php');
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
        m.*,  -- Select all columns from members table
        fm.id AS family_member_id,
        fm.name AS family_name,
        fm.mobile_no AS family_contact,
        categories.category_name AS category, 
        sub_categories.sub_category_name AS sub_cat_name
    FROM invited_members im
    LEFT JOIN members m ON FIND_IN_SET(m.id, im.member_id) > 0
    LEFT JOIN family_members fm ON FIND_IN_SET(fm.id, im.family_member_id) > 0 AND fm.member_id = m.id
    LEFT JOIN categories ON m.category_id = categories.id
    LEFT JOIN sub_categories ON m.sub_category_id = sub_categories.id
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
    $memberId = $row['id']; // Use 'id' from members table
    if (!$memberId) {
        continue;
    }

    if (!isset($members[$memberId])) {
        $fullName = trim(
            $row['first_name'] . ' ' .
                ($row['middle_name'] ? $row['middle_name'] . ' ' : '') .
                $row['last_name']
        );
        // Include all member fields dynamically
        $memberData = [
            "id" => $memberId,
            "name" => $fullName,
            "contact_name" => $fullName,
            "contact_no" => $row['mobile_1'],
            "family_members" => []
        ];
        // Add all other fields from members table
        foreach ($row as $key => $value) {
            if (!in_array($key, ['invited_id', 'event_id', 'member_ids', 'family_member_ids', 'family_member_id', 'family_name', 'family_contact'])) {
                $memberData[$key] = $value; // Include all member table columns
            }
        }
        $members[$memberId] = $memberData;
    }

    if ($row['family_member_id']) {
        $members[$memberId]["family_members"][] = [
            "id" => $row['family_member_id'],
            "name" => $row['family_name'],
            "contact" => $row['family_contact']
        ];
    }
}

$data = array_values($members);
error_log("Response Data: " . json_encode($data)); // Debugging log
echo json_encode($data);

$stmt->close();
$conn->close();
