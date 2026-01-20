<?php include 'layout/header.php'; ?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class=" row">
                <div class="col-sm-6">
                    <h1 class="mb-0 mx-3">Event</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item" style="color: #000000 !important;">
                            <a href="index.php" style="color: #000000 !important; text-decoration: none;">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Events </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div id="alertContainer"></div>
    <div class="D-flex">
        <button type="button" class="btn btn-primary mx-3 mt-3 btn-sm" data-bs-toggle="modal" data-bs-target="#addEventModal">
            <i class="bi bi-plus-lg"></i> Add
        </button>
    </div>

    <div class="container mt-4">
        <table class="table table-bordered" id="eventTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Event Name</th>
                    <th>Event Place</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <td>Action</td>
                </tr>
            </thead>
            <tbody id="eventTableBody">
                <!-- Events will be loaded here dynamically -->
            </tbody>
        </table>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="addEventModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="addEventModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEventModalLabel">Add Event</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php include('forms/event-form.php'); ?>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editEventModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="editEventModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editEventModalLabel">Edit Event</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php include('forms/event-form.php'); ?>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="eventModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="eventModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Event Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="modal-header">
                        <h5 class="modal-title">Invites Members Details</h5>
                        <button id="downloadSelected" class="btn btn-primary text-end" disabled><i class="fa fa-download"></i></button>
                    </div>
                    <div class="table-responsive">
                        <table id="invitedMembersTable" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="selectAll"></th>
                                    <th>ID</th>
                                    <th>Contact Name</th>
                                    <th>Contact No</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data will be inserted via AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <!-- Add more buttons if needed -->
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'layout/footer.php'; ?>
<script>
    $(document).ready(function() {
        var $startDate = $("#eventStartDate");
        var $endDate = $("#eventEndDate");
        var invitedMembersTable;

        // Function to attach date validation to start and end date inputs
        function attachDateValidation($startInput, $endInput) {
            $startInput.on("change", function() {
                var today = new Date().toISOString().split('T')[0]; // Get today's date in YYYY-MM-DD format
                if ($startInput.val() < today) {
                    Swal.fire({
                        title: "Invalid Date!",
                        text: "Start date cannot be earlier than today's date!",
                        icon: "warning"
                    });
                    $startInput.val($startInput.data('original-value') || ''); // Restore original value if invalid
                } else {
                    $startInput.data('original-value', $startInput.val()); // Update original value if valid
                }
            });

            $endInput.on("change", function() {
                if ($endInput.val() < $startInput.val()) {
                    Swal.fire({
                        title: "Invalid Date!",
                        text: "End date cannot be before the start date!",
                        icon: "warning"
                    });
                    $endInput.val($endInput.data('original-value') || ''); // Restore original value if invalid
                } else {
                    $endInput.data('original-value', $endInput.val()); // Update original value if valid
                }
            });
        }

        // Attach validation to add modal inputs initially
        attachDateValidation($startDate, $endDate);

        // Reattach validation and handle past dates when edit modal is shown
        $('#editEventModal').on('show.bs.modal', function() {
            var $editStartDate = $('#editEventModal #eventStartDate');
            var $editEndDate = $('#editEventModal #eventEndDate');

            // Store original values when modal opens
            $editStartDate.data('original-value', $editStartDate.val());
            $editEndDate.data('original-value', $editEndDate.val());

            // Remove any previous listeners to avoid duplicates
            $editStartDate.off("change");
            $editEndDate.off("change");

            // Attach validation to edit modal inputs
            attachDateValidation($editStartDate, $editEndDate);

            // Check if event start date is in the past and disable fields if so
            var today = new Date().toISOString().split('T')[0];
            var startDateValue = $editStartDate.val();
            if (startDateValue && startDateValue < today) {
                $editStartDate.prop('disabled', true);
                $editEndDate.prop('disabled', true);
                // Swal.fire({
                //     title: "Event Date Passed!",
                //     text: "The event start date is in the past, so date fields are disabled.",
                //     icon: "info"
                // });
            } else {
                $editStartDate.prop('disabled', false);
                $editEndDate.prop('disabled', false);
            }

            $('#updateEventButton').show();
            $('#addEventButton').hide();
        });

        $('#addEventModal').on('show.bs.modal', function() {
            $('#updateEventButton').hide();
            $('#addEventButton').show();
        });

        // Initialize Events DataTable
        var eventTable = $('#eventTable').DataTable({
            ajax: {
                url: "<?= CONTROLLER_URL?>/event/get-events.php",
                type: "GET",
                dataType: "json",
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", xhr.responseText);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to load events. Please try again.',
                    });
                }
            },
            columns: [{
                    data: null,
                    render: (data, type, row, meta) => {
                        // meta.row + 1
                        const startDate = row.start_date.split(' ')[0];
                        const today = moment().format('YYYY-MM-DD');
                        const isPast = startDate < today;
                        
                        return `<span ${isPast ? 'class="text-muted"' : ''}>${meta.row + 1}</span>`;
                    }
                },
                {
                    data: "event_name",
                    render: (data, type, row) => {
                        // Check if past event using start_date
                        const startDate = row.start_date.split(' ')[0];
                        const today = moment().format('YYYY-MM-DD');
                        const isPast = startDate < today;
                        
                        return `<span class="event-invites ${isPast ? 'text-muted' : ''}" data-id="${row.id}" data-bs-toggle="modal" data-bs-target="#eventModal" style="cursor: pointer;">${data}</span>${isPast ? ' <span class="badge bg-secondary">Past</span>' : ''}`;
                    }
                },
                {
                    data: "event_place",
                    render: (data, type, row) => {
                        // Check if past event using start_date
                        const startDate = row.start_date.split(' ')[0];
                        const today = moment().format('YYYY-MM-DD');
                        const isPast = startDate < today;
                        
                        return `<span ${isPast ? 'class="text-muted"' : ''}>${data}</span>`;
                    }
                },
                {
                    data: "start_date",
                    render: (data, type, row) => {
                        const startDate = data.split(' ')[0];
                        const today = moment().format('YYYY-MM-DD');
                        const formattedDate = moment(data).format("DD-MM-YYYY");
                        const isPast = startDate < today;
                        return `<span ${isPast ? 'class="text-muted"' : ''}>${formattedDate}</span>${isPast ? ' <span class="badge bg-secondary"></span>' : ''}`;
                    }
                },
                {
                    data: "end_date",
                    render: (data, type, row) => {
                        const startDate = data.split(' ')[0];
                        const today = moment().format('YYYY-MM-DD');
                        const formattedDate = moment(data).format("DD-MM-YYYY");
                        const isPast = startDate < today;
                        return `<span ${isPast ? 'class="text-muted"' : ''}>${formattedDate}</span>${isPast ? ' <span class="badge bg-secondary"></span>' : ''}`;
                    }
                },
                {
                    data: null,
                    render: (data, type, row) => {
                        // Extract date part (assuming start_date is 'YYYY-MM-DD HH:MM:SS')
                        const startDate = row.start_date.split(' ')[0];
                        const today = moment().format('YYYY-MM-DD');  // e.g., "2025-10-01"
                        const isPastEvent = startDate < today;

                        let actions = `
                            <button class="btn btn-danger delete-btn btn-sm" data-id="${row.id}">
                                <i class="fa fa-trash"></i>
                            </button>
                        `;

                        if (!isPastEvent) {
                            // Show edit and radio only for future/today events
                            actions = `
                                <button class="btn btn-warning edit-btn btn-sm" data-id="${row.id}" data-event_name="${row.event_name}" data-event_place="${row.event_place}" data-start_date="${row.start_date}" data-end_date="${row.end_date}">
                                    <i class="fa fa-edit"></i>
                                </button>
                                ${actions}  <!-- Append delete after edit -->
                                <input type="radio" name="eventSelect" class="event-radio ms-2" data-id="${row.id}" title="Set Default" style="vertical-align: middle;" ${row.is_active == "YES" ? 'checked' : ''}>
                            `;
                        }

                        return actions;
                    }
                }
            ],
            responsive: true,
            processing: true,
            language: {
                emptyTable: "No events found",
                lengthMenu: "Show _MENU_ entries"
            }
        });

        // Handle radio button selection
        $('#eventTable').on('change', '.event-radio', function() {
            if (this.checked) { // Only proceed if the radio button is checked
                const eventId = $(this).data('id');
                const value = "YES";

                // AJAX request to send the "YES" value
                $.ajax({
                    url: "<?= CONTROLLER_URL?>/event/set-default-event.php",
                    type: "POST",
                    data: {
                        event_id: eventId,
                        is_default: value
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.status === "success") {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: 'Event set as default successfully!',
                                timer: 2000,
                                timerProgressBar: true
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message || 'Failed to set event as default.',
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An error occurred while setting the default event. Please try again.',
                        });
                    }
                });
            }
        });
        // Handle invited members modal
        $('#eventTable').on('click', '.event-invites', function() {
            var eventId = $(this).data('id');

            if ($.fn.DataTable.isDataTable('#invitedMembersTable')) {
                $('#invitedMembersTable').DataTable().destroy();
                $('#invitedMembersTable tbody').empty();
            }
            $.ajax({
                url: "<?= CONTROLLER_URL?>/invites/get-invited-members.php",
                method: "POST",
                data: {
                    event_id: eventId
                },
                dataType: "json",
                success: function(data) {
                    // console.log("Received Data:", JSON.stringify(data, null, 2));

                    var counter = 1;
                    invitedMembersTable = $('#invitedMembersTable').DataTable({
                        data: data,
                        columns: [{
                                data: null,
                                orderable: false,
                                render: (data, type, row) => `<input type="checkbox" class="row-check" data-id="${row.id || counter}">`
                            },
                            {
                                data: null,
                                render: () => counter++
                            },
                            {
                                data: "contact_name",
                                defaultContent: "N/A"
                            },
                            {
                                data: "contact_no",
                                defaultContent: "N/A"
                            },
                            {
                                data: null,
                                orderable: false,
                                render: () => '<button class="download-member btn btn-sm btn-primary"><i class="fa fa-download"></i></button>'
                            }
                        ],
                        order: [
                            [1, 'asc']
                        ],
                        responsive: true,
                        language: {
                            emptyTable: "No data available"
                        }
                    });

                    function formatFamilyMembers(data) {
                        let html = '<table class="table table-bordered" style="margin-left:50px;">';
                        html += '<thead><tr><th><input type="checkbox" class="family-select-all"></th><th>Name</th><th>Contact</th><th>Action</th></tr></thead><tbody>';
                        if (data && data.family_members && Array.isArray(data.family_members) && data.family_members.length > 0) {
                            data.family_members.forEach((member, index) => {
                                html += `<tr>
                    <td><input type="checkbox" class="family-check" data-id="${index}"></td>
                    <td>${member.name || 'N/A'}</td>
                    <td>${member.contact || 'N/A'}</td>
                    <td><button class="download-family-member btn btn-sm btn-primary" data-index="${index}"><i class="fa fa-download"></i></button></td>
                </tr>`;
                            });
                        } else {
                            html += '<tr><td colspan="4">No family members available</td></tr>';
                        }
                        html += '</tbody></table>';
                        return html;
                    }

                    function updateDownloadButtonState() {
                        const anyChecked = $('#invitedMembersTable').find('.row-check:checked, .family-check:checked').length > 0;
                        $('#downloadSelected').prop('disabled', !anyChecked);
                    }

                    $('#invitedMembersTable').off('change', '.row-check').on('change', '.row-check', function() {
                        const $tr = $(this).closest('tr');
                        const row = invitedMembersTable.row($tr);
                        const rowData = row.data();
                        if ($(this).is(':checked')) {
                            if (!row.child.isShown() && rowData) {
                                row.child(formatFamilyMembers(rowData)).show();
                                $tr.next().find('.family-select-all').on('change', function() {
                                    $(this).closest('table').find('.family-check').prop('checked', $(this).prop('checked'));
                                    updateDownloadButtonState();
                                });
                                $tr.next().find('.family-check').on('change', function() {
                                    const allChecked = $tr.next().find('.family-check').length === $tr.next().find('.family-check:checked').length;
                                    $tr.next().find('.family-select-all').prop('checked', allChecked);
                                    updateDownloadButtonState();
                                });
                            }
                        } else {
                            row.child.hide();
                        }
                        updateDownloadButtonState();
                    });

                    $('#invitedMembersTable').off('click', '.download-member').on('click', '.download-member', function(e) {
                        e.preventDefault();
                        // console.log('Primary member download button clicked - Count:', $(this).data('clickCount') || 1);
                        $(this).data('clickCount', ($(this).data('clickCount') || 0) + 1);

                        const rowData = invitedMembersTable.row($(this).closest('tr')).data();
                        const childRow = $(this).closest('tr').next();
                        let selectedFamilyMembers = rowData?.family_members || [];
                        if (childRow.hasClass('child')) {
                            const checkedBoxes = childRow.find('.family-check:checked');
                            if (checkedBoxes.length > 0) {
                                selectedFamilyMembers = [];
                                checkedBoxes.each(function() {
                                    const index = $(this).data('id');
                                    if (rowData.family_members && rowData.family_members[index]) {
                                        selectedFamilyMembers.push(rowData.family_members[index]);
                                    }
                                });
                            }
                        }
                        const memberData = {
                            name: rowData?.contact_name || 'N/A',
                            contact_no: rowData?.contact_no || 'N/A',
                            family_members: selectedFamilyMembers
                        };
                        downloadPDF(memberData, `${rowData?.contact_name || 'Unknown'}_data.pdf`);
                    });

                    $('#invitedMembersTable').off('click', '.download-family-member').on('click', '.download-family-member', function(e) {
                        e.preventDefault();
                        // console.log('Family member download button clicked - Count:', $(this).data('clickCount') || 1);
                        $(this).data('clickCount', ($(this).data('clickCount') || 0) + 1);

                        const $tr = $(this).closest('tr');
                        const familyMemberIndex = $(this).data('index');

                        let parentRow;
                        invitedMembersTable.rows().every(function() {
                            if (this.child.isShown() && this.child().find($tr).length > 0) {
                                parentRow = this;
                                return false;
                            }
                        });

                        const rowData = parentRow ? parentRow.data() : null;

                        // console.log('Parent Row Data:', rowData);
                        // console.log('Family Member Index:', familyMemberIndex);

                        if (rowData && rowData.family_members && rowData.family_members[familyMemberIndex]) {
                            const familyMember = rowData.family_members[familyMemberIndex];
                            const memberData = {
                                name: familyMember.name || 'N/A',
                                contact_no: familyMember.contact || 'N/A',
                                primary_member: rowData.contact_name || 'N/A'
                            };
                            // console.log('PDF Data:', memberData);
                            downloadPDF(
                                memberData,
                                `${familyMember.name || 'Unknown Family Member'}.pdf`
                            );
                        } else {
                            console.error('Invalid family member data or index');
                        }
                    });

                    function downloadPDF(data, filename) {
                        try {
                            // console.log('Attempting to generate PDF with:', data, 'Filename:', filename);
                            const {
                                jsPDF
                            } = window.jspdf;
                            if (!jsPDF) {
                                throw new Error('jsPDF library not loaded');
                            }
                            const doc = new jsPDF();
                            doc.setFontSize(18);
                            doc.text('Member Data', 14, 20);

                            let y = 30;
                            for (const [key, value] of Object.entries(data)) {
                                doc.setFontSize(12);
                                if (key === 'family_members' && Array.isArray(value)) {
                                    doc.text('Family Members:', 14, y);
                                    y += 10;
                                    value.forEach((member, index) => {
                                        doc.text(`  ${index + 1}. ${member.name || 'N/A'} - ${member.contact || 'N/A'}`, 14, y);
                                        y += 10;
                                    });
                                } else {
                                    doc.text(`${key.replace(/_/g, ' ')}: ${value || 'N/A'}`, 14, y);
                                    y += 10;
                                }
                            }
                            doc.save(filename);
                            // console.log('PDF saved successfully:', filename);

                            Swal.fire({
                                title: "Success!",
                                text: `PDF "${filename}" downloaded successfully!`,
                                icon: "success",
                                timer: 2000,
                                showConfirmButton: false
                            });
                        } catch (error) {
                            console.error('Error generating PDF:', error);
                            Swal.fire({
                                title: "Error!",
                                text: "Failed to download PDF. Please try again.",
                                icon: "error"
                            });
                        }
                    }

                    $('#invitedMembersTable').off('change', '#selectAll').on('change', '#selectAll', function() {
                        const isChecked = $(this).prop('checked');
                        $('#invitedMembersTable tbody input.row-check').prop('checked', isChecked).each(function() {
                            const $tr = $(this).closest('tr');
                            const row = invitedMembersTable.row($tr);
                            const rowData = row.data();

                            if (isChecked && !row.child.isShown() && rowData) {
                                row.child(formatFamilyMembers(rowData)).show();
                                const $childRow = $tr.next();
                                $childRow.find('.family-check').prop('checked', true);
                                $childRow.find('.family-select-all').prop('checked', true);

                                $childRow.find('.family-select-all').off('change').on('change', function() {
                                    $(this).closest('table').find('.family-check').prop('checked', $(this).prop('checked'));
                                    updateDownloadButtonState();
                                });

                                $childRow.find('.family-check').off('change').on('change', function() {
                                    const allChecked = $childRow.find('.family-check').length === $childRow.find('.family-check:checked').length;
                                    $childRow.find('.family-select-all').prop('checked', allChecked);
                                    updateDownloadButtonState();
                                });
                            } else if (!isChecked && row.child.isShown()) {
                                row.child.hide();
                            }
                        });
                        updateDownloadButtonState();
                    });

                    $('#downloadSelected').off('click').on('click', function(e) {
                        e.preventDefault();
                        // console.log('Download selecte/d button clicked');

                        $('#invitedMembersTable .row-check:checked').each(function() {
                            const $tr = $(this).closest('tr');
                            const row = invitedMembersTable.row($tr);
                            const rowData = row.data();

                            // Primary member PDF
                            let selectedFamilyMembers = rowData?.family_members || [];
                            if (row.child.isShown()) {
                                const checkedBoxes = row.child().find('.family-check:checked');
                                if (checkedBoxes.length > 0) {
                                    selectedFamilyMembers = [];
                                    checkedBoxes.each(function() {
                                        const index = $(this).data('id');
                                        if (rowData.family_members && rowData.family_members[index]) {
                                            selectedFamilyMembers.push(rowData.family_members[index]);
                                        }
                                    });
                                }
                            }

                            const memberData = {
                                name: rowData?.contact_name || 'N/A',
                                contact_no: rowData?.contact_no || 'N/A',
                                family_members: selectedFamilyMembers
                            };
                            downloadPDF(memberData, `${rowData?.contact_name || 'Unknown'}_data.pdf`);

                            // Family member PDFs
                            if (row.child.isShown()) {
                                row.child().find('.family-check:checked').each(function() {
                                    const familyMemberIndex = $(this).data('id');
                                    const familyMember = rowData.family_members[familyMemberIndex];
                                    if (familyMember) {
                                        const familyMemberData = {
                                            name: familyMember.name || 'N/A',
                                            contact_no: familyMember.contact || 'N/A',
                                            primary_member: rowData.contact_name || 'N/A'
                                        };
                                        downloadPDF(
                                            familyMemberData,
                                            `${familyMember.name || 'Unknown Family Member'}.pdf`
                                        );
                                    } else {
                                        console.error('Family member not found at index:', familyMemberIndex);
                                    }
                                });
                            }
                        });
                    });

                    updateDownloadButtonState();
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching data:", error);
                    Swal.fire({
                        title: "Error!",
                        text: "Failed to load invited members",
                        icon: "error"
                    });
                }
            });
        });

        // Edit Event Handler
        $('#eventTable').on('click', '.edit-btn', function() {
            var eventId = $(this).data('id');
            var eventName = $(this).data('event_name');
            var eventPlace = $(this).data('event_place');
            var startDate = $(this).data('start_date').split(' ')[0];
            var endDate = $(this).data('end_date').split(' ')[0];

            $('#editEventModal #eventId').val(eventId);
            $('#editEventModal #eventName').val(eventName);
            $('#editEventModal #eventPlace').val(eventPlace);
            $('#editEventModal #eventStartDate').val(startDate);
            $('#editEventModal #eventEndDate').val(endDate);
            $('#editEventModal #updateEventButton').show();
            $('#editEventModal #addEventButton').hide();
            $('#editEventModal').modal('show');
        });

        $('#editEventModal #eventForm').submit(function(e) {
            e.preventDefault(); // This prevents the form from being submitted traditionally.
            $("#editEventModal .invalid-feedback").empty();
            $("#editEventModal .form-control").removeClass("is-invalid");
            var editStartDate = $('#editEventModal #eventStartDate').val();
            var editEndDate = $('#editEventModal #eventEndDate').val();

            // Validate the dates
            if (editEndDate < editStartDate) {
                Swal.fire({
                    title: "Invalid Date!",
                    text: "End date cannot be before the start date!",
                    icon: "warning"
                });
                $('#editEventModal #eventEndDate').val($('#editEventModal #eventEndDate').data('original-value') || '');
                return;
            }

            // AJAX request for updating the event
            $.ajax({
                url: "<?= CONTROLLER_URL?>/event/update-event.php",
                type: "POST", // Ensure the request is sent as POST
                data: $(this).serialize(), // Serialize the form data
                dataType: "json",
                success: function(response) {
                    // console.log(response); // Debugging the response
                    if (response.success) {
                        Swal.fire({
                            title: "Updated!",
                            text: "The event has been updated successfully.",
                            icon: "success",
                            timer: 2000,
                            showConfirmButton: false
                        });
                        $('#editEventModal').modal('hide');
                        eventTable.ajax.reload();
                    } else if (response.errors) {
                        $.each(response.errors, function(field, message) {
                            $("#editEventModal #" + field + "Error").text(message); // Show the error message
                            $("#editEventModal #" + field).addClass(" editEventModal is-invalid"); // Mark the field as invalid
                        });
                    }
                },
                error: function(xhr) {
                    console.error("AJAX Error:", xhr.responseText);
                    Swal.fire({
                        title: "Error!",
                        text: "An error occurred while updating the event.",
                        icon: "error"
                    });
                }
            });
        });


        // Delete Event Handler (unchanged)
        $('#eventTable').on('click', '.delete-btn', function() {
            var eventId = $(this).data('id');
            Swal.fire({
                title: "Are you sure?",
                text: "This action cannot be undone!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "<?= CONTROLLER_URL?>/event/delete-event.php",
                        type: "POST",
                        data: {
                            id: eventId
                        },
                        dataType: "json",
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: "Deleted!",
                                    text: "The event has been deleted.",
                                    icon: "success",
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                                eventTable.ajax.reload();
                            } else {
                                Swal.fire({
                                    title: "Error!",
                                    text: response.message,
                                    icon: "error"
                                });
                            }
                        },
                        error: function(xhr) {
                            console.error("AJAX Error:", xhr.responseText);
                            Swal.fire({
                                title: "Error!",
                                text: "An error occurred while deleting the event.",
                                icon: "error"
                            });
                        }
                    });
                }
            });
        });

        // Add Event Handler (unchanged)
        $("#eventForm").on("submit", function(e) {
            e.preventDefault();
            $(".invalid-feedback").empty();
            $(".form-control").removeClass("is-invalid");

            var formData = $(this).serialize();
            $.ajax({
                url: '<?= CONTROLLER_URL?>/event/add-event.php',
                method: 'POST',
                data: formData + "&event=addEvent",
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            title: "Success!",
                            text: response.message,
                            icon: "success",
                            timer: 2000,
                            showConfirmButton: false
                        });
                        $("#eventForm")[0].reset();
                        $("#addEventModal").modal("hide");
                        $(".modal-backdrop").remove();
                        eventTable.ajax.reload();
                    } else if (response.errors) {
                        $.each(response.errors, function(field, message) {
                            $("#" + field + "Error").text(message);
                            $("#" + field).addClass("is-invalid");
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        title: "Error!",
                        text: "An error occurred while submitting the form.",
                        icon: "error"
                    });
                }
            });
        });
    });
</script>