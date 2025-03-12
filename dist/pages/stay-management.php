<?php include 'layout/header.php'; ?>

<main class="app-main ">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 mx-3">Stay Management</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item" style="color: #000000 !important;">
                            <a href="index.php" style="color: #000000 !important; text-decoration: none;">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Stay Management</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row mb-3">
            <div class="col-md-4">
                <select id="eventSelect" class="form-select">
                    <option value="">Select an Event</option>
                </select>
            </div>
        </div>
        <div id="noEventSelectedMessage" style="display: flex; justify-content: space-between; align-items: center; font-size: 18px; color: gray;">
            <span style="flex-grow: 1; text-align: center;">Please select an event to manage stay.</span>
            <a href="invites.php" class="btn btn-primary">Invite Members</a>
        </div>

        <div id="noMembersInvitedMessage" style="display: none; text-align: center; font-size: 18px; color: gray;">
            Members are not yet invited to this event.
        </div>
        <div class="table-responsive" style="display: none;" id="tableContainer">
            <table id="inviteMemberTable" class="table table-striped table-bordered" style="width: 100%; table-layout: fixed;">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="selectAll"></th>
                        <th>ID</th>
                        <th>Contact Name</th>
                        <th>Contact No</th>
                        <th>Address</th>
                        <th>Category</th>
                        <th>Subcategory</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be inserted via AJAX -->
                </tbody>
            </table>
        </div>
        <!-- Button trigger modal -->

        <!-- Modal -->
        <div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="detailsModalLabel">Add Hotel Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="checkInCheckOutForm">
                            <input type="hidden" id="hotelDetailsCount" name="hotelDetailsCount" value="1">
                            <div id="hotelDetailsContainer">
                                <div class="hotel-details mt-3">
                                    <div class="row">
                                        <div class="col-md-7">
                                            <label for="hotelName" class="form-label">Hotel Name<span style="color: red;">*</span></label>
                                            <input type="text" class="form-control" name="hotelName[]" id="hotelName" aria-describedby="eventHelp" required>
                                            <div class="invalid-feedback" id="hotelNameError"></div>
                                        </div>
                                        <div class="col-md-5">
                                            <label for="hotelRoomNo" class="form-label">Hotel Room No<span style="color: red;">*</span></label>
                                            <input type="text" class="form-control" name="hotelRoomNo[]" id="hotelRoomNo" aria-describedby="eventHelp" required>
                                            <div class="invalid-feedback" id="hotelRoomNoError"></div>
                                        </div>
                                    </div>

                                    <div class="mt-3">
                                        <label class="form-label" for="hotelAddress">Hotel Address<span style="color: red;">*</span></label>
                                        <textarea class="form-control" id="hotelAddress" name="hotelAddress[]" rows="3" placeholder="Enter Hotel Address" required></textarea>
                                        <div class="invalid-feedback" id="hotelAddressError"></div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="mb-3 col-6">
                                            <label for="checkInDate" class="form-label">Check In Date</label>
                                            <input type="datetime-local" class="form-control" name="checkInDate[]" id="checkInDate" aria-describedby="eventHelp" required>
                                            <div class="invalid-feedback" id="checkInDateError"></div>
                                        </div>

                                        <div class="mb-3 col-6">
                                            <label for="checkOutDate" class="form-label">Check Out Date</label>
                                            <input type="datetime-local" class="form-control" name="checkOutDate[]" id="checkOutDate" aria-describedby="eventHelp" required>
                                            <div class="invalid-feedback" id="checkOutDateError"></div>
                                        </div>
                                    </div>

                                </div>

                            </div>
                            <label for="checkbox">Apply for all family members.</label>
                            <input type="checkbox" name="applyAll" id="applyAll">
                            <div class="d-flex justify-content-end mt-3">
                                <button type="button" class="btn btn-primary" id="addMoreBtn">Add More</button>
                            </div>
                            <div class="modal-footer mt-3">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>


    </div>
</main>

<?php include 'layout/footer.php'; ?>

<script>
    $(document).ready(function() {
        let table = null; // Initialize as null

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
                            const eventStartDate = new Date(event.start_date);
                            const eventEndDate = new Date(event.end_date);
                            return eventStartDate >= currentDate && eventEndDate >= currentDate;
                        });

                        // Populate the dropdown and then load members for the default event
                        populateEventDropdown(activeEvents);

                        // After populating, check if there's a default-selected event and load its members
                        const selectedEventId = $('#eventSelect').val();
                        if (selectedEventId) {
                            loadMembers(selectedEventId);
                        }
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
                let eventDate = new Date(event.start_date);
                let formattedDate = eventDate.toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric'
                });
                let option = $(`<option value="${event.id}">${event.event_name} - ${formattedDate}</option>`)[0];

                // Set the option as selected if is_active is "YES"
                if (event.is_active === "YES") {
                    option.selected = true;
                }

                fragment.appendChild(option);
            });

            $select.append(fragment);
        }

        function loadMembers(event_id) {
            $('#inviteMemberTable').addClass('loading');
            if (!event_id) {
                $('#tableContainer').hide();
                $('#noEventSelectedMessage').show();
                $('#noMembersInvitedMessage').hide(); // Hide the new message when no event is selected
                if (table) {
                    table.clear().destroy();
                    table = null;
                }
                return;
            }

            $.ajax({
                url: '../controller/guest-management/get-guests.php',
                type: 'POST',
                data: {
                    event_id: event_id
                },
                dataType: 'json',
                success: function(response) {
                    console.log('Get Guests Response for event_id ' + event_id + ':', response);
                    $('#inviteMemberTable').removeClass('loading');
                    if (Array.isArray(response) && response.length > 0) {
                        let processedData = processMemberData(response);
                        if (table) {
                            table.clear().destroy();
                        }
                        initializeTable(processedData);
                        $('#tableContainer').show();
                        $('#noEventSelectedMessage').hide();
                        $('#noMembersInvitedMessage').hide();
                    } else {
                        if (table) {
                            table.clear().destroy();
                            table = null;
                        }
                        $('#tableContainer').hide();
                        $('#noEventSelectedMessage').hide();
                        $('#noMembersInvitedMessage').show();
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error:', error);
                    $('#inviteMemberTable').removeClass('loading');
                    if (table) {
                        table.clear().destroy();
                        table = null;
                    }
                    $('#tableContainer').hide();
                    $('#noEventSelectedMessage').show();
                    $('#noMembersInvitedMessage').hide(); // Hide custom message on error
                    Swal.fire({
                        icon: 'error',
                        title: 'Network Error',
                        text: 'Failed to load members. Please try again.'
                    });
                }
            });
        }

        // Process Member Data
        function processMemberData(rawData) {
            return rawData.map((row, index) => {
                const fullAddress = row.address_1 || row.address_2 || row.road || row.landmark || row.city_name || row.state || row.pincode ? [row.address_1, row.address_2, row.road, row.landmark, row.city_name, row.state, row.pincode]
                    .filter(Boolean)
                    .join(', ') : 'N/A';

                return {
                    id: row.id || index + 1,
                    contact_name: row.contact_name,
                    contact_no: row.contact_no || 'N/A',
                    address: fullAddress,
                    category: row.category || 'N/A',
                    subcategory: row.sub_cat_name || 'N/A',
                    family_members: row.family_members ? row.family_members.map(family => ({
                        id: family.id || `${row.id || index + 1}-${family.name}`,
                        name: family.name,
                        contact: family.contact || 'N/A',
                        arrival_notes: family.arrival_notes || '',
                        transport_mode: family.transport_mode || '',
                        transport_details: family.transport_details ? JSON.parse(family.transport_details) : null
                    })) : [],
                    arrival_notes: row.arrival_notes || '',
                    transport_mode: row.transport_mode || '',
                    transport_details: row.transport_details ? JSON.parse(row.transport_details) : null
                };
            });
        }

        // Initialize DataTable
        function initializeTable(data) {
            table = $('#inviteMemberTable').DataTable({
                "data": data,
                "columns": [{
                        "data": null,
                        "orderable": false,
                        "render": function(data) {
                            return '<input type="checkbox" class="row-check" data-id="' + data.id + '">';
                        },
                        "width": "30px"
                    },
                    {
                        "data": null,
                        "render": function(data, type, row, meta) {
                            return meta.row + 1;
                        },
                        "width": "30px"
                    },
                    {
                        "data": "contact_name",
                        "width": "130px"
                    },
                    {
                        "data": "contact_no",
                        "width": "100px"

                    },
                    {
                        "data": "address"
                    },
                    {
                        "data": "category",
                        "width": "110px"
                    },
                    {
                        "data": "subcategory",
                        "width": "130px"
                    },
                    {
                        "data": null,
                        "render": function(data) {
                            return '<button class="btn btn-primary btn-sm checkin-checkout-btn mt-1" data-id="' + data.id + '">' +
                                '<i class="fa fa-hotel"></i> Check In / Check Out</button>' +
                                ' <button class="btn btn-warning btn-sm mt-1 uninvite-btn" data-id="' + data.id + '">' +
                                '<i class="fa fa-ban"></i> Uninvite</button>';
                        }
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

        // Setup Table Events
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
                },
                selectAllFamily: function(e) {
                    let table = $(this).closest('.family-table');
                    table.find('.family-check').prop('checked', this.checked);
                },
                familyCheck: function(e) {
                    let table = $(this).closest('.family-table');
                    let allChecked = table.find('.family-check').length === table.find('.family-check:checked').length;
                    table.find('.select-all-family').prop('checked', allChecked);
                }
            };

            function formatFamilyMembers(data, rowIndex) {
                if (!data || !data.family_members) {
                    data.family_members = [];
                }

                let html = '<table class="table table-bordered family-table" style="margin-left:50px;" data-row="' + rowIndex + '">';
                html += '<thead><tr><th><input type="checkbox" class="select-all-family" checked></th><th>Family Member Name</th><th>Contact</th><th>Action</th></tr></thead>';
                html += '<tbody>';

                if (data.family_members.length > 0) {
                    data.family_members.forEach(function(member) {
                        html += `<tr>
                <td><input type="checkbox" class="family-check" data-family-id="${member.id}" checked></td>
                <td>${member.name}</td>
                <td>${member.contact}</td>
                <td>
                    <button class="btn btn-primary btn-sm checkin-checkout-btn" data-id="${member.id}">
                        <i class="fa fa-hotel"></i> Check In / Check Out
                    </button>
                    <button class="btn btn-warning btn-sm mt-1 uninvite-btn" data-id="${member.id}">
                        <i class="fa fa-ban"></i> Uninvite
                    </button>
                </td>
            </tr>`;
                    });
                } else {
                    html += `<tr><td colspan="4">No family members available</td></tr>`;
                }
                html += '</tbody></table>';
                return html;
            }
            $('#inviteMemberTable tbody').off('change', '.row-check').on('change', '.row-check', handlers.rowCheck);
            $(document).off('change', '.select-all-family').on('change', '.select-all-family', handlers.selectAllFamily);
            $(document).off('change', '.family-check').on('change', '.family-check', handlers.familyCheck);




            $('#inviteMemberTable').off('click', '.uninvite-btn').on('click', '.uninvite-btn', function() {
                if (!table) return;

                const id = $(this).data('id');
                const eventId = $('#eventSelect').val();
                let rowData = table.data().toArray().find(row => row.id == id);
                let isFamilyMember = false;
                let familyMemberData = null;
                let rowIndex = -1;

                // Check if it's a family member
                if (!rowData) {
                    table.data().toArray().forEach((row, index) => {
                        if (row.family_members) {
                            const familyMatch = row.family_members.find(member => member.id == id);
                            if (familyMatch) {
                                rowData = row;
                                familyMemberData = familyMatch;
                                isFamilyMember = true;
                                rowIndex = index; // Store the index of the parent row
                            }
                        }
                    });
                } else {
                    rowIndex = table.row($(this).closest('tr')).index(); // Get index for main member
                }

                if (!rowData || !eventId) {
                    console.error('Row data or event ID not found:', {
                        id,
                        eventId
                    });
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Unable to process uninvite request. Please try again.'
                    });
                    return;
                }

                // Prepare confirmation message
                const name = isFamilyMember ? familyMemberData.name : rowData.contact_name;
                Swal.fire({
                    title: 'Confirm Uninvite',
                    text: `Are you sure you want to uninvite ${name}?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, Uninvite',
                    cancelButtonText: 'No, Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Prepare data for AJAX
                        const data = {
                            event_id: eventId,
                            member_id: isFamilyMember ? rowData.id : id,
                            family_member_id: isFamilyMember ? id : null
                        };

                        $.ajax({
                            url: '../controller/guest-management/uninvite-member.php',
                            type: 'POST',
                            data: data,
                            dataType: 'json',
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Uninvited',
                                        text: `${name} has been successfully uninvited!`,
                                        timer: 2000,
                                        timerProgressBar: true
                                    }).then(() => {
                                        // Update the table
                                        if (isFamilyMember) {
                                            // Remove family member from rowData
                                            rowData.family_members = rowData.family_members.filter(member => member.id !== id);
                                            const row = table.row(rowIndex); // Use stored row index
                                            if (row.child.isShown()) {
                                                row.child(formatFamilyMembers(rowData, rowIndex)).show();
                                            }
                                            if (rowData.family_members.length === 0) {
                                                row.child.hide();
                                            }
                                        } else {
                                            // Remove the entire row for main member
                                            table.row(rowIndex).remove().draw();
                                        }

                                        // If table is empty after removal, show appropriate message
                                        if (table.data().length === 0) {
                                            $('#tableContainer').hide();
                                            $('#noMembersInvitedMessage').show();
                                        }
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: response.message || 'Failed to uninvite. Please try again.'
                                    });
                                }
                            },
                            error: function(xhr, status, error) {
                                console.error('AJAX error:', error);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Network Error',
                                    text: 'Failed to uninvite. Please check your connection and try again.'
                                });
                            }
                        });
                    }
                });
            });
        }

        $(document).ready(function() {
            // Add new set of hotel details
            $('#addMoreBtn').click(function() {
                var clonedFields = $('#hotelDetailsContainer .hotel-details:first').clone();
                clonedFields.find('input, textarea').val('');

                // Create the Remove button
                var removeBtn = $('<button type="button" class="btn btn-danger btn-sm removeHotelDetailsBtn">×</button>');

                // Add the Remove button at the bottom of the form
                var removeBtnWrapper = $('<div class="d-flex justify-content-end mt-2"></div>'); // Add margin-top for spacing
                removeBtnWrapper.append(removeBtn);

                // Append the form fields to the cloned container
                clonedFields.append(removeBtnWrapper); // Add Remove button at the bottom

                // Append the cloned fields to the container
                $('#hotelDetailsContainer').append(clonedFields);

                // Increment the hidden count
                var currentCount = parseInt($('#hotelDetailsCount').val());
                $('#hotelDetailsCount').val(currentCount + 1);
            });

            // Remove the hotel details set when the remove button is clicked
            $(document).on('click', '.removeHotelDetailsBtn', function() {
                // Remove the hotel details set that contains the clicked remove button
                $(this).closest('.hotel-details').remove();

                // Decrement the hidden count
                var currentCount = parseInt($('#hotelDetailsCount').val());
                $('#hotelDetailsCount').val(currentCount - 1);
            });
        });



        // Inside setupTableEvents function
        // Inside setupTableEvents function
        // Update the click handler to store all necessary data
        $('#inviteMemberTable').off('click', '.checkin-checkout-btn').on('click', '.checkin-checkout-btn', function() {
            if (!table) return;

            const id = $(this).data('id');
            let rowData = table.data().toArray().find(row => row.id == id);
            let isFamilyMember = false;
            let familyMemberData = null;

            if (!rowData) {
                table.data().toArray().forEach(row => {
                    if (row.family_members) {
                        const familyMatch = row.family_members.find(member => member.id == id);
                        if (familyMatch) {
                            rowData = row;
                            familyMemberData = familyMatch;
                            isFamilyMember = true;
                        }
                    }
                });
            }

            if (!rowData) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Member data not found. Please try again.'
                });
                return;
            }

            // Store all relevant data including family member IDs
            window.selectedMemberData = {
                mainMember: rowData,
                familyMember: familyMemberData,
                isFamilyMember: isFamilyMember,
                familyMemberIds: rowData.family_members ? rowData.family_members.map(fm => fm.id) : []
            };

            const name = isFamilyMember ? familyMemberData.name : rowData.contact_name;
            $('#detailsModalLabel').text(`${name} - Check In / Check Out Details`);
            $('#detailsModal').modal('show');
        });

        // Update form submission
        $('#checkInCheckOutForm').on('submit', function(e) {
            e.preventDefault();

            if (!window.selectedMemberData) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No member selected. Please try again.'
                });
                return;
            }

            const hotelDetails = [];
            $('.hotel-details').each(function() {
                const detail = {
                    hotelName: $(this).find('input[name="hotelName[]"]').val(),
                    hotelRoomNo: $(this).find('input[name="hotelRoomNo[]"]').val(),
                    hotelAddress: $(this).find('textarea[name="hotelAddress[]"]').val(),
                    checkInDate: $(this).find('input[name="checkInDate[]"]').val(),
                    checkOutDate: $(this).find('input[name="checkOutDate[]"]').val()
                };

                if (!detail.hotelName || !detail.hotelRoomNo || !detail.hotelAddress ||
                    !detail.checkInDate || !detail.checkOutDate) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        text: 'Please fill in all required fields'
                    });
                    return false;
                }
                hotelDetails.push(detail);
            });

            if (hotelDetails.length === 0) return;

            const eventId = $('#eventSelect').val();
            const memberId = window.selectedMemberData.mainMember.id;
            const familyMemberId = window.selectedMemberData.isFamilyMember ?
                window.selectedMemberData.familyMember.id : null;
            const applyToAll = $('#applyAll').is(':checked');
            const familyMemberIds = window.selectedMemberData.familyMemberIds;

            const dataToSend = {
                event_id: eventId,
                member_id: memberId,
                // family_member_id: familyMemberId,
                hotel_details: hotelDetails,
                apply_to_all: applyToAll,
                family_member_ids: applyToAll ? familyMemberIds : [] // Include all family member IDs if apply_to_all is checked
            };

            console.log('Data being sent:', dataToSend); // For debugging

            $.ajax({
                url: '../controller/guest-management/save-stay-details.php',
                type: 'POST',
                data: JSON.stringify(dataToSend),
                contentType: 'application/json',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Saved',
                            text: 'Stay details have been saved successfully!',
                            timer: 2000,
                            timerProgressBar: true
                        }).then(() => {
                            $('#detailsModal').modal('hide');
                            $('#checkInCheckOutForm')[0].reset();
                            $('#hotelDetailsContainer').find('.hotel-details:gt(0)').remove();
                            $('#hotelDetailsCount').val(1);
                            $('#applyAll').prop('checked', false);
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message || 'Failed to save stay details'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Network Error',
                        text: 'Failed to save stay details. Please check your connection and try again.'
                    });
                }
            });
        });


        // Event Selection Change
        $('#eventSelect').on('change', function() {
            let event_id = $(this).val();
            loadMembers(event_id);
        });

        // Initial Load
        loadEvents();
        // $('#tableContainer').hide();
        // $('#noEventSelectedMessage').show();

    });
</script>