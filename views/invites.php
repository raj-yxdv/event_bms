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
            <div id="noEventMessage" class="alert alert-info"
                style="display: none; background-color: transparent; text-align: center; border: none; color: black;">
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
                    <th>Action</th>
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
                                    <input type="number" class="form-control" name="family_count" id="family_count"
                                        placeholder="Enter number" min="0"
                                        value="<?php echo htmlspecialchars($old_data['family_count'] ?? ''); ?>">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-primary" id="addFamilyBtn">Add Family</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- New checkbox for 'Add to main Table' -->
                        <div class="form-group mt-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="addToMainTable" name="addToMainTable">
                                <label class="form-check-label" for="addToMainTable">
                                    Add to Family
                                </label>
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


    <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailLabel">Detail</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="detailForm">
                        <input type="hidden" name="memberId" id="detailMemberId">
                        <input type="hidden" name="familyMemberId" id="detailFamilyMemberId">
                        <input type="hidden" name="placeCount" id="placeCount" value="1">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <h5 style="color: green;" for="arrivalMode">Arrival Details</h5>
                                <select id="arrivalMode" class="form-select">
                                    <option value="">Select Arrival Mode</option>
                                    <option value="air">Air</option>
                                    <option value="train">Train</option>
                                    <option value="road">Road</option>
                                </select>
                            </div>
                            <div class="col-md-8" id="arrivalDynamicFields"></div>
                        </div>
                        <div class="row mb-3" id="arrivalDetailsRow"></div>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <h5 style="color: red;" for="departureMode">Departure Details</h5>
                                <select id="departureMode" class="form-select">
                                    <option value="">Select Departure Mode</option>
                                    <option value="air">Air</option>
                                    <option value="train">Train</option>
                                    <option value="road">Road</option>
                                </select>
                            </div>
                            <div class="col-md-8" id="departureDynamicFields"></div>
                        </div>
                        <div class="row mb-3" id="departureDetailsRow"></div>
                        <div class="row mb-3" id="tiffinRow" style="display: none;">
                            <div class="col-md-12">
                                <div class="form-check form-check-inline">
                                    <h5 style="color: forestgreen;" class="form-check-label" for="tiffinCheck">Tiffin
                                    </h5>
                                    <input type="checkbox" class="form-check-input" id="tiffinCheck" name="tiffin">
                                </div>
                            </div>
                        </div>
                        <!-- Stay Details Section -->
                        <h5 style="color: brown;">Stay Details</h5>
                        <div class="row mb-3" id="placeDetailsContainer">
                            <div class="place-entry" data-index="1">
                                <div class="row mb-2">
                                    <div class="col-md-3">
                                        <label for="placeType_1">Select Place</label>
                                        <select class="form-select" id="placeType_1" name="places[1][place_id]">
                                            <option value="">Select Place Type</option>
                                            <!-- Options will be populated via JavaScript -->
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label for="placeRoomNo_1">Place Room No</label>
                                        <input type="text" class="form-control" id="placeRoomNo_1"
                                            name="places[1][room_no]">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="placeAddress_1">Place Address</label>
                                        <textarea class="form-control" id="placeAddress_1" name="places[1][address]"
                                            rows="2"></textarea>
                                    </div>
                                    <div class="col-md-2">
                                        <label for="checkIn_1">Check In</label>
                                        <input type="date" class="form-control" id="checkIn_1"
                                            name="places[1][check_in]">
                                    </div>
                                    <div class="col-md-2">
                                        <label for="checkOut_1">Check Out</label>
                                        <input type="date" class="form-control" id="checkOut_1"
                                            name="places[1][check_out]">
                                    </div>
                                    <div class="col-md-12 text-end">
                                        <button type="button" class="btn btn-danger btn-sm remove-place"
                                            style="display: none;">Remove</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-1">
                            <div class="col-md-12 text-end">
                                <button type="button" class="btn btn-info" id="addMoreplace">Add More</button>
                            </div>
                        </div>
                        <!-- Gift Section -->
                        <!-- Replace the existing gift select section -->
                        <h5 style="color: darkorange;">Gifts</h5>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div id="giftCheckboxes" class="gift-checkbox-container d-flex flex-nowrap overflow-auto mx-3"></div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="saveDetails" form="detailForm">Save</button>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'layout/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        let memberTable;
        let invitedMembers = new Set();
        let invitedFamilyMembers = new Set();
        let detailData = {};
        let placeCount = 1;

        function loadPlaceTypes(callback, index = null) {
            const selectedEventId = $('#eventSelect').val();
            $.ajax({
                url: '<?= CONTROLLER_URL ?>/place/get-place-by-id.php',
                type: 'POST',
                data: {
                    event_id: selectedEventId
                },
                dataType: 'json',
                success: function(response) {
                    if (response && Array.isArray(response.data)) {
                        if (index !== null) {
                            populatePlaceDropdown(response.data, index);
                        } else {
                            populatePlaceDropdown(response.data);
                        }
                        if (typeof callback === 'function') callback();
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error fetching place types:', error);
                    if (typeof callback === 'function') callback();
                }
            });
        }


        function populatePlaceDropdown(places, index = null) {
            let $selects = index !== null ? $(`#placeType_${index}`) : $('.place-entry select[id^="placeType_"]');
            $selects.each(function() {
                const $select = $(this);
                const currentValue = $select.val();
                $select.empty();
                $select.append('<option value="">Select Place</option>');
                places.forEach(place => {
                    if (place.is_deleted === "N") {
                        $select.append(`<option value="${place.id}">${place.place_type_name} ${place.place_name}</option>`);
                    }
                });
                if (currentValue && $select.find(`option[value="${currentValue}"]`).length) {
                    $select.val(currentValue);
                }
            });
        }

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

            // console.log("Family Members:", data);

            if (!data || !data.family_members) {
                data.family_members = [];
            }

            let html = '<table class="table table-bordered family-table" style="margin-left:50px;" data-row="' + rowIndex + '">';
            html += '<thead><tr><th style="width:40px;"><input type="checkbox" class="select-all-family" checked></th><th style="width:40px;">ID</th><th>Family Member Name</th><th>Contact</th><th>Action</th></tr></thead>';
            html += '<tbody>';

            // Check if there are family members
            if (data.family_members.length > 0) {
                data.family_members.forEach(function(member, index) {
                    // The row ID starts from 1, hence `index + 1`
                    let displayId = index + 1;
                    let isFamilyInvited = invitedFamilyMembers.has(String(member.id));
                    let familyInvitedMark = isFamilyInvited ? '<i class="fas fa-check text-success me-2"></i>' : '';

                    html += `<tr>
                <td><input type="checkbox" class="family-check" data-family-id="${member.id}" ${isFamilyInvited ? 'checked' : ''}></td>
                <td>${displayId}</td>  <!-- Use displayId for the starting index -->
                <td>${familyInvitedMark}${member.name}</td>
                <td>${member.contact}</td>
                <td>
                    <button class="btn btn-sm btn-info add-family-details-btn" 
                            data-family-id="${member.id}"
                            data-member-id="${data.id}"
                            title="Add Family Details">
                        <i class="fas fa-plus"></i> Details
                    </button>
                    <button class="btn btn-sm btn-warning uninvite-btn" 
                            data-member-id="${data.id}"
                            data-family-id="${member.id}"
                            title="Uninvite"
                            style="${isFamilyInvited ? 'display: inline-block;' : 'display: none;'}">
                        <i class="fas fa-ban"></i> Uninvite
                    </button>
                </td>
            </tr>`;
                });
            } else {
                html += `<tr><td colspan="5"><div class="d-flex justify-content-between align-items-center"><span>No family members available</span></div></td></tr>`;
            }

            html += '</tbody></table>';

            // Add the "Add Family Member" button outside the table so it always appears
            html += `<button class="btn btn-primary add-family-member" data-member-id="${data.id}">Add Family Member</button>`;

            return html;
        }



        let eventDates = {}; // Global variable to store event dates

        function loadEvents() {
            $.ajax({
                url: '<?= CONTROLLER_URL ?>/event/get-events.php',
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

                        // Store event dates
                        activeEvents.forEach(event => {
                            eventDates[event.id] = {
                                start_date: event.start_date,
                                end_date: event.end_date
                            };
                        });

                        populateEventDropdown(activeEvents);
                        const selectedEventId = $('#eventSelect').val();
                        if (selectedEventId) {
                            loadMembers(selectedEventId);
                            loadGifts();
                            loadPlaceTypes();
                        }
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error:', error);
                }
            });
        }

        function setEventDateConstraints(eventId) {
            if (!eventId || !eventDates[eventId]) return;

            const {
                start_date,
                end_date
            } = eventDates[eventId];

            // Format dates for input type="date" (YYYY-MM-DD)
            const startDateFormatted = new Date(start_date).toISOString().split('T')[0];
            const endDateFormatted = new Date(end_date).toISOString().split('T')[0];
            // console.log("Formatted dates:", startDateFormatted, endDateFormatted);

            // Set min and max for all check-in and check-out inputs
            $('input[id^="checkIn_"]').each(function() {
                $(this).attr('min', startDateFormatted);
                $(this).attr('max', endDateFormatted);
            });

            $('input[id^="checkOut_"]').each(function() {
                $(this).attr('min', startDateFormatted);
                $(this).attr('max', endDateFormatted);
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
                if (event.is_active === "YES") {
                    option.selected = true;
                }
                fragment.appendChild(option);
            });
            $select.append(fragment);
        }

        function loadGifts() {
            const eventId = $('#eventSelect').val();
            // console.log("Loading gifts for event:", eventId);

            if (!eventId) {
                $('#giftCheckboxes').html('<p>Please select an event to see available gifts</p>');
                return;
            }

            $.ajax({
                url: '<?= CONTROLLER_URL ?>/gift/get-gift-by-id.php',
                type: 'POST',
                data: {
                    event_id: eventId
                },
                dataType: 'json',
                beforeSend: function() {
                    $('#giftCheckboxes').html('<p>Loading gifts...</p>');
                },
                success: function(response) {
                    // console.log("Gift load response:", response);
                    if (response && response.success === true && response.data) {
                        populateGiftCheckboxes(response.data);
                    } else {
                        $('#giftCheckboxes').html('<p>No gifts available for this event</p>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error loading gifts:', {
                        status: status,
                        error: error,
                        responseText: xhr.responseText,
                        statusCode: xhr.status
                    });
                    $('#giftCheckboxes').html('<p>Error loading gifts: ' + (xhr.statusText || 'Unknown error') + '</p>');
                }
            });
        }

        function populateGiftCheckboxes(gifts) {
            let $container = $('#giftCheckboxes');
            $container.empty();

            if (!gifts || gifts.length === 0) {
                $container.html('<p>No gifts available for this event</p>');
                return;
            }

            const fragment = document.createDocumentFragment();

            gifts.forEach(gift => {
                const checkboxHtml = `
            <div class="form-check">
                <input class="form-check-input gift-checkbox black-border-checkbox" 
                       type="checkbox" 
                       value="${gift.id}" 
                       id="gift_${gift.id}"
                       name="gifts[]">
                <label class="form-check-label" for="gift_${gift.id}">
                    ${gift.gift_name}${gift.description ? ' - ' + gift.description : ''}
                </label>
            </div>
        `;
                const $checkbox = $(checkboxHtml);
                fragment.appendChild($checkbox[0]);
            });

            $container.append(fragment);
        }



        function loadMembers(callback) {
            const selectedEventId = $('#eventSelect').val();
            // console.log('Selected Event grom mebmersID:', selectedEventId);

            if (!selectedEventId) {
                updateVisibility(false);
                $('#tableContainer').hide();
                if (memberTable) {
                    memberTable.clear().draw();
                }
                if (typeof callback === 'function') callback();
                return;
            }
            updateVisibility(true);
            $('#tableContainer').show();
            $('#inviteMemberTable').addClass('loading');
            $.ajax({
                url: '<?= CONTROLLER_URL ?>/invites/get-all-members-data.php',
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

                        // Filter the data to include only the relevant members
                        const filteredMembers = response.data.filter(member => {
                            const temporaryFamilyMember = member.family_member_status;
                            const familyMemberEventId = member.family_member_event_id;

                            // Only include temporary family members for the selected event
                            return (temporaryFamilyMember === "temporary" && familyMemberEventId === selectedEventId) ||
                                (temporaryFamilyMember !== "temporary");
                        });

                        // Process the filtered data
                        filteredMembers.forEach(member => {
                            if (member.checked === "true" || member.checked === true) {
                                invitedMembers.add(String(member.id));
                            }
                            if (member.family_member_id && (member.family_member_checked === "true" || member.family_member_checked === true)) {
                                invitedFamilyMembers.add(String(member.family_member_id));
                            }
                        });

                        let processedData = processMemberData(filteredMembers); // Use the filtered members
                        if (!memberTable) {
                            memberTable = initializeTable(processedData);
                        } else {
                            memberTable.clear().rows.add(processedData).draw(false);
                            attachSelectAllEvent();
                        }

                        if (typeof callback === 'function') callback();
                    } else {
                        if (!memberTable) {
                            memberTable = initializeTable([]);
                        }
                    }
                },
                error: function(xhr, status, error) {
                    $('#inviteMemberTable').removeClass('loading');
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
            let row = memberTable.row(function(idx, data) {
                return String(data.id) === String(memberId);
            });

            if (!row.any()) {
                function loadMembers(eventId) {
                    $.ajax({
                        url: '<?= CONTROLLER_URL ?>/invites/get-all-members.php',
                        type: 'POST',
                        data: {
                            event_id: eventId
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response.status === 'success') {
                                const members = response.data;

                                // Filter the members based on the same condition you applied in loadMembers
                                const filteredMembers = members.filter(member => {
                                    const temporaryFamilyMember = member.family_member_status;
                                    const familyMemberEventId = member.family_member_event_id;

                                    // Only include temporary family members for the selected event
                                    return (temporaryFamilyMember === "temporary" && familyMemberEventId === eventId) ||
                                        (temporaryFamilyMember !== "temporary");
                                });

                                let tableBody = '';
                                filteredMembers.forEach(member => {
                                    // Green tick for member if checked is "true"
                                    const memberStatus = member.checked === 'true' ?
                                        '<i class="bi bi-check-circle-fill text-success"></i>' :
                                        '';
                                    // Green tick for family member if family_member_checked is "true"
                                    const familyStatus = member.family_member_checked === 'true' ?
                                        '<i class="bi bi-check-circle-fill text-success"></i>' :
                                        '';

                                    tableBody += `
                                <tr>
                                    <td>${member.name} ${memberStatus}</td>
                                    <td>${member.state || ''}</td>
                                    <td>${member.category || ''}</td>
                                    <td>${member.family_member_name || ''} ${familyStatus}</td>
                                    <td>
                                        <button class="btn btn-primary add-details-btn" 
                                                data-member-id="${member.id}" 
                                                data-family-member-id="${member.family_member_id || ''}">
                                            Details
                                        </button>
                                    </td>
                                </tr>
                            `;
                                });
                                $('#inviteMemberTable tbody').html(tableBody);
                            } else {
                                console.error('Error fetching members:', response.message);
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('AJAX error:', error);
                        }
                    });
                }

                // Call this when event is selected
                $('#eventSelect').on('change', function() {
                    const eventId = $(this).val();
                    if (eventId) loadMembers(eventId);
                });
                return;
            }

            let rowData = row.data();
            if (newFamilyMembers) {
                let wasChecked = $('.row-check[data-id="' + memberId + '"]').is(':checked');
                rowData.family_members = newFamilyMembers;

                // Filter newFamilyMembers based on the same condition
                const filteredFamilyMembers = newFamilyMembers.filter(familyMember => {
                    const temporaryFamilyMember = familyMember.family_member_status;
                    const familyMemberEventId = familyMember.family_member_event_id;

                    // Only include temporary family members for the selected event
                    return (temporaryFamilyMember === "temporary" && familyMemberEventId === rowData.event_id) ||
                        (temporaryFamilyMember !== "temporary");
                });

                rowData.family_members = filteredFamilyMembers;

                row.data(rowData);
                $('.row-check[data-id="' + memberId + '"]').prop('checked', wasChecked);

                if (wasChecked) {
                    if (row.child.isShown()) {
                        row.child(formatFamilyMembers(rowData, row.index())).show();
                        attachFamilyTableEvents(row.node());
                    } else {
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
                        let invitedMark = isInvited ? '<i class="fas fa-check text-success me-2"></i>' : '';
                        // Automatically check the checkbox if the member is invited
                        return data ? `<input type="checkbox" class="row-check" data-id="${data.id}" ${isInvited ? 'checked' : ''}>` : '';
                    },
                    "width": "20px"
                }, {
                    "data": null,
                    "render": function(data, type, row, meta) {
                        return data ? (meta.row + 1) : '';
                    },
                    "width": "20px"
                }, {
                    "data": null,
                    "render": function(data) {
                        let isInvited = invitedMembers.has(String(data.id));
                        let invitedMark = isInvited ? '<i class="fas fa-check text-success me-2"></i>' : '';
                        return invitedMark + data.contact_name;
                    },
                    "width": "150px"
                }, {
                    "data": "contact_no",
                    "width": "130px"
                }, {
                    "data": "address",
                    "width": "220px"
                }, {
                    "data": "category",
                    "width": "130px"
                }, {
                    "data": "subcategory",
                    "width": "130px"
                }, {
                    "data": null,
                    "render": function(data, type, row) {
                        let isInvited = invitedMembers.has(String(data.id));
                        return `
                        <button class="btn btn-sm btn-warning uninvite-btn" 
                                data-member-id="${data.id}" 
                                title="Uninvite" 
                                style="${isInvited ? 'display: inline-block;' : 'display: none;'}">
                            <i class="fas fa-ban"></i> Uninvite
                        </button>
                    `;
                    }
                }],
                "order": [
                    [1, 'asc']
                ],
                "responsive": true,
                "language": {
                    "emptyTable": "All Families and members are already invited"
                },
                "destroy": true,
                "pageLength": 100,
                "lengthMenu": [100, 300, 500, 1000],
                "language": {
                    "lengthMenu": "Show _MENU_ entries"
                }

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

        function loadExistingDetails(memberId, familyMemberId, callback) {
            const eventId = $('#eventSelect').val();
            // console.log('Fetching details for:', { event_id: eventId, memberId: memberId, familyMemberId: familyMemberId });

            $.ajax({
                url: '<?= CONTROLLER_URL ?>/invites/get-details.php',
                type: 'POST',
                data: JSON.stringify({
                    event_id: eventId,
                    memberId: memberId,
                    familyMemberId: familyMemberId
                }),
                contentType: 'application/json',
                dataType: 'json',
                success: function(response) {
                    // console.log('Raw AJAX response:', response); // Log the full response
                    if (response && response.success === true && response.data && response.data.length > 0) {
                        // console.log('Passing data to callback:', response.data[0]);
                        callback(response.data[0]); // Pass the first record
                    } else {
                        // console.log('No valid data found in response:', response);
                        callback(null);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error:', {
                        status: status,
                        error: error,
                        responseText: xhr.responseText
                    });
                    callback(null);
                }
            });
        }

        function populateDetailForm(data) {
            if (!data) {
                // console.log("No data provided to populate form");
                return;
            }
            // console.log("Populating form with data:", data);

            // Reset modal fields
            // console.log("Resetting modal fields...");
            $('#arrivalMode').val('');
            $('#departureMode').val('');
            $('#arrivalDynamicFields').empty();
            $('#arrivalDetailsRow').empty();
            $('#departureDynamicFields').empty();
            $('#departureDetailsRow').empty();
            $('#tiffinRow').hide();
            $('#tiffinCheck').prop('checked', false);
            $('#giftSelect').val('');
            $('#placeDetailsContainer').empty();
            placeCount = 1;

            // Helper function to format datetime for datetime-local input
            function formatDateTime(dateTime) {
                if (!dateTime) return '';
                return dateTime.replace(' ', 'T'); // Convert "2025-03-15 10:43:00" to "2025-03-15T10:43:00"
            }

            // Arrival Details
            if (data.arrival_transport_mode) {
                // console.log("Setting arrival mode:", data.arrival_transport_mode);
                $('#arrivalMode').val(data.arrival_transport_mode);
                updateArrivalFields(data.arrival_transport_mode);
                // console.log("Arrival dynamic fields after update:", $('#arrivalDynamicFields').html(), $('#arrivalDetailsRow').html());

                switch (data.arrival_transport_mode) {
                    case 'air':
                        $('#arrivalFlightNumber').val(data.arrival_flight_no || '');
                        $('#arrivalFlightName').val(data.arrival_flight_name || '');
                        $('#arrivalAirport').val(data.arrival_airport || '');
                        $('#arrivalTerminal').val(data.arrival_terminal || '');
                        $('#arrivalDateAir').val(formatDateTime(data.arrival_air_date));
                        $('#arrivalTimeAir').val(formatDateTime(data.arrival_air_toa));
                        break;
                    case 'train':
                        $('#arrivalTrainNumber').val(data.arrival_train_no || '');
                        $('#arrivalTrainName').val(data.arrival_train_name || '');
                        $('#arrivalStation').val(data.arrival_station || '');
                        $('#arrivalDateTrain').val(formatDateTime(data.arrival_train_date));
                        $('#arrivalTimeTrain').val(formatDateTime(data.arrival_train_toa));
                        break;
                    case 'road':
                        console.log("Setting road mode:", data.arrival_road_type);
                        $('#arrivalRoadMode').val(data.arrival_road_type || '');
                        $('#arrivalRoadMode').trigger('change');
                        if (data.arrival_road_type === 'bus') {
                            $('#arrivalBusName').val(data.arrival_bus_name || '');
                            $('#arrivalBusStop').val(data.arrival_bus_stop || '');
                            $('#arrivalBusNo').val(data.arrival_bus_no || '');
                            $('#arrivalDateBus').val(formatDateTime(data.arrival_bus_date));
                            $('#arrivalTimeBus').val(formatDateTime(data.arrival_bus_toa));
                            console.log("Arrival bus fields set:", $('#arrivalTimeBus').val());
                        } else if (data.arrival_road_type === 'self') {
                            const formattedDate = formatDateTime(data.arrival_date);
                            const formattedTime = formatDateTime(data.arrival_toa);
                            console.log("Setting arrivalTimeSelf to:", formattedTime);
                            $('#arrivalDateSelf').val(formattedDate);
                            $('#arrivalTimeSelf').val(formattedTime);
                            console.log("arrivalTimeSelf value after set:", $('#arrivalTimeSelf').val());
                        }
                        break;
                }
            }

            // Departure Details
            if (data.departure_transport_mode) {
                console.log("Setting departure mode:", data.departure_transport_mode);
                $('#departureMode').val(data.departure_transport_mode);
                updateDepartureFields(data.departure_transport_mode);
                console.log("Departure dynamic fields after update:", $('#departureDynamicFields').html(), $('#departureDetailsRow').html());

                switch (data.departure_transport_mode) {
                    case 'air':
                        $('#departureFlightNumber').val(data.departure_flight_no || '');
                        $('#departureFlightName').val(data.departure_flight_name || '');
                        $('#departureAirport').val(data.departure_airport || '');
                        $('#departureTerminal').val(data.departure_terminal || '');
                        $('#departureDateAir').val(formatDateTime(data.departure_air_date));
                        $('#departureTimeAir').val(formatDateTime(data.departure_air_tod));
                        break;
                    case 'train':
                        $('#departureTrainNumber').val(data.departure_train_no || '');
                        $('#departureTrainName').val(data.departure_train_name || '');
                        $('#departureStation').val(data.departure_station || '');
                        $('#departureDateTrain').val(formatDateTime(data.departure_train_date));
                        $('#departureTimeTrain').val(formatDateTime(data.departure_train_tod));
                        break;
                    case 'road':
                        console.log("Setting departure road mode:", data.departure_road_type);
                        $('#departureRoadMode').val(data.departure_road_type || '');
                        $('#departureRoadMode').trigger('change');
                        if (data.departure_road_type === 'bus') {
                            $('#departureBusName').val(data.departure_bus_name || '');
                            $('#departureBusStop').val(data.departure_bus_stop || '');
                            $('#departureBusNo').val(data.departure_bus_no || '');
                            $('#departureDateBus').val(formatDateTime(data.departure_bus_date));
                            $('#departureTimeBus').val(formatDateTime(data.departure_bus_tod));
                            console.log("Departure bus fields set:", $('#departureTimeBus').val());
                        } else if (data.departure_road_type === 'self') {
                            const formattedDate = formatDateTime(data.departure_date);
                            const formattedTime = formatDateTime(data.departure_tod);
                            console.log("Setting departureTimeSelf to:", formattedTime);
                            $('#departureTimeSelf').val(formattedTime);
                            $('#departureDateSelf').val(formattedDate);
                            console.log("departureTimeSelf value after set:", $('#departureTimeSelf').val());
                        }
                        break;
                }
                $('#tiffinRow').show();
            }

            // Tiffin
            // console.log("Setting tiffin:", data.tiffin);
            $('#tiffinCheck').prop('checked', data.tiffin === 'Yes');

            // Stay Details
            // if (data.place_type_id && data.stay_count > 0) {
            if (data.stay_count > 0) {
                console.log("Processing stay details, count:", data.stay_count);
                const placeIds = data.place_type_id.split(',');
                const roomNos = data.place_room_no.split(',');
                const addresses = data.place_address.split(',');
                const checkIns = data.check_in_date.split(',');
                const checkOuts = data.check_out_date.split(',');

                placeCount = parseInt(data.stay_count) || 1;
                $('#placeDetailsContainer').empty();

                for (let i = 0; i < placeCount; i++) {
                    const index = i + 1;
                    console.log(`Adding place entry ${index}:`, {
                        placeId: placeIds[i],
                        roomNo: roomNos[i]
                    });
                    const placeHtml = `
                <div class="place-entry" data-index="${index}">
                    <div class="row mb-2">
                        <div class="col-md-3">
                            <label for="placeType_${index}">Select Place</label>
                            <select class="form-select" id="placeType_${index}" name="places[${index}][place_id]" >
                                <option value="">Select Place</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="placeRoomNo_${index}">Place Room No</label>
                            <input type="text" class="form-control" id="placeRoomNo_${index}" name="places[${index}][room_no]" value="${roomNos[i] || ''}" >
                        </div>
                        <div class="col-md-3">
                            <label for="placeAddress_${index}">Place Address</label>
                            <textarea class="form-control" id="placeAddress_${index}" name="places[${index}][address]" rows="2" >${addresses[i] || ''}</textarea>
                        </div>
                        <div class="col-md-2">
                            <label for="checkIn_${index}">Check In</label>
                            <input type="date" class="form-control" id="checkIn_${index}" name="places[${index}][check_in]" value="${checkIns[i] || ''}" >
                        </div>
                        <div class="col-md-2">
                            <label for="checkOut_${index}">Check Out</label>
                            <input type="date" class="form-control" id="checkOut_${index}" name="places[${index}][check_out]" value="${checkOuts[i] || ''}" >
                        </div>
                        <div class="col-md-12 text-end">
                            <button type="button" class="btn btn-danger btn-sm remove-place" ${index === 1 ? 'style="display: none;"' : ''}>Remove</button>
                        </div>
                    </div>
                </div>
            `;
                    $('#placeDetailsContainer').append(placeHtml);
                    loadPlaceTypes(() => {
                        console.log(`Setting placeType_${index} to:`, placeIds[i]);
                        $(`#placeType_${index}`).val(placeIds[i] || '');
                    }, index);
                }
                updatePlaceCount();
                toggleRemoveButtons();
            }

            // If data.gift_id is a comma-separated string, convert it into an array
            console.log("data.gift_id", data.gift_id);

            if (typeof data.gift_id === 'string') {
                data.gift_id = data.gift_id.split(','); // This will create an array like ['7', '8']
            }

            data.gift_id.forEach(function(gift_id) {
                $('#gift_' + gift_id).prop('checked', true);
            });

            // $('#gift_' + data.gift_id).prop('checked', true);

        }



        function updateArrivalFields(mode) {
            const $arrivalDynamicFields = $('#arrivalDynamicFields');
            const $arrivalDetailsRow = $('#arrivalDetailsRow');
            $arrivalDynamicFields.empty();
            $arrivalDetailsRow.empty();
            switch (mode) {
                case 'air':
                    $arrivalDetailsRow.html(`
                <div class="col-md-3">
                    <label for="arrivalFlightNumber">Flight Number</label>
                    <input type="text" class="form-control" id="arrivalFlightNumber" >
                </div>
                <div class="col-md-3">
                    <label for="arrivalFlightName">Flight Name</label>
                    <input type="text" class="form-control" id="arrivalFlightName" >
                </div>
                <div class="col-md-3">
                    <label for="arrivalAirport">Airport</label>
                    <input type="text" class="form-control" id="arrivalAirport" >
                </div>
                <div class="col-md-3">
                    <label for="arrivalTerminal">Terminal</label>
                    <input type="text" class="form-control" id="arrivalTerminal" >
                </div>
                <div class="col-md-3">
                    <label for="arrivalDateAir">Date of Arrival</label>
                    <input type="date" class="form-control" id="arrivalDateAir" >
                </div>
                <div class="col-md-3">
                    <label for="arrivalTimeAir">Time of Arrival</label>
                    <input type="time" class="form-control" id="arrivalTimeAir" >
                </div>
            `);
                    break;
                case 'train':
                    $arrivalDetailsRow.html(`
                <div class="col-md-3">
                    <label for="arrivalTrainNumber">Train Number</label>
                    <input type="text" class="form-control" id="arrivalTrainNumber" >
                </div>
                <div class="col-md-3">
                    <label for="arrivalTrainName">Train Name</label>
                    <input type="text" class="form-control" id="arrivalTrainName" >
                </div>
                <div class="col-md-3">
                    <label for="arrivalStation">Station</label>
                    <input type="text" class="form-control" id="arrivalStation" >
                </div>
                <div class="col-md-3">
                    <label for="arrivalDateTrain">Date of Arrival</label>
                    <input type="date" class="form-control" id="arrivalDateTrain" >
                </div>
                <div class="col-md-3">
                    <label for="arrivalTimeTrain">Time of Arrival</label>
                    <input type="time" class="form-control" id="arrivalTimeTrain" >
                </div>
            `);
                    break;
                case 'road':
                    $arrivalDynamicFields.html(`
                <div class="col-md-12">
                    <label for="arrivalRoadMode">Road Mode</label>
                    <select id="arrivalRoadMode" class="form-select" >
                        <option value="">Select Road Mode</option>
                        <option value="bus">Bus</option>
                        <option value="self">Self</option>
                    </select>
                </div>
            `);
                    $('#arrivalRoadMode').off('change').on('change', function() {
                        const roadMode = $(this).val();
                        $arrivalDetailsRow.empty();
                        if (roadMode === 'bus') {
                            $arrivalDetailsRow.html(`
                        <div class="col-md-3">
                            <label for="arrivalBusName">Bus Name</label>
                            <input type="text" class="form-control" id="arrivalBusName" >
                        </div>
                        <div class="col-md-3">
                            <label for="arrivalBusStop">Bus Stop</label>
                            <input type="text" class="form-control" id="arrivalBusStop" >
                        </div>
                        <div class="col-md-3">
                            <label for="arrivalBusNo">Bus Number</label>
                            <input type="text" class="form-control" id="arrivalBusNo" >
                        </div>
                        <div class="col-md-3">
                            <label for="arrivalDateBus">Date of Arrival</label>
                            <input type="date" class="form-control" id="arrivalDateBus" >
                        </div>
                        <div class="col-md-3">
                            <label for="arrivalTimeBus">Time of Arrival</label>
                            <input type="time" class="form-control" id="arrivalTimeBus" >
                        </div>
                    `);
                        } else if (roadMode === 'self') {
                            $arrivalDetailsRow.html(`
                        <div class="col-md-3">
                            <label for="arrivalDateSelf">Date of Arrival</label>
                            <input type="date" class="form-control" id="arrivalDateSelf" >
                        </div>
                        <div class="col-md-3">
                            <label for="arrivalTimeSelf">Time of Arrival</label>
                            <input type="time" class="form-control" id="arrivalTimeSelf" >
                        </div>
                    `);
                        }
                    });
                    break;
                default:
                    $arrivalDynamicFields.empty();
                    $arrivalDetailsRow.empty();
            }
        }

        function updateDepartureFields(mode) {
            const $departureDynamicFields = $('#departureDynamicFields');
            const $departureDetailsRow = $('#departureDetailsRow');
            const $tiffinRow = $('#tiffinRow'); // Reference to the Tiffin Row

            // Clear previous dynamic fields
            $departureDynamicFields.empty();
            $departureDetailsRow.empty();

            // Add dynamic fields based on the selected departure mode
            switch (mode) {
                case 'air':
                    $departureDetailsRow.html(`
                    <div class="col-md-3">
                        <label for="departureFlightNumber">Flight Number</label>
                        <input type="text" class="form-control" id="departureFlightNumber">
                    </div>
                    <div class="col-md-3">
                        <label for="departureFlightName">Flight Name</label>
                        <input type="text" class="form-control" id="departureFlightName">
                    </div>
                    <div class="col-md-3">
                        <label for="departureAirport">Airport</label>
                        <input type="text" class="form-control" id="departureAirport">
                    </div>
                    <div class="col-md-3">
                        <label for="departureTerminal">Terminal</label>
                        <input type="text" class="form-control" id="departureTerminal">
                    </div>
                    <div class="col-md-3">
                        <label for="departureDateAir">Date of Departure</label>
                        <input type="date" class="form-control" id="departureDateAir">
                    </div>
                    <div class="col-md-3">
                        <label for="departureTimeAir">Time of Departure</label>
                        <input type="time" class="form-control" id="departureTimeAir">
                    </div>
                `);
                    break;
                case 'train':
                    $departureDetailsRow.html(`
                    <div class="col-md-3">
                        <label for="departureTrainNumber">Train Number</label>
                        <input type="text" class="form-control" id="departureTrainNumber">
                    </div>
                    <div class="col-md-3">
                        <label for="departureTrainName">Train Name</label>
                        <input type="text" class="form-control" id="departureTrainName">
                    </div>
                    <div class="col-md-3">
                        <label for="departureStation">Station</label>
                        <input type="text" class="form-control" id="departureStation">
                    </div>
                    <div class="col-md-3">
                        <label for="departureDateTrain">Date of Departure</label>
                        <input type="date" class="form-control" id="departureDateTrain">
                    </div>
                    <div class="col-md-3">
                        <label for="departureTimeTrain">Time of Departure</label>
                        <input type="time" class="form-control" id="departureTimeTrain">
                    </div>
                `);
                    break;
                case 'road':
                    $departureDynamicFields.html(`
                    <div class="col-md-12">
                        <label for="departureRoadMode">Road Mode</label>
                        <select id="departureRoadMode" class="form-select">
                            <option value="">Select Road Mode</option>
                            <option value="bus">Bus</option>
                            <option value="self">Self</option>
                        </select>
                    </div>
                `);

                    $('#departureRoadMode').off('change').on('change', function() {
                        const roadMode = $(this).val();
                        $departureDetailsRow.empty();
                        if (roadMode === 'bus') {
                            $departureDetailsRow.html(`
                            <div class="col-md-3">
                                <label for="departureBusName">Bus Name</label>
                                <input type="text" class="form-control" id="departureBusName">
                            </div>
                            <div class="col-md-3">
                                <label for="departureBusStop">Bus Stop</label>
                                <input type="text" class="form-control" id="departureBusStop">
                            </div>
                            <div class="col-md-3">
                                <label for="departureBusNo">Bus Number</label>
                                <input type="text" class="form-control" id="departureBusNo">
                            </div>
                            <div class="col-md-3">
                                <label for="departureDateBus">Date of Departure</label>
                                <input type="date" class="form-control" id="departureDateBus">
                            </div>
                            <div class="col-md-3">
                                <label for="departureTimeBus">Time of Departure</label>
                                <input type="time" class="form-control" id="departureTimeBus">
                            </div>
                        `);
                        } else if (roadMode === 'self') {
                            $departureDetailsRow.html(`
                            <div class="col-md-3">
                                <label for="departureDateSelf">Date of Departure</label>
                                <input type="date" class="form-control" id="departureDateSelf">
                            </div>
                            <div class="col-md-3">
                                <label for="departureTimeSelf">Time of Departure</label>
                                <input type="time" class="form-control" id="departureTimeSelf">
                            </div>
                        `);
                        }
                    });

                    // Trigger change to render fields immediately after setting mode
                    $('#departureRoadMode').trigger('change');
                    break;
                default:
                    $departureDynamicFields.empty();
                    $departureDetailsRow.empty();
            }

            // Show the Tiffin Row based on the selected departure mode
            if (mode !== '') {
                $tiffinRow.show();
            } else {
                $tiffinRow.hide();
            }
        }


        function setMinDateForCheckIn() {
            const today = new Date().toISOString().split('T')[0];
            $('input[id^="checkIn_"]').each(function() {
                $(this).attr('min', today);
            });
        }

        function validateDates($checkInInput, $checkOutInput) {
            const checkInDate = new Date($checkInInput.val());
            const checkOutDate = new Date($checkOutInput.val());
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            if (checkInDate < today) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Check-In Date',
                    text: 'Check-in date cannot be earlier than today!',
                });
                $checkInInput.val('');
                return false;
            }
            if ($checkOutInput.val() && checkOutDate < checkInDate) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Check-Out Date',
                    text: 'Check-out date cannot be earlier than check-in date!',
                });
                $checkOutInput.val('');
                return false;
            }
            return true;
        }

        function attachDateValidation() {
            $('#placeDetailsContainer').on('change', 'input[id^="checkIn_"]', function() {
                const index = $(this).attr('id').split('_')[1];
                const $checkOutInput = $(`#checkOut_${index}`);
                validateDates($(this), $checkOutInput);
            });
            $('#placeDetailsContainer').on('change', 'input[id^="checkOut_"]', function() {
                const index = $(this).attr('id').split('_')[1];
                const $checkInInput = $(`#checkIn_${index}`);
                validateDates($checkInInput, $(this));
            });
        }

        function addPlaceFields() {
            placeCount++;
            const today = new Date().toISOString().split('T')[0];
            const placeHtml = `
                <div class="place-entry" data-index="${placeCount}">
                    <div class="row mb-2">
                        <div class="col-md-3">
                            <label for="placeType_${placeCount}">Select Place</label>
                            <select class="form-select" id="placeType_${placeCount}" name="places[${placeCount}][place_id]" >
                                <option value="">Select Place</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="placeRoomNo_${placeCount}">Place Room No</label>
                            <input type="text" class="form-control" id="placeRoomNo_${placeCount}" name="places[${placeCount}][room_no]" >
                        </div>
                        <div class="col-md-3">
                            <label for="placeAddress_${placeCount}">Place Address</label>
                            <textarea class="form-control" id="placeAddress_${placeCount}" name="places[${placeCount}][address]" rows="2" ></textarea>
                        </div>
                        <div class="col-md-2">
                            <label for="checkIn_${placeCount}">Check In</label>
                            <input type="date" class="form-control" id="checkIn_${placeCount}" name="places[${placeCount}][check_in]" min="${today}" >
                        </div>
                        <div class="col-md-2">
                            <label for="checkOut_${placeCount}">Check Out</label>
                            <input type="date" class="form-control" id="checkOut_${placeCount}" name="places[${placeCount}][check_out]" >
                        </div>
                        <div class="col-md-12 text-end">
                            <button type="button" class="btn btn-danger btn-sm remove-place">Remove</button>
                        </div>
                    </div>
                </div>
            `;
            $('#placeDetailsContainer').append(placeHtml);
            loadPlaceTypes(() => {
                updatePlaceCount();
                toggleRemoveButtons();
            });
        }

        function updatePlaceCount() {
            $('#placeCount').val(placeCount);
        }

        function toggleRemoveButtons() {
            const $entries = $('.place-entry');
            if ($entries.length > 1) {
                $entries.find('.remove-place').show();
            } else {
                $entries.find('.remove-place').hide();
            }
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

            $('#inviteMemberTable tbody').off('click', '.add-details-btn').on('click', '.add-details-btn', function(e) {
                e.preventDefault();
                const memberId = $(this).data('member-id');
                const eventId = $('#eventSelect').val();

                $('#detailMemberId').val(memberId);
                $('#detailFamilyMemberId').val('');
                $('#arrivalMode').val('');
                $('#departureMode').val('');
                $('#arrivalDynamicFields').empty();
                $('#arrivalDetailsRow').empty();
                $('#departureDynamicFields').empty();
                $('#departureDetailsRow').empty();
                $('#tiffinRow').css('display', 'none');
                $('#tiffinCheck').prop('checked', false);
                placeCount = 1;
                $('#placeDetailsContainer').html(`
            <div class="place-entry" data-index="1">
                <div class="row mb-2">
                    <div class="col-md-3">
                        <label for="placeType_1">Select Place</label>
                        <select class="form-select" id="placeType_1" name="places[1][place_id]" >
                            <option value="">Select Place</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="placeRoomNo_1">Place Room No</label>
                        <input type="text" class="form-control" id="placeRoomNo_1" name="places[1][room_no]" >
                    </div>
                    <div class="col-md-3">
                        <label for="placeAddress_1">Place Address</label>
                        <textarea class="form-control" id="placeAddress_1" name="places[1][address]" rows="2" ></textarea>
                    </div>
                    <div class="col-md-2">
                        <label for="checkIn_1">Check In</label>
                        <input type="date" class="form-control" id="checkIn_1" name="places[1][check_in]" >
                    </div>
                    <div class="col-md-2">
                        <label for="checkOut_1">Check Out</label>
                        <input type="date" class="form-control" id="checkOut_1" name="places[1][check_out]" >
                    </div>
                    <div class="col-md-12 text-end">
                        <button type="button" class="btn btn-danger btn-sm remove-place" style="display: none;">Remove</button>
                    </div>
                </div>
            </div>
        `);
                $('#giftSelect').val('');

                loadExistingDetails(memberId, '', function(data) {
                    console.log("Fetched details:", data);
                    if (data) {
                        setTimeout(() => {
                            populateDetailForm(data);
                            loadPlaceTypes(() => {
                                setEventDateConstraints(eventId); // Set date constraints
                                $('#detailModal').modal('show');
                            });
                        }, 100);
                    } else {
                        loadPlaceTypes(() => {
                            setEventDateConstraints(eventId); // Set date constraints
                            $('#detailModal').modal('show');
                        });
                    }
                });
            });

            $('#inviteMemberTable tbody').off('click', '.add-family-details-btn').on('click', '.add-family-details-btn', function(e) {
                e.preventDefault();
                const familyId = $(this).data('family-id');
                const memberId = $(this).data('member-id');
                const eventId = $('#eventSelect').val();

                $('#detailMemberId').val(memberId);
                $('#detailFamilyMemberId').val(familyId);
                $('#arrivalMode').val('');
                $('#departureMode').val('');
                $('#arrivalDynamicFields').empty();
                $('#arrivalDetailsRow').empty();
                $('#departureDynamicFields').empty();
                $('#departureDetailsRow').empty();
                $('#tiffinRow').css('display', 'none');
                $('#tiffinCheck').prop('checked', false);
                placeCount = 1;
                $('#placeDetailsContainer').html(`
                    <div class="place-entry" data-index="1">
                        <div class="row mb-2">
                            <div class="col-md-3">
                                <label for="placeType_1">Select Place</label>
                                <select class="form-select" id="placeType_1" name="places[1][place_id]" >
                                    <option value="">Select Place</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="placeRoomNo_1">Place Room No</label>
                                <input type="text" class="form-control" id="placeRoomNo_1" name="places[1][room_no]" >
                            </div>
                            <div class="col-md-3">
                                <label for="placeAddress_1">Place Address</label>
                                <textarea class="form-control" id="placeAddress_1" name="places[1][address]" rows="2" ></textarea>
                            </div>
                            <div class="col-md-2">
                                <label for="checkIn_1">Check In</label>
                                <input type="date" class="form-control" id="checkIn_1" name="places[1][check_in]" >
                            </div>
                            <div class="col-md-2">
                                <label for="checkOut_1">Check Out</label>
                                <input type="date" class="form-control" id="checkOut_1" name="places[1][check_out]" >
                            </div>
                            <div class="col-md-12 text-end">
                                <button type="button" class="btn btn-danger btn-sm remove-place" style="display: none;">Remove</button>
                            </div>
                        </div>
                    </div>
                `);
                $('#giftSelect').val('');

                loadExistingDetails(memberId, familyId, function(data) {
                    populateDetailForm(data);
                    loadPlaceTypes(() => {
                        setEventDateConstraints(eventId); // Set date constraints
                        $('#detailModal').modal('show');
                    });
                });
            });

            // $(document).off('click', '.add-family-member').on('click', '.add-family-member', function(e) {
            //     e.preventDefault();
            //     const memberId = $(this).data('member-id');
            //     const $modal = $("#addMemberModal");
            //     $modal.modal("show");
            //     $modal.find('#memberId').val(memberId);
            //     $modal.find('#addMemberForm')[0].reset();
            //     $modal.find('#familyFieldsContainer').empty();
            //     $modal.find('#family_count').val('0');

            //     $('#addFamilyBtn').off('click').on('click', function() {
            //         let $container = $modal.find("#familyFieldsContainer");
            //         let familyCount = parseInt($modal.find("#family_count").val()) || 0;
            //         if (familyCount <= 0) {
            //             $container.empty().html("<p>Please enter a valid number greater than 0.</p>");
            //             return;
            //         }
            //         let existingFields = $container.find(".family-member").length;
            //         if (familyCount > existingFields) {
            //             for (let i = existingFields + 1; i <= familyCount; i++) {
            //                 $container.append(`
            //                     <div class="row mb-2 family-member" id="member_${i}">
            //                         <div class="col-md-5">
            //                             <input type="text" class="form-control" name="family_members[${i}][name]" placeholder="Member Name" >
            //                         </div>
            //                        <div class="col-md-5">
            //                             <input type="tel" class="form-control" name="family_members[${i}][mobile_no]"
            //                                 placeholder="Member Mobile Number"
            //                                  >
            //                             <div class="invalid-feedback">Please enter a valid 10-digit mobile number.</div>
            //                         </div>
            //                         <div class="col-md-2">
            //                             <button type="button" class="btn btn-danger btn-sm remove-member" data-id="member_${i}">×</button>
            //                         </div>
            //                     </div>
            //                 `);
            //             }
            //         } else if (familyCount < existingFields) {
            //             for (let i = existingFields; i > familyCount; i--) {
            //                 $container.find(`#member_${i}`).remove();
            //             }
            //         }
            //         $modal.find("#family_count").val($container.find(".family-member").length);
            //     });

            //     $modal.off('click', '.remove-member').on('click', '.remove-member', function() {
            //         let $row = $(this).closest('.family-member');
            //         let id = $(this).data('id');
            //         $modal.find(`#${id}`).remove();
            //         let remainingCount = $modal.find(".family-member").length;
            //         $modal.find("#family_count").val(remainingCount);
            //     });

            //     // Real-time validation for mobile input
            //     $(document).on('input', '.mobile-input', function() {
            //         const $input = $(this);
            //         const value = $input.val().trim();

            //         if (/^\d{10}$/.test(value)) {
            //             $input.removeClass('is-invalid');
            //         } else {
            //             $input.addClass('is-invalid');
            //         }
            //     });

            //     $(document).on('input', 'input[name^="family_members"][name$="[mobile_no]"]', function() {
            //         const $input = $(this);
            //         const value = $input.val().trim();
            //         console.log('Mobile input:', value);
            //         if (/^\d{10}$/.test(value)) {
            //             $input.removeClass('is-invalid');
            //             $input.next('.invalid-feedback').hide();
            //         } else {
            //             $input.addClass('is-invalid');
            //             $input.next('.invalid-feedback').show();
            //         }
            //     });
            //     $('#addMemberForm').off('submit').on('submit', function(e) {
            //         e.preventDefault();
            //         let selectedEventId = $('#eventSelect').val();
            //         let $form = $(this);

            //         // Clear previous validation states
            //         $form.find('.form-control').removeClass('is-invalid');
            //         $form.find('.invalid-feedback').hide();

            //         // Check HTML5 validation
            //         if (!$form[0].checkValidity()) {
            //             $form[0].reportValidity();
            //             return;
            //         }

            //         let formData = $form.serializeArray();
            //         let dataToSend = {
            //             memberid: $('#memberId').val(),
            //             family_count: $('#family_count').val(),
            //             family_members: [],
            //         };

            //         if ($('#addToMainTable').prop('checked')) {
            //             dataToSend.status = 'permanent';
            //         } else {
            //             dataToSend.status = 'temporary';
            //             dataToSend.event_id = selectedEventId;
            //         }

            //         // Parse form data into family_members array
            //         formData.forEach(item => {
            //             let match = item.name.match(/family_members\[(\d+)\]\[(name|mobile_no)\]/);
            //             if (match) {
            //                 let index = parseInt(match[1]);
            //                 let field = match[2];
            //                 if (!dataToSend.family_members[index]) {
            //                     dataToSend.family_members[index] = {};
            //                 }
            //                 dataToSend.family_members[index][field] = item.value.trim();
            //             }
            //         });

            //         // Validate family members
            //         let isValid = true;
            //         dataToSend.family_members = dataToSend.family_members.filter((member, index) => {
            //             if (!member || !member.name || !member.mobile_no) return false;

            //             const $mobileInput = $(`[name="family_members[${index}][mobile_no]"]`);
            //             if (!/^\d{10}$/.test(member.mobile_no)) {
            //                 isValid = false;
            //                 $mobileInput.addClass('is-invalid');
            //                 $mobileInput.next('.invalid-feedback').show();
            //                 return false;
            //             } else {
            //                 $mobileInput.removeClass('is-invalid');
            //                 $mobileInput.next('.invalid-feedback').hide();
            //             }
            //             return true;
            //         });

            //         if (!isValid || dataToSend.family_members.length === 0) {
            //             if (dataToSend.family_members.length === 0) {
            //                 Swal.fire({
            //                     icon: 'warning',
            //                     title: 'Validation Error',
            //                     text: 'Please add at least one valid family member.'
            //                 });
            //             }
            //             return;
            //         }

            //         // Proceed with AJAX
            //         $.ajax({
            //             url: '<?= CONTROLLER_URL ?>/invites/add-family-members.php',
            //             type: 'POST',
            //             data: JSON.stringify(dataToSend),
            //             contentType: 'application/json',
            //             dataType: 'json',
            //             success: function(response) {
            //                 if (response.status === 'success') {
            //                     const newlyAddedFamilyMembers = response.family_members;

            //                     Swal.fire({
            //                         icon: 'success',
            //                         title: 'Success',
            //                         text: 'Family members added successfully!',
            //                         timer: 2000,
            //                         timerProgressBar: true,
            //                         showConfirmButton: false
            //                     });

            //                     $('#addMemberModal').modal('hide');
            //                     updateMemberRow(dataToSend.memberid, newlyAddedFamilyMembers);
            //                 } else {
            //                     Swal.fire({
            //                         icon: 'error',
            //                         title: 'Error',
            //                         text: response.message || 'Failed to add family members'
            //                     });
            //                 }
            //             },
            //             error: function(xhr, status, error) {
            //                 Swal.fire({
            //                     icon: 'error',
            //                     title: 'Error',
            //                     text: 'An error occurred while adding family members: ' + error
            //                 });
            //             }
            //         });
            //     });


            // });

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
                            <input type="text" class="form-control" name="family_members[${i}][name]" placeholder="Member Name">
                        </div>
                        <div class="col-md-5">
                            <input type="tel" class="form-control" name="family_members[${i}][mobile_no]" placeholder="Member Mobile Number">
                            <div class="invalid-feedback">Please enter a valid 10-digit mobile number.</div>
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
                    let id = $(this).data('id');
                    $modal.find(`#${id}`).remove();
                    let remainingCount = $modal.find(".family-member").length;
                    $modal.find("#family_count").val(remainingCount);
                });

                // Real-time validation for mobile input (optional, only validate if not empty)
                $(document).on('input', 'input[name^="family_members"][name$="[mobile_no]"]', function() {
                    const $input = $(this);
                    const value = $input.val().trim();
                    if (value === '' || /^\d{10}$/.test(value)) {
                        $input.removeClass('is-invalid');
                        $input.next('.invalid-feedback').hide();
                    } else {
                        $input.addClass('is-invalid');
                        $input.next('.invalid-feedback').show();
                    }
                });

                $('#addMemberForm').off('submit').on('submit', function(e) {
                    e.preventDefault();
                    let selectedEventId = $('#eventSelect').val();
                    let $form = $(this);

                    // Clear previous validation states
                    $form.find('.form-control').removeClass('is-invalid');
                    $form.find('.invalid-feedback').hide();

                    // Check HTML5 validation
                    if (!$form[0].checkValidity()) {
                        $form[0].reportValidity();
                        return;
                    }

                    let formData = $form.serializeArray();
                    let dataToSend = {
                        memberid: $('#memberId').val(),
                        family_count: $('#family_count').val(),
                        family_members: [],
                    };

                    if ($('#addToMainTable').prop('checked')) {
                        dataToSend.status = 'permanent';
                    } else {
                        dataToSend.status = 'temporary';
                        dataToSend.event_id = selectedEventId;
                    }

                    // Parse form data into family_members array
                    formData.forEach(item => {
                        let match = item.name.match(/family_members\[(\d+)\]\[(name|mobile_no)\]/);
                        if (match) {
                            let index = parseInt(match[1]);
                            let field = match[2];
                            if (!dataToSend.family_members[index]) {
                                dataToSend.family_members[index] = {};
                            }
                            dataToSend.family_members[index][field] = item.value.trim();
                        }
                    });

                    // Validate family members
                    let isValid = true;
                    dataToSend.family_members = dataToSend.family_members.filter((member, index) => {
                        if (!member || !member.name) return false;

                        const $mobileInput = $(`[name="family_members[${index}][mobile_no]"]`);
                        if (member.mobile_no && !/^\d{10}$/.test(member.mobile_no)) {
                            isValid = false;
                            $mobileInput.addClass('is-invalid');
                            $mobileInput.next('.invalid-feedback').show();
                            return false;
                        } else {
                            $mobileInput.removeClass('is-invalid');
                            $mobileInput.next('.invalid-feedback').hide();
                        }
                        return true;
                    });

                    if (!isValid || dataToSend.family_members.length === 0) {
                        if (dataToSend.family_members.length === 0) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Validation Error',
                                text: 'Please add at least one valid family member.'
                            });
                        }
                        return;
                    }

                    // Proceed with AJAX
                    $.ajax({
                        url: '<?= CONTROLLER_URL ?>/invites/add-family-members.php',
                        type: 'POST',
                        data: JSON.stringify(dataToSend),
                        contentType: 'application/json',
                        dataType: 'json',
                        success: function(response) {
                            if (response.status === 'success') {
                                const newlyAddedFamilyMembers = response.family_members;

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: 'Family members added successfully!',
                                    timer: 2000,
                                    timerProgressBar: true,
                                    showConfirmButton: false
                                });

                                $('#addMemberModal').modal('hide');
                                updateMemberRow(dataToSend.memberid, newlyAddedFamilyMembers);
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
                let newFamilyMemberCount = 0;

                $('.row-check:checked').each(function() {
                    let row = table.row($(this).closest('tr'));
                    let rowData = row.data();
                    let rowIndex = row.index();

                    $(`.family-table[data-row="${rowIndex}"] .family-check:checked`).each(function() {
                        let familyMemberId = $(this).data('family-id');
                        if (!invitedFamilyMembers.has(String(familyMemberId))) {
                            invites.push({
                                event_id: selectedEventId,
                                member_id: rowData.id,
                                family_member_id: familyMemberId
                            });
                            newFamilyMemberCount++;
                        }
                    });
                });

                if (invites.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No New Family Members',
                        text: 'No new family members selected to invite!',
                        timer: 2000,
                        timerProgressBar: true,
                        showConfirmButton: false
                    });
                    return;
                }

                $.ajax({
                    url: '<?= CONTROLLER_URL ?>/invites/invited-members.php',
                    type: 'POST',
                    data: {
                        invites: JSON.stringify(invites)
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            invites.forEach(invite => {
                                if (invite.family_member_id) {
                                    invitedFamilyMembers.add(String(invite.family_member_id));
                                    // Show the "Uninvite" button for newly invited family members
                                    let $familyRow = $(`.family-check[data-family-id="${invite.family_member_id}"]`).closest('tr');
                                    $familyRow.find('.uninvite-btn').css('display', 'inline-block');
                                }
                            });

                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: 'Invites sent to ' + newFamilyMemberCount + ' family members successfully!',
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

        $('#arrivalMode').on('change', function() {
            updateArrivalFields($(this).val());
        });

        $('#departureMode').on('change', function() {
            updateDepartureFields($(this).val());
        });

        $('#addMoreplace').on('click', function() {
            let existingPlaces = [];
            $('.place-entry').each(function() {
                const index = $(this).data('index');
                existingPlaces.push({
                    place_id: $(`#placeType_${index}`).val(),
                    roomNo: $(`#placeRoomNo_${index}`).val(),
                    address: $(`#placeAddress_${index}`).val(),
                    checkIn: $(`#checkIn_${index}`).val(),
                    checkOut: $(`#checkOut_${index}`).val()
                });
            });
            addPlaceFields();
            existingPlaces.forEach((place, index) => {
                const placeIndex = index + 1;
                if ($(`#placeType_${placeIndex}`).length) {
                    $(`#placeType_${placeIndex}`).val(place.place_id);
                    $(`#placeRoomNo_${placeIndex}`).val(place.roomNo);
                    $(`#placeAddress_${placeIndex}`).val(place.address);
                    $(`#checkIn_${placeIndex}`).val(place.checkIn);
                    $(`#checkOut_${placeIndex}`).val(place.checkOut);
                }
            });
            setMinDateForCheckIn();
        });

        $('#placeDetailsContainer').on('click', '.remove-place', function() {
            $(this).closest('.place-entry').remove();
            placeCount--;
            updatePlaceCount();
            toggleRemoveButtons();
        });

        $('#detailForm').on('submit', function(e) {
            e.preventDefault();
            let isValid = true;
            $('.place-entry').each(function() {
                const index = $(this).data('index');
                const $checkInInput = $(`#checkIn_${index}`);
                const $checkOutInput = $(`#checkOut_${index}`);
                if (!validateDates($checkInInput, $checkOutInput)) {
                    isValid = false;
                }
            });
            if (!isValid || !this.checkValidity()) {
                this.reportValidity();
                return;
            }
            const eventId = $('#eventSelect').val();
            const memberId = $('#detailMemberId').val();
            const familyMemberId = $('#detailFamilyMemberId').val();
            const arrivalMode = $('#arrivalMode').val();
            const departureMode = $('#departureMode').val();
            const tiffinRequired = $('#tiffinCheck').is(':checked');
            const placeCountValue = $('#placeCount').val();
            const gifts = $('.gift-checkbox:checked').map(function() {
                return $(this).val();
            }).get();
            let arrivalDetails = {};
            let departureDetails = {};
            let places = [];
            switch (arrivalMode) {
                case 'air':
                    arrivalDetails = {
                        mode: 'air',
                        flightNumber: $('#arrivalFlightNumber').val(),
                        flightName: $('#arrivalFlightName').val(),
                        airport: $('#arrivalAirport').val(),
                        arrivalTerminal: $('#arrivalTerminal').val(),
                        arrivalDateAir: $('#arrivalDateAir').val(),
                        arrivalTimeAir: $('#arrivalTimeAir').val()
                    };
                    break;
                case 'train':
                    arrivalDetails = {
                        mode: 'train',
                        trainNumber: $('#arrivalTrainNumber').val(),
                        trainName: $('#arrivalTrainName').val(),
                        station: $('#arrivalStation').val(),
                        arrivalDateTrain: $('#arrivalDateTrain').val(),
                        arrivalTimeTrain: $('#arrivalTimeTrain').val()
                    };
                    break;
                case 'road':
                    const arrivalRoadMode = $('#arrivalRoadMode').val();
                    if (arrivalRoadMode === 'bus') {
                        arrivalDetails = {
                            mode: 'road',
                            roadMode: 'bus',
                            busName: $('#arrivalBusName').val(),
                            busStop: $('#arrivalBusStop').val(),
                            busNo: $('#arrivalBusNo').val(),
                            arrivalDateBus: $('#arrivalDateBus').val(),
                            arrivalTimeBus: $('#arrivalTimeBus').val()
                        };
                    } else if (arrivalRoadMode === 'self') {
                        arrivalDetails = {
                            mode: 'road',
                            roadMode: 'self',
                            arrivalDateSelf: $('#arrivalDateSelf').val(),
                            arrivalTimeSelf: $('#arrivalTimeSelf').val()
                        };
                    }
                    break;
            }
            switch (departureMode) {
                case 'air':
                    departureDetails = {
                        mode: 'air',
                        flightNumber: $('#departureFlightNumber').val(),
                        flightName: $('#departureFlightName').val(),
                        airport: $('#departureAirport').val(),
                        depatureTerminal: $('#departureTerminal').val(),
                        departureDateAir: $('#departureDateAir').val(),
                        departureTimeAir: $('#departureTimeAir').val()
                    };
                    break;
                case 'train':
                    departureDetails = {
                        mode: 'train',
                        trainNumber: $('#departureTrainNumber').val(),
                        trainName: $('#departureTrainName').val(),
                        station: $('#departureStation').val(),
                        departureDateTrain: $('#departureDateTrain').val(),
                        departureTimeTrain: $('#departureTimeTrain').val()
                    };
                    break;
                case 'road':
                    const departureRoadMode = $('#departureRoadMode').val();
                    if (departureRoadMode === 'bus') {
                        departureDetails = {
                            mode: 'road',
                            roadMode: 'bus',
                            busName: $('#departureBusName').val(),
                            busStop: $('#departureBusStop').val(),
                            busNo: $('#departureBusNo').val(),
                            departureDateBus: $('#departureDateBus').val(),
                            departureTimeBus: $('#departureTimeBus').val()
                        };
                    } else if (departureRoadMode === 'self') {
                        departureDetails = {
                            mode: 'road',
                            roadMode: 'self',
                            departureDateSelf: $('#departureDateSelf').val(),
                            departureTimeSelf: $('#departureTimeSelf').val()
                        };
                    }
                    break;
            }
            $('.place-entry').each(function() {
                const index = $(this).data('index');
                places.push({
                    place_id: $(`#placeType_${index}`).val(),
                    roomNo: $(`#placeRoomNo_${index}`).val(),
                    address: $(`#placeAddress_${index}`).val(),
                    checkIn: $(`#checkIn_${index}`).val(),
                    checkOut: $(`#checkOut_${index}`).val()
                });
            });
            $.ajax({
                url: '<?= CONTROLLER_URL ?>/invites/save-details.php',
                type: 'POST',
                data: JSON.stringify({
                    event_id: eventId,
                    memberId: memberId,
                    familyMemberId: familyMemberId,
                    arrivalDetails: arrivalDetails,
                    departureDetails: departureDetails,
                    tiffinRequired: tiffinRequired,
                    places: places,
                    placeCount: placeCountValue,
                    gifts: gifts
                }),
                contentType: 'application/json',
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        timer: 2000
                    });

                    if (typeof table !== 'undefined') {
                        table.ajax.reload(null, false); // `false` keeps the current pagination
                    } else {
                        console.error("DataTable 'table' is not initialized");
                    }

                    $('#detailModal').modal('hide');
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to save details: ' + (xhr.responseText || error)
                    });
                }
            });
        });


        // Add this within setupTableEvents or as a separate event handler
        // Event handler for uninvite buttons
        $('#inviteMemberTable tbody, .family-table tbody').off('click', '.uninvite-btn').on('click', '.uninvite-btn', function(e) {
            e.preventDefault();
            const $button = $(this);
            const memberId = $button.data('member-id');
            const familyMemberId = $button.data('family-id'); // Will be undefined for main member

            // // Debug output
            // console.log('Clicked Button HTML:', $button.prop('outerHTML'));
            // console.log('Member ID:', memberId);
            // console.log('Family Member ID:', familyMemberId);

            Swal.fire({
                title: 'Are you sure?',
                text: `Do you want to uninvite this ${familyMemberId ? 'family member' : 'member'}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, uninvite!'
            }).then((result) => {
                if (result.isConfirmed) {
                    uninviteMember(memberId, familyMemberId, $button);
                }
            });
        });

        // Function to handle uninvite AJAX request
        function uninviteMember(memberId, familyMemberId, $button) {
            const eventId = $('#eventSelect').val();
            if (!eventId) {
                Swal.fire({
                    icon: 'error',
                    title: 'No Event Selected',
                    text: 'Please select an event first!'
                });
                return;
            }

            let postData = {
                event_id: eventId,
                member_id: memberId
            };
            if (familyMemberId) {
                postData.family_member_id = familyMemberId;
            }

            $.ajax({
                url: '<?= CONTROLLER_URL ?>/invites/uninvite-member.php',
                type: 'POST',
                data: postData,
                dataType: 'json',
                beforeSend: function() {
                    $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing');
                },
                success: function(response) {
                    if (response.success === true) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message || 'Successfully uninvited!',
                            timer: 2000,
                            timerProgressBar: true,
                            showConfirmButton: false
                        });

                        if (familyMemberId) {
                            invitedFamilyMembers.delete(String(familyMemberId));
                            $button.closest('tr').find('.fa-check').remove();
                            $button.closest('tr').find('.family-check').prop('checked', false);
                            $button.css('display', 'none'); // Hide the "Uninvite" button
                        } else {
                            invitedMembers.delete(String(memberId));
                            const $row = $button.closest('tr');
                            $row.find('.fa-check').remove();
                            $row.find('.row-check').prop('checked', false);
                            $button.css('display', 'none'); // Hide the "Uninvite" button
                            if ($row.hasClass('parent')) {
                                memberTable.row($row).child.hide();
                            }
                            const rowData = memberTable.row($row).data();
                            if (rowData && rowData.family_members) {
                                rowData.family_members.forEach(member => {
                                    invitedFamilyMembers.delete(String(member.id));
                                });
                                memberTable.row($row).child(formatFamilyMembers(rowData, $row.index())).show();
                            }
                        }
                        updateInviteButton();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message || 'Failed to uninvite'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An error occurred while uninviting: ' + error
                    });
                },
                complete: function() {
                    $button.prop('disabled', false).html('<i class="fas fa-ban"></i> Uninvite');
                }
            });
        }


        $('#eventSelect').on('change', function() {
            const eventId = $(this).val();
            loadMembers();
            loadGifts(); // Ensure this is called
        });

        loadEvents();
        loadMembers();
        setMinDateForCheckIn();
        attachDateValidation();
    });
</script>