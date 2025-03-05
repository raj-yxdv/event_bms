<?php include 'layout/header.php'; ?>

<main class="container mt-4">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 mx-3">Invite Members</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item" style="color: #000000 !important;">
                            <a href="index.php" style="color: #000000 !important; text-decoration: none;">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Invites</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-md-4">
            <select id="eventSelect" class="form-control">
                <option value="">Select an Event</option>
            </select>
        </div>
    </div>
    <div class="text-end mt-3">
        <button id="inviteButton" class="btn btn-primary" disabled>Add Invites</button>
    </div>
    <div class="table-responsive">
        <table id="inviteMemberTable" class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th><input type="checkbox" id="selectAll"></th>
                    <th>ID</th>
                    <th>Contact Name</th>
                    <th>Contact No</th>
                    <th>Address</th>
                    <th>Category</th>
                    <th>Subcategory</th>
                </tr>
            </thead>
            <tbody>
                <!-- Data will be inserted via AJAX -->
            </tbody>
        </table>

    </div>

    <div class="modal fade" id="addMemberModal" tabindex="-1" aria-labelledby="addmemberLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addmemberLabel">Add Member</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addMemberForm">
                        <input type="hidden" name="todo" value="addmember">

                        <input type="hidden" name="memberid" id="memberId" value="">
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
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" id="addMemberButton" class="btn btn-primary">Add</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'layout/footer.php'; ?>

<script>
    $(document).ready(function() {
        // Fetch data from server
        function loadEvents() {
            console.log("loadEvents called"); // Debugging
            $.ajax({
                url: '../controller/event/get-events.php',
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    console.log("Response received:", response); // Debugging
                    if (response.data) {
                        populateEventDropdown(response.data);
                    } else {
                        console.error('Error fetching events:', response);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error:', error);
                }
            });
        }

        function populateEventDropdown(events) {
            let $select = $('#eventSelect');
            $select.empty();
            const fragment = document.createDocumentFragment();
            const defaultOption = $('<option value="">Select an Event</option>')[0];
            fragment.appendChild(defaultOption);

            events.forEach(event => {
                console.log("Appending event:", event);
                let eventDate = new Date(event.start_date);
                let formattedDate = eventDate.toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric'
                });
                let option = $(`<option value="${event.id}">${event.event_name} - ${formattedDate}</option>`)[0];
                fragment.appendChild(option);
            });

            $select.append(fragment);
        }

        function loadMembers() {
            $('#inviteMemberTable').addClass('loading');
            $.ajax({
                url: '../controller/invites/get-all-members-data.php',
                type: 'POST',
                data: {
                    id: 'all'
                },
                dataType: 'json',
                success: function(response) {
                    $('#inviteMemberTable').removeClass('loading');
                    if (response.status === 'success' && response.data) {
                        let processedData = processMemberData(response.data);
                        initializeTable(processedData);
                    } else {
                        console.error('Error fetching data:', response.message);
                        initializeTable([]);
                    }
                },
                error: function(xhr, status, error) {
                    $('#inviteMemberTable').removeClass('loading');
                    console.error('AJAX error:', error);
                    initializeTable([]);
                    Swal.fire({
                        icon: 'error',
                        title: 'Network Error',
                        text: 'Failed to load members. Please try again.'
                    });
                }
            });
        }

        function processMemberData(rawData) {
            const members = {};
            rawData.forEach(row => {
                if (!members[row.id]) {
                    let fullName = [row.first_name, row.middle_name, row.last_name]
                        .filter(Boolean)
                        .join(' ');

                    let fullAddress = [row.address_1, row.address_2, row.road, row.landmark, row.city_name, row.state, row.pincode]
                        .filter(Boolean)
                        .join(', ');

                    members[row.id] = {
                        id: row.id,
                        contact_name: fullName,
                        contact_no: row.mobile_1 || row.contact_1 || '',
                        address: fullAddress,
                        category: row.category || 'N/A',
                        subcategory: row.sub_cat_name || 'N/A',
                        family_members: []
                    };
                }

                if (row.family_member_id) {
                    members[row.id].family_members.push({
                        id: row.family_member_id,
                        name: row.family_member_name,
                        contact: row.family_member_mobile_no
                    });
                }
            });
            return Object.values(members);
        }

        function initializeTable(data) {
            var table = $('#inviteMemberTable').DataTable({
                "data": data,
                "columns": [{
                        "data": null,
                        "orderable": false,
                        "render": function(data) {
                            return '<input type="checkbox" class="row-check" data-id="' + data.id + '">';
                        }
                    },
                    {
                        "data": null,
                        "render": function(data, type, row, meta) {
                            return meta.row + 1;
                        }
                    },
                    {
                        "data": "contact_name"
                    },
                    {
                        "data": "contact_no"
                    },
                    {
                        "data": "address"
                    },
                    {
                        "data": "category"
                    },
                    {
                        "data": "subcategory"
                    }
                ],
                "order": [
                    [1, 'asc']
                ],
                "responsive": true,
                "language": {
                    "emptyTable": "No data available"
                }
            });

            setupTableEvents(table);
        }

        function setupTableEvents(table) {
            const handlers = {
                rowCheck: function(e) {
                    let tr = $(this).closest('tr');
                    let row = table.row(tr);
                    let rowData = row.data();

                    if ($(this).is(':checked')) {
                        if (row.child.isShown()) {
                            row.child.hide();
                        } else {
                            row.child(formatFamilyMembers(rowData, row.index())).show();
                        }
                    } else {
                        row.child.hide();
                    }
                    updateInviteButton();
                },
                selectAllFamily: function(e) {
                    let table = $(this).closest('.family-table');
                    table.find('.family-check').prop('checked', this.checked);
                    updateInviteButton();
                },
                familyCheck: function(e) {
                    let table = $(this).closest('.family-table');
                    let allChecked = table.find('.family-check').length === table.find('.family-check:checked').length;
                    table.find('.select-all-family').prop('checked', allChecked);
                    updateInviteButton();
                }
            };

            function formatFamilyMembers(data, rowIndex) {
                if (!data || !data.family_members) {
                    data.family_members = [];
                }

                let html = '<table class="table table-bordered family-table" style="margin-left:50px;" data-row="' + rowIndex + '">';
                html += '<thead><tr><th><input type="checkbox" class="select-all-family" checked></th><th>Family Member Name</th><th>Contact</th></tr></thead>';
                html += '<tbody>';

                if (data.family_members.length > 0) {
                    data.family_members.forEach(function(member) {
                        html += `<tr>
                        <td><input type="checkbox" class="family-check" data-family-id="${member.id}" checked></td>
                        <td>${member.name}</td>
                        <td>${member.contact}</td>
                    </tr>`;
                    });
                } else {
                    html += `<tr>
                    <td colspan="3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span>No family members available</span>
                            <button class="btn btn-primary" data-member-id="${data.id}" id="add-member-btn">Add Member</button>                        
                        </div>
                    </td>
                </tr>`;
                }
                html += '</tbody></table>';
                return html;
            }

            // Event delegation with cleanup
            $('#inviteMemberTable tbody').off('change', '.row-check').on('change', '.row-check', handlers.rowCheck);
            $(document).off('change', '.select-all-family').on('change', '.select-all-family', handlers.selectAllFamily);
            $(document).off('change', '.family-check').on('change', '.family-check', handlers.familyCheck);
            $(document).on('click', '#add-member-btn', function() {
                const memberId = $(this).data('member-id');
                const $modal = $("#addMemberModal");

                // Show modal and set member ID
                $modal.modal("show");
                $modal.find('#memberId').val(memberId);
                $modal.find('#addMemberForm')[0].reset();
                $modal.find('#familyFieldsContainer').empty();

                // Add family button click handler
                $(document).off('click', '#addFamilyBtn').on("click", "#addFamilyBtn", function() {
                    let modal = $(this).closest('.modal');
                    let familyCountInput = $modal.find("#family_count");
                    let $container = $modal.find("#familyFieldsContainer");
                    let familyCount = parseInt(familyCountInput.val()) || 0;

                    if (familyCount <= 0) {
                        $container.empty().html("<p>Please enter a valid number greater than 0.</p>");
                        return;
                    }

                    let existingFields = $container.find(".family-member").length;
                    if (familyCount > existingFields) {
                        for (let i = existingFields + 1; i <= familyCount; i++) {
                            $container.append(`
                    <div class="row mb-2 family-member" id="member_${i}">
                        <div class="col-md-5">
                            <input type="text" class="form-control" name="family_members[${i}][name]" placeholder="Member Name" required>
                        </div>
                        <div class="col-md-5">
                            <input type="tel" class="form-control" name="family_members[${i}][mobile_no]" placeholder="Member Mobile Number" required>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger btn-sm remove-member" data-id="member_${i}">×</button>
                        </div>
                    </div>
                `);
                        }
                    } else if (familyCount < existingFields) {
                        for (let i = existingFields; i > familyCount; i--) {
                            $container.find(`#member_${i}`).remove();
                        }
                    }
                    familyCountInput.val($container.find(".family-member").length);
                });

                // Remove member button handler
                $(document).off('click', '.remove-member').on("click", ".remove-member", function() {
                    let $modal = $(this).closest('.modal');
                    $modal.find(`#${$(this).data("id")}`).remove();
                    $modal.find("#family_count").val($modal.find(".family-member").length);
                });

                // Form submission handler
                $('#addMemberForm').off('submit').on('submit', function(e) {
                    e.preventDefault();

                    // Basic form validation
                    let $form = $(this);
                    if (!$form[0].checkValidity()) {
                        $form[0].reportValidity();
                        return;
                    }

                    // Get form data
                    let formData = $form.serializeArray();
                    let dataToSend = {
                        memberid: $('#memberId').val(),
                        family_count: $('#family_count').val(), // Explicitly add family_count here
                        family_members: []
                    };

                    // Process family members data
                    formData.forEach(item => {
                        let match = item.name.match(/family_members\[(\d+)\]\[(name|mobile_no)\]/);
                        if (match) {
                            let index = parseInt(match[1]);
                            let field = match[2];

                            // Initialize the member data if it doesn't exist
                            if (!dataToSend.family_members[index]) {
                                dataToSend.family_members[index] = {};
                            }
                            dataToSend.family_members[index][field] = item.value;
                        }
                    });

                    // Filter out incomplete entries (e.g., members with missing name or mobile)
                    dataToSend.family_members = dataToSend.family_members.filter(member => member && member.name && member.mobile_no);

                    if (dataToSend.family_members.length === 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Warning',
                            text: 'Please add at least one family member'
                        });
                        return;
                    }

                    // Log dataToSend for debugging purposes
                    console.log(dataToSend);

                    // Send AJAX request
                    $.ajax({
                        url: '../controller/invites/add-family-members.php',
                        type: 'POST',
                        data: JSON.stringify(dataToSend),
                        contentType: 'application/json',
                        dataType: 'json',
                        success: function(response) {
                            if (response.status === 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: 'Family members added successfully!',
                                    timer: 2000,
                                    timerProgressBar: true,
                                    showConfirmButton: false
                                }).then(() => {
                                    $modal.modal('hide');
                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: response.message || 'Failed to add family members'
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'An error occurred while adding family members: ' + error
                            });
                        }
                    });
                });
            });



            $('#selectAll').off('click').on('click', function() {
                $('.row-check').prop('checked', this.checked).trigger('change');
            });

            function updateInviteButton() {
                let checkedCount = $('.row-check:checked').length;
                $('#inviteButton').prop('disabled', checkedCount === 0);
            }

            $('#inviteButton').off('click').on('click', function() {
                let selectedEventId = $('#eventSelect').val();
                if (!selectedEventId) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Event Selected',
                        text: 'Please select an event first!',
                        timer: 2000,
                        timerProgressBar: true,
                        showConfirmButton: false
                    });
                    return;
                }

                let invites = [];
                $('.row-check:checked').each(function() {
                    let row = table.row($(this).closest('tr'));
                    let rowData = row.data();
                    let rowIndex = row.index();

                    invites.push({
                        event_id: selectedEventId,
                        member_id: rowData.id,
                        family_member_id: null
                    });

                    $(`.family-table[data-row="${rowIndex}"] .family-check:checked`).each(function() {
                        let familyMemberId = $(this).data('family-id');
                        invites.push({
                            event_id: selectedEventId,
                            member_id: rowData.id,
                            family_member_id: familyMemberId
                        });
                    });
                });

                if (invites.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Selection',
                        text: 'No members selected to invite!',
                        timer: 2000,
                        timerProgressBar: true,
                        showConfirmButton: false
                    });
                    return;
                }

                $.ajax({
                    url: '../controller/invites/invited-members.php',
                    type: 'POST',
                    data: {
                        invites: JSON.stringify(invites)
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: 'Invites sent to ' + invites.length + ' records successfully!',
                                timer: 2000,
                                timerProgressBar: true,
                                showConfirmButton: false
                            }).then(() => location.reload());
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Failed',
                                text: 'Failed to send invites: ' + (response.message || 'Unknown error'),
                                timer: 2000,
                                timerProgressBar: true,
                                showConfirmButton: false
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An error occurred while sending invites.',
                            timer: 2000,
                            timerProgressBar: true,
                            showConfirmButton: false
                        });
                    }
                });
            });
        }

        loadEvents();
        loadMembers();
    });
</script>