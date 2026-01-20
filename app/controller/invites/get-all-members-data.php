    <?php
    require_once(__DIR__ . '/../../../db/db-config.php');

    header("Content-Type: application/json");

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!isset($_POST['event_id']) || empty($_POST['event_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Event ID is required']);
            exit;
        }

        $event_id = (int)$_POST['event_id'];

        $sql = "SELECT 
        members.*, 
        guest_management.*,
        guest_management.id AS guest_management_id,
        family_members.id AS family_member_id, 
        family_members.name AS family_member_name,
        family_members.mobile_no AS family_member_mobile_no,
        family_members.status AS family_member_status,
        family_members.event_id AS family_member_event_id,
        family_members.member_id as member_id,
        states.name AS state,    
        categories.category_name AS category, 
        sub_categories.sub_category_name AS sub_cat_name,

        -- Check if the member is invited
        IF(EXISTS (
            SELECT 1
            FROM invited_members
            WHERE invited_members.event_id = ?
            AND FIND_IN_SET(members.id, TRIM(invited_members.member_id)) > 0
        ), 'true', 'false') AS checked,

        -- Check if this specific family member is invited
        IF(family_members.id IS NOT NULL AND EXISTS (
            SELECT 1
            FROM invited_members
            WHERE invited_members.event_id = ?
            AND FIND_IN_SET(family_members.id, TRIM(invited_members.family_member_id)) > 0
        ), 'true', 'false') AS family_member_checked,

        --  Check if this family member is marked for ONE-DAY attendance
        IF(family_members.id IS NOT NULL AND EXISTS (
            SELECT 1
            FROM invited_members
            WHERE invited_members.event_id = ?
            AND FIND_IN_SET(family_members.id, TRIM(invited_members.oneday_family_member_id)) > 0
        ), 'true', 'false') AS family_member_oneday_checked

    FROM members 
    LEFT JOIN states ON members.state_id = states.id 
    LEFT JOIN categories ON members.category_id = categories.id
    LEFT JOIN sub_categories ON members.sub_category_id = sub_categories.id
    LEFT JOIN family_members ON members.id = family_members.member_id
    LEFT JOIN guest_management ON family_members.id = guest_management.family_member_id
                AND guest_management.event_id = ?
    WHERE members.is_deleted != 'Y'
    AND (family_members.id IS NULL OR family_members.is_deleted != 'Y')";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
            exit;
        }

        $stmt->bind_param("iiii", $event_id, $event_id, $event_id, $event_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $members = [];
            while ($row = $result->fetch_assoc()) {
                // === Arrival Checks ===
                $row['transport_type_arrival_air_check'] = $row['arrival_transport_mode'] === 'air' &&
                    !empty($row['arrival_flight_no']) &&
                    !empty($row['arrival_flight_name']) &&
                    !empty($row['arrival_airport']) &&
                    !empty($row['arrival_terminal']) &&
                    !empty($row['arrival_air_date']) &&
                    !empty($row['arrival_air_toa']);

                $row['transport_type_arrival_train_check'] = $row['arrival_transport_mode'] === 'train' &&
                    !empty($row['arrival_train_no']) &&
                    !empty($row['arrival_train_name']) &&
                    !empty($row['arrival_station']) &&
                    !empty($row['arrival_train_date']) &&
                    !empty($row['arrival_train_toa']);

                $row['transport_type_arrival_bus_check'] = $row['arrival_transport_mode'] === 'road' &&
                    $row['arrival_road_type'] === 'bus' &&
                    !empty($row['arrival_bus_no']) &&
                    !empty($row['arrival_bus_name']) &&
                    !empty($row['arrival_bus_stop']) &&
                    !empty($row['arrival_bus_date']) &&
                    !empty($row['arrival_bus_toa']);

                $row['transport_type_arrival_self_check'] = $row['arrival_transport_mode'] === 'road' &&
                    $row['arrival_road_type'] === 'self' &&
                    !empty($row['arrival_date']) &&
                    !empty($row['arrival_toa']);

                // === Departure Checks ===
                $row['transport_type_departure_air_check'] = $row['departure_transport_mode'] === 'air' &&
                    !empty($row['departure_flight_no']) &&
                    !empty($row['departure_flight_name']) &&
                    !empty($row['departure_airport']) &&
                    !empty($row['departure_terminal']) &&
                    !empty($row['departure_air_date']) &&
                    !empty($row['departure_air_tod']);

                $row['transport_type_departure_train_check'] = $row['departure_transport_mode'] === 'train' &&
                    !empty($row['departure_train_no']) &&
                    !empty($row['departure_train_name']) &&
                    !empty($row['departure_station']) &&
                    !empty($row['departure_train_date']) &&
                    !empty($row['departure_train_tod']);

                $row['transport_type_departure_bus_check'] = $row['departure_transport_mode'] === 'road' &&
                    $row['departure_road_type'] === 'bus' &&
                    !empty($row['departure_bus_no']) &&
                    !empty($row['departure_bus_name']) &&
                    !empty($row['departure_bus_stop']) &&
                    !empty($row['departure_bus_date']) &&
                    !empty($row['departure_bus_tod']);

                $row['transport_type_departure_self_check'] = $row['departure_transport_mode'] === 'road' &&
                    $row['departure_road_type'] === 'self' &&
                    !empty($row['departure_date']) &&
                    !empty($row['departure_tod']);

                // === Combined Valid Checks ===
                $row['arrival_transport_valid_check'] =
                    $row['transport_type_arrival_air_check'] ||
                    $row['transport_type_arrival_train_check'] ||
                    $row['transport_type_arrival_bus_check'] ||
                    $row['transport_type_arrival_self_check'];

                $row['departure_transport_valid_check'] =
                    $row['transport_type_departure_air_check'] ||
                    $row['transport_type_departure_train_check'] ||
                    $row['transport_type_departure_bus_check'] ||
                    $row['transport_type_departure_self_check'];

                // === Stay Checks ===

                $row['stay_check'] = !empty($row['place_type_id']) &&
                    !empty($row['place_room_no']) &&
                    !empty($row['check_in_date']) &&
                    !empty($row['check_out_date']);


                $members[] = $row;
            }

            echo json_encode(['status' => 'success', 'data' => $members]);
        } else {
            echo json_encode(['status' => 'success', 'data' => []]);
        }

        $stmt->close();
        $conn->close();
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    }
