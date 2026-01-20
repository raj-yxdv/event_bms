<?php
// // Debugging: Show PHP errors (only during development)
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

require_once(__DIR__ . '/../../db/db-config.php');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Handle session data
$errors = $_SESSION['errors'] ?? [];
$old_data = $_SESSION['old_data'] ?? [];
unset($_SESSION['errors'], $_SESSION['old_data']);

// Fetch states
try {
    $stateQuery = "SELECT * FROM `states` ORDER BY `name` ASC";
    $stateResult = $conn->query($stateQuery);
    $states = $stateResult->fetch_all(MYSQLI_ASSOC);
} catch (Exception $e) {
    die("Error fetching states: " . $e->getMessage());
}

// Fetch categories
try {
    $categoryQuery = "SELECT * FROM `categories` WHERE is_deleted = 'N'";
    $categoryResult = $conn->query($categoryQuery);
    $categories = $categoryResult->fetch_all(MYSQLI_ASSOC);
} catch (Exception $e) {
    die("Error fetching categories: " . $e->getMessage());
}

// sc.category_id = 3 AND
// Fetch subcategories (for category_id = 3)
try {
    $subCategoryQuery = "SELECT 
                            sc.id,
                            sc.sub_category_name,
                            sc.category_id
                         FROM sub_categories sc
                         WHERE sc.is_deleted = 'N'";
    $subCategoryResult = $conn->query($subCategoryQuery);
    $subCategories = $subCategoryResult->fetch_all(MYSQLI_ASSOC);
} catch (Exception $e) {
    die("Error fetching subcategories: " . $e->getMessage());
}
// var_dump($subCategories); 
?>

<form>
    <input type="hidden" name="todo" value="addmember">

    <input type="hidden" name="memberid" id="memberid" value="">

    <!-- Name Section (First Name, Middle Name, Last Name in single row) -->
    <div class="form-row">
        <div class="form-group col-md-4">
            <label for="firstName">First Name <span style="color: red;">*</span> </label>
            <input type="text" class="form-control <?php echo isset($errors['firstName']) ? 'is-invalid' : ''; ?>" name="firstName" id="firstName" placeholder="Enter First Name" value="<?php echo htmlspecialchars($old_data['firstName'] ?? ''); ?>">
            <?php if (isset($errors['firstName'])): ?>
                <div class="invalid-feedback"><?php echo $errors['firstName']; ?></div>
            <?php endif; ?>

        </div>

        <div class="form-group col-md-4">
            <label for="middleName">Middle Name</label>
            <input type="text" class="form-control" name="middleName" id="middleName" placeholder="Enter Middle Name" value="<?php echo htmlspecialchars($old_data['middleName'] ?? ''); ?>">
        </div>

        <div class="form-group col-md-4">
            <label for="lastName">Last Name <span style="color: red;">*</span></label>
            <input type="text" class="form-control <?php echo isset($errors['lastName']) ? 'is-invalid' : ''; ?>" name="lastName" id="lastName" placeholder="Enter Last Name" value="<?php echo htmlspecialchars($old_data['lastName'] ?? ''); ?>">
            <?php if (isset($errors['lastName'])): ?>
                <div class="invalid-feedback"><?php echo $errors['lastName']; ?></div>
            <?php endif; ?>
        </div>
    </div>


    <!-- Contact Information Section (Contact 1 and Contact 2 in single row) -->
    <div class="form-row">
        <div class="form-group col-md-6">
            <label for="contact1">Contact Person 1 <span style="color: red;">*</span></label>
            <input type="text" class="form-control <?php echo isset($errors['contact1']) ? 'is-invalid' : ''; ?>" name="contact1" id="contact1" placeholder="Enter Contact Person 1" value="<?php echo htmlspecialchars($old_data['contact1'] ?? ''); ?>">
            <?php if (isset($errors['contact1'])): ?>
                <div class="invalid-feedback"><?php echo $errors['contact1']; ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group col-md-6">
            <label for="contact2">Contact Person 2</label>
            <input type="text" class="form-control" name="contact2" id="contact2" placeholder="Enter Contact Person 2" value="<?php echo htmlspecialchars($old_data['contact2'] ?? ''); ?>">
        </div>

    </div>



    <!-- Contact Information Section (Mobile 1 and Mobile 2 in single row) -->
    <div class="form-row">
        <div class="form-group col-md-4">
            <label for="mobile1">Mobile 1 <span style="color: red;">*</span></label>
            <input type="text" class="form-control <?php echo isset($errors['mobile1']) ? 'is-invalid' : ''; ?>" name="mobile1" id="mobile1" placeholder="Enter Mobile 1" value="<?php echo htmlspecialchars($old_data['mobile1'] ?? ''); ?>" maxlength="10">
            <?php if (isset($errors['mobile1'])): ?>
                <div class="invalid-feedback"><?php echo $errors['mobile1']; ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group col-md-4">
            <label for="mobile2">Mobile 2</label>
            <input type="text" class="form-control" name="mobile2" id="mobile2" placeholder="Enter Mobile 2" value="<?php echo htmlspecialchars($old_data['mobile2'] ?? ''); ?>" maxlength="10">
        </div>

        <div class="form-group col-md-4">
            <label for="email">Email</label>
            <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" name="email" id="email" placeholder="Enter Email" value="<?php echo htmlspecialchars($old_data['email'] ?? ''); ?>">
            <?php if (isset($errors['email'])): ?>
                <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Category And Sub Category -->
    <div class="form-row">
        <div class="form-group col-md-6">
            <label for="category">Category <span style="color: red;">*</span></label><br>
            <select class="form-select membersubcategory" name="category_id" id="category_id">
                <option value="">Select Category</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category['id']; ?>">
                        <?php echo htmlspecialchars($category['category_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>


        <div class="form-group col-md-6">
            <label for="subCategory_id">Sub Category</label><br>
            <select class="form-select" name="subCategory_id" id="subCategory_id">
                <option value="">Select Sub Category</option>
                <?php foreach ($subCategories as $subCategory): ?>
                    <option value="<?php echo $subCategory['id']; ?>">
                        <?php echo htmlspecialchars($subCategory['sub_category_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <!-- Address Section (Address 1 and Address 2 in single row) -->
    <div class="form-row">
        <div class="form-group col-md-6">
            <label for="address1">Address 1 <span style="color: red;">*</span></label>
            <textarea class="form-control <?php echo isset($errors['address1']) ? 'is-invalid' : ''; ?>" id="address1" name="address1" rows="3" placeholder="Enter Address 1"><?php echo htmlspecialchars($old_data['address1'] ?? ''); ?></textarea>
            <?php if (isset($errors['address1'])): ?>
                <div class="invalid-feedback"><?php echo $errors['address1']; ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group col-md-6">
            <label for="address2">Address 2</label>
            <textarea class="form-control" id="address2" name="address2" rows="3" placeholder="Enter Address 2"><?php echo htmlspecialchars($old_data['address2'] ?? ''); ?></textarea>
        </div>
    </div>

    <!-- Landmark station, and Road Section (Landmark and Road in single row) -->
    <div class="form-row">
        <div class="form-group col-md-4">
            <label for="landmark">Landmark</label>
            <input type="text" class="form-control" name="landmark" id="landmark" placeholder="Enter Landmark" value="<?php echo htmlspecialchars($old_data['landmark'] ?? ''); ?>">
        </div>

        <div class="form-group col-md-4">
            <label for="road">Road <span style="color: red;">*</span></label>
            <input type="text" class="form-control <?php echo isset($errors['road']) ? 'is-invalid' : ''; ?>" name="road" id="road" placeholder="Enter Road" value="<?php echo htmlspecialchars($old_data['road'] ?? ''); ?>">
            <?php if (isset($errors['road'])): ?>
                <div class="invalid-feedback"><?php echo $errors['road']; ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group col-md-4">
            <label for="station">Station</label>
            <input type="text" class="form-control" name="station" id="station" placeholder="Enter Station" value="<?php echo htmlspecialchars($old_data['station'] ?? ''); ?>">
        </div>
    </div>

    <!-- City, State, and Pincode Section (City, State, and Pincode in single row) -->
    <div class="form-row">
        <div class="form-group col-md-4">
            <label for="city">City <span style="color: red;">*</span></label>
            <input type="text" class="form-control" name="city_name" id="city_name" placeholder="Enter City" value="<?php echo htmlspecialchars($old_data['city_name'] ?? ''); ?>">
            <?php if (isset($errors['city_name'])): ?>
                <div class="invalid-feedback"><?php echo $errors['city_name']; ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group col-md-4">
            <label for="pincode">Pincode</label>
            <input type="text" class="form-control" name="pincode" id="pincode" placeholder="Enter Pincode" value="<?php echo htmlspecialchars($old_data['pincode'] ?? ''); ?>">
        </div>

        <div class="form-group col-md-4">
            <label for="state">State <span style="color: red;">*</span></label>
            <select class="form-control <?php echo isset($errors['state_id']) ? 'is-invalid' : ''; ?>" name="state_id" id="state_id">
                <option value="" selected disabled>Select State</option>
                <?php foreach ($states as $state): ?>
                    <option value="<?php echo $state['id']; ?>" <?php echo (isset($old_data['state_id']) && $old_data['state_id'] == $state['id']) ? 'selected' : ''; ?>><?php echo $state['name']; ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['state_id'])): ?>
                <div class="invalid-feedback"><?php echo $errors['state_id']; ?></div>
            <?php endif; ?>
        </div>
    </div>
    <div id="familyFieldsContainer" class="mt-3"></div>
    <div class="d-flex justify-content-end">
        <div class="form-group col-md-5">
            <label for="family_count">Family Members</label>
            <div class="input-group">
                <input type="number" class="form-control" name="family_count" id="family_count" placeholder="Enter number" min="0" value="<?php echo htmlspecialchars($old_data['family_count'] ?? ''); ?>">
                <div class="input-group-append">
                    <button type="button" class="btn btn-primary" id="addFamilyBtn">Add Family</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Footer -->
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" id="addMemberButton" class="btn btn-primary">Add</button>
        <button type="button" id="updateMemberButton" class="memberUpdateButton btn btn-primary">Update</button>

    </div>
</form>