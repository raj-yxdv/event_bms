<?php
require_once(__DIR__ . '/../../../db/db-config.php');

header("Content-Type: application/json");
$response = ["success" => false, "errors" => []];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['todo']) && $_POST['todo'] === "addmember") {
    $errors = [];

    // Required fields validation
    if (empty($_POST['firstName'])) {
        $errors['firstName'] = "First Name is required.";
    }
    if (empty($_POST['lastName'])) {
        $errors['lastName'] = "Last Name is required.";
    }

    // Contact number validation
    if (empty($_POST['contact1'])) {
        $errors['contact1'] = "Contact Person is required.";
    }

    // Mobile number validation
    if (empty($_POST['mobile1'])) {
        $errors['mobile1'] = "Mobile number is required.";
    } elseif (!preg_match("/^[0-9]{10}$/", $_POST['mobile1'])) {
        $errors['mobile1'] = "Invalid mobile number format (must be exactly 10 digits).";
    }
    if (!empty($_POST['mobile2']) && !preg_match("/^[0-9]{10}$/", $_POST['mobile2'])) {
        $errors['mobile2'] = "Invalid mobile number format (must be exactly 10 digits).";
    }

    if (empty($_POST['road'])) {
        $errors['road'] = "Road is required.";
    }
    if (empty($_POST['city_name'])) {
        $errors['city_name'] = "City is required.";
    }
    if (empty($_POST['state_id'])) {
        $errors['state_id'] = "State is required.";
    }
    if (empty($_POST['category_id'])) {
        $errors['category_id'] = "Category is required.";
    }
    if (!empty($_POST['pincode']) && !preg_match("/^\d{6}$/", $_POST['pincode'])) {
        $errors['pincode'] = "Invalid pincode format (must be 6 digits).";
    }
    if (!empty($_POST['email']) && !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    // Check for existing mobile number

    $mobile1_check = $conn->real_escape_string($_POST['mobile1']);
    $mobileCheck = $conn->prepare("SELECT id FROM members WHERE mobile_1 = ? AND is_deleted = 'N'");
    if ($mobileCheck) {
        $mobileCheck->bind_param("s", $mobile1_check);
        $mobileCheck->execute();
        $mobileCheck->store_result();
        if ($mobileCheck->num_rows > 0) {
            $errors['mobile1'] = "This mobile number is already registered.";
        }
        $mobileCheck->close();
    } else {
        $response["errors"]["general"] = "Database error: Failed to prepare query.";
    }

    // If there are validation errors, return them
    if (!empty($errors)) {
        $response["errors"] = $errors;
        echo json_encode($response);
        exit;
    }

    // Prepare data for insertion into members table
    $firstName = $conn->real_escape_string($_POST['firstName']);
    $middleName = isset($_POST['middleName']) ? $conn->real_escape_string($_POST['middleName']) : NULL;
    $lastName = $conn->real_escape_string($_POST['lastName']);
    $email = isset($_POST['email']) ? $conn->real_escape_string($_POST['email']) : NULL;
    $contact1 = trim($_POST['contact1']);
    $contact2 = !empty($_POST['contact2']) ? trim($_POST['contact2']) : NULL;
    $mobile1 = substr(trim($_POST['mobile1']), 0, 10);
    $mobile2 = !empty($_POST['mobile2']) ? substr(trim($_POST['mobile2']), 0, 10) : NULL;
    $address1 = isset($_POST['address1']) ? $conn->real_escape_string($_POST['address1']) : NULL;
    $address2 = isset($_POST['address2']) ? $conn->real_escape_string($_POST['address2']) : NULL;
    $landmark = isset($_POST['landmark']) ? $conn->real_escape_string($_POST['landmark']) : NULL;
    $road = $conn->real_escape_string($_POST['road']);
    $station = isset($_POST['station']) ? $conn->real_escape_string($_POST['station']) : NULL;
    $city_name = $conn->real_escape_string($_POST['city_name']);
    $state_id = (int)$_POST['state_id'];
    $pincode = !empty($_POST['pincode']) ? $conn->real_escape_string($_POST['pincode']) : NULL;
    $category_id = (int)$_POST['category_id'];
    $sub_category_id = isset($_POST['subCategory_id']) ? (int)$_POST['subCategory_id'] : NULL;
    $family_count = isset($_POST['family_count']) ? (int)$_POST['family_count'] : 0;

    // Start transaction
    $conn->begin_transaction();
    try {
        // Insert member details
        $stmt = $conn->prepare("
            INSERT INTO members (
                first_name, middle_name, last_name, contact_1, contact_2, mobile_1, mobile_2, email, 
                address_1, address_2, landmark, road, station, city_name, state_id, pincode, category_id, sub_category_id, family_count
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            "ssssssssssssssissii",
            $firstName,
            $middleName,
            $lastName,
            $contact1,
            $contact2,
            $mobile1,
            $mobile2,
            $email,
            $address1,
            $address2,
            $landmark,
            $road,
            $station,
            $city_name,
            $state_id,
            $pincode,
            $category_id,
            $sub_category_id,
            $family_count
        );

        if ($stmt->execute()) {
            $member_id = $conn->insert_id;
            $stmt->close();

            // Handle family members if provided
            $family_errors = [];
            $valid_family_members = [];
            if (!empty($_POST['family_members'])) {
                $family_members = json_decode($_POST['family_members'], true);
                if (is_array($family_members)) {
                    $family_stmt = $conn->prepare("INSERT INTO family_members (member_id, name, mobile_no) VALUES (?, ?, ?)");

                    foreach ($family_members as $index => $family) {
                        $family_name = $conn->real_escape_string(trim($family['name']));
                        $family_mobile = isset($family['mobile']) ? substr(trim($conn->real_escape_string($family['mobile'])), 0, 10) : '';

                        // Name is required
                        if (empty($family_name)) {
                            $family_errors["family_members_{$index}_name"] = "Family member name is required.";
                        }

                        // Mobile is optional, but if provided must be valid
                        if (!empty($family_mobile) && !preg_match("/^[0-9]{10}$/", $family_mobile)) {
                            $family_errors["family_members_{$index}_mobile"] = "Invalid mobile format.";
                        }

                        // Store validated data
                        $valid_family_members[] = [
                            'name' => $family_name,
                            'mobile' => !empty($family_mobile) ? $family_mobile : null
                        ];
                    }

                    if (empty($family_errors)) {
                        foreach ($valid_family_members as $family) {
                            $family_stmt->bind_param("iss", $member_id, $family['name'], $family['mobile']);
                            $family_stmt->execute();
                        }
                    }

                    $family_stmt->close();
                }
            }

            // Commit transaction
            $conn->commit();
            $response["success"] = true;
            $response["message"] = "Member and family details added successfully!";
        } else {
            throw new Exception("Database error: " . $stmt->error);
        }
    } catch (Exception $e) {
        // Rollback transaction in case of error
        $conn->rollback();
        $response["errors"]["general"] = $e->getMessage();
    }
}

$conn->close();
echo json_encode($response);
exit;
