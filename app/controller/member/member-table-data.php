<?php
require_once(__DIR__ . '/../../../db/db-config.php');

header("Content-Type: application/json");

$sql = "SELECT 
            members.*,
            members.id AS member_id,
            states.*,
            categories.category_name,
            sub_categories.sub_category_name
            FROM 
            members 
            LEFT JOIN states ON members.state_id = states.id
            LEFT JOIN categories ON members.category_id = categories.id
            LEFT JOIN sub_categories ON members.sub_category_id = sub_categories.id
            WHERE 
             members.is_deleted = 'N'";

$result = mysqli_query($conn, $sql);
$members = mysqli_fetch_all($result, MYSQLI_ASSOC);
echo json_encode($members);
