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
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 mx-3">Member</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item" style="color: #000000 !important;">
                            <a href="index.php" style="color: #000000 !important; text-decoration: none;">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"> Member </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Button to Open the Modal -->
    <div class="dt-layout-row">
        <button type="button" class="btn btn-primary mx-3 mt-3 btn-sm" data-bs-toggle="modal"
            data-bs-target="#addmember">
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
    <div class="modal fade" id="viewMember" tabindex="-1" aria-labelledby="viewMemberLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" id="memberDetails">
                <!-- Content will be dynamically inserted here -->
            </div>
        </div>
    </div>

    <!-- Members Table -->
    <div class="container mt-4">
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
                        LEFT JOIN categories ON members.category_id = categories.id
                        WHERE 
                            members.is_deleted = 'N'
                        ";

                $result = mysqli_query($conn, $sql);
                $members = mysqli_fetch_all($result, MYSQLI_ASSOC);
                $srNo = 1;
                foreach ($members as $member) {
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
                [10, 25, 50, 100, 250 - 1],
                [10, 25, 50, 100, 250, "All"]
            ],
            "language": {
                "lengthMenu": "Show _MENU_ entries"
            }
        });

        // Category change handler for both add and edit forms
        $('.membersubcategory, #editMember #category_id').change(function() {
            let categoryId = $(this).val();
            let $subCategory = $(this).closest('form').find('#subCategory_id');

            if (categoryId) {
                $.ajax({
                    url: '<?= CONTROLLER_URL ?>/member/get_subcategories.php',
                    type: 'POST',
                    data: {
                        category_id: categoryId
                    },
                    dataType: 'json',
                    success: function(response) {
                        console.log('Subcategories response on change:', response);
                        if (response.status === 'success') {
                            $subCategory.empty();
                            $subCategory.append(
                                '<option value="">Select Sub Category</option>');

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

        // Reset Add Member Modal on Close
        $('#addmember').on('hidden.bs.modal', function() {
            $(this).find('form')[0].reset();
            $('#subCategory_id').empty();
            $('#subCategory_id').append('<option value="">Select Sub Category</option>');
            $('#addmember #familyFieldsContainer').empty();
            $('#addmember #family_count').val('');
            // Clear validation states
            $(this).find('.is-invalid').removeClass('is-invalid');
            $(this).find('.invalid-feedback').remove();
        });

        // Reset Edit Member Modal on Close
        $('#editMember').on('hidden.bs.modal', function() {
            $(this).find('form')[0].reset();
            $('#editMember #subCategory_id').empty();
            $('#editMember #subCategory_id').append('<option value="">Select Sub Category</option>');
            $('#editMember #familyFieldsContainer').empty();
            $('#editMember #family_count').val('');
            $('#editMember #memberid').val('');
            $('#editMember #updateMemberButton').hide();
            $('#editMember #addMemberButton').show();
            // Clear validation states
            $(this).find('.is-invalid').removeClass('is-invalid');
            $(this).find('.invalid-feedback').remove();
        });

        // Reset View Member Modal on Close
        $('#viewMember').on('hidden.bs.modal', function() {
            $('#memberDetails').empty();
        });
    });

    // View Member Function
    function viewMember(id) {
        $.ajax({
            url: '<?= CONTROLLER_URL ?>/member/get_member.php',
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
            url: '<?= CONTROLLER_URL ?>/member/get_member.php',
            type: 'POST',
            data: {
                id: id
            },
            dataType: 'json',
            success: function(response) {
                // console.log("Member response:", response);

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

                    let member = memberData[0];
                    // console.log("Member data:", member);

                    $('#editMember').find('form')[0].reset();
                    $('#editMember #familyFieldsContainer').empty();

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

                    let $subCategory = $('#editMember #subCategory_id');
                    $subCategory.empty();
                    $subCategory.append('<option value="">Select Sub Category</option>');

                    if (member.category_id) {
                        $.ajax({
                            url: '<?= CONTROLLER_URL ?>/member/get_subcategories.php',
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

                    let familyMembers = memberData.filter(fm => fm.family_member_id !== null);
                    let familyCount = familyMembers.length;
                    $('#editMember #family_count').val(familyCount);

                    if (familyCount > 0) {
                        // Inside the editMember function, update the family members loop
                        familyMembers.forEach((fm, index) => {
                            let newFields = `
                                    <div class="row mb-2 family-member" id="member_${index + 1}">
                                        <input type="hidden" name="family_members[${index + 1}][id]" value="${fm.family_member_id || ''}">
                                        <div class="col-md-5">
                                            <input type="text" class="form-control" name="family_members[${index + 1}][name]" 
                                                placeholder="Member Name" value="${fm.family_member_name || ''}" required>
                                        </div>
                                        <div class="col-md-5">
                                            <input type="tel" class="form-control family-mobile-number" name="family_members[${index + 1}][mobile]" 
                                                placeholder="Member Mobile Number" value="${fm.family_member_mobile_no || ''}" >
                                        </div>
                                        <div class="col-md-2">
                                            <button type="button" class="btn btn-danger btn-sm remove-member" data-id="member_${index + 1}">×</button>
                                        </div>
                                    </div>
                                `;
                            $('#editMember #familyFieldsContainer').append(newFields);
                        });
                    }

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
        $(this).find('form')[0].reset();
        $('#subCategory_id').empty();
        $('#subCategory_id').append('<option value="">Select Sub Category</option>');
        $('#addmember #familyFieldsContainer').empty();
        $('#addmember #family_count').val('');
        $('#addMemberButton').show();
        $('#updateMemberButton').hide();
        // Clear validation states on show
        $(this).find('.is-invalid').removeClass('is-invalid');
        $(this).find('.invalid-feedback').remove();
    });

    // Update Member Function
    $('#editMember #updateMemberButton').on('click', function(e) {
        e.preventDefault();

        let formData = $('#editMember form').serializeArray();
        $.ajax({
            url: '<?= CONTROLLER_URL ?>/member/update_member.php',
            type: 'POST',
            data: formData.concat({
                name: 'todo',
                value: 'addmember'
            }),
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
                    // Clear previous validation states
                    $('#editMember form .is-invalid').removeClass('is-invalid');
                    $('#editMember form .invalid-feedback').remove();

                    if (response.errors) {
                        console.log("Validation errors:", response.errors);
                        $.each(response.errors, function(field, error) {
                            let inputField = $('#editMember form [name="' + field + '"]');
                            if (inputField.length) {
                                inputField.addClass('is-invalid');
                                inputField.after('<div class="invalid-feedback">' + error +
                                    '</div>');
                            } else {
                                console.log("Field not found: " + field);
                            }
                        });
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.errors?.general || 'Failed to update member.'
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

    // Delete Member Function
    function deleteMember(memberId) {
        Swal.fire({
            title: "Are you sure?",
            text: "Are you sure do you want to delete Whole Family !",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "No"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "<?= CONTROLLER_URL ?>/member/delete_member.php",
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
        // Add Family Button Click Handler
        $(document).on("click", "#addFamilyBtn", function() {
            let $modal = $(this).closest('.modal');
            let $familyCountInput = $modal.find("#family_count");
            let $container = $modal.find("#familyFieldsContainer");
            let familyCount = parseInt($familyCountInput.val()) || 0;

            if (familyCount <= 0) {
                $container.empty();
                $container.html("<p>Please enter a valid number greater than 0.</p>");
                return;
            }

            let existingFields = $container.find(".family-member").length;

            if (familyCount > existingFields) {
                for (let i = existingFields + 1; i <= familyCount; i++) {
                    let newFields = `
                    <div class="row mb-2 family-member" id="member_${i}">
                        <div class="col-md-5">
                            <input type="text" class="form-control" name="family_members[${i}][name]" placeholder="Member Name" required>
                        </div>
                        <div class="col-md-5">
                            <input type="tel" class="form-control family-mobile-number" name="family_members[${i}][mobile]" placeholder="Member Mobile Number" >
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger btn-sm remove-member" data-id="member_${i}">×</button>
                        </div>
                    </div>
                    `;
                    $container.append(newFields);
                }
            } else if (familyCount < existingFields) {
                for (let i = existingFields; i > familyCount; i--) {
                    $container.find("#member_" + i).remove();
                }
            }

            $familyCountInput.val($container.find(".family-member").length);
        });

        // Remove Family Member
        $(document).on("click", ".remove-member", function() {
            let $modal = $(this).closest('.modal');
            let memberId = $(this).data("id");
            $modal.find("#" + memberId).remove();
            let remainingFields = $modal.find(".family-member").length;
            $modal.find("#family_count").val(remainingFields);
        });

        // Form Submission via AJAX
        $("form").on("submit", function(e) {
            e.preventDefault();

            let $form = $(this);
            let formData = $form.serializeArray();
            let familyMembers = [];
            let isValid = true; // To track overall form validity

            $form.find(".family-member").each(function(index) {
                let name = $(this).find(`input[name="family_members[${index + 1}][name]"]`).val();
                let mobile = $(this).find(`input[name="family_members[${index + 1}][mobile]"]`).val();

                let $mobileInput = $(this).find(`input[name="family_members[${index + 1}][mobile]"]`);
                let mobileRegex = /^[0-9]{10}$/;

                // Only validate if mobile is not empty
                if (mobile) {
                    if (!mobileRegex.test(mobile)) {
                        isValid = false;
                        $mobileInput.addClass("is-invalid");
                        // Remove any existing feedback to avoid duplicates
                        $mobileInput.next(".invalid-feedback").remove();
                        $mobileInput.after('<div class="invalid-feedback">Please enter a valid 10-digit mobile number.</div>');
                    } else {
                        $mobileInput.removeClass("is-invalid");
                        $mobileInput.next(".invalid-feedback").remove();
                    }
                } else {
                    // If mobile is empty, remove any previous error styling/feedback
                    $mobileInput.removeClass("is-invalid");
                    $mobileInput.next(".invalid-feedback").remove();
                }

                // Push only if name is provided
                if (name) {
                    familyMembers.push({
                        name: name,
                        mobile: mobile
                    });
                }
            });

            if (!isValid) {
                return; // Prevent form submission if there are invalid mobile numbers
            }

            formData.push({
                name: "family_members",
                value: JSON.stringify(familyMembers)
            });

            $.ajax({
                url: "<?= CONTROLLER_URL ?>/member/member-controller.php",
                type: "POST",
                data: formData,
                dataType: "json",
                beforeSend: function() {
                    $form.find("button[type='submit']").prop("disabled", true);
                },
                success: function(response) {
                    $form.find("button[type='submit']").prop("disabled", false);
                    console.log("Form submission response:", response);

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
                        // Clear previous validation states
                        $form.find('.is-invalid').removeClass('is-invalid');
                        $form.find('.invalid-feedback').remove();

                        if (response.errors) {
                            console.log("Validation errors:", response.errors);
                            $.each(response.errors, function(key, value) {
                                let inputField = $form.find('[name="' + key + '"]');
                                if (inputField.length) {
                                    inputField.addClass("is-invalid");
                                    inputField.after('<div class="invalid-feedback">' + value + '</div>');
                                } else {
                                    console.log("Field not found: " + key);
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: response.message || 'An error occurred.'
                            });
                        }
                    }
                },
                error: function(xhr) {
                    $form.find("button[type='submit']").prop("disabled", false);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'An error occurred. Please try again.'
                    });
                    console.error("AJAX error:", xhr.responseText);
                }
            });
        });

    });
</script>