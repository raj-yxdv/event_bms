<!doctype html>
<html lang="en">
<!--begin::Head-->
<?php include 'layout/header.php'; ?>
<?php
if (isset($_SESSION['alert'])) {
    $alertType = $_SESSION['alert']['type'];
    $alertMessage = $_SESSION['alert']['message'];
    unset($_SESSION['alert']);
}
?>
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class=" row">
                <div class="col-sm-6">
                    <h1 class="mb-0 mx-3">Manage</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item" style="color: #000000 !important;">
                            <a href="index.php" style="color: #000000 !important; text-decoration: none;">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Manage </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Button to Open the Modal -->
    <div class="dt-layout-row">
        <button type="button" class="btn btn-primary mx-3 mt-3 btn-sm" data-bs-toggle="modal" data-bs-target="#addmember">
            <i class="bi bi-plus-lg"></i> Add
        </button>
    </div>

    <!-- Add Member Modal -->
    <div class="modal fade" id="addmember" tabindex="-1" aria-labelledby="addmemberLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addmemberLabel">Add Member</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php include 'forms/add-member.php'; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Member Modal -->
    <div class="modal fade" id="editMember" tabindex="-1" aria-labelledby="editMemberLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editMemberLabel">Edit Member</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php include 'forms/add-member.php'; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- View Member Details Modal -->
    <!-- View Member Details Modal -->
    <div class="modal fade" id="viewMember" tabindex="-1" aria-labelledby="viewMemberLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" id="memberDetails">
                <!-- Content will be dynamically inserted here -->
            </div>
        </div>
    </div>

    <!-- Members Table -->
    <div class="mx-3">
        <table id="memberTable" class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Sr No</th>
                    <th>Name</th>
                    <th>Mobile</th>
                    <th>Email</th>
                    <th>Road</th>
                    <th>City</th>
                    <th>State</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT 
                        members.*,
                        members.id AS member_id,
                        states.*,
                        categories.*
                        FROM 
                        members 
                        LEFT JOIN states ON members.state_id = states.id
                        LEFT JOIN categories ON members.category_id = categories.id ";

                $result = mysqli_query($conn, $sql);
                $members = mysqli_fetch_all($result, MYSQLI_ASSOC);
                $srNo = 1;
                foreach ($members as $member) {
                    // echo "<pre>";print_r($member['category_name']);
                    $full_name = trim("{$member['first_name']} {$member['middle_name']} {$member['last_name']}");
                    $mobile = !empty($member['mobile_2']) ? "{$member['mobile_1']}/{$member['mobile_2']}" : $member['mobile_1'];
                    $email = !empty($member['email']) ? $member['email'] : 'N/A';
                    $road = !empty($member['road']) ? $member['road'] : 'N/A';

                    echo "<tr>
                            <td>{$srNo}</td>
                            <td class='member-name' onclick='viewMember({$member['member_id']})'>{$full_name}</td>                            
                            <td>{$mobile}</td>
                            <td>{$email}</td>
                            <td>{$road}</td>
                            <td>{$member['city_name']}</td>
                            <td>{$member['name']}</td>
                            <td>
                                
                                <button type='button' class='btn btn-sm btn-warning' onclick='editMember({$member['member_id']})'><i class='fa fa-edit'></i></button>
                                <button class='btn btn-sm btn-danger' onclick='deleteMember({$member['member_id']})'><i class='fa fa-trash'></i></button>
                            </td>
                          </tr>";
                    $srNo++;
                }
                ?>
            </tbody>
        </table>
    </div>
</main>
<!-- <button type='button' class='btn btn-sm btn-info' onclick='viewMember({$member['member_id']})'><i class='fa fa-eye'></i></button> -->
<?php include 'layout/footer.php'; ?>

<script>
    <?php if (isset($alertType) && isset($alertMessage)): ?>
        Swal.fire({
            icon: '<?php echo $alertType; ?>',
            title: '<?php echo ucfirst($alertType); ?>',
            text: '<?php echo $alertMessage; ?>',
            timer: 3000,
            showConfirmButton: false
        });
    <?php endif; ?>

    $(document).ready(function() {
        // Initialize DataTable
        $('#memberTable').DataTable({
            "paging": true,
            "searching": true,
            "ordering": true,
            "responsive": true,
            "lengthMenu": [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ]
        });

        // Category change handler for both add and edit forms
        $('.membersubcategory, #editMember #category_id').change(function() {
            let categoryId = $(this).val();
            let $subCategory = $(this).closest('form').find('#subCategory_id');

            if (categoryId) {
                $.ajax({
                    url: '../controller/member/get_subcategories.php',
                    type: 'POST',
                    data: {
                        category_id: categoryId
                    },
                    dataType: 'json',
                    success: function(response) {
                        console.log('Subcategories response on change:', response);
                        if (response.status === 'success') {
                            $subCategory.empty();
                            $subCategory.append('<option value="">Select Sub Category</option>');

                            $.each(response.data, function(index, subcategory) {
                                $subCategory.append(
                                    $('<option>')
                                    .val(subcategory.id)
                                    .text(subcategory.sub_category_name)
                                    .data('subcategory', subcategory)
                                );
                            });
                        } else {
                            console.log('No success status in subcategory response');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log('Error loading subcategories:', error);
                    }
                });
            } else {
                $subCategory.empty();
                $subCategory.append('<option value="">Select Sub Category</option>');
            }
        });

        // Subcategory change handler
        $('#subCategory_id').on('change', function() {
            let selectedSubcategoryData = $(this).find(':selected').data('subcategory');
            console.log('Full subcategory data:', selectedSubcategoryData);
        });
    });

    // View Member Function
    function viewMember(id) {
        $.ajax({
            url: '../controller/member/get_member.php',
            type: 'POST',
            data: {
                id: id
            },
            dataType: 'json',
            success: function(response) {
                console.log("View member response:", response);

                if (response.status === 'success') {
                    let memberData = response.data;

                    if (!Array.isArray(memberData) || memberData.length === 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Member data is missing.'
                        });
                        return;
                    }

                    // Extract main member details (first row)
                    let member = memberData[0];

                    console.log("Member data:", member);

                    let detailsHtml = `
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Member Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded mb-3">
                                    <h6 class="text-muted mb-3 border-bottom pb-2">Personal Information</h6>
                                    <dl class="row mb-0">
                                        <dt class="col-4 fw-bold text-primary">Full Name:</dt>
                                        <dd class="col-8 bg-white p-2 rounded shadow-sm">${member.first_name} ${member.middle_name || ''} ${member.last_name}</dd>
                                        <dt class="col-4 fw-bold text-primary">Contact Person 1:</dt>
                                        <dd class="col-8 bg-white p-2 rounded shadow-sm">${member.contact_1}</dd>
                                        <dt class="col-4 fw-bold text-primary">Contact Person 2:</dt>
                                        <dd class="col-8 bg-white p-2 rounded shadow-sm">${member.contact_2 || 'N/A'}</dd>
                                        <dt class="col-4 fw-bold text-primary">Mobile 1:</dt>
                                        <dd class="col-8 bg-white p-2 rounded shadow-sm">${member.mobile_1}</dd>
                                        <dt class="col-4 fw-bold text-primary">Mobile 2:</dt>
                                        <dd class="col-8 bg-white p-2 rounded shadow-sm">${member.mobile_2 || 'N/A'}</dd>
                                        <dt class="col-4 fw-bold text-primary">Email:</dt>
                                        <dd class="col-8 bg-white p-2 rounded shadow-sm">${member.email || 'N/A'}</dd>
                                        <dt class="col-4 fw-bold text-primary">Category:</dt>
                                        <dd class="col-8 bg-white p-2 rounded shadow-sm">${member.category || 'N/A'}</dd>
                                        <dt class="col-4 fw-bold text-primary">Sub Category:</dt>
                                        <dd class="col-8 bg-white p-2 rounded shadow-sm">${member.sub_cat_name || 'N/A'}</dd>
                                    </dl>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded mb-3">
                                    <h6 class="text-muted mb-3 border-bottom pb-2">Address Information</h6>
                                    <dl class="row mb-0">
                                        <dt class="col-4 fw-bold text-primary">Address 1:</dt>
                                        <dd class="col-8 bg-white p-2 rounded shadow-sm">${member.address_1 || 'N/A'}</dd>
                                        <dt class="col-4 fw-bold text-primary">Address 2:</dt>
                                        <dd class="col-8 bg-white p-2 rounded shadow-sm">${member.address_2 || 'N/A'}</dd>
                                        <dt class="col-4 fw-bold text-primary">Landmark:</dt>
                                        <dd class="col-8 bg-white p-2 rounded shadow-sm">${member.landmark || 'N/A'}</dd>
                                        <dt class="col-4 fw-bold text-primary">Road:</dt>
                                        <dd class="col-8 bg-white p-2 rounded shadow-sm">${member.road || 'N/A'}</dd>
                                        <dt class="col-4 fw-bold text-primary">City:</dt>
                                        <dd class="col-8 bg-white p-2 rounded shadow-sm">${member.city_name || 'N/A'}</dd>
                                        <dt class="col-4 fw-bold text-primary">State:</dt>
                                        <dd class="col-8 bg-white p-2 rounded shadow-sm">${member.state || 'N/A'}</dd>
                                        <dt class="col-4 fw-bold text-primary">Pincode:</dt>
                                        <dd class="col-8 bg-white p-2 rounded shadow-sm">${member.pincode || 'N/A'}</dd>
                                    </dl>
                                </div>
                            </div>
                        </div>`;

                    // Process family members and display them in the same format as Personal Information
                    // Process family members and display only Name and Mobile No.
                    let familyMembers = memberData.filter(fm => fm.family_member_id !== null);
                    if (familyMembers.length > 0) {
                        detailsHtml += `
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <h6 class="text-muted mb-3 border-bottom pb-2">Family Members</h6>
                                    </div>
                            `;

                        familyMembers.forEach(fm => {
                            detailsHtml += `
                            <div class="col-md-12">
                                <div class="p-3 bg-light rounded mb-3">
                                    <dl class="row mb-0">
                                        <dt class="col-2 fw-bold text-primary">Name:</dt>
                                        <dd class="col-4 bg-white p-2 rounded shadow-sm">${fm.family_member_name || 'N/A'}</dd>
                                        <dt class="col-2 fw-bold text-primary">Mobile No.:</dt>
                                        <dd class="col-4 bg-white p-2 rounded shadow-sm">${fm.family_member_mobile_no || 'N/A'}</dd>
                                    </dl>
                                </div>
                            </div>`;
                        });

                        // Closing the row div after the loop
                        detailsHtml += `</div>`;
                    }



                    detailsHtml += `
                    </div>
                    <div class="card-footer text-end">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>`;

                    $('#memberDetails').html(detailsHtml);
                    $('#viewMember').modal('show');
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Error fetching member data.'
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'An error occurred while fetching member data.'
                });
            }
        });
    }


    // Edit Member Function
    function editMember(id) {
        $.ajax({
            url: '../controller/member/get_member.php',
            type: 'POST',
            data: {
                id: id
            },
            dataType: 'json',
            success: function(response) {
                console.log("Member response:", response);

                if (response.status === 'success') {
                    let memberData = response.data;

                    if (!Array.isArray(memberData) || memberData.length === 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Member data is missing.'
                        });
                        return;
                    }

                    // Extract the first row (since `members.id` is unique)
                    let member = memberData[0];

                    console.log("Member data:", member);

                    // Reset form
                    $('#editMember').find('form')[0].reset();
                    $('#editMember #familyFieldsContainer').empty();

                    // Fill basic form fields
                    $('#editMember #memberid').val(member.id);
                    $('#editMember #firstName').val(member.first_name);
                    $('#editMember #middleName').val(member.middle_name);
                    $('#editMember #lastName').val(member.last_name);
                    $('#editMember #contact1').val(member.contact_1);
                    $('#editMember #contact2').val(member.contact_2);
                    $('#editMember #mobile1').val(member.mobile_1);
                    $('#editMember #mobile2').val(member.mobile_2);
                    $('#editMember #email').val(member.email);
                    $('#editMember #category_id').val(member.category_id);
                    $('#editMember #address1').val(member.address_1);
                    $('#editMember #address2').val(member.address_2);
                    $('#editMember #landmark').val(member.landmark);
                    $('#editMember #road').val(member.road);
                    $('#editMember #city_name').val(member.city_name);
                    $('#editMember #state_id').val(member.state_id);
                    $('#editMember #pincode').val(member.pincode);

                    // Load subcategories
                    let $subCategory = $('#editMember #subCategory_id');
                    $subCategory.empty();
                    $subCategory.append('<option value="">Select Sub Category</option>');

                    if (member.category_id) {
                        $.ajax({
                            url: '../controller/member/get_subcategories.php',
                            type: 'POST',
                            data: {
                                category_id: member.category_id
                            },
                            dataType: 'json',
                            success: function(subcatResponse) {
                                if (subcatResponse.status === 'success') {
                                    $.each(subcatResponse.data, function(index, subcategory) {
                                        $subCategory.append(
                                            $('<option>')
                                            .val(subcategory.id)
                                            .text(subcategory.sub_category_name)
                                        );
                                    });
                                    if (member.sub_category_id) {
                                        $subCategory.val(member.sub_category_id);
                                    }
                                }
                            },
                            error: function(xhr, status, error) {
                                console.log('Error loading subcategories:', error);
                            }
                        });
                    }

                    // Process family members
                    let familyMembers = memberData.filter(fm => fm.family_member_id !== null);
                    let familyCount = familyMembers.length;
                    $('#editMember #family_count').val(familyCount);

                    if (familyCount > 0) {
                        familyMembers.forEach((fm, index) => {
                            let newFields = `
                        <div class="row mb-2 family-member" id="member_${index + 1}">
                            <div class="col-md-5">
                                <input type="text" class="form-control" name="family_members[${index + 1}][name]" 
                                    placeholder="Member Name" value="${fm.family_member_name || ''}" required>
                            </div>
                            <div class="col-md-5">
                                <input type="tel" class="form-control" name="family_members[${index + 1}][mobile]" 
                                    placeholder="Member Mobile Number" value="${fm.family_member_mobile_no || ''}" required>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-danger btn-sm remove-member" data-id="member_${index + 1}">×</button>
                            </div>
                        </div>
                        `;
                            $('#editMember #familyFieldsContainer').append(newFields);
                        });
                    }

                    // Show modal
                    $('#editMember #updateMemberButton').show();
                    $('#editMember #addMemberButton').hide();
                    $('#editMember').modal('show');
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Error fetching member data.'
                    });
                }
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'An error occurred while fetching member data.'
                });
                console.log('Error:', error);
            }
        });
    }


    // Add member modal setup
    $('#addmember').on('show.bs.modal', function() {
        $('#addMemberButton').show();
        $('#updateMemberButton').hide();
        $(this).find('form')[0].reset();
        $('#subCategory_id').empty();
        $('#subCategory_id').append('<option value="">Select Sub Category</option>');
        $('#addmember #familyFieldsContainer').empty(); // Clear family fields on add modal open
    });

    // Update Member Function
    $('#editMember #updateMemberButton').on('click', function(e) {
        e.preventDefault();

        let formData = $('#editMember form').serializeArray();
        $.ajax({
            url: '../controller/member/update_member.php', // Point to your updated PHP script
            type: 'POST',
            data: formData.concat({
                name: 'todo',
                value: 'addmember'
            }), // Ensure 'todo' is included
            dataType: 'json',
            success: function(response) {
                console.log("Update response:", response);
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message || 'Member updated successfully!',
                        timer: 2000
                    }).then(() => {
                        location.reload();
                        $('#editMember').modal('hide');
                    });
                } else {
                    if (response.errors) {
                        $.each(response.errors, function(field, error) {
                            let inputField = $('#editMember form [name="' + field + '"]');
                            inputField.addClass('is-invalid'); 
                            inputField.siblings('.invalid-feedback').remove(); 
                            inputField.after('<div class="invalid-feedback">' + error + '</div>'); 
                        });
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.errors.general || 'Failed to update member.'
                    });
                }

            },
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'An error occurred while updating the member.'
                });
                console.log('Error:', error);
            }
        });
    });

    // Handle removing family member fields dynamically
    $(document).on('click', '.remove-member', function() {
        let memberId = $(this).data('id');
        $('#' + memberId).remove();
        let familyCount = $('.family-member').length;
        $('#editMember #family_count').val(familyCount);
    });

    // Delete Member Function
    function deleteMember(memberId) {
        Swal.fire({
            title: "Are you sure?",
            text: "This action cannot be undone!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "../controller/member/delete_member.php",
                    type: "POST",
                    data: {
                        id: memberId
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: response.message
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'An error occurred while deleting member.'
                        });
                    }
                });
            }
        });
    }

    $(document).ready(function() {
        // Add Family Button Click Handler (Scoped to Modal)
        $(document).on("click", "#addFamilyBtn", function() {
            let $modal = $(this).closest('.modal'); // #editMember or #addmember
            let $familyCountInput = $modal.find("#family_count");
            let $container = $modal.find("#familyFieldsContainer");
            let familyCount = parseInt($familyCountInput.val()) || 0;

            console.log("Modal:", $modal.attr('id'), "Family count:", familyCount);

            if (familyCount <= 0) {
                $container.empty();
                $container.html("<p>Please enter a valid number greater than 0.</p>");
                return;
            }

            let existingFields = $container.find(".family-member").length;
            console.log("Existing fields:", existingFields);

            if (familyCount > existingFields) {
                for (let i = existingFields + 1; i <= familyCount; i++) {
                    let newFields = `
                    <div class="row mb-2 family-member" id="member_${i}">
                        <div class="col-md-5">
                            <input type="text" class="form-control" name="family_members[${i}][name]" placeholder="Member Name" required>
                        </div>
                        <div class="col-md-5">
                            <input type="tel" class="form-control" name="family_members[${i}][mobile]" placeholder="Member Mobile Number" required>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger btn-sm remove-member" data-id="member_${i}">×</button>
                        </div>
                    </div>
                    `;
                    $container.append(newFields);
                    console.log("Added field", i);
                }
            } else if (familyCount < existingFields) {
                for (let i = existingFields; i > familyCount; i--) {
                    $container.find("#member_" + i).remove();
                }
            }

            // Update family_count to match actual fields
            $familyCountInput.val($container.find(".family-member").length);
        });

        // Remove Family Member (Scoped to Modal)
        $(document).on("click", ".remove-member", function() {
            let $modal = $(this).closest('.modal');
            let memberId = $(this).data("id");
            $modal.find("#" + memberId).remove();
            let remainingFields = $modal.find(".family-member").length;
            $modal.find("#family_count").val(remainingFields);
            console.log("Updated family_count to:", remainingFields);
        });

        // Form Submission via AJAX
        $("form").on("submit", function(e) {
            e.preventDefault();

            // Serialize the static form fields
            let formData = $(this).serializeArray();

            // Manually append family member data
            let familyMembers = [];
            $(this).find(".family-member").each(function(index) {
                let name = $(this).find(`input[name="family_members[${index + 1}][name]"]`).val();
                let mobile = $(this).find(`input[name="family_members[${index + 1}][mobile]"]`).val();
                if (name && mobile) { // Only include if both fields are filled
                    familyMembers.push({
                        name: name,
                        mobile: mobile
                    });
                }
            });

            // Add family members to formData
            formData.push({
                name: "family_members",
                value: JSON.stringify(familyMembers)
            });

            $.ajax({
                url: "../controller/member/member-controller.php",
                type: "POST",
                data: formData,
                dataType: "json",
                beforeSend: function() {
                    $("button[type='submit']").prop("disabled", true);
                },
                success: function(response) {
                    $("button[type='submit']").prop("disabled", false);

                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        $(".is-invalid").removeClass("is-invalid");
                        $(".invalid-feedback").remove();

                        if (response.errors) {
                            $.each(response.errors, function(key, value) {
                                let inputField = $('[name="' + key + '"]');
                                inputField.addClass("is-invalid");
                                inputField.after('<div class="invalid-feedback">' + value + '</div>');
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: response.message
                            });
                        }
                    }
                },
                error: function(xhr) {
                    $("button[type='submit']").prop("disabled", false);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'An error occurred. Please try again.'
                    });
                    console.error(xhr.responseText);
                }
            });
        });
    });
</script>