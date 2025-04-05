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
    $(document).ready(function() {
        let reportsTable;
        let invitedMembers = new Set();
        let invitedFamilyMembers = new Set();

        function initializeDataTable() {
            reportsTable = $('#reportsTable').DataTable({
                "destroy": true,
                "columns": [{
                        data: null,
                        width: "20px"
                    },
                    {
                        data: "last_name"
                    },
                    {
                        data: "family_member_name",
                        width: "150px"
                    },
                    {
                        data: "family_member_mobile_no",
                        width: "150px"

                    },
                    {
                        data: "category",
                        width: "120px"

                    },
                    {
                        data: "sub_cat_name",
                        width: "120px"

                    },
                    {
                        data: "tiffin",
                        width: "120px"

                    },
                    {
                        data: "gift_names"
                    } // Display comma-separated gift names here
                ],
                "rowCallback": function(row, data, index) {
                    $('td:eq(0)', row).html(index + 1);

                    // Handle gift names column (if necessary, split and format them)
                    const giftNames = data.gift_names ? data.gift_names.split(',').map(name => name.trim()).join(', ') : 'No gifts';
                    $('td:eq(7)', row).html(giftNames); // Assuming the gift names are in the 8th column (index 7)

                    // Create and append the child row
                    const detailsHtml = formatDetails(data);
                    const childRow = $(detailsHtml);
                    $(row).after(childRow);

                    // Make sure the child row is visible
                    const api = new $.fn.dataTable.Api(reportsTable);
                    api.row(row).child(childRow).show();
                }
            });
        }

        function formatDetails(data) {
            console.log("formatDetails", data);
            
            const arrivalDetails = formatTransportDetails(data, 'arrival');
            const departureDetails = formatTransportDetails(data, 'departure');

            const places = (data.place_names || '-').split(',').map((place, index) => {
                const categories = (data.place_category_names || '-').split(',');
                return `${place.trim()} ${categories[index] || ''}`.trim();
            });
            const rooms = (data.place_room_no || '-').split(',');
            const addresses = (data.place_address || '-').split(',');
            const checkIns = (data.check_in_date || '-').split(',');
            const checkOuts = (data.check_out_date || '-').split(',');
            const contacts = (data.place_contacts || '-').split(',');

            const stayCount = Math.max(places.length, rooms.length, addresses.length,
                checkIns.length, checkOuts.length, contacts.length);

            let stayDetails = '';
            if (stayCount <= 1) {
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
                for (let i = 0; i < stayCount; i++) {
                    stayDetails += `
                    <div class="stay-block">
                        <h4> ${i + 1}</h4>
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
                                <th>Stay</th>
                                <th>Departure</th>
                            </tr>
                            <tr>
                                <td>${arrivalDetails}</td>
                                <td>${stayDetails}</td>
                                <td>${departureDetails}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            `;
        }

        function formatTransportDetails(data, type) {
            const mode = data[`${type}_transport_mode`];
            let details = '<ul>';
            console.log("data ", data);

            // Determine the correct date field based on transport mode
            let dateField = data[`${type}_date`] || "";

            if (mode === "air") {
                dateField = data[`${type}_air_date`] || dateField;
            } else if (mode === "train") {
                dateField = data[`${type}_train_date`] || dateField;
            } else if (mode === "road") {
                if (data[`${type}_road_type`] === "bus") {
                    dateField = data[`${type}_bus_date`] || dateField;
                }
            }

            // Check if the date is missing and needs updating
            let dateDisplay = dateField && dateField !== "0000-00-00" ? dateField : `<span style="color: red;">N/A</span>`;

            switch (mode) {
                case 'air':
                    details += `
                <li>Air</li>
                <li>Flight No: ${data[`${type}_flight_no`] || '-'}</li>
                <li>Flight Name: ${data[`${type}_flight_name`] || '-'}</li>
                <li>Airport: ${data[`${type}_airport`] || '-'}</li>
                <li>Terminal: ${data[`${type}_terminal`] || '-'}</li>
                <li>Date: ${dateDisplay}</li>
                <li>Time: ${data[`${type}_air_to${type === 'arrival' ? 'a' : 'd'}`] || '-'}</li>
            `;
                    break;
                case 'train':
                    details += `
                <li>Train</li>
                <li>Train No: ${data[`${type}_train_no`] || '-'}</li>
                <li>Train Name: ${data[`${type}_train_name`] || '-'}</li>
                <li>Station: ${data[`${type}_station`] || '-'}</li>
                <li>Date: ${dateDisplay}</li>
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
                    <li>Date: ${dateDisplay}</li>
                    <li>Time: ${data[`${type}_bus_to${type === 'arrival' ? 'a' : 'd'}`] || '-'}</li>
                `;
                    } else {
                        details += `
                    <li>Self</li>
                    <li>Date: ${dateDisplay}</li>
                    <li>Time: ${data[`${type}_to${type === 'arrival' ? 'a' : 'd'}`] || '-'}</li>
                `;
                    }
                    break;
                default:
                    details += '<li style="color: red;">N/A</li>';
            }

            details += '</ul>';
            return details;
        }

        function loadEvents() {
            $.ajax({
                url: '<?= CONTROLLER_URL?>/event/get-events.php',
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    if (response.data) {
                        populateEventDropdown(response.data);
                        const selectedEventId = $('#eventSelect').val();
                        if (selectedEventId) {
                            loadMembers(selectedEventId);
                        }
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
                url: '<?= CONTROLLER_URL?>/reports/reports-contoller.php',
                type: 'POST',
                data: {
                    id: 'all',
                    event_id: eventId
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success' && response.data) {
                        if (reportsTable) {
                            reportsTable.destroy();
                        }
                        initializeDataTable();
                        $('#reportsTable').show();
                        reportsTable.clear().rows.add(response.data).draw();
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error:', error);
                }
            });
        }

        $('#eventSelect').on('change', function() {
            const eventId = $(this).val();
            if (eventId) {
                loadMembers(eventId);
            } else {
                $('#reportsTable').hide();
                if (reportsTable) {
                    reportsTable.clear().draw();
                }
            }
        });

        loadEvents();
    });
</script>