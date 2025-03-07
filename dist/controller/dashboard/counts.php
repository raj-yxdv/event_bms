<?php
require_once(__DIR__ . '/../../db/db-config.php'); // Assuming db-config.php sets up the $conn variable

function countEvents($conn)
{
    // SQL query to count the events
    $sql = "SELECT COUNT(*) AS event_count FROM events"; // Replace 'events' with your actual table name if different

    // Execute the query
    $result = $conn->query($sql);

    // Check if the query was successful
    if ($result) {
        // Fetch the result and return the count
        $row = $result->fetch_assoc();
        return $row['event_count'];
    } else {
        // If the query fails, log the error or handle it as needed
        echo "Error: " . $conn->error;
        return 0;
    }
}

function countMembers($conn)
{
    // SQL query to count the members
    $sql = "SELECT COUNT(*) AS member_count FROM members"; // Replace 'members' with your actual table name if different

    // Execute the query
    $result = $conn->query($sql);

    // Check if the query was successful
    if ($result) {
        // Fetch the result and return the count
        $row = $result->fetch_assoc();
        return $row['member_count'];
    } else {
        // If the query fails, log the error or handle it as needed
        echo "Error: " . $conn->error;
        return 0;
    }
}



function countMembersAndFamilyMembers($conn) {
    // SQL queries to count members and family members
    $sql = "SELECT COUNT(*) AS member_count FROM members";
    $sql2 = "SELECT COUNT(*) AS family_member_count FROM family_members";

    // Execute both queries
    $result = pg_query($conn, $sql);
    $result2 = pg_query($conn, $sql2);

    // Check if both queries were successful
    if ($result && $result2) {
        // Fetch the result for members count
        $row = pg_fetch_assoc($result);
        $member_count = $row['member_count'];

        // Fetch the result for family members count
        $row2 = pg_fetch_assoc($result2);
        $family_member_count = $row2['family_member_count'];

        // Calculate the total count
        $total_count = $member_count + $family_member_count;

        // Return an array containing member count, family member count, and total count
        return [
            'member_count' => $member_count,
            'family_member_count' => $family_member_count,
            'total_count' => $total_count
        ];
    } else {
        // If any query fails, log the error or handle it
        echo "Error: " . pg_last_error($conn);
        return [
            'member_count' => 0,
            'family_member_count' => 0,
            'total_count' => 0
        ];
    }
}


// Example usage
$event_count = countEvents($conn);
$member_count = countMembers($conn);
