<?php include 'layout/header.php'; ?>

<!-- Ensure Font Awesome is included -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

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
            <select id="eventSelect" class="form-select">
                <option value="">Select an Event</option>
            </select>
        </div>
    </div>
    <div class="text-end mt-3">
        <button id="inviteButton" class="btn btn-primary" disabled>Add Invites</button>
    </div>
    <div class="row mb-3">
        <div class="col-md-12">
            <div id="noEventMessage" class="alert alert-info" style="display: none; background-color: transparent; text-align: center; border: none; color: black;">
                Please select an event to invite members.
            </div>
        </div>
    </div>

    <div class="table-responsive" id="tableContainer" style="display: none;">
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
        let memberTable;
        let invitedMembers = new Set(); // Tracks member IDs from invited_members table
        let invitedFamilyMembers = new Set(); // Tracks family member IDs from invited_members table

        function updateVisibility(hasEventSelected) {
            if (hasEventSelected) {
                $('#tableContainer').show();
                $('#inviteButton').show();
                $('#noEventMessage').hide();
            } else {
                $('#tableContainer').hide();
                $('#inviteButton').hide();
                $('#noEventMessage').show();
            }
        }

        function updateInviteButton() {
            let checkedCount = $('.row-check:checked').length;
            $('#inviteButton').prop('disabled', checkedCount === 0);
        }

        function formatFamilyMembers(data, rowIndex) {
            if (!data || !data.family_members) {
                data.family_members = [];
            }

            let html = '<table class="table table-bordered family-table" style="margin-left:50px;" data-row="' + rowIndex + '">';
            html += '<thead><tr><th><input type="checkbox" class="select-all-family" checked></th><th>Family Member Name</th><th>Contact</th></tr></thead>';
            html += '<tbody>';

            if (data.family_members.length > 0) {
                data.family_members.forEach(function(member) {
                    // No tick mark logic for family members
                    html += `<tr>
                <td><input type="checkbox" class="family-check" data-family-id="${member.id}" checked></td>
                <td>${member.name}</td> <!-- No tick mark here -->
                <td>${member.contact}</td>
            </tr>`;
                });
            } else {
                html += `<tr>
            <td colspan="3">
                <div class="d-flex justify-content-between align-items-center">
                    <span>No family members available</span>
                    <button class="btn btn-primary add-family-member" data-member-id="${data.id}">Add Member</button>                        
                </div>
            </td>
        </tr>`;
            }
            html += '</tbody></table>';
            return html;
        }

        function loadEvents() {
            console.log("loadEvents called");
            $.ajax({
                url: '../controller/event/get-events.php',
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    if (response.data) {
                        const currentDate = new Date();
                        currentDate.setHours(0, 0, 0, 0);

                        const activeEvents = response.data.filter(event => {
                            const eventDate = new Date(event.start_date);
                            return eventDate >= currentDate;
                        });

                        populateEventDropdown(activeEvents);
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
            $select.empty().append('<option value="">Select an Event</option>');
            events.forEach(event => {
                let eventDate = new Date(event.start_date);
                let formattedDate = eventDate.toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric'
                });
                $select.append(`<option value="${event.id}">${event.event_name} - ${formattedDate}</option>`);
            });
        }

        function loadMembers(callback) {
            const selectedEventId = $('#eventSelect').val();

            if (!selectedEventId) {
                updateVisibility(false);
                $('#tableContainer').hide();
                if (memberTable) {
                    memberTable.clear().draw();
                }
                if (callback) callback();
                return;
            }
            updateVisibility(true);

            $('#tableContainer').show();
            $('#inviteMemberTable').addClass('loading');
            $.ajax({
                url: '../controller/invites/get-all-members-data.php',
                type: 'POST',
                data: {
                    id: 'all',
                    event_id: selectedEventId
                },
                dataType: 'json',
                success: function(response) {
                    $('#inviteMemberTable').removeClass('loading');
                    if (response.status === 'success' && response.data) {
                        invitedMembers.clear();
                        invitedFamilyMembers.clear();

                        console.log('Server Response:', response);

                        // Process the checked field from the response
                        response.data.forEach(member => {
                            if (member.checked === "true" || member.checked === true) {
                                invitedMembers.add(String(member.id));
                                console.log(`Added member_id to invited from checked field: ${member.id}`);
                            }
                            if (member.family_member_id && (member.checked === "true" || member.checked === true)) {
                                invitedFamilyMembers.add(String(member.family_member_id));
                                console.log(`Added family_member_id to invited from checked field: ${member.family_member_id}`);
                            }
                        });

                        console.log('Invited Members Set:', Array.from(invitedMembers));
                        console.log('Invited Family Members Set:', Array.from(invitedFamilyMembers));

                        let processedData = processMemberData(response.data);
                        if (!memberTable) {
                            memberTable = initializeTable(processedData);
                        } else {
                            memberTable.clear().rows.add(processedData).draw(false);
                            attachSelectAllEvent();
                        }
                        if (callback) callback();
                    } else {
                        console.error('Error fetching data:', response.message);
                        if (!memberTable) {
                            memberTable = initializeTable([]);
                        }
                    }
                },
                error: function(xhr, status, error) {
                    $('#inviteMemberTable').removeClass('loading');
                    console.error('AJAX error:', error);
                    if (!memberTable) {
                        memberTable = initializeTable([]);
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Network Error',
                        text: 'Failed to load members. Please try again.'
                    });
                }
            });
        }

        function updateMemberRow(memberId, newFamilyMembers = null) {
            console.log('Updating member row for ID:', memberId, 'with family members:', newFamilyMembers);
            let row = memberTable.row(function(idx, data) {
                return String(data.id) === String(memberId);
            });

            if (!row.any()) {
                console.error('Row not found for member ID:', memberId, 'Reloading table data');
                loadMembers(function() {
                    let reloadedRow = memberTable.row(function(idx, data) {
                        return String(data.id) === String(memberId);
                    });
                    if (reloadedRow.any()) {
                        let rowData = reloadedRow.data();
                        let wasChecked = $('.row-check[data-id="' + memberId + '"]').is(':checked');
                        rowData.family_members = newFamilyMembers;
                        console.log('Updated row data after reload:', rowData);
                        reloadedRow.data(rowData);
                        if (wasChecked) {
                            $('.row-check[data-id="' + memberId + '"]').prop('checked', true);
                            if (reloadedRow.child.isShown()) {
                                reloadedRow.child(formatFamilyMembers(rowData, reloadedRow.index())).show();
                                attachFamilyTableEvents(reloadedRow.node());
                            } else {
                                reloadedRow.child(formatFamilyMembers(rowData, reloadedRow.index())).show();
                                attachFamilyTableEvents(reloadedRow.node());
                            }
                        }
                    } else {
                        console.error('Row still not found after reload for member ID:', memberId);
                    }
                });
                return;
            }

            let rowData = row.data();
            console.log('Current row data before update:', rowData);

            if (newFamilyMembers) {
                let wasChecked = $('.row-check[data-id="' + memberId + '"]').is(':checked');
                rowData.family_members = newFamilyMembers;
                console.log('Updated row data with new family members:', rowData);
                row.data(rowData);

                $('.row-check[data-id="' + memberId + '"]').prop('checked', wasChecked);
                if (wasChecked) {
                    if (row.child.isShown()) {
                        console.log('Refreshing child table with new data');
                        row.child(formatFamilyMembers(rowData, row.index())).show();
                        attachFamilyTableEvents(row.node());
                    } else {
                        console.log('Showing child table for checked row');
                        row.child(formatFamilyMembers(rowData, row.index())).show();
                        attachFamilyTableEvents(row.node());
                    }
                }
            }
        }

        function processMemberData(rawData) {
            const members = {};
            rawData.forEach(row => {
                if (!members[row.id]) {
                    let fullName = [row.first_name, row.middle_name, row.last_name].filter(Boolean).join(' ');
                    let fullAddress = [row.address_1, row.address_2, row.road, row.landmark, row.city_name, row.state, row.pincode].filter(Boolean).join(', ');

                    members[row.id] = {
                        id: String(row.id),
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
                        id: String(row.family_member_id),
                        name: row.family_member_name,
                        contact: row.family_member_mobile_no
                    });
                }
            });
            return Object.values(members);
        }

        function initializeTable(data) {
            let table = $('#inviteMemberTable').DataTable({
                "data": data,
                "columns": [{
                        "data": null,
                        "orderable": false,
                        "render": function(data) {
                            let isInvited = invitedMembers.has(String(data.id));
                            let invitedMark = isInvited ? '<i class="fas fa-check text-success me-2"></i>' : ''; // Tick mark for invited main members
                            console.log(`Member ${data.id}: isInvited=${isInvited}`);
                            return data ? `<input type="checkbox" class="row-check" data-id="${data.id}">` : '';
                        }
                    },
                    {
                        "data": null,
                        "render": function(data, type, row, meta) {
                            return data ? (meta.row + 1) : '';
                        }
                    },
                    {
                        "data": null,
                        "render": function(data) {
                            let isInvited = invitedMembers.has(String(data.id));
                            let invitedMark = isInvited ? '<i class="fas fa-check text-success me-2"></i>' : ''; // Tick mark for invited main members
                            return invitedMark + data.contact_name;
                        }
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
                    "emptyTable": "All Familys and members are alredy invited"
                },
                "destroy": true,
                "pageLength": 100,
                "lengthMenu": [100, 300, 500, 1000]
            });

            setupTableEvents(table);
            attachSelectAllEvent();
            return table;
        }

        function attachSelectAllEvent() {
            $('#selectAll').off('change').on('change', function() {
                let isChecked = this.checked;
                $('.row-check:visible').prop('checked', isChecked).trigger('change');
                updateInviteButton();
            });
        }

        function attachFamilyTableEvents(rowNode) {
            let $familyTable = $(rowNode).find('.family-table');
            $familyTable.find('.select-all-family').off('change').on('change', function(e) {
                let table = $(this).closest('.family-table');
                table.find('.family-check').prop('checked', this.checked);
                updateInviteButton();
            });

            $familyTable.find('.family-check').off('change').on('change', function(e) {
                let table = $(this).closest('.family-table');
                let allChecked = table.find('.family-check').length === table.find('.family-check:checked').length;
                table.find('.select-all-family').prop('checked', allChecked);
                updateInviteButton();
            });
        }

        function setupTableEvents(table) {
            $('#inviteMemberTable tbody').off('change', '.row-check').on('change', '.row-check', function(e) {
                let tr = $(this).closest('tr');
                let row = table.row(tr);
                let rowData = row.data();

                if ($(this).is(':checked')) {
                    if (row.child.isShown()) {
                        row.child.hide();
                    } else {
                        row.child(formatFamilyMembers(rowData, row.index())).show();
                        attachFamilyTableEvents(row.node());
                    }
                } else {
                    row.child.hide();
                }
                updateInviteButton();
            });

            $(document).off('click', '.add-family-member').on('click', '.add-family-member', function(e) {
                e.preventDefault();
                const memberId = $(this).data('member-id');
                const $modal = $("#addMemberModal");

                $modal.modal("show");
                $modal.find('#memberId').val(memberId);
                $modal.find('#addMemberForm')[0].reset();
                $modal.find('#familyFieldsContainer').empty();
                $modal.find('#family_count').val('0');

                $('#addFamilyBtn').off('click').on('click', function() {
                    let $container = $modal.find("#familyFieldsContainer");
                    let familyCount = parseInt($modal.find("#family_count").val()) || 0;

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
                    $modal.find("#family_count").val($container.find(".family-member").length);
                });

                $modal.off('click', '.remove-member').on('click', '.remove-member', function() {
                    let $row = $(this).closest('.family-member');
                    let id = $(this).data('id');
                    $modal.find(`#${id}`).remove();
                    let remainingCount = $modal.find(".family-member").length;
                    $modal.find("#family_count").val(remainingCount);
                });

                $('#addMemberForm').off('submit').on('submit', function(e) {
                    e.preventDefault();

                    let $form = $(this);
                    if (!$form[0].checkValidity()) {
                        $form[0].reportValidity();
                        return;
                    }

                    let formData = $form.serializeArray();
                    let dataToSend = {
                        memberid: $('#memberId').val(),
                        family_count: $('#family_count').val(),
                        family_members: []
                    };

                    formData.forEach(item => {
                        let match = item.name.match(/family_members\[(\d+)\]\[(name|mobile_no)\]/);
                        if (match) {
                            let index = parseInt(match[1]);
                            let field = match[2];
                            if (!dataToSend.family_members[index]) {
                                dataToSend.family_members[index] = {};
                            }
                            dataToSend.family_members[index][field] = item.value;
                        }
                    });

                    dataToSend.family_members = dataToSend.family_members.filter(member => member && member.name && member.mobile_no);

                    if (dataToSend.family_members.length === 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Warning',
                            text: 'Please add at least one family member'
                        });
                        return;
                    }

                    $.ajax({
                        url: '../controller/invites/add-family-members.php',
                        type: 'POST',
                        data: JSON.stringify(dataToSend),
                        contentType: 'application/json',
                        dataType: 'json',
                        success: function(response) {
                            console.log('Server response:', response);
                            if (response.status === 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: 'Family members added successfully!',
                                    timer: 2000,
                                    timerProgressBar: true,
                                    showConfirmButton: false
                                });
                                $('#addMemberModal').modal('hide');
                                updateMemberRow(dataToSend.memberid, response.family_members || []);
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: response.message || 'Failed to add family members'
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('AJAX error adding family members:', error);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'An error occurred while adding family members: ' + error
                            });
                        }
                    });
                });
            });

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
                    invitedMembers.add(String(rowData.id));

                    $(`.family-table[data-row="${rowIndex}"] .family-check:checked`).each(function() {
                        let familyMemberId = $(this).data('family-id');
                        invites.push({
                            event_id: selectedEventId,
                            member_id: rowData.id,
                            family_member_id: familyMemberId
                        });
                        invitedFamilyMembers.add(String(familyMemberId));
                        console.log(`Added family_member_id ${familyMemberId} to invites`);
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
                            });
                            $('#selectAll').prop('checked', false);
                            $('.row-check').prop('checked', false);
                            table.rows().every(function() {
                                if (this.child.isShown()) {
                                    this.child.hide();
                                }
                            });
                            loadMembers();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Failed',
                                text: 'Failed to send invites: ' + (response.message || 'Unknown error')
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An error occurred while sending invites.'
                        });
                    }
                });
            });
        }

        $('#eventSelect').on('change', function() {
            loadMembers();
        });

        loadEvents();
        loadMembers();
    });
</script>