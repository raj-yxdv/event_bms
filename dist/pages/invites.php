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
</main>

<?php include 'layout/footer.php'; ?>

<script>
    $(document).ready(function() {
        // Fetch data from server

        function loadEvents() {
            $.ajax({
                url: '../controller/event/get-events.php',
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    if (response.data) {
                        console.log("response", response);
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

        // Populate event dropdown with formatted dates
        function populateEventDropdown(events) {
            let $select = $('#eventSelect');
            $select.empty();
            $select.append('<option value="">Select an Event</option>');

            const today = new Date();
            today.setHours(0, 0, 0, 0); 
            events.sort((a, b) => new Date(b.start_date) - new Date(a.start_date));

            events.forEach(event => {
                const eventDate = new Date(event.start_date);
                eventDate.setHours(0, 0, 0, 0);

                if (eventDate >= today) {
                    // Format date
                    const formattedDate = eventDate.toLocaleDateString('en-US', {
                        year: 'numeric',
                        month: 'short',
                        day: 'numeric'
                    });

                    const displayText = `${event.event_name} - ${formattedDate}`;
                    $select.append(`<option value="${event.id}">${displayText}</option>`);
                }
            });
        }

        function loadMembers() {
            $.ajax({
                url: '../controller/invites/get-all-members-data.php',
                type: 'POST',
                data: {
                    id: 'all'
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        let processedData = processMemberData(response.data);
                        initializeTable(processedData);
                    } else {
                        console.error('Error fetching data:', response.message);
                        initializeTable([]);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error:', error);
                    initializeTable([]);
                }
            });
        }

        // Process raw member data into the required format
        function processMemberData(rawData) {
            let membersMap = new Map();

            rawData.forEach(row => {
                if (!membersMap.has(row.id)) {
                    let fullName = [row.first_name, row.middle_name, row.last_name]
                        .filter(Boolean)
                        .join(' ');

                    let fullAddress = [row.address_1, row.address_2, row.road, row.landmark, row.city_name, row.state, row.pincode]
                        .filter(Boolean)
                        .join(', ');

                    membersMap.set(row.id, {
                        id: row.id,
                        contact_name: fullName,
                        contact_no: row.mobile_1 || row.contact_1 || '',
                        address: fullAddress,
                        category: row.category || 'N/A',
                        subcategory: row.sub_cat_name || 'N/A',
                        family_members: []
                    });
                }

                if (row.family_member_id) {
                    membersMap.get(row.id).family_members.push({
                        id: row.family_member_id,
                        name: row.family_member_name,
                        contact: row.family_member_mobile_no
                    });
                }
            });

            return Array.from(membersMap.values());
        }
        // Initialize DataTable with data
        function initializeTable(data) {
            var table = $('#inviteMemberTable').DataTable({
                "data": data,
                "columns": [{
                        "data": null,
                        "orderable": false,
                        "render": function(data, type, row) {
                            return '<input type="checkbox" class="row-check" data-id="' + row.id + '">';
                        }
                    },
                    {
                        "data": null,
                        "render": function(data, type, row, meta) {
                            return meta.row + 1; // This creates a sequential number starting from 1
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

        // Setup table events
        function setupTableEvents(table) {
            function formatFamilyMembers(data, rowIndex) {
                let html = '<table class="table table-bordered family-table" style="margin-left:50px;" data-row="' + rowIndex + '">';
                html += '<thead><tr><th><input type="checkbox" class="select-all-family" checked></th><th>Family Member Name</th><th>Contact</th></tr></thead><tbody>';

                if (data.family_members && data.family_members.length > 0) {
                    data.family_members.forEach(function(member, index) {
                        html += `<tr>
                    <td><input type="checkbox" class="family-check" data-row="${rowIndex}" data-index="${index}" data-family-id="${member.id}" checked></td>
                    <td>${member.name}</td>
                    <td>${member.contact}</td>
                </tr>`;
                    });
                } else {
                    html += '<tr><td colspan="3">No family members available</td></tr>';
                }

                html += '</tbody></table>';
                return html;
            }

            $('#inviteMemberTable tbody').on('change', '.row-check', function() {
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
            });

            $(document).on('change', '.select-all-family', function() {
                let table = $(this).closest('.family-table');
                table.find('.family-check').prop('checked', this.checked);
                updateInviteButton();
            });

            $(document).on('change', '.family-check', function() {
                let table = $(this).closest('.family-table');
                let allChecked = table.find('.family-check').length === table.find('.family-check:checked').length;
                table.find('.select-all-family').prop('checked', allChecked);
                updateInviteButton();
            });

            $('#selectAll').on('click', function() {
                let isChecked = this.checked;
                $('.row-check').prop('checked', isChecked).trigger('change');
            });

            function updateInviteButton() {
                let checkedCount = $('.row-check:checked').length;
                $('#inviteButton').prop('disabled', checkedCount === 0);
            }

            $('#inviteButton').on('click', function() {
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

                    // Add the main member invite
                    invites.push({
                        event_id: selectedEventId,
                        member_id: rowData.id,
                        family_member_id: null
                    });

                    // Add family member invites if selected
                    $(`.family-table[data-row="${rowIndex}"] .family-check:checked`).each(function() {
                        let familyIndex = $(this).data('index');
                        let familyMember = rowData.family_members[familyIndex];
                        invites.push({
                            event_id: selectedEventId,
                            member_id: rowData.id,
                            family_member_id: familyMember.id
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

                // Send the invites to the server
                $.ajax({
                    url: '../controller/invites/invited-members.php',
                    type: 'POST',
                    data: {
                        invites: JSON.stringify(invites)
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            console.log('Invites inserted:', invites);
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: 'Invites sent to ' + invites.length + ' records successfully!',
                                timer: 2000,
                                timerProgressBar: true,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            console.error('Error inserting invites:', response.message);
                            Swal.fire({
                                icon: 'error',
                                title: 'Failed',
                                text: 'Failed to send invites: ' + response.message,
                                timer: 2000,
                                timerProgressBar: true,
                                showConfirmButton: false
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX error:', error);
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