<?php
require_once(__DIR__ . '/../../../db/db-config.php'); // Assuming db-config.php sets up the $conn variable

function countEvents($conn)
{
    $sql = "SELECT COUNT(*) AS event_count FROM events WHERE is_deleted = 'N'";
    $result = $conn->query($sql);
    if ($result) {
        $row = $result->fetch_assoc();
        return $row['event_count'];
    } else {
        echo "Error: " . $conn->error;
        return 0;
    }
}

function countMembers($conn)
{
    $sql = "SELECT COUNT(*) AS member_count FROM members WHERE is_deleted = 'N'";
    $result = $conn->query($sql);
    if ($result) {
        $row = $result->fetch_assoc();
        return $row['member_count'];
    } else {
        echo "Error: " . $conn->error;
        return 0;
    }
}

function countMembersAndFamilyMembers($conn)
{
    // $sql = "SELECT COUNT(*) AS member_count FROM members WHERE is_deleted = 'N'";
    $sql2 = "SELECT COUNT(*) AS family_member_count FROM family_members WHERE is_deleted = 'N'";

    // Execute queries using MySQLi instead of pg_query (since the rest of your code is MySQLi)
    // $result = $conn->query($sql);
    $result2 = $conn->query($sql2);

    // if ($result && $result2) {
    //     $row = $result->fetch_assoc();
    //     $row2 = $result2->fetch_assoc();

    //     $member_count = $row['member_count'];
    //     $family_member_count = $row2['family_member_count'];
    //     $total_count = $member_count + $family_member_count;

    //     return [
    //         'member_count' => $member_count,
    //         'family_member_count' => $family_member_count,
    //         'total_count' => $total_count
    //     ];
    // } else {
    //     echo "Error: " . $conn->error;
    //     return [
    //         'member_count' => 0,
    //         'family_member_count' => 0,
    //         'total_count' => 0
    //     ];
    // }

    if ($result2) {
        // $row = $result->fetch_assoc();
        $row2 = $result2->fetch_assoc();

        // $member_count = $row['member_count'];
        $family_member_count = $row2['family_member_count'];

        return [
            // 'member_count' => $member_count,
            // 'family_member_count' => $family_member_count,
            'total_count' => $family_member_count
        ];
    } else {
        echo "Error: " . $conn->error;
        return [
            'member_count' => 0,
            'family_member_count' => 0,
            'total_count' => 0
        ];
    }
}

function countForUpcomingEvents($conn)
{
    $sql = "SELECT COUNT(*) AS event_count FROM events WHERE start_date >= CURDATE() AND is_deleted = 'N'";

    $result = $conn->query($sql);
    if ($result) {
        $row = $result->fetch_assoc();
        return $row['event_count'];
    } else {
        echo "Error: " . $conn->error;
        return 0;
    }
}



// Example usage
$event_count = countEvents($conn);
$member_count = countMembers($conn);
$counts = countMembersAndFamilyMembers($conn);
$total_count = $counts['total_count'];
$upcoming_event_count = countForUpcomingEvents($conn);

// echo "Total Count: " . $total_count;
