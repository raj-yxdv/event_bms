<?php include 'layout/header.php'; ?>

<main class="container mt-4">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 mx-3">Guest Management</h1>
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
    <div id="noEventSelectedMessage" style="text-align: center; font-size: 18px; color: gray;">
        Please select an event to get event details.
    </div>
    <div class="table-responsive" style="display: none;" id="tableContainer">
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

    <!-- Arrival Modal -->
    <div class="modal fade" id="arrivalModal" tabindex="-1" aria-labelledby="arrivalModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="arrivalModalLabel">Record Arrival</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="arrivalForm">
                        <input type="hidden" id="arrivalId">
                        <!-- <input type="hidden" id="eventId" name="event_id"> -->
                        <div class="mb-3">
                            <select class="form-control" id="arrivalTransportMode" name="arrivalTransportMode">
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
    <div class="modal fade" id="departureModal" tabindex="-1" aria-labelledby="departureModalLabel" aria-hidden="true">
        <div class="modal-dialog">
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
                            <select class="form-control" id="departureTransportMode" name="departureTransportMode">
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
                    transportDetails.roadType = roadType;
                    if (roadType === 'bus') {
                        transportDetails = {
                            ...transportDetails,
                            busNo: $('#busNo').val(),
                            busName: $('#busName').val(),
                            busStop: $('#busStop').val(),
                            bus_toa: $('#busTOA').val()
                        };
                    } else if (roadType === 'self') {
                        transportDetails = {
                            ...transportDetails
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
                url: '../controller/guest-management/record-arrival.php',
                type: 'POST',
                data: data,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: 'Arrival data saved successfully!'
                        }).then(() => {
                            $("#arrivalModal").modal('hide');
                            const eventId = $('#eventSelect').val();
                            if (eventId) loadMembers(eventId);
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message || 'Failed to save arrival data.'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Network Error',
                        text: 'Failed to save arrival data. Please try again.'
                    });
                }
            });
        });
        // Load Events
        function loadEvents() {
            $.ajax({
                url: '../controller/event/get-events.php',
                type: 'POST',
                dataType: 'json',
                success: function(response) {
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

        // Load Members
        function loadMembers(event_id) {
            $('#inviteMemberTable').addClass('loading');
            if (!event_id) {
                $('#tableContainer').hide();
                $('#noEventSelectedMessage').show();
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
                    $('#inviteMemberTable').removeClass('loading');
                    if (Array.isArray(response) && response.length > 0) {
                        let processedData = processMemberData(response);
                        if (table) {
                            table.clear().destroy();
                        }
                        initializeTable(processedData);
                        $('#tableContainer').show();
                        $('#noEventSelectedMessage').hide();
                    } else {
                        console.error('Error fetching data:', response.error || 'No data returned');
                        if (table) {
                            table.clear().destroy();
                            table = null;
                        }
                        initializeTable([]);
                        $('#tableContainer').hide();
                        $('#noEventSelectedMessage').show();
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
                                '<i class="fa fa-sign-in"></i> Arrival</button>';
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

                $('#arrivalId').val(id);
                if (isFamilyMember) {
                    $('#arrivalNotes').val(familyMemberData.arrival_notes || '');
                    $('#saveArrival').text('Save Arrival');
                    if (familyMemberData.transport_mode) {
                        $('#arrivalTransportMode').val(familyMemberData.transport_mode).trigger('change');
                        setTimeout(() => populateTransportDetails(familyMemberData.transport_mode, familyMemberData.transport_details), 100);
                    } else {
                        $('#arrivalTransportMode').val('');
                        $('#transportDetails').empty();
                    }
                } else {
                    $('#arrivalNotes').val(rowData.arrival_notes || '');
                    $('#saveArrival').text('Save Arrival');
                    if (rowData.transport_mode) {
                        $('#arrivalTransportMode').val(rowData.transport_mode).trigger('change');
                        setTimeout(() => populateTransportDetails(rowData.transport_mode, rowData.transport_details), 100);
                    } else {
                        $('#arrivalTransportMode').val('');
                        $('#transportDetails').empty();
                    }
                }

                $("#arrivalModal").modal('show');
            });

            function populateTransportDetails(mode, details) {
                if (!details) return;

                switch (mode) {
                    case 'air':
                        $('#flightNo').val(details.flightNo || '');
                        $('#flightName').val(details.flightName || '');
                        $('#airport').val(details.airport || '');
                        $('#airTOA').val(details.airTOA?.slice(0, 16) || '');
                        break;
                    case 'train':
                        $('#trainNo').val(details.trainNo || '');
                        $('#trainName').val(details.trainName || '');
                        $('#station').val(details.station || '');
                        $('#trainTOA').val(details.trainTOA?.slice(0, 16) || '');
                        break;
                    case 'road':
                        $('#roadType').val(details.roadType || '').trigger('change');
                        if (details.roadType === 'bus') {
                            $('#busNo').val(details.busNo || '');
                            $('#busName').val(details.busName || '');
                            $('#busStop').val(details.busStop || '');
                            $('#busTOA').val(details.busTOA?.slice(0, 16) || '');
                        } else if (details.roadType === 'self') {
                            $('#selfTOA').val(details.selfTOA?.slice(0, 16) || '');
                        }
                        break;
                }
            }
        }

        // Event Selection Change
        $('#eventSelect').on('change', function() {
            let event_id = $(this).val();
            loadMembers(event_id);
        });

        // Initial Load
        loadEvents();
        $('#tableContainer').hide();
        $('#noEventSelectedMessage').show();
    });
</script>