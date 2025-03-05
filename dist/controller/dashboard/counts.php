<?php
require_once(__DIR__ . '/../../db/db-config.php'); // Assuming db-config.php sets up the $conn variable

function countEvents($conn) {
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

function countMembers($conn) {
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

// Example usage
$event_count = countEvents($conn);  
$member_count = countMembers($conn); 
?>
