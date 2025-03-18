<?php include 'layout/header.php'; ?>

<style>
    #reportsTable tbody tr {
        cursor: pointer;
    }

    #reportsTable tbody tr:hover {
        background-color: #f5f5f5;
    }

    .details-row td {
        background-color: #fafafa;
        padding: 10px;
    }

    .stay-block {
        margin-bottom: 15px;
    }

    .stay-block h4 {
        margin-bottom: 5px;
        color: #333;
    }
</style>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 mx-3">Reports</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item">
                            <a href="index.php" style="color: #000000 !important; text-decoration: none;">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Reports</li>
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

        <table id="reportsTable" class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Sr.No</th>
                    <th>Family</th>
                    <th>Family Member</th>
                    <th>Mobile</th>
                    <th>Category</th>
                    <th>Sub Category</th>
                    <th>Tiffin</th>
                    <th>Gift</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</main>

<?php include 'layout/footer.php'; ?>

<script>
    $(document).ready(function () {
        let reportsTable;
        let invitedMembers = new Set();
        let invitedFamilyMembers = new Set();

        function initializeDataTable() {
            reportsTable = $('#reportsTable').DataTable({
                "destroy": true,
                "columns": [
                    {
                        data: null,
                        width: "20px"
                    },
                    { data: "last_name" },
                    { data: "family_member_name" },
                    { data: "family_member_mobile_no" },
                    { data: "category" },
                    { data: "sub_cat_name" },
                    { data: "tiffin" },
                    { data: "gift_name" }
                ],
                "rowCallback": function (row, data, index) {
                    $('td:eq(0)', row).html(index + 1);

                    $(row).off('click').on('click', function () {
                        if ($(this).hasClass('shown')) {

                            // $(this).hasClass('shown')
                            $(this).removeClass('shown');
                            $(this).next('.details-row').remove();
                        } else {
                            $(this).addClass('shown');
                            const detailsHtml = formatDetails(data);
                            $(this) .after(detailsHtml);
                        }
                    });
                }
            });
        }

        function formatDetails(data) {
            const arrivalDetails = formatTransportDetails(data, 'arrival');
            const departureDetails = formatTransportDetails(data, 'departure');

            // Split comma-separated stay details
            const places = (data.place_names || '-').split(',');
            const rooms = (data.place_room_no || '-').split(',');
            const addresses = (data.place_address || '-').split(',');
            const checkIns = (data.check_in_date || '-').split(',');
            const checkOuts = (data.check_out_date || '-').split(',');
            const contacts = (data.place_contacts || '-').split(',');

            // Get the maximum number of stays
            const stayCount = Math.max(places.length, rooms.length, addresses.length,
                checkIns.length, checkOuts.length, contacts.length);

            // Generate stay details
            let stayDetails = '';
            if (stayCount <= 1) {
                // Single stay - no heading
                stayDetails = `
                <div class="stay-block">
                    <ul>
                        <li>Place: ${places[0] || '-'}</li>
                        <li>Room: ${rooms[0] || '-'}</li>
                        <li>Address: ${addresses[0] || '-'}</li>
                        <li>Check in: ${checkIns[0] || '-'}</li>
                        <li>Check out: ${checkOuts[0] || '-'}</li>
                        <li>Contact: ${contacts[0] || '-'}</li>
                    </ul>
                </div>
            `;
            } else {
                // Multiple stays - with numbered headings
                for (let i = 0; i < stayCount; i++) {
                    stayDetails += `
                    <div class="stay-block">
                        <h4>     ${i + 1}</h4>
                        <ul>
                            <li>Place: ${places[i] || '-'}</li>
                            <li>Room: ${rooms[i] || '-'}</li>
                            <li>Address: ${addresses[i] || '-'}</li>
                            <li>Check in: ${checkIns[i] || '-'}</li>
                            <li>Check out: ${checkOuts[i] || '-'}</li>
                            <li>Contact: ${contacts[i] || '-'}</li>
                        </ul>
                    </div>
                `;
                }
            }

            return `
            <tr class="details-row">
                <td colspan="8">
                    <table width="100%">
                        <tr>
                            <th>Arrival</th>
                            <th>Departure</th>
                            <th>Stay</th>
                        </tr>
                        <tr>
                            <td>${arrivalDetails}</td>
                            <td>${departureDetails}</td>
                            <td>${stayDetails}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        `;
        }

        function formatTransportDetails(data, type) {
            const mode = data[`${type}_transport_mode`];
            let details = '<ul>';

            switch (mode) {
                case 'air':
                    details += `
                    <li>Air</li>
                    <li>Flight No: ${data[`${type}_flight_no`] || '-'}</li>
                    <li>Flight Name: ${data[`${type}_flight_name`] || '-'}</li>
                    <li>Airport: ${data[`${type}_airport`] || '-'}</li>
                    <li>Terminal: ${data[`${type}_terminal`] || '-'}</li>
                    <li>Time: ${data[`${type}_air_to${type === 'arrival' ? 'a' : 'd'}`] || '-'}</li>
                `;
                    break;
                case 'train':
                    details += `
                    <li>Train</li>
                    <li>Train No: ${data[`${type}_train_no`] || '-'}</li>
                    <li>Train Name: ${data[`${type}_train_name`] || '-'}</li>
                    <li>Station: ${data[`${type}_station`] || '-'}</li>
                    <li>Time: ${data[`${type}_train_to${type === 'arrival' ? 'a' : 'd'}`] || '-'}</li>
                `;
                    break;
                case 'road':
                    if (data[`${type}_road_type`] === 'bus') {
                        details += `
                        <li>Bus</li>
                        <li>Bus No: ${data[`${type}_bus_no`] || '-'}</li>
                        <li>Bus Name: ${data[`${type}_bus_name`] || '-'}</li>
                        <li>Bus Stop: ${data[`${type}_bus_stop`] || '-'}</li>
                        <li>Time: ${data[`${type}_bus_to${type === 'arrival' ? 'a' : 'd'}`] || '-'}</li>
                    `;
                    } else {
                        details += `
                        <li>Self</li>
                        <li>Time: ${data[`${type}_to${type === 'arrival' ? 'a' : 'd'}`] || '-'}</li>
                    `;
                    }
                    break;
                default:
                    details += '<li>No transport details</li>';
            }

            details += '</ul>';
            return details;
        }

        function loadEvents() {
            $.ajax({
                url: '../controller/event/get-events.php',
                type: 'POST',
                dataType: 'json',
                success: function (response) {
                    if (response.data) {
                        populateEventDropdown(response.data);
                        const selectedEventId = $('#eventSelect').val();
                        if (selectedEventId) {
                            loadMembers(selectedEventId);
                        }
                    }
                },
                error: function (xhr, status, error) {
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
                if (event.is_active === "YES") {
                    option.selected = true;
                }
                fragment.appendChild(option);
            });
            $select.append(fragment);
        }

        function loadMembers(eventId) {
            if (!eventId) {
                $('#reportsTable').hide();
                if (reportsTable) {
                    reportsTable.clear().draw();
                }
                return;
            }

            $.ajax({
                url: '../controller/reports/reports-contoller.php',
                type: 'POST',
                data: {
                    id: 'all',
                    event_id: eventId
                },
                dataType: 'json',
                success: function (response) {
                    if (response.status === 'success' && response.data) {
                        if (!reportsTable) {
                            initializeDataTable();
                        }
                        $('#reportsTable').show();
                        reportsTable.clear().rows.add(response.data).draw();
                    }
                },
                error: function (xhr, status, error) {
                    console.error('AJAX error:', error);
                }
            });
        }

        $('#eventSelect').on('change', function () {
            loadMembers($(this).val());
        });

        loadEvents();
    });
</script>