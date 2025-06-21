<!doctype html>
<html lang="en">
<?php include 'layout/header.php'; ?>

<main class="app-main">
    <div class="app-content-header ">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h1 class="mb-0 mx-3">Travel Management</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end mb-0">
                        <li class="breadcrumb-item" style="color: #000000 !important;">
                            <a href="index.php" style="color: #000000 !important; text-decoration: none;">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Travel Management</li>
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

        <!-- <div id="noEventSelectedMessage" class="d-flex justify-content-between align-items-center mb-3" style="font-size: 18px; color: gray;">
            <span class="flex-grow-1 text-center">Please select an event to get event details.</span>
            <a href="invites.php" class="btn btn-primary ms-3">Invite Members</a>
        </div>

        <div id="noMembersInvitedMessage" class="text-center mb-3" style="display: none; font-size: 18px; color: gray;">
            Members are not yet invited to this event.
        </div> -->

        <div class="table-responsive" style="display: none;" id="tableContainer">
            <table id="inviteMemberTable" class="table table-striped table-bordered w-100">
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

        <!-- Arrival Modal -->
        <div class="modal fade" id="arrivalModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="arrivalModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="arrivalModalLabel">Record Arrival</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="arrivalForm">
                            <input type="hidden" id="arrivalId">
                            <div class="mb-3">
                                <select class="form-select" id="arrivalTransportMode" name="arrivalTransportMode">
                                    <option value="">Select Mode of Transport</option>
                                    <option value="air">Air</option>
                                    <option value="train">Train</option>
                                    <option value="road">Road</option>
                                </select>
                            </div>
                            <div id="transportDetails" class="mb-3">
                                <!-- Dynamic fields will be injected here -->
                            </div>
                            <div class="mb-3">
                                <label for="arrivalNotes" class="form-label">Notes</label>
                                <textarea class="form-control" id="arrivalNotes" rows="3"></textarea>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-success" id="saveArrival">Save Arrival</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Departure Modal -->
        <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="departureModal" tabindex="-1" aria-labelledby="departureModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="departureModalLabel">Record Departure</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="departureForm">
                            <input type="hidden" id="departureId">
                            <input type="hidden" id="eventId" name="event_id">
                            <div class="mb-3">
                                <select class="form-select" id="departureTransportMode" name="departureTransportMode">
                                    <option value="">Select Mode of Transport</option>
                                    <option value="air">Air</option>
                                    <option value="train">Train</option>
                                    <option value="road">Road</option>
                                </select>
                            </div>
                            <div id="departureTransportDetails" class="mb-3">
                                <!-- Dynamic fields will be injected here -->
                            </div>
                            <div class="mb-3">
                                <label for="departureNotes" class="form-label">Notes</label>
                                <textarea class="form-control" id="departureNotes" rows="3"></textarea>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-danger" id="saveDeparture">Save Departure</button>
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

        // Transport Mode Change Handler for Arrival
        $('#arrivalTransportMode').on('change', function() {
            const mode = $(this).val();
            const $detailsContainer = $('#transportDetails');
            $detailsContainer.empty();

            switch (mode) {
                case 'air':
                    $detailsContainer.html(`
                        <div class="mb-3"><label for="flightNo" class="form-label">Flight Number</label><input type="text" class="form-control" id="flightNo" name="flightNo" required></div>
                        <div class="mb-3"><label for="flightName" class="form-label">Flight Name</label><input type="text" class="form-control" id="flightName" name="flightName" required></div>
                        <div class="mb-3"><label for="airport" class="form-label">Airport</label><input type="text" class="form-control" id="airport" name="airport" required></div>
                        <div class="mb-3"><label for="airTOA" class="form-label">Time of Arrival</label><input type="datetime-local" class="form-control" id="airTOA" name="airTOA" required></div>
                    `);
                    break;
                case 'train':
                    $detailsContainer.html(`
                        <div class="mb-3"><label for="trainNo" class="form-label">Train Number</label><input type="text" class="form-control" id="trainNo" name="trainNo" required></div>
                        <div class="mb-3"><label for="trainName" class="form-label">Train Name</label><input type="text" class="form-control" id="trainName" name="trainName" required></div>
                        <div class="mb-3"><label for="station" class="form-label">Station</label><input type="text" class="form-control" id="station" name="station" required></div>
                        <div class="mb-3"><label for="trainTOA" class="form-label">Time of Arrival</label><input type="datetime-local" class="form-control" id="trainTOA" name="trainTOA" required></div>
                    `);
                    break;
                case 'road':
                    $detailsContainer.html(`
                        <div class="mb-3">
                            <select class="form-control" id="roadType" name="roadType">
                                <option value="">Select Road Transport Type</option>
                                <option value="bus">Bus</option>
                                <option value="self">Self</option>
                            </select>
                        </div>
                        <div id="roadDetails" class="mb-3"></div>
                    `);
                    $('#roadType').off('change').on('change', function() {
                        const roadType = $(this).val();
                        const $roadDetails = $('#roadDetails');
                        $roadDetails.empty();
                        if (roadType === 'bus') {
                            $roadDetails.html(`
                                <div class="mb-3"><label for="busNo" class="form-label">Bus Number</label><input type="text" class="form-control" id="busNo" name="busNo" required></div>
                                <div class="mb-3"><label for="busName" class="form-label">Bus Name</label><input type="text" class="form-control" id="busName" name="busName" required></div>
                                <div class="mb-3"><label for="busStop" class="form-label">Bus Stop</label><input type="text" class="form-control" id="busStop" name="busStop" required></div>
                                <div class="mb-3"><label for="busTOA" class="form-label">Time of Arrival</label><input type="datetime-local" class="form-control" id="busTOA" name="busTOA" required></div>
                            `);
                        } else if (roadType === 'self') {
                            $roadDetails.html(`
                                <div class="mb-3"><label for="selfTOA" class="form-label">Time of Arrival</label><input type="datetime-local" class="form-control" id="selfTOA" name="selfTOA" required></div>
                            `);
                        }
                    });
                    break;
                default:
                    $detailsContainer.empty();
                    break;
            }
        });
        // Save Arrival Button Click Handler
        $('#saveArrival').on('click', function() {
            const arrivalId = $('#arrivalId').val();
            const eventId = $('#eventSelect').val();
            const transportMode = $('#arrivalTransportMode').val();
            const arrivalNotes = $('#arrivalNotes').val();
            let transportDetails = {};

            switch (transportMode) {
                case 'air':
                    transportDetails = {
                        flightNo: $('#flightNo').val(),
                        flightName: $('#flightName').val(),
                        airport: $('#airport').val(),
                        air_toa: $('#airTOA').val()
                    };
                    break;
                case 'train':
                    transportDetails = {
                        trainNo: $('#trainNo').val(),
                        trainName: $('#trainName').val(),
                        station: $('#station').val(),
                        train_toa: $('#trainTOA').val()
                    };
                    break;
                case 'road':
                    const roadType = $('#roadType').val();
                    transportDetails.roadType = roadType; // Ensure roadType is included
                    if (roadType === 'bus') {
                        transportDetails = {
                            ...transportDetails, // Include roadType in the object
                            busNo: $('#busNo').val(),
                            busName: $('#busName').val(),
                            busStop: $('#busStop').val(),
                            bus_toa: $('#busTOA').val()
                        };
                    } else if (roadType === 'self') {
                        transportDetails = {
                            ...transportDetails, // Include roadType in the object
                            self_toa: $('#selfTOA').val()
                        };
                    }
                    break;
                default:
                    transportDetails = null;
            }

            // Determine if it's a family member or main member
            let isFamilyMember = false;
            let memberId = null;
            let familyMemberId = null;

            const allData = table.data().toArray();
            allData.forEach(row => {
                if (row.family_members && row.family_members.length > 0) {
                    const familyMatch = row.family_members.find(member => String(member.id) === String(arrivalId));
                    if (familyMatch) {
                        isFamilyMember = true;
                        memberId = row.id;
                        familyMemberId = familyMatch.id;
                    }
                }
            });

            if (!isFamilyMember) {
                memberId = arrivalId;
                familyMemberId = null; // Explicitly set to null for main member
            }

            console.log('Saving Arrival Data:', {
                arrivalId: arrivalId,
                isFamilyMember: isFamilyMember,
                memberId: memberId,
                familyMemberId: familyMemberId,
                transportMode: transportMode,
                transportDetails: transportDetails,
                arrivalNotes: arrivalNotes
            });

            // Prepare data for AJAX
            const data = {
                member_id: memberId,
                family_member_id: familyMemberId,
                event_id: eventId,
                transport_mode: transportMode,
                transport_details: transportDetails ? JSON.stringify(transportDetails) : null,
                arrival_notes: arrivalNotes
            };

            // AJAX call to save data
            $.ajax({
                url: '<?= CONTROLLER_URL?>/guest-management/record-arrival.php',
                type: 'POST',
                data: data,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Show success message with a dynamic title
                        let message = response.message || 'Arrival data saved successfully!';
                        Swal.fire({
                            icon: 'success',
                            title: response.message.includes('updated') ? 'Update Success' : 'Save Success',
                            text: message,
                            timer: 3000,
                            timerProgressBar: true,
                            willClose: () => {
                                $('#arrivalForm')[0].reset();
                                $("#arrivalModal").modal('hide');
                                const eventId = $('#eventSelect').val();
                                if (eventId) loadMembers(eventId);
                            }
                        });
                    } else if (response.error) {
                        let errorMessage = response.error || 'An unknown error occurred. Please try again.';
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMessage,
                            timer: 3000,
                            timerProgressBar: true,
                            willClose: () => {
                                $('#arrivalForm')[0].reset();
                            }
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Network Error',
                        text: 'Failed to save arrival data. Please try again.',
                        timer: 3000,
                        timerProgressBar: true,
                        willClose: () => {
                            $('#arrivalForm')[0].reset();
                        }
                    });
                }
            });
        });

        // Transport Mode Change Handler for Depature
        $('#departureTransportMode').on('change', function() {
            const mode = $(this).val();
            const $detailsContainer = $('#departureTransportDetails'); // Corrected ID
            $detailsContainer.empty();

            switch (mode) {
                case 'air':
                    $detailsContainer.html(`
                <div class="mb-3"><label for="flightNoDep" class="form-label">Flight Number</label><input type="text" class="form-control" id="flightNoDep" name="flightNoDep" required></div>
                <div class="mb-3"><label for="flightNameDep" class="form-label">Flight Name</label><input type="text" class="form-control" id="flightNameDep" name="flightNameDep" required></div>
                <div class="mb-3"><label for="airportDep" class="form-label">Airport</label><input type="text" class="form-control" id="airportDep" name="airportDep" required></div>
                <div class="mb-3"><label for="airTOD" class="form-label">Time of Departure</label><input type="datetime-local" class="form-control" id="airTOD" name="airTOD" required></div>
            `);
                    break;
                case 'train':
                    $detailsContainer.html(`
                <div class="mb-3"><label for="trainNoDep" class="form-label">Train Number</label><input type="text" class="form-control" id="trainNoDep" name="trainNoDep" required></div>
                <div class="mb-3"><label for="trainNameDep" class="form-label">Train Name</label><input type="text" class="form-control" id="trainNameDep" name="trainNameDep" required></div>
                <div class="mb-3"><label for="stationDep" class="form-label">Station</label><input type="text" class="form-control" id="stationDep" name="stationDep" required></div>
                <div class="mb-3"><label for="trainTOD" class="form-label">Time of Departure</label><input type="datetime-local" class="form-control" id="trainTOD" name="trainTOD" required></div>
            `);
                    break;
                case 'road':
                    $detailsContainer.html(`
                <div class="mb-3">
                    <select class="form-control" id="roadTypeDep" name="roadTypeDep">
                        <option value="">Select Road Transport Type</option>
                        <option value="bus">Bus</option>
                        <option value="self">Self</option>
                    </select>
                </div>
                <div id="roadDetailsDep" class="mb-3"></div>
            `);
                    $('#roadTypeDep').off('change').on('change', function() {
                        const roadType = $(this).val();
                        const $roadDetails = $('#roadDetailsDep');
                        $roadDetails.empty();
                        if (roadType === 'bus') {
                            $roadDetails.html(`
                        <div class="mb-3"><label for="busNoDep" class="form-label">Bus Number</label><input type="text" class="form-control" id="busNoDep" name="busNoDep" required></div>
                        <div class="mb-3"><label for="busNameDep" class="form-label">Bus Name</label><input type="text" class="form-control" id="busNameDep" name="busNameDep" required></div>
                        <div class="mb-3"><label for="busStopDep" class="form-label">Bus Stop</label><input type="text" class="form-control" id="busStopDep" name="busStopDep" required></div>
                        <div class="mb-3"><label for="busTOD" class="form-label">Time of Departure</label><input type="datetime-local" class="form-control" id="busTOD" name="busTOD" required></div>
                    `);
                        } else if (roadType === 'self') {
                            $roadDetails.html(`
                        <div class="mb-3"><label for="selfTOD" class="form-label">Time of Departure</label><input type="datetime-local" class="form-control" id="selfTOD" name="selfTOD" required></div>
                    `);
                        }
                    });
                    break;
                default:
                    $detailsContainer.empty();
                    break;
            }
        });

        // Save Departure Button Click Handler
        $('#saveDeparture').on('click', function() {
            const departureId = $('#departureId').val();
            const eventId = $('#eventSelect').val();
            const transportMode = $('#departureTransportMode').val();
            const departureNotes = $('#departureNotes').val();
            let transportDetails = {};

            switch (transportMode) {
                case 'air':
                    transportDetails = {
                        flightNo: $('#flightNoDep').val(),
                        flightName: $('#flightNameDep').val(),
                        airport: $('#airportDep').val(),
                        air_tod: $('#airTOD').val()
                    };
                    break;
                case 'train':
                    transportDetails = {
                        trainNo: $('#trainNoDep').val(),
                        trainName: $('#trainNameDep').val(),
                        station: $('#stationDep').val(),
                        train_tod: $('#trainTOD').val()
                    };
                    break;
                case 'road':
                    const roadType = $('#roadTypeDep').val();
                    transportDetails.roadType = roadType; // Ensure roadType is added to transportDetails
                    if (roadType === 'bus') {
                        transportDetails = {
                            ...transportDetails,
                            busNo: $('#busNoDep').val(),
                            busName: $('#busNameDep').val(),
                            busStop: $('#busStopDep').val(),
                            bus_tod: $('#busTOD').val()
                        };
                    } else if (roadType === 'self') {
                        transportDetails = {
                            ...transportDetails,
                            self_tod: $('#selfTOD').val()
                        };
                    }
                    break;
                default:
                    transportDetails = null;
            }

            // Determine if it's a family member or main member
            let isFamilyMember = false;
            let memberId = null;
            let familyMemberId = null;

            const allData = table.data().toArray();
            allData.forEach(row => {
                if (row.family_members && row.family_members.length > 0) {
                    const familyMatch = row.family_members.find(member => String(member.id) === String(departureId));
                    if (familyMatch) {
                        isFamilyMember = true;
                        memberId = row.id;
                        familyMemberId = familyMatch.id;
                    }
                }
            });

            if (!isFamilyMember) {
                memberId = departureId;
                familyMemberId = null; // Explicitly set to null for main member
            }

            console.log('Saving Departure Data:', {
                departureId: departureId,
                isFamilyMember: isFamilyMember,
                memberId: memberId,
                familyMemberId: familyMemberId,
                transportMode: transportMode,
                transportDetails: transportDetails,
                departureNotes: departureNotes
            });

            // Prepare data for AJAX
            const data = {
                member_id: memberId,
                family_member_id: familyMemberId,
                event_id: eventId,
                transport_mode: transportMode,
                transport_details: transportDetails ? JSON.stringify(transportDetails) : null,
                departure_notes: departureNotes // Changed to departure_notes
            };

            $.ajax({
                url: '<?= CONTROLLER_URL?>/guest-management/record-departure.php',
                type: 'POST',
                data: data,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: 'Departure data saved successfully!',
                            timer: 3000,
                            timerProgressBar: true,
                            willClose: () => {
                                // Close the modal and possibly reload members (if needed)
                                $("#departureModal").modal('hide');
                                $('#departureForm')[0].reset(); // Reset all standard form fields

                                const eventId = $('#eventSelect').val();
                                if (eventId) loadMembers(eventId);
                            }
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message || 'Failed to save departure data.'
                        });
                    }
                }

            });
        });

        // Load Events
        function loadEvents() {
            console.log("loadEvents called");
            $.ajax({
                url: '<?= CONTROLLER_URL?>/event/get-events.php',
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

        // Load Members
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
                url: '<?= CONTROLLER_URL?>/guest-management/get-guests.php',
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
                    },
                    {
                        "data": null,
                        "render": function(data) {
                            return '<button class="btn btn-success btn-sm arrival-btn" data-id="' + data.id + '">' +
                                '<i class="fa fa-sign-in"></i> Arrival</button>' +
                                ' <button class="btn btn-danger btn-sm departure-btn" data-id="' + data.id + '">' +
                                '<i class="fa fa-sign-out"></i> Departure</button>' +
                                ' <button class="btn btn-warning btn-sm mt-1 uninvite-btn " data-id="' + data.id + '">' +
                                '<i class="fa fa-ban"></i> Uninvite</button>';
                        }
                    }
                ],
                "columnDefs": [{
                        "width": "20px",
                        "targets": 1
                    },
                    {
                        "width": "210px",
                        "targets": 4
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
                    <button class="btn btn-success btn-sm arrival-btn" data-id="${member.id}">
                        <i class="fa fa-sign-in"></i> Arrival
                    </button>
                    <button class="btn btn-danger btn-sm departure-btn" data-id="${member.id}">
                        <i class="fa fa-sign-out"></i> Departure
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

            $('#inviteMemberTable').off('click', '.arrival-btn').on('click', '.arrival-btn', function() {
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
                    console.error('Row data not found for ID:', id);
                    return;
                }

                // Reset modal
                $('#arrivalId').val(id);
                $('#arrivalTransportMode').val('');
                $('#transportDetails').empty();
                $('#arrivalNotes').val('');

                // Get eventId inside the click handler
                const eventId = $('#eventSelect').val();

                $.ajax({
                    url: '<?= CONTROLLER_URL?>/guest-management/get-arrival-and-depature-data.php', // Replace with your actual endpoint
                    method: 'POST',
                    data: {
                        member_id: isFamilyMember ? rowData.id : id,
                        family_member_id: isFamilyMember ? id : null,
                        event_id: eventId // Pass the eventId here
                    },
                    success: function(response) {
                        if (response.success && response.data) {
                            const arrivalData = response.data;
                            console.log("arrivalData", arrivalData);

                            // Populate basic fields
                            $('#arrivalId').val(id);
                            $('#arrivalNotes').val(arrivalData.arrival_notes || '');
                            $('#saveArrival').text('Update Arrival');

                            // Set transport mode
                            if (arrivalData.arrival_transport_mode) {
                                $('#arrivalTransportMode').val(arrivalData.arrival_transport_mode);
                                $('#arrivalTransportMode').trigger('change');
                                populateArrivalTransportDetails(arrivalData.arrival_transport_mode, arrivalData);
                            }
                        } else {
                            // No existing data - use default values from rowData
                            if (isFamilyMember) {
                                $('#arrivalNotes').val(familyMemberData.arrival_notes || '');
                                if (familyMemberData.transport_mode) {
                                    $('#arrivalTransportMode')
                                        .val(familyMemberData.transport_mode)
                                        .trigger('change');
                                    setTimeout(() => populateArrivalTransportDetails(
                                        familyMemberData.transport_mode,
                                        familyMemberData
                                    ), 100);
                                }
                            } else {
                                $('#arrivalNotes').val(rowData.arrival_notes || '');
                                if (rowData.transport_mode) {
                                    $('#arrivalTransportMode')
                                        .val(rowData.transport_mode)
                                        .trigger('change');
                                    setTimeout(() => populateArrivalTransportDetails(
                                        rowData.transport_mode,
                                        rowData
                                    ), 100);
                                }
                            }
                            $('#saveArrival').text('Save Arrival');
                        }

                        // Show the modal after all the data is populated
                        $("#arrivalModal").modal('show');
                    },
                    error: function(xhr, status, error) {
                        console.error('Error checking arrival data:', error);
                        $("#arrivalModal").modal('show'); // Show modal even if API fails
                    }
                });



            });

            function populateArrivalTransportDetails(transportMode, arrivalData) {
                console.log("transportMode", transportMode);
                console.log("arrivalData", arrivalData);

                const $detailsContainer = $('#transportDetails');
                $detailsContainer.empty(); // Clear existing fields

                switch (transportMode) {
                    case 'air':
                        // Fill in air transport details
                        $detailsContainer.html(`
                        <div class="mb-3"><label for="flightNo" class="form-label">Flight Number</label><input type="text" class="form-control" id="flightNo" name="flightNo" value="${arrivalData.arrival_flight_no || ''}" required></div>
                        <div class="mb-3"><label for="flightName" class="form-label">Flight Name</label><input type="text" class="form-control" id="flightName" name="flightName" value="${arrivalData.arrival_flight_name || ''}" required></div>
                        <div class="mb-3"><label for="airport" class="form-label">Airport</label><input type="text" class="form-control" id="airport" name="airport" value="${arrivalData.arrival_airport || ''}" required></div>
                        <div class="mb-3"><label for="airTOA" class="form-label">Time of Arrival</label><input type="datetime-local" class="form-control" id="airTOA" name="airTOA" value="${arrivalData.arrival_air_toa ? arrivalData.arrival_air_toa.replace(' ', 'T') : ''}" required></div>
                    `);
                        break;

                    case 'train':
                        // Fill in train transport details
                        $detailsContainer.html(`
                        <div class="mb-3"><label for="trainNo" class="form-label">Train Number</label><input type="text" class="form-control" id="trainNo" name="trainNo" value="${arrivalData.arrival_train_no || ''}" required></div>
                        <div class="mb-3"><label for="trainName" class="form-label">Train Name</label><input type="text" class="form-control" id="trainName" name="trainName" value="${arrivalData.arrival_train_name || ''}" required></div>
                        <div class="mb-3"><label for="station" class="form-label">Station</label><input type="text" class="form-control" id="station" name="station" value="${arrivalData.arrival_station || ''}" required></div>
                        <div class="mb-3"><label for="trainTOA" class="form-label">Time of Arrival</label><input type="datetime-local" class="form-control" id="trainTOA" name="trainTOA" value="${arrivalData.arrival_train_toa ? arrivalData.arrival_train_toa.replace(' ', 'T') : ''}" required></div>
                    `);
                        break;

                    case 'road':
                        // Fill in road transport details (bus or self)
                        $detailsContainer.html(`
                        <div class="mb-3">
                            <select class="form-control" id="roadType" name="roadType" value="${arrivalData.arrival_road_type || ''}">
                                <option value="">Select Road Transport Type</option>
                                <option value="bus" ${arrivalData.arrival_road_type === 'bus' ? 'selected' : ''}>Bus</option>
                                <option value="self" ${arrivalData.arrival_road_type === 'self' ? 'selected' : ''}>Self</option>
                            </select>
                        </div>
                        <div id="roadDetails" class="mb-3"></div>
                    `);

                        // Trigger change to populate road details if needed
                        $('#roadType').trigger('change');

                        // If road type is 'self', pre-fill the self arrival time
                        if (arrivalData.arrival_road_type === 'self') {
                            $('#roadDetails').html(`
                            <div class="mb-3"><label for="selfTOA" class="form-label">Time of Arrival</label><input type="datetime-local" class="form-control" id="selfTOA" name="selfTOA" value="${arrivalData.arrival_toa ? arrivalData.arrival_toa.replace(' ', 'T') : ''}" required></div>
                        `);
                        } else if (arrivalData.arrival_road_type === 'bus') {
                            $('#roadDetails').html(`
                            <div class="mb-3"><label for="busNo" class="form-label">Bus Number</label><input type="text" class="form-control" id="busNo" name="busNo" value="${arrivalData.arrival_bus_no || ''}" required></div>
                            <div class="mb-3"><label for="busName" class="form-label">Bus Name</label><input type="text" class="form-control" id="busName" name="busName" value="${arrivalData.arrival_bus_name || ''}" required></div>
                            <div class="mb-3"><label for="busStop" class="form-label">Bus Stop</label><input type="text" class="form-control" id="busStop" name="busStop" value="${arrivalData.arrival_bus_stop || ''}" required></div>
                            <div class="mb-3"><label for="busTOA" class="form-label">Time of Arrival</label><input type="datetime-local" class="form-control" id="busTOA" name="busTOA" value="${arrivalData.arrival_bus_toa ? arrivalData.arrival_bus_toa.replace(' ', 'T') : ''}" required></div>
                        `);
                        }
                        break;

                    default:
                        $detailsContainer.empty();
                        break;
                }
            }

            $('#inviteMemberTable').off('click', '.departure-btn').on('click', '.departure-btn', function() {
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
                    console.error('Row data not found for ID:', id);
                    return;
                }

                // Reset modal
                $('#departureId').val(id);
                $('#departureTransportMode').val('');
                $('#departureTransportDetails').empty();
                $('#departureNotes').val('');

                const eventId = $('#eventSelect').val();

                $.ajax({
                    url: '<?= CONTROLLER_URL?>/guest-management/get-arrival-and-depature-data.php',
                    method: 'POST',
                    data: {
                        member_id: isFamilyMember ? rowData.id : id,
                        family_member_id: isFamilyMember ? id : null,
                        event_id: eventId
                    },
                    success: function(response) {
                        if (response.success && response.data) {
                            const departureData = response.data;
                            console.log("departureData", departureData);

                            $('#departureId').val(id);
                            $('#departureNotes').val(departureData.departure_notes || '');
                            $('#saveDeparture').text('Update Departure');

                            if (departureData.departure_transport_mode) {
                                $('#departureTransportMode').val(departureData.departure_transport_mode);
                                $('#departureTransportMode').trigger('change');
                                populateDepartureTransportDetails(departureData.departure_transport_mode, departureData);
                            }
                        } else {
                            if (isFamilyMember) {
                                $('#departureNotes').val(familyMemberData.departure_notes || '');
                                if (familyMemberData.transport_mode) {
                                    $('#departureTransportMode')
                                        .val(familyMemberData.transport_mode)
                                        .trigger('change');
                                    setTimeout(() => populateDepartureTransportDetails(
                                        familyMemberData.transport_mode,
                                        familyMemberData
                                    ), 100);
                                }
                            } else {
                                $('#departureNotes').val(rowData.departure_notes || '');
                                if (rowData.transport_mode) {
                                    $('#departureTransportMode')
                                        .val(rowData.transport_mode)
                                        .trigger('change');
                                    setTimeout(() => populateDepartureTransportDetails(
                                        rowData.transport_mode,
                                        rowData
                                    ), 100);
                                }
                            }
                            $('#saveDeparture').text('Save Departure');
                        }

                        $("#departureModal").modal('show');
                    },
                    error: function(xhr, status, error) {
                        console.error('Error checking departure data:', error);
                        $("#departureModal").modal('show');
                    }
                });
            });

            function populateDepartureTransportDetails(transportMode, departureData) {
                console.log("transportMode", transportMode);
                console.log("departureData", departureData);

                const $detailsContainer = $('#departureTransportDetails');
                $detailsContainer.empty(); // Clear existing fields

                switch (transportMode) {
                    case 'air':
                        // Fill in air transport details
                        $detailsContainer.html(`
                        <div class="mb-3"><label for="flightNoDep" class="form-label">Flight Number</label><input type="text" class="form-control" id="flightNoDep" name="flightNoDep" value="${departureData.departure_flight_no || ''}" required></div>
                        <div class="mb-3"><label for="flightNameDep" class="form-label">Flight Name</label><input type="text" class="form-control" id="flightNameDep" name="flightNameDep" value="${departureData.departure_flight_name || ''}" required></div>
                        <div class="mb-3"><label for="airportDep" class="form-label">Airport</label><input type="text" class="form-control" id="airportDep" name="airportDep" value="${departureData.departure_airport || ''}" required></div>
                        <div class="mb-3"><label for="airTOD" class="form-label">Time of Departure</label><input type="datetime-local" class="form-control" id="airTOD" name="airTOD" value="${departureData.departure_air_tod ? departureData.departure_air_tod.replace(' ', 'T') : ''}" required></div>
                    `);
                        break;

                    case 'train':
                        // Fill in train transport details
                        $detailsContainer.html(`
                            <div class="mb-3"><label for="trainNoDep" class="form-label">Train Number</label><input type="text" class="form-control" id="trainNoDep" name="trainNoDep" value="${departureData.departure_train_no || ''}" required></div>
                            <div class="mb-3"><label for="trainNameDep" class="form-label">Train Name</label><input type="text" class="form-control" id="trainNameDep" name="trainNameDep" value="${departureData.departure_train_name || ''}" required></div>
                            <div class="mb-3"><label for="stationDep" class="form-label">Station</label><input type="text" class="form-control" id="stationDep" name="stationDep" value="${departureData.departure_station || ''}" required></div>
                            <div class="mb-3"><label for="trainTOD" class="form-label">Time of Departure</label><input type="datetime-local" class="form-control" id="trainTOD" name="trainTOD" value="${departureData.departure_train_tod ? departureData.departure_train_tod.replace(' ', 'T') : ''}" required></div>
                        `);
                        break;

                    case 'road':
                        // Fill in road transport details (bus or self)
                        $detailsContainer.html(`
                            <div class="mb-3">
                                <select class="form-control" id="roadTypeDep" name="roadTypeDep">
                                    <option value="">Select Road Transport Type</option>
                                    <option value="bus" ${departureData.departure_road_type === 'bus' ? 'selected' : ''}>Bus</option>
                                    <option value="self" ${departureData.departure_road_type === 'self' ? 'selected' : ''}>Self</option>
                                </select>
                            </div>
                            <div id="roadDetailsDep" class="mb-3"></div>
                        `);

                        // Trigger change to populate road details if needed
                        $('#roadTypeDep').off('change').on('change', function() {
                            const roadType = $(this).val();
                            const $roadDetails = $('#roadDetailsDep');
                            $roadDetails.empty();

                            if (roadType === 'bus' || departureData.departure_road_type === 'bus') {
                                $roadDetails.html(`
                                <div class="mb-3"><label for="busNoDep" class="form-label">Bus Number</label><input type="text" class="form-control" id="busNoDep" name="busNoDep" value="${departureData.departure_bus_no || ''}" required></div>
                                <div class="mb-3"><label for="busNameDep" class="form-label">Bus Name</label><input type="text" class="form-control" id="busNameDep" name="busNameDep" value="${departureData.departure_bus_name || ''}" required></div>
                                <div class="mb-3"><label for="busStopDep" class="form-label">Bus Stop</label><input type="text" class="form-control" id="busStopDep" name="busStopDep" value="${departureData.departure_bus_stop || ''}" required></div>
                                <div class="mb-3"><label for="busTOD" class="form-label">Time of Departure</label><input type="datetime-local" class="form-control" id="busTOD" name="busTOD" value="${departureData.departure_bus_tod ? departureData.departure_bus_tod.replace(' ', 'T') : ''}" required></div>
                            `);
                            } else if (roadType === 'self' || departureData.departure_road_type === 'self') {
                                $roadDetails.html(`
                                <div class="mb-3"><label for="selfTOD" class="form-label">Time of Departure</label><input type="datetime-local" class="form-control" id="selfTOD" name="selfTOD" value="${departureData.departure_tod ? departureData.departure_tod.replace(' ', 'T') : ''}" required></div>
                            `);
                            }
                        });

                        // Trigger the change event if there's pre-existing data
                        if (departureData.departure_road_type) {
                            $('#roadTypeDep').trigger('change');
                        }
                        break;

                    default:
                        $detailsContainer.empty();
                        break;
                }
            }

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
                                rowIndex = index;
                            }
                        }
                    });
                } else {
                    rowIndex = table.row($(this).closest('tr')).index();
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
                    text: `Are you sure you want to uninvite ${name}${!isFamilyMember && rowData.family_members.length > 0 ? ' and all their family members' : ''}?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, Uninvite',
                    cancelButtonText: 'No, Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Prepare data for AJAX
                        let data = {
                            event_id: eventId,
                            member_id: isFamilyMember ? rowData.id : id,
                        };

                        // If it's a main member (not a family member), include all family_member_ids
                        if (!isFamilyMember && rowData.family_members && rowData.family_members.length > 0) {
                            data.family_member_ids = rowData.family_members.map(member => member.id);
                        } else if (isFamilyMember) {
                            // If it's a specific family member, only send that family_member_id
                            data.family_member_id = id;
                        }

                        console.log('Uninvite data being sent:', data);

                        $.ajax({
                            url: '<?= CONTROLLER_URL?>/guest-management/uninvite-member.php',
                            type: 'POST',
                            data: data,
                            dataType: 'json',
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Uninvited',
                                        text: `${name}${!isFamilyMember && rowData.family_members.length > 0 ? ' and all family members have' : ' has'} been successfully uninvited!`,
                                        timer: 2000,
                                        timerProgressBar: true
                                    }).then(() => {
                                        // Update the table
                                        if (isFamilyMember) {
                                            // Remove only the specific family member
                                            rowData.family_members = rowData.family_members.filter(member => member.id !== id);
                                            const row = table.row(rowIndex);
                                            if (row.child.isShown()) {
                                                row.child(formatFamilyMembers(rowData, rowIndex)).show();
                                            }
                                            if (rowData.family_members.length === 0) {
                                                row.child.hide();
                                            }
                                        } else {
                                            // Remove the entire row including all family members
                                            table.row(rowIndex).remove().draw();
                                        }

                                        // If table is empty after removal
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

</html>