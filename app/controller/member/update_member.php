<?php
require_once(__DIR__ . '/../../../db/db-config.php');

header("Content-Type: application/json");
$response = ["success" => false, "errors" => []];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST['todo']) || $_POST['todo'] !== "addmember") {
    $response["errors"]["general"] = "Invalid request.";
    echo json_encode($response);
    exit;
}

// Validate member inputs
if (empty($_POST['firstName'])) $errors['firstName'] = "First Name is required.";
if (empty($_POST['lastName'])) $errors['lastName'] = "Last Name is required.";
if (empty($_POST['contact1'])) $errors['contact1'] = "Contact Person is required.";
if (empty($_POST['mobile1'])) {
    $errors['mobile1'] = "Mobile number is required.";
} elseif (!preg_match("/^[0-9]{10}$/", $_POST['mobile1'])) {
    $errors['mobile1'] = "Mobile number must be 10 digits.";
}
if (!empty($_POST['mobile2']) && !preg_match("/^[0-9]{10}$/", $_POST['mobile2'])) {
    $errors['mobile2'] = "Mobile number must be 10 digits.";
}
if (empty($_POST['city_name'])) $errors['city_name'] = "City is required.";
if (empty($_POST['road'])) $errors['road'] = "Road is required.";
if (empty($_POST['state_id'])) $errors['state_id'] = "State is required.";
if (empty($_POST['memberid']) || !is_numeric($_POST['memberid'])) $errors['memberid'] = "Invalid member ID.";

if (!empty($_POST['email']) && !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = "Invalid email format.";
}
if (!empty($_POST['pincode']) && !preg_match("/^[0-9]{6}$/", $_POST['pincode'])) {
    $errors['pincode'] = "Invalid pincode.";
}

if (!empty($errors)) {
    $response["errors"] = $errors;
    echo json_encode($response);
    exit;
}

// Sanitize & Assign Member Data
$id = (int)$_POST['memberid'];
$firstName = htmlspecialchars(trim($_POST['firstName']));
$middleName = htmlspecialchars(trim($_POST['middleName'] ?? ''));
$lastName = htmlspecialchars(trim($_POST['lastName']));
$mobile1 = htmlspecialchars(trim($_POST['mobile1']));
$mobile2 = htmlspecialchars(trim($_POST['mobile2'] ?? ''));
$contact1 = $conn->real_escape_string($_POST['contact1']);
$contact2 = isset($_POST['contact2']) ? $conn->real_escape_string($_POST['contact2']) : null;
$email = htmlspecialchars(trim($_POST['email'] ?? ''));
$address1 = htmlspecialchars(trim($_POST['address1'] ?? ''));
$address2 = htmlspecialchars(trim($_POST['address2'] ?? ''));
$landmark = htmlspecialchars(trim($_POST['landmark'] ?? ''));
$road = htmlspecialchars(trim($_POST['road']));
$city_name = htmlspecialchars(trim($_POST['city_name']));
$state_id = (int)$_POST['state_id'];
$category_id = isset($_POST['category_id']) ? (int)$_POST['category_id'] : null;
$pincode = isset($_POST['pincode']) ? (int)$_POST['pincode'] : null;
$sub_category_id = isset($_POST['subCategory_id']) ? (int)$_POST['subCategory_id'] : null;
$family_count = isset($_POST['family_count']) ? (int)$_POST['family_count'] : 0;

// Check if member exists
$check = $conn->prepare("SELECT id FROM members WHERE id = ?");
$check->bind_param("i", $id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows == 0) {
    $response["errors"]["general"] = "Member with ID $id not found.";
    echo json_encode($response);
    exit;
}
$check->close();

$conn->begin_transaction();
try {
    $updateMember = $conn->prepare("UPDATE members SET first_name = ?, middle_name = ?, last_name = ?, contact_1 = ?, contact_2 = ?, mobile_1 = ?, mobile_2 = ?, email = ?, address_1 = ?, address_2 = ?, landmark = ?, road = ?, city_name = ?, state_id = ?, pincode = ?, category_id = ?, sub_category_id = ?, family_count = ? WHERE id = ?");
    $updateMember->bind_param("sssssssssssssiiiiii", $firstName, $middleName, $lastName, $contact1, $contact2, $mobile1, $mobile2, $email, $address1, $address2, $landmark, $road, $city_name, $state_id, $pincode, $category_id, $sub_category_id, $family_count, $id);
    $updateMember->execute();
    $updateMember->close();



    if (isset($_POST['family_members']) && is_array($_POST['family_members'])) {
        foreach ($_POST['family_members'] as $fm) {
            if (isset($fm['id']) && is_numeric($fm['id'])) {
                $submittedIds[] = (int)$fm['id'];
            }
        }
    }

    if (isset($_POST['family_members']) && is_array($_POST['family_members'])) {
        $submittedIds = [];
        foreach ($_POST['family_members'] as $fm) {
            if (isset($fm['id']) && is_numeric($fm['id'])) {
                $submittedIds[] = (int)$fm['id'];
            }
        }
        

        // Step 1: Get existing IDs from DB
        $existingIdsResult = $conn->query("SELECT id FROM family_members WHERE member_id = $id AND is_deleted = 'N'");
        $existingIds = array_column($existingIdsResult->fetch_all(MYSQLI_ASSOC), 'id');

        $submittedExistingIds = [];

        // foreach ($_POST['family_members'] as $fm) {
        //     $name = htmlspecialchars(trim($fm['name']));
        //     $mobile = htmlspecialchars(trim($fm['mobile']));
        //     $familyMemberId = isset($fm['id']) && is_numeric($fm['id']) ? (int)$fm['id'] : null;

        //     if (empty($name) || empty($mobile)) continue;

        //     if ($familyMemberId && in_array($familyMemberId, $existingIds)) {
        //         // Update existing record
        //         $updateFM = $conn->prepare("UPDATE family_members SET name = ?, mobile_no = ? WHERE id = ? AND member_id = ?");
        //         $updateFM->bind_param("ssii", $name, $mobile, $familyMemberId, $id);
        //         $updateFM->execute();
        //         $updateFM->close();

        //         $submittedExistingIds[] = $familyMemberId;
        //     } elseif (is_null($familyMemberId)) {
        //         // Insert new record only if there's no ID (new entry)
        //         $insertFM = $conn->prepare("INSERT INTO family_members (member_id, name, mobile_no) VALUES (?, ?, ?)");
        //         $insertFM->bind_param("iss", $id, $name, $mobile);
        //         $insertFM->execute();
        //         $insertFM->close();
        //     }
        // }

        foreach ($_POST['family_members'] as $fm) {
            $name = htmlspecialchars(trim($fm['name'] ?? ''));
            $mobile = htmlspecialchars(trim($fm['mobile'] ?? ''));
            $familyMemberId = isset($fm['id']) && is_numeric($fm['id']) ? (int)$fm['id'] : null;

            if (empty($name)) continue; // Name is mandatory, mobile is optional

            if ($familyMemberId && in_array($familyMemberId, $existingIds)) {
                // Update existing record
                $updateFM = $conn->prepare("UPDATE family_members SET name = ?, mobile_no = ? WHERE id = ? AND member_id = ?");
                $updateFM->bind_param("ssii", $name, $mobile, $familyMemberId, $id);
                $updateFM->execute();
                $updateFM->close();

                $submittedExistingIds[] = $familyMemberId;
            } elseif (is_null($familyMemberId)) {
                // Insert new record
                $insertFM = $conn->prepare("INSERT INTO family_members (member_id, name, mobile_no) VALUES (?, ?, ?)");
                $insertFM->bind_param("iss", $id, $name, $mobile);
                $insertFM->execute();
                $insertFM->close();
            }
        }


        // Step 3: Soft-delete any records not in submitted existing IDs
        $deletedIds = array_diff($existingIds, $submittedExistingIds);
        if (!empty($deletedIds)) {
            $idList = implode(",", array_map('intval', $deletedIds));
            $conn->query("UPDATE family_members SET is_deleted = 'Y' WHERE id IN ($idList) AND member_id = $id");
        }
    }




    $conn->commit();
    $response["success"] = true;
    $response["message"] = "Member and family members updated successfully!";
} catch (Exception $e) {
    $conn->rollback();
    $response["errors"]["general"] = $e->getMessage();
}

$conn->close();
echo json_encode($response);
exit;
