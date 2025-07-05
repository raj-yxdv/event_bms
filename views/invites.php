<?php include 'layout/header.php'; ?>

<style>
    /* Ensure the table container takes full available width */
    .custom-responsive {
        width: 100%;
        overflow-x: unset;
    }

    Table setup .custom-responsive table {
        width: 100% !important;
        table-layout: auto;
        min-width: 1200px;
    }

    /* Default table min-width (for Invited Members) */
    .custom-responsive table {
        width: 100% !important;
        table-layout: auto;
        min-width: 1200px;
    }

    /* When "Uninvited Members" filter is selected */
    body.uninvited-filter .custom-responsive table {
        min-width: 1000px !important;
    }

    /* When sidebar is collapsed (any screen size) */
    body.sidebar-collapse .custom-responsive table {
        min-width: 1000px !important;
    }

    /* When both sidebar is collapsed AND "Uninvited Members" filter is selected */
    body.sidebar-collapse.uninvited-filter .custom-responsive table {
        min-width: 800px !important;
    }

    .uninvite-btn {
        margin-top: 5px;
    }

    /* Responsive behavior for smaller screens */
    .custom-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    /* For very large screens */
    @media screen and (min-width: 1500px) {
        .custom-responsive {
            width: auto;
            margin: 0 auto;
            justify-content: center;
        }

        .custom-responsive table {
            min-width: 1400px;
            width: 1400px !important;
        }

        /* When sidebar is collapsed on large screens */
        body.sidebar-collapse .custom-responsive {
            display: flex;
            justify-content: center;
            overflow-x: unset !important;
        }

        body.sidebar-collapse .custom-responsive table {
            margin: 0 auto;
            width: 1400px !important;
            min-width: 1400px !important;
            table-layout: auto;
        }
    }

    /* When sidebar is collapsed (any screen size) */
    body.sidebar-collapse .custom-responsive {
        display: flex;
        justify-content: center;
        overflow-x: unset !important;
    }

    body.sidebar-collapse .custom-responsive table {
        margin: 0 auto;
        width: auto !important;
        min-width: 1300px !important;
        table-layout: auto;
    }

    body.sidebar-collapse .uninvite-btn {
        margin-top: 0px !important;
    }

    /* DataTables responsive plugin adjustments */
    table.dataTable.dtr-inline.collapsed>tbody>tr>td.dtr-control:before,
    table.dataTable.dtr-inline.collapsed>tbody>tr>th.dtr-control:before {
        content: '\f067';
        /* Font Awesome plus icon */
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
    }

    /* Fix padding and alignment for responsive cells */
    table.dataTable.dtr-inline.collapsed>tbody>tr>td.dtr-data,
    table.dataTable.dtr-inline.collapsed>tbody>tr>th.dtr-data {
        padding-left: 30px;
    }

    /* Action column button spacing and layout */
    #inviteFamilyMemberTable .dt-body-center .add-family-details-btn,
    #inviteFamilyMemberTable .dt-body-center .uninvite-btn {
        margin-right: 5px;
    }

    #inviteFamilyMemberTable .dt-body-center .btn {
        white-space: nowrap;
    }

    #inviteFamilyMemberTable td:last-child {
        text-align: left;
        vertical-align: middle;
    }
</style>

<!-- Ensure Font Awesome is included -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class=" row">
                <div class="col-sm-6">
                    <h1 class="mb-0 mx-3">Invites</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item" style="color: #000000 !important;">
                            <a href="index.php" style="color: #000000 !important; text-decoration: none;">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Invites </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="container mb-3">
        <div class="row">
            <div class="col-md-4">
                <label for="eventSelect">Select an Event:</label>
                <select id="eventSelect" class="form-select">
                    <option value="">Select an Event</option>
                </select>
            </div>
            <div class="col-md-4">
                <label for="inviteFilter">Invited or Uninvited Members Filter:</label>
                <select id="inviteFilter" class="form-select">
                    <option>Select Filter</option>
                    <option value="invited">Invited Members</option>
                    <option value="uninvited">Uninvited Members</option>
                </select>
            </div>
        </div>
    </div>
    <div class="container text-end mt-3">
        <button id="inviteButton" class="btn btn-primary" disabled>Invite</button>
    </div>
    <div class="container mb-3">
        <div class="col-md-12">
            <div id="noEventMessage" class="alert alert-info"
                style="display: none; background-color: transparent; text-align: center; border: none; color: black;">
                Please select an event to invite family members.
            </div>
        </div>
    </div>

    <div class="container" id="tableContainer" style="display: none;">
        <div class="custom-responsive">
            <table id="inviteFamilyMemberTable" class="table table-striped table-bordered ml-3">
                <thead>
                    <tr>
                        <th id="selectAllCheckbox"><input type="checkbox" id="selectAll"></th>
                        <th>ID</th>
                        <th style="background-color: E8E8E8;">Member Name</th>
                        <th>Family Name</th>
                        <th>Contact No</th>
                        <th>Category</th>
                        <th>Subcategory</th>
                        <th><i class="fa fa-plane" style="font-size:20px; transform: rotate(15deg);" title="Arrival"></i><br>
                            <hr style="width: 20px; margin: 5px auto; border: 1px solid;">
                        </th>
                        <th><i class="fa fa-plane" style="font-size:20px; transform: rotate(330deg);"></i><br>
                            <hr style="width: 20px; margin: 5px auto; border: 1px solid;">
                        </th>
                        <th><i class="fa-solid fa-house" style="font-size:20px;"></i>
                            <hr style="width: 20px; margin: 5px auto; border: 1px solid;">
                        </th>
                        <th><i class="fa fa-gift" style="font-size:20px;" aria-hidden="true">
                                <hr style="width: 20px; margin: 5px auto; border: 1px solid;">
                            </i></th>
                        <th>
                            <img src="<?= IMG_URL ?>tiffin/box2.png" width="25px" height="25px" alt="">
                            <hr style="width: 20px; margin: 5px auto; border: 1px solid;">
                        </th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be inserted via AJAX -->
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="addMemberModal" tabindex="-1" aria-labelledby="addmemberLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addmemberLabel">Add Family Member</h5>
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

    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="detailModal" tabindex="-1" aria-labelledby="detailLabel" aria-hidden="true">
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
                                    <h5 style="color: forestgreen;" class="form-check-label" for="tiffinCheck">Tiffin</h5>
                                    <input type="checkbox" class="form-check-input" id="tiffinCheck" name="tiffin">
                                </div>
                            </div>
                        </div>
                        <h5 style="color: brown;">Stay Details</h5>
                        <div class="row mb-3" id="placeDetailsContainer">
                            <div class="place-entry" data-index="1">
                                <div class="row mb-2">
                                    <div class="col-md-3">
                                        <label for="placeType_1">Select Place</label>
                                        <select class="form-select" id="placeType_1" name="places[1][place_id]">
                                            <option value="">Select Place Type</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label for="placeRoomNo_1">Place Room No</label>
                                        <input type="text" class="form-control" id="placeRoomNo_1" name="places[1][room_no]">
                                    </div>
                                    <!-- <div class="col-md-3">
                                        <label for="placeAddress_1">Place Address</label>
                                        <textarea class="form-control" id="placeAddress_1" name="places[1][address]" rows="2"></textarea>
                                    </div> -->
                                    <div class="col-md-2">
                                        <label for="checkIn_1">Check In</label>
                                        <input type="date" class="form-control" id="checkIn_1" name="places[1][check_in]">
                                    </div>
                                    <div class="col-md-2">
                                        <label for="checkOut_1">Check Out</label>
                                        <input type="date" class="form-control" id="checkOut_1" name="places[1][check_out]">
                                    </div>
                                    <div class="col-md-12 text-end">
                                        <button type="button" class="btn btn-danger btn-sm remove-place" style="display: none;">Remove</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-1">
                            <div class="col-md-12 text-end">
                                <button type="button" class="btn btn-info" id="addMoreplace">Add More</button>
                            </div>
                        </div>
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
        let familyMemberTable;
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

        let eventDates = {};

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
                            const eventEndDate = new Date(event.end_date);
                            eventEndDate.setHours(23, 59, 59, 999); // include the full day
                            return currentDate <= eventEndDate;
                        });

                        activeEvents.forEach(event => {
                            eventDates[event.id] = {
                                start_date: event.start_date,
                                end_date: event.end_date
                            };
                        });

                        populateEventDropdown(activeEvents);
                        const selectedEventId = $('#eventSelect').val();
                        if (selectedEventId) {
                            loadFamilyMembers(selectedEventId);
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

            // Calculate min check-in (2 days before start date) and max check-out (2 days after end date)
            const startDate = new Date(start_date);
            const endDate = new Date(end_date);
            const minCheckIn = new Date(startDate);
            minCheckIn.setDate(startDate.getDate() - 2);
            const maxCheckOut = new Date(endDate);
            maxCheckOut.setDate(endDate.getDate() + 2);

            const minCheckInFormatted = minCheckIn.toISOString().split('T')[0];
            const maxCheckOutFormatted = maxCheckOut.toISOString().split('T')[0];

            $('input[id^="checkIn_"]').each(function() {
                $(this).attr('min', minCheckInFormatted);
                $(this).attr('max', maxCheckOutFormatted);
            });

            $('input[id^="checkOut_"]').each(function() {
                $(this).attr('min', minCheckInFormatted);
                $(this).attr('max', maxCheckOutFormatted);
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
                        responseText: xhr.responseText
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

        function loadFamilyMembers(callback) {
            const selectedEventId = $('#eventSelect').val();
            if (!selectedEventId) {
                updateVisibility(false);
                $('#tableContainer').hide();
                if (familyMemberTable) {
                    familyMemberTable.clear().draw();
                }
                if (typeof callback === 'function') callback();
                return;
            }
            updateVisibility(true);
            $('#tableContainer').show();
            $('#inviteFamilyMemberTable').addClass('loading');
            $.ajax({
                url: '<?= CONTROLLER_URL ?>/invites/get-all-members-data.php',
                type: 'POST',
                data: {
                    id: 'all',
                    event_id: selectedEventId
                },
                dataType: 'json',
                success: function(response) {
                    $('#inviteFamilyMemberTable').removeClass('loading');
                    if (response.status === 'success' && response.data) {
                        invitedFamilyMembers.clear();

                        // Filter to include only family members (those with family_member_id)
                        const filteredFamilyMembers = response.data
                            .filter(row => row.family_member_id)
                            .filter(row => {
                                const temporaryFamilyMember = row.family_member_status;
                                const familyMemberEventId = row.family_member_event_id;
                                return (temporaryFamilyMember === "temporary" && familyMemberEventId === selectedEventId) ||
                                    (temporaryFamilyMember !== "temporary");
                            });

                        // Populate invitedFamilyMembers based on family_member_checked
                        filteredFamilyMembers.forEach(row => {
                            if (row.family_member_checked === "true" || row.family_member_checked === true) {
                                invitedFamilyMembers.add(String(row.family_member_id));
                            }
                        });

                        let processedData = processFamilyMemberData(filteredFamilyMembers);
                        if (!familyMemberTable) {
                            familyMemberTable = initializeTable(processedData);
                        } else {
                            familyMemberTable.clear().rows.add(processedData).draw(false);
                            attachSelectAllEvent();
                        }

                        if (typeof callback === 'function') callback();
                    } else {
                        if (!familyMemberTable) {
                            familyMemberTable = initializeTable([]);
                        }
                    }
                },
                error: function(xhr, status, error) {
                    $('#inviteFamilyMemberTable').removeClass('loading');
                    if (!familyMemberTable) {
                        familyMemberTable = initializeTable([]);
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Network Error',
                        text: 'Failed to load family members. Please try again.'
                    });
                }
            });
        }

        function processFamilyMemberData(rawData) {
            const familyMembers = {};

            rawData.forEach(row => {
                if (row.family_member_id && !familyMembers[row.family_member_id]) {
                    // Combine full address
                    let fullAddress = [row.address_1, row.address_2, row.road, row.landmark, row.city_name, row.state, row.pincode]
                        .filter(Boolean)
                        .join(', ');
                    // Combine full name
                    let fullName = [row.first_name, row.middle_name, row.last_name]
                        .filter(name => name && name.trim() !== '')
                        .join(' ');
                    familyMembers[row.family_member_id] = {
                        id: String(row.family_member_id),
                        contact_name: row.family_member_name,
                        full_name: fullName,
                        contact_no: row.family_member_mobile_no || '',
                        address: fullAddress,
                        category: row.category || 'N/A',
                        subcategory: row.sub_cat_name || 'N/A',
                        member_id: row.member_id,
                        arrival_check: row.arrival_transport_valid_check,
                        depature_check: row.departure_transport_valid_check,
                        stay_check: row.stay_check,
                        gift_id: row.gift_id,
                        tiffin: row.tiffin,
                        filterInvitedOrUninvited: row.family_member_checked
                    };
                }
            });

            return Object.values(familyMembers);
        }
        // let isInvited = invitedFamilyMembers.has(String(data.id));
        // return `<input type="checkbox" class="row-check" data-id="${data.id}" ${isInvited ? 'checked' : ''}>`;

        function initializeTable(data) {
            let table = $('#inviteFamilyMemberTable').DataTable({
                "data": data,
                "columns": [{
                        "data": null,
                        "orderable": false,
                        "render": function(data) {
                            let isInvited = invitedFamilyMembers.has(String(data.id));
                            return `<input type="checkbox" class="row-check" data-id="${data.id}">`;
                        },
                        // "width": "6%"
                    },
                    {
                        "data": null,
                        "render": function(data, type, row, meta) {
                            return meta.row + 1;
                        },
                        // "width": "5%"
                    },
                    {
                        "data": 'contact_name',
                        // "render": function(data) {
                        //     let isInvited = invitedFamilyMembers.has(String(data.id));
                        //     let invitedMark = isInvited ? '<i class="fas fa-check text-success me-2"></i>' : '';
                        //     return invitedMark + data.contact_name;
                        // },
                        // "width": "7%"
                        createdCell: (cell, rowData, rowIndex, colIndex, settings) => {
                        // Apply red color and white text color for debited column
                        $(cell).css({
                            'color': 'black',
                            'background-color': 'E8E8E8'
                        });
                    }
                    },
                    {
                        "data": "full_name",
                        // "width": "7%"
                    },

                    {
                        "data": "contact_no",
                        // "width": "7%"
                    },
                    {
                        "data": "category",
                        // width: "7%"
                    },
                    {
                        "data": "subcategory",
                        // "width": "7%"
                    },
                    {
                        "data": "arrival_check",
                        "render": function(data, type, row) {
                            if (data === true) {
                                return "<i class='fa fa-check' style='color: green; font-size: 20px;'></i>";
                            } else {
                                return "<i class='fa fa-times' style='color: red; font-size: 20px;'></i>";
                            }
                        },
                        // "width": "5%",
                        className: 'text-center'
                    },
                    {
                        "data": "depature_check",
                        "render": function(data, type, row) {
                            if (data === true) {
                                return "<i class='fa fa-check' style='color: green; font-size: 20px;'></i>";
                            } else {
                                return "<i class='fa fa-times' style='color: red; font-size: 20px;'></i>";
                            }
                        },
                        // "width": "5%",
                        className: 'text-center'
                    },
                    {
                        "data": "stay_check",
                        "render": function(data, type, row) {
                            if (data === true) {
                                return "<i class='fa fa-check' style='color: green; font-size: 20px;'></i>";
                            } else {
                                return "<i class='fa fa-times' style='color: red; font-size: 20px;'></i>";
                            }
                        },
                        // "width": "5%",
                        className: 'text-center'
                    },
                    {
                        "data": "gift_id",
                        "render": function(data, type, row) {
                            if (data !== '' && data !== null) {
                                return "<i class='fa fa-check' style='color: green; font-size: 20px;'></i>";
                            } else {
                                return "<i class='fa fa-times' style='color: red; font-size: 20px;'></i>";
                            }
                        },
                        // "width": "5%",
                        className: 'text-center'
                    },
                    {
                        "data": "tiffin",
                        "render": function(data, type, row) {
                            if (data == 'Yes') {
                                return "<i class='fa fa-check' style='color: green; font-size: 20px;'></i>";
                            } else {
                                return "<i class='fa fa-times' style='color: red; font-size: 20px;'></i>";
                            }
                        },
                        // "width": "5%",
                        className: 'text-center'
                    },
                    {
                        "data": null,
                        "render": function(data) {
                            let isInvited = invitedFamilyMembers.has(String(data.id));
                            return `
                        <button class="btn btn-sm btn-info add-family-details-btn" 
                                data-family-id="${data.id}"
                                data-member-id="${data.member_id}"
                                title="Add Family Details">
                            <i class="fas fa-plus"></i> Details
                        </button>
                        <button class="btn btn-sm btn-warning uninvite-btn" 
                                data-member-id="${data.member_id}"
                                data-family-id="${data.id}"
                                title="Uninvite"
                                style="${isInvited ? 'display: inline-block;' : 'display: none;'}">
                            <i class="fas fa-ban"></i> Uninvite
                        </button>
                    `;
                        },
                        "width": "15%"
                    }, {
                        "data": "filterInvitedOrUninvited",
                        "visible": false
                    }
                ],
                "order": [
                    [1, 'asc']
                ],
                "responsive": true,
                "language": {
                    "emptyTable": "No family members available to invite"
                },
                "destroy": true,
                "pageLength": 100,
                "lengthMenu": [100, 300, 500, 1000],
                "language": {
                    "lengthMenu": "Show _MENU_ entries"
                },
                "autoWidth": false
            });
            setupTableEvents(table);
            attachSelectAllEvent();
            return table;
        }

        $.fn.dataTable.ext.search.push(
            function(settings, data, dataIndex) {
                var filterValue = $('#inviteFilter').val();

                if (filterValue === 'Select Filter') {
                    return true;
                }

                // Safe check for undefined
                var invitedStatus = data[13]; // should be 'true' or 'false' as string

                if (typeof invitedStatus === 'undefined') {
                    return false;
                }

                var invitedOrUninvited = invitedStatus.toString() === 'true' ? 'invited' : 'uninvited';

                return invitedOrUninvited === filterValue;
            }
        );

        // Redraw table when filter changes
        $('#inviteFilter').on('change', function() {
            var filterValue = $(this).val();
            var table = $('#inviteFamilyMemberTable').DataTable();
            table.draw();

            var checkboxColumn = table.column(0);
            var arrival = table.column(7);
            var depature = table.column(8);
            var stay = table.column(9);
            var gift = table.column(10);
            var tiffinColumn = table.column(11);
            action = table.column(12);
            if ($('#inviteFilter').val() === 'invited') {
                // $('#selectAllCheckbox').addClass('d-none');
                checkboxColumn.visible(false);
                $('#inviteButton').addClass('d-none');
                arrival.visible(true);
                depature.visible(true);
                stay.visible(true);
                gift.visible(true);
                tiffinColumn.visible(true);
                action.visible(true);

            } else {
                // $('#selectAllCheckbox').removeClass('d-none');
                checkboxColumn.visible(true);
                arrival.visible(false);
                depature.visible(false);
                stay.visible(false);
                gift.visible(false);
                tiffinColumn.visible(false);
                action.visible(false);

                $('#inviteButton').removeClass('d-none');
            }
        });



        $(document).ready(function() {
            $('[data-lte-toggle="sidebar"]').on('click', function() {
                setTimeout(function() {
                    if (familyMemberTable) {
                        familyMemberTable.columns.adjust().responsive.recalc();
                        $(window).trigger('resize');
                    }
                }, 300);
            });

            $(window).on('resize', function() {
                if (familyMemberTable) {
                    familyMemberTable.columns.adjust().responsive.recalc();
                }
            });
        });

        function attachSelectAllEvent() {
            $('#selectAll').off('change').on('change', function() {
                let isChecked = this.checked;
                $('.row-check:visible').prop('checked', isChecked).trigger('change');
                updateInviteButton();
            });
        }

        $('#inviteFamilyMemberTable tbody').on('change', '.row-check', function() {
            updateInviteButton();
        });

        function loadExistingDetails(memberId, familyMemberId, callback) {
            const eventId = $('#eventSelect').val();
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
                    if (response && response.success === true && response.data && response.data.length > 0) {
                        callback(response.data[0]);
                    } else {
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
            if (!data) return;

            $('#arrivalMode').val('');
            $('#departureMode').val('');
            $('#arrivalDynamicFields').empty();
            $('#arrivalDetailsRow').empty();
            $('#departureDynamicFields').empty();
            $('#departureDetailsRow').empty();
            $('#tiffinRow').hide();
            $('#tiffinCheck').prop('checked', false);
            $('#placeDetailsContainer').empty();
            placeCount = 1;

            function formatDateTime(dateTime) {
                if (!dateTime) return '';
                return dateTime.replace(' ', 'T');
            }

            if (data.arrival_transport_mode) {
                $('#arrivalMode').val(data.arrival_transport_mode);
                updateArrivalFields(data.arrival_transport_mode);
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
                        $('#arrivalRoadMode').val(data.arrival_road_type || '');
                        $('#arrivalRoadMode').trigger('change');
                        if (data.arrival_road_type === 'bus') {
                            $('#arrivalBusName').val(data.arrival_bus_name || '');
                            $('#arrivalBusStop').val(data.arrival_bus_stop || '');
                            $('#arrivalBusNo').val(data.arrival_bus_no || '');
                            $('#arrivalDateBus').val(formatDateTime(data.arrival_bus_date));
                            $('#arrivalTimeBus').val(formatDateTime(data.arrival_bus_toa));
                        } else if (data.arrival_road_type === 'self') {
                            $('#arrivalDateSelf').val(formatDateTime(data.arrival_date));
                            $('#arrivalTimeSelf').val(formatDateTime(data.arrival_toa));
                        }
                        break;
                }
            }

            if (data.departure_transport_mode) {
                $('#departureMode').val(data.departure_transport_mode);
                updateDepartureFields(data.departure_transport_mode);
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
                        $('#departureRoadMode').val(data.departure_road_type || '');
                        $('#departureRoadMode').trigger('change');
                        if (data.departure_road_type === 'bus') {
                            $('#departureBusName').val(data.departure_bus_name || '');
                            $('#departureBusStop').val(data.departure_bus_stop || '');
                            $('#departureBusNo').val(data.departure_bus_no || '');
                            $('#departureDateBus').val(formatDateTime(data.departure_bus_date));
                            $('#departureTimeBus').val(formatDateTime(data.departure_bus_tod));
                        } else if (data.departure_road_type === 'self') {
                            $('#departureDateSelf').val(formatDateTime(data.departure_date));
                            $('#departureTimeSelf').val(formatDateTime(data.departure_tod));
                        }
                        break;
                }
                $('#tiffinRow').show();
            }

            $('#tiffinCheck').prop('checked', data.tiffin === 'Yes');

            if (data.stay_count > 0) {
                const placeIds = data.place_type_id.split(',');
                const roomNos = data.place_room_no.split(',');
                const addresses = data.place_address.split(',');
                const checkIns = data.check_in_date.split(',');
                const checkOuts = data.check_out_date.split(',');

                placeCount = parseInt(data.stay_count) || 1;
                $('#placeDetailsContainer').empty();

                for (let i = 0; i < placeCount; i++) {
                    const index = i + 1;
                    const placeHtml = `
                        <div class="place-entry" data-index="${index}">
                            <div class="row mb-2">
                                <div class="col-md-3">
                                    <label for="placeType_${index}">Select Place</label>
                                    <select class="form-select" id="placeType_${index}" name="places[${index}][place_id]">
                                        <option value="">Select Place</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label for="placeRoomNo_${index}">Place Room No</label>
                                    <input type="text" class="form-control" id="placeRoomNo_${index}" name="places[${index}][room_no]" value="${roomNos[i] || ''}">
                                </div>
                                
                                <div class="col-md-2">
                                    <label for="checkIn_${index}">Check In</label>
                                    <input type="date" class="form-control" id="checkIn_${index}" name="places[${index}][check_in]" value="${checkIns[i] || ''}">
                                </div>
                                <div class="col-md-2">
                                    <label for="checkOut_${index}">Check Out</label>
                                    <input type="date" class="form-control" id="checkOut_${index}" name="places[${index}][check_out]" value="${checkOuts[i] || ''}">
                                </div>
                                <div class="col-md-12 text-end">
                                    <button type="button" class="btn btn-danger btn-sm remove-place" ${index === 1 ? 'style="display: none;"' : ''}>Remove</button>
                                </div>
                            </div>
                        </div>
                    `;
                    $('#placeDetailsContainer').append(placeHtml);
                    loadPlaceTypes(() => {
                        $(`#placeType_${index}`).val(placeIds[i] || '');
                    }, index);
                }
                updatePlaceCount();
                toggleRemoveButtons();
            }

            if (typeof data.gift_id === 'string') {
                data.gift_id = data.gift_id.split(',');
            }
            data.gift_id.forEach(function(gift_id) {
                $(`#gift_${gift_id}`).prop('checked', true);
            });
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
                            <input type="text" class="form-control" id="arrivalFlightNumber">
                        </div>
                        <div class="col-md-3">
                            <label for="arrivalFlightName">Flight Name</label>
                            <input type="text" class="form-control" id="arrivalFlightName">
                        </div>
                        <div class="col-md-3">
                            <label for="arrivalAirport">Airport</label>
                            <input type="text" class="form-control" id="arrivalAirport">
                        </div>
                        <div class="col-md-3">
                            <label for="arrivalTerminal">Terminal</label>
                            <input type="text" class="form-control" id="arrivalTerminal">
                        </div>
                        <div class="col-md-3">
                            <label for="arrivalDateAir">Date of Arrival</label>
                            <input type="date" class="form-control" id="arrivalDateAir">
                        </div>
                        <div class="col-md-3">
                            <label for="arrivalTimeAir">Time of Arrival</label>
                            <input type="time" class="form-control" id="arrivalTimeAir">
                        </div>
                    `);
                    break;
                case 'train':
                    $arrivalDetailsRow.html(`
                        <div class="col-md-3">
                            <label for="arrivalTrainNumber">Train Number</label>
                            <input type="text" class="form-control" id="arrivalTrainNumber">
                        </div>
                        <div class="col-md-3">
                            <label for="arrivalTrainName">Train Name</label>
                            <input type="text" class="form-control" id="arrivalTrainName">
                        </div>
                        <div class="col-md-3">
                            <label for="arrivalStation">Station</label>
                            <input type="text" class="form-control" id="arrivalStation">
                        </div>
                        <div class="col-md-3">
                            <label for="arrivalDateTrain">Date of Arrival</label>
                            <input type="date" class="form-control" id="arrivalDateTrain">
                        </div>
                        <div class="col-md-3">
                            <label for="arrivalTimeTrain">Time of Arrival</label>
                            <input type="time" class="form-control" id="arrivalTimeTrain">
                        </div>
                    `);
                    break;
                case 'road':
                    $arrivalDynamicFields.html(`
                        <div class="col-md-12">
                            <label for="arrivalRoadMode">Road Mode</label>
                            <select id="arrivalRoadMode" class="form-select">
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
                                    <input type="text" class="form-control" id="arrivalBusName">
                                </div>
                                <div class="col-md-3">
                                    <label for="arrivalBusStop">Bus Stop</label>
                                    <input type="text" class="form-control" id="arrivalBusStop">
                                </div>
                                <div class="col-md-3">
                                    <label for="arrivalBusNo">Bus Number</label>
                                    <input type="text" class="form-control" id="arrivalBusNo">
                                </div>
                                <div class="col-md-3">
                                    <label for="arrivalDateBus">Date of Arrival</label>
                                    <input type="date" class="form-control" id="arrivalDateBus">
                                </div>
                                <div class="col-md-3">
                                    <label for="arrivalTimeBus">Time of Arrival</label>
                                    <input type="time" class="form-control" id="arrivalTimeBus">
                                </div>
                            `);
                        } else if (roadMode === 'self') {
                            $arrivalDetailsRow.html(`
                                <div class="col-md-3">
                                    <label for="arrivalDateSelf">Date of Arrival</label>
                                    <input type="date" class="form-control" id="arrivalDateSelf">
                                </div>
                                <div class="col-md-3">
                                    <label for="arrivalTimeSelf">Time of Arrival</label>
                                    <input type="time" class="form-control" id="arrivalTimeSelf">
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
            const $tiffinRow = $('#tiffinRow');
            $departureDynamicFields.empty();
            $departureDetailsRow.empty();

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
                    $('#departureRoadMode').trigger('change');
                    break;
                default:
                    $departureDynamicFields.empty();
                    $departureDetailsRow.empty();
            }

            if (mode !== '') {
                $tiffinRow.show();
            } else {
                $tiffinRow.hide();
            }
        }

        function setMinDateForCheckIn() {
            const eventId = $('#eventSelect').val();
            if (!eventId || !eventDates[eventId]) return;
            const {
                start_date
            } = eventDates[eventId];
            const minCheckIn = new Date(start_date);
            minCheckIn.setDate(minCheckIn.getDate() - 2);
            const minCheckInFormatted = minCheckIn.toISOString().split('T')[0];
            $('input[id^="checkIn_"]').each(function() {
                $(this).attr('min', minCheckInFormatted);
            });
        }

        function validateDates($checkInInput, $checkOutInput) {
            const eventId = $('#eventSelect').val();
            if (!eventId || !eventDates[eventId]) {
                Swal.fire({
                    icon: 'error',
                    title: 'No Event Selected',
                    text: 'Please select an event to validate dates!',
                });
                return false;
            }

            const {
                start_date,
                end_date
            } = eventDates[eventId];
            const minCheckIn = new Date(start_date);
            minCheckIn.setDate(minCheckIn.getDate() - 2);
            const maxCheckOut = new Date(end_date);
            maxCheckOut.setDate(maxCheckOut.getDate() + 2);

            const checkInDate = new Date($checkInInput.val());
            const checkOutDate = new Date($checkOutInput.val());

            if ($checkInInput.val() && checkInDate < minCheckIn) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Check-In Date',
                    text: `Check-in date cannot be earlier than ${minCheckIn.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })}!`,
                });
                $checkInInput.val('');
                return false;
            }

            if ($checkOutInput.val() && checkOutDate > maxCheckOut) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Check-Out Date',
                    text: `Check-out date cannot be later than ${maxCheckOut.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })}!`,
                });
                $checkOutInput.val('');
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
        // <div class="col-md-3">
        //     <label for="placeAddress_${index}">Place Address</label>
        //     <textarea class="form-control" id="placeAddress_${index}" name="places[${index}][address]" rows="2">${addresses[i] || ''}</textarea>
        // </div>
        //  <div class="col-md-3">
        //                     <label for="placeAddress_${placeCount}">Place Address</label>
        //                     <textarea class="form-control" id="placeAddress_${placeCount}" name="places[${placeCount}][address]" rows="2"></textarea>
        //                 </div>
        function addPlaceFields() {
            placeCount++;
            const eventId = $('#eventSelect').val();
            let minCheckInFormatted = '';
            if (eventId && eventDates[eventId]) {
                const minCheckIn = new Date(eventDates[eventId].start_date);
                minCheckIn.setDate(minCheckIn.getDate() - 2);
                minCheckInFormatted = minCheckIn.toISOString().split('T')[0];
            }
            const placeHtml = `
        <div class="place-entry" data-index="${placeCount}">
            <div class="row mb-2">
                <div class="col-md-3">
                    <label for="placeType_${placeCount}">Select Place</label>
                    <select class="form-select" id="placeType_${placeCount}" name="places[${placeCount}][place_id]">
                        <option value="">Select Place</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="placeRoomNo_${placeCount}">Place Room No</label>
                    <input type="text" class="form-control" id="placeRoomNo_${placeCount}" name="places[${placeCount}][room_no]">
                </div>
                <div class="col-md-2">
                    <label for="checkIn_${placeCount}">Check In</label>
                    <input type="date" class="form-control" id="checkIn_${placeCount}" name="places[${placeCount}][check_in]" min="${minCheckInFormatted}">
                </div>
                <div class="col-md-2">
                    <label for="checkOut_${placeCount}">Check Out</label>
                    <input type="date" class="form-control" id="checkOut_${placeCount}" name="places[${placeCount}][check_out]">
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
            $('#inviteFamilyMemberTable tbody').off('click', '.add-family-details-btn').on('click', '.add-family-details-btn', function(e) {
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
                                <select class="form-select" id="placeType_1" name="places[1][place_id]">
                                    <option value="">Select Place</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="placeRoomNo_1">Place Room No</label>
                                <input type="text" class="form-control" id="placeRoomNo_1" name="places[1][room_no]">
                            </div>
                           
                            <div class="col-md-2">
                                <label for="checkIn_1">Check In</label>
                                <input type="date" class="form-control" id="checkIn_1" name="places[1][check_in]">
                            </div>
                            <div class="col-md-2">
                                <label for="checkOut_1">Check Out</label>
                                <input type="date" class="form-control" id="checkOut_1" name="places[1][check_out]">
                            </div>
                            <div class="col-md-12 text-end">
                                <button type="button" class="btn btn-danger btn-sm remove-place" style="display: none;">Remove</button>
                            </div>
                        </div>
                    </div>
                `);
                //  <div class="col-md-3">
                //                                 <label for="placeAddress_1">Place Address</label>
                //                                 <textarea class="form-control" id="placeAddress_1" name="places[1][address]" rows="2"></textarea>
                //                             </div>
                loadExistingDetails(memberId, familyId, function(data) {
                    populateDetailForm(data);
                    loadPlaceTypes(() => {
                        setEventDateConstraints(eventId);
                        $('#detailModal').modal('show');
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
                    if (!invitedFamilyMembers.has(String(rowData.id))) {
                        invites.push({
                            event_id: selectedEventId,
                            member_id: rowData.member_id,
                            family_member_id: rowData.id
                        });
                        newFamilyMemberCount++;
                    }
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
                                invitedFamilyMembers.add(String(invite.family_member_id));
                                let $row = $(`.row-check[data-id="${invite.family_member_id}"]`).closest('tr');
                                $row.find('.uninvite-btn').css('display', 'inline-block');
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
                            loadFamilyMembers();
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

            $('#inviteFamilyMemberTable tbody').off('click', '.uninvite-btn').on('click', '.uninvite-btn', function(e) {
                e.preventDefault();
                const $button = $(this);
                const memberId = $button.data('member-id');
                const familyMemberId = $button.data('family-id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: 'Do you want to uninvite this family member?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, uninvite!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        uninviteFamilyMember(memberId, familyMemberId, $button);
                    }
                });
            });
        }

        function uninviteFamilyMember(memberId, familyMemberId, $button) {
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
                member_id: memberId,
                family_member_id: familyMemberId
            };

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

                        invitedFamilyMembers.delete(String(familyMemberId));
                        let $row = $button.closest('tr');
                        $row.find('.fa-check').remove();
                        $row.find('.row-check').prop('checked', false);
                        $button.css('display', 'none');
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
                        departureTerminal: $('#departureTerminal').val(),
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
                    loadFamilyMembers();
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

        $('#eventSelect').on('change', function() {
            const eventId = $(this).val();
            loadFamilyMembers();
            loadGifts();
        });

        loadEvents();
        loadFamilyMembers();
        setMinDateForCheckIn();
        attachDateValidation();

    });
</script>