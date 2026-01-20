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

    .gift-checkbox-container {
        display: flex;
        align-items: center;
    }

    .gift-checkboxes {
        display: flex;
        flex-wrap: nowrap;
        /* Prevents wrapping to new lines */
        overflow-x: auto;
        /* Adds horizontal scroll if needed */
        white-space: nowrap;
        /* Keeps items in a single line */
        padding: 5px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    .gift-checkboxes div {
        margin-right: 10px;
        /* Space between checkboxes */
    }

    .gift-checkboxes input[type="checkbox"] {
        margin-right: 5px;
    }
</style>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 mx-3">Room Allocation Reports</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item">
                            <a href="index.php" style="color: #000000 !important; text-decoration: none;">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Room Allocation Reports</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        
        <div class="row mb-3 col-md-12">
            <div class="col-md-11 d-flex justify-content-end">
                <button class="btn btn-secondary me-2" id="clearFilters">Clear All Filters</button>
                <button class="btn btn-success me-2" id="downloadExcel"><i class="fa fa-file-excel-o"></i></button>
                <button class="btn btn-danger" id="downloadPDF"><i class="fa-solid fa-file-pdf"></i></button>
            </div>
        </div>

        <div class="row mb-3 col-md-12 align-items-center">
            <div class="col-md-4">
                <label>Event</label>
                <select id="eventSelect" class="form-select">
                    <option value="">Select an Event</option>
                </select>
            </div>
            <div id="placeFilterContainer" class="col-md-3" style="display: none;">
                <label>Place</label>
                <select id="placeFilter" class="form-select">
                    <option value="">Select a Place</option>
                </select>
            </div>

            <div id="roomFilterContainer" class="col-md-2" style="display: none;">
                <label>Room No.</label>
                <select id="roomFilter" class="form-select">
                    <option value="">Select Room</option>
                </select>
            </div>
            <div class="col-md-3">
                <label>Family Name</label>
                <select id="familyNameFilter" class="form-select" style="width: 240px;">
                    <option value="">Select Family Name</option>
                </select>
            </div>
        </div>

        <div id="noEventMessage" class="text-center" style="display: none; margin-top: 20px;">
            <h4>Please select an event for data</h4>
        </div>
        <div id="reportsTableContainer">
            <table id="reportsTable" class="table table-striped table-bordered" style="display: none;">
                <thead>
                    <tr>
                        <th>Sr.No</th>
                        <th>Family Member Name</th>
                        <th>Family Name</th>
                        <th>Place Type</th>
                        <th>Place Name</th>
                        <th>Room No</th>
                        <th>Capacity</th>
                        <th>Available Capacity</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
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
                "lengthMenu": [100, 250, 500, 1000],
                "language": {
                    "lengthMenu": "Show _MENU_ Entries"
                },
                "pageLength": 100,
                "responsive": true,
                "lengthChange": true,
                "dom": "<'row mb-1 mt-2'<'col-sm-6'l><'col-sm-6 text-end'f>>" +
                    "rt" +
                    "<'row mt-3'<'col-sm-6'i><'col-sm-6 text-end'p>>",
                buttons: [{
                    extend: 'pdfHtml5',
                    text: 'Download PDF',
                    title: 'Event Report',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    exportOptions: {
                        columns: ':visible',
                        format: {
                            body: function ( data, row, column ) {
                                if ( column === 0 ) {
                                    return row + 1;
                                }
                                return data;
                            }
                        }
                    }
                },
                {
                    extend: 'excelHtml5',
                    text: 'Download Excel',
                    title: 'Event Report',
                    filename: 'Event_Report',
                    exportOptions: {
                        columns: ':visible',
                        format: {
                            body: function ( data, row, column ) {
                                if ( column === 0 ) {
                                    return row + 1;
                                }
                                return data;
                            }
                        }
                    }
                }
                ],
                "columns": [{
                        data: null
                    },
                    {
                        data: "family_member_name"
                    },
                    {
                        data: "full_family_name"
                    },
                    {
                        data: "place_type"
                    },
                    {
                        data: "place_name"
                    },
                    {
                        data: "room_number"
                    },
                    {
                        data: "capacity"
                    },
                    {
                        data: "available_capacity"
                    }, 
                    {
                        data: 'place_type_id',
                        visible: false
                    }
                ],
                "drawCallback": function (settings) {
                    var api = this.api();
                    var info = api.page.info();
                    var from = info.start;
                    api.column(0, {page:'current'}).nodes().each(function(cell, i) {
                        cell.innerHTML = from + i + 1;
                    });
                },
                "rowCallback": function(row, data, index) {
                    // $('td:eq(0)', row).html(index + 1);
                    // const detailsHtml = formatDetails(data);
                    // const childRow = $(detailsHtml);
                    // $(row).after(childRow);
                    // const api = new $.fn.dataTable.Api(reportsTable);
                    // api.row(row).child(childRow).show();
                },

                "initComplete": function() {}
            });

            $.fn.dataTable.ext.search.push(
                function(settings, data, dataIndex) {
                    let selectedCategory = $('#familyNameFilter').val();
                    let category = data[1];
                    return (!selectedCategory || selectedCategory === '') ? true : category === selectedCategory;
                },
                function(settings, data, dataIndex) {
                    let selectedPlace = $('#placeFilter').val();
                    let places = data[4];
                    return (!selectedPlace || selectedPlace === '') ? true : places.includes(selectedPlace);
                },
                function(settings, data, dataIndex) {
                    if (!reportsTable) return true;

                    const rowData = reportsTable.row(dataIndex).data();
                    const selectedPlace = $('#placeFilter').val();
                    const selectedRoom = $('#roomFilter').val();

                    const placeMatch = !selectedPlace || rowData.place_name === selectedPlace;
                    const roomMatch = !selectedRoom || rowData.room_number === selectedRoom;

                    return placeMatch && roomMatch;
                }
            );
        }

        // // Helper: Parse DD-MM-YYYY string to Date object
        // function parseDDMMYYYY(dateStr) {
        //     if (!dateStr) return null;
        //     const parts = dateStr.split('-');
        //     if (parts.length !== 3) return null;
        //     const day = parseInt(parts[0], 10);
        //     const month = parseInt(parts[1], 10) - 1; // JS months are 0-indexed
        //     const year = parseInt(parts[2], 10);
        //     if (isNaN(day) || isNaN(month) || isNaN(year) || month < 0 || month > 11) return null;
        //     const date = new Date(year, month, day);
        //     if (date.getFullYear() !== year || date.getMonth() !== month || date.getDate() !== day) return null; // Invalid date check
        //     return date;
        // }

        // // Helper: Parse YYYY-MM-DD string to Date object (simpler, since it's ISO)
        // function parseYYYYMMDD(dateStr) {
        //     if (!dateStr) return null;
        //     const date = new Date(dateStr + 'T00:00:00'); // Append time to make it a full date
        //     if (isNaN(date.getTime())) return null;
        //     return date;
        // }

        // function formatArrivalDetailsText(data) {
        //     const mode = data.arrival_transport_mode;
        //     let details = '';

        //     let dateField = data.arrival_date || "";
        //     if (mode === "air") {
        //         dateField = data.arrival_air_date || dateField;
        //     } else if (mode === "train") {
        //         dateField = data.arrival_train_date || dateField;
        //     } else if (mode === "road") {
        //         if (data.arrival_road_type === "bus") {
        //             dateField = data.arrival_bus_date || dateField;
        //         }
        //     }

        //     let dateDisplay = dateField && dateField !== "0000-00-00" ? dateField : "N/A";

        //     switch (mode) {
        //         case 'train':
        //             details = `Train No: ${data.arrival_train_no || '-'}, Train Name: ${data.arrival_train_name || '-'}, Station: ${data.arrival_station || '-'}, Date: ${dateDisplay}, Time: ${data.arrival_train_toa || '-'}`;
        //             break;
        //         case 'air':
        //             details = `Flight No: ${data.arrival_flight_no || '-'}, Flight Name: ${data.arrival_flight_name || '-'}, Airport: ${data.arrival_airport || '-'}, Terminal: ${data.arrival_terminal || '-'}, Date: ${dateDisplay}, Time: ${data.arrival_air_toa || '-'}`;
        //             break;
        //         case 'road':
        //             if (data.arrival_road_type === 'bus') {
        //                 details = `Bus No: ${data.arrival_bus_no || '-'}, Bus Name: ${data.arrival_bus_name || '-'}, Bus Stop: ${data.arrival_bus_stop || '-'}, Date: ${dateDisplay}, Time: ${data.arrival_bus_toa || '-'}`;
        //             } else {
        //                 details = `Self - Date: ${dateDisplay}, Time: ${data.arrival_toa || '-'}`;
        //             }
        //             break;
        //         default:
        //             details = 'N/A';
        //     }
        //     return details;
        // }

        // function formatStayDetailsText(data) {
        //     const places = (data.place_names || '-').split(',').map((place, index) => {
        //         const categories = (data.place_category_names || '-').split(',');
        //         return `${place.trim()} ${categories[index] || ''}`.trim();
        //     });
        //     const rooms = (data.place_room_no || '-').split(',');
        //     // const addresses = (data.place_address || '-').split(',');
        //     const checkIns = (data.check_in_date || '-').split(',');
        //     const checkOuts = (data.check_out_date || '-').split(',');
        //     // addresses.length,
        //     const stayCount = Math.max(places.length, rooms.length, checkIns.length, checkOuts.length);
        //     let stayDetails = '';

        //     if (stayCount <= 1) {
        //         //  Address: ${addresses[0] || '-'},
        //         stayDetails = `Place: ${data.event_place || '-'}, Stay: ${places[0] || '-'}, Room: ${rooms[0] || '-'}, Check in: ${checkIns[0] || '-'}, Check out: ${checkOuts[0] || '-'}`;
        //     } else {
        //         //  Address: ${addresses[i] || '-'},
        //         for (let i = 0; i < stayCount; i++) {
        //             stayDetails += `\n${i + 1} Place: ${places[i] || '-'}, Room: ${rooms[i] || '-'}, Check in: ${checkIns[i] || '-'}, Check out: ${checkOuts[i] || '-'}`;
        //         }
        //     }
        //     return stayDetails.trim();
        // }

        // function formatDepartureDetailsText(data) {
        //     const mode = data.departure_transport_mode;
        //     let details = '';

        //     let dateField = data.departure_date || "";
        //     if (mode === "air") {
        //         dateField = data.departure_air_date || dateField;
        //     } else if (mode === "train") {
        //         dateField = data.departure_train_date || dateField;
        //     } else if (mode === "road") {
        //         if (data.departure_road_type === "bus") {
        //             dateField = data.departure_bus_date || dateField;
        //         }
        //     }

        //     let dateDisplay = dateField && dateField !== "0000-00-00" ? dateField : "N/A";

        //     switch (mode) {
        //         case 'train':
        //             details = `Train No: ${data.departure_train_no || '-'}, Train Name: ${data.departure_train_name || '-'}, Station: ${data.departure_station || '-'}, Date: ${dateDisplay}, Time: ${data.departure_train_tod || '-'}`;
        //             break;
        //         case 'air':
        //             details = `Flight No: ${data.departure_flight_no || '-'}, Flight Name: ${data.departure_flight_name || '-'}, Airport: ${data.departure_airport || '-'}, Terminal: ${data.departure_terminal || '-'}, Date: ${dateDisplay}, Time: ${data.departure_air_tod || '-'}`;
        //             break;
        //         case 'road':
        //             if (data.departure_road_type === 'bus') {
        //                 details = `Bus No: ${data.departure_bus_no || '-'}, Bus Name: ${data.departure_bus_name || '-'}, Bus Stop: ${data.departure_bus_stop || '-'}, Date: ${dateDisplay}, Time: ${data.departure_bus_tod || '-'}`;
        //             } else {
        //                 details = `Self - Date: ${dateDisplay}, Time: ${data.departure_tod || '-'}`;
        //             }
        //             break;
        //         default:
        //             details = 'N/A';
        //     }
        //     return details;
        // }

        // function formatTransportText(data, type) {
        //     let mode = data[`${type}_transport_mode`];
        //     let transport = '';
        //     let date = data[`${type}_date`] || '';
        //     let timeKey = `${type}_${mode}_to${type === 'arrival' ? 'a' : 'd'}`;

        //     switch (mode) {
        //         case 'air':
        //             transport += `Air\nFlight No: ${data[`${type}_flight_no`] || '-'}\nFlight Name: ${data[`${type}_flight_name`] || '-'}\nAirport: ${data[`${type}_airport`] || '-'}\nTerminal: ${data[`${type}_terminal`] || '-'}\nDate: ${data[`${type}_air_date`] || '-'}\nTime: ${data[timeKey] || '-'}`;
        //             break;
        //         case 'train':
        //             transport += `Train\nTrain No: ${data[`${type}_train_no`] || '-'}\nTrain Name: ${data[`${type}_train_name`] || '-'}\nStation: ${data[`${type}_station`] || '-'}\nDate: ${data[`${type}_train_date`] || '-'}\nTime: ${data[timeKey] || '-'}`;
        //             break;
        //         case 'road':
        //             if (data[`${type}_road_type`] === 'bus') {
        //                 transport += `Bus\nBus No: ${data[`${type}_bus_no`] || '-'}\nBus Name: ${data[`${type}_bus_name`] || '-'}\nBus Stop: ${data[`${type}_bus_stop`] || '-'}\nDate: ${data[`${type}_bus_date`] || '-'}\nTime: ${data[timeKey] || '-'}`;
        //             } else {
        //                 transport += `Self\nDate: ${date || '-'}\nTime: ${data[`${type}_to${type === 'arrival' ? 'a' : 'd'}`] || '-'}`;
        //             }
        //             break;
        //         default:
        //             transport += 'N/A';
        //     }

        //     return transport;
        // }

        // function formatStayText(data) {
        //     let stays = data.stay_data || [];
        //     if (!Array.isArray(stays)) stays = [];

        //     if (stays.length === 0) return 'N/A';

        //     return stays.map((stay, i) => {
        //         // \nAddress: ${stay.address || '-'}
        //         return `${i + 1}\nPlace: ${stay.place || '-'}\nRoom: ${stay.room || '-'}\nCheck in: ${stay.check_in || '-'}\nCheck out: ${stay.check_out || '-'}`;
        //     }).join('\n\n');
        // }

        // function formatDetails(data) {
        //     const arrivalDetails = formatTransportDetails(data, 'arrival');
        //     const departureDetails = formatTransportDetails(data, 'departure');

        //     const places = (data.place_names || '-').split(',').map((place, index) => {
        //         const categories = (data.place_category_names || '-').split(',');
        //         return `${place.trim()} ${categories[index] || ''}`.trim();
        //     });
        //     const rooms = (data.place_room_no || '-').split(',');
        //     // const addresses = (data.place_address || '-').split(',');
        //     const checkIns = (data.check_in_date || '-').split(',');
        //     const checkOuts = (data.check_out_date || '-').split(',');

        //     const stayCount = Math.max(places.length, rooms.length, checkIns.length, checkOuts.length);
        //     // addresses.length,
        //     let stayDetails = '';
        //     if (stayCount <= 1) {
        //         stayDetails = `
        //         <div class="stay-block">
        //             <ul>
        //                 <li>Place: ${data.event_place || '-'}</li>
        //                 <li>Stay: ${places[0] || '-'}</li>
        //                 <li>Room: ${rooms[0] || '-'}</li>
        //                 <li>Check in: ${checkIns[0] || '-'}</li>
        //                 <li>Check out: ${checkOuts[0] || '-'}</li>
        //             </ul>
        //         </div>
        //     `;
        //         // <li>Address: ${addresses[0] || '-'}</li>
        //     } else {
        //         let allSamePlace = places.every(place => place === places[0]);

        //         for (let i = 0; i < stayCount; i++) {
        //             let placeToShow = allSamePlace ? places[0] : (places[i] || '-');

        //             stayDetails += `
        //     <div class="stay-block">
        //         <h4>${i + 1}</h4>
        //         <ul>
        //             <li>Place: ${data.event_place || '-'}</li>
        //             <li>Stay: ${placeToShow}</li>
        //             <li>Room: ${rooms[i] || '-'}</li>
        //             <li>Check in: ${checkIns[i] || '-'}</li>
        //             <li>Check out: ${checkOuts[i] || '-'}</li>
        //         </ul>
        //     </div>
        //     `;
        //         }
        //     }

        //     return `
        //     <tr class="details-row">
        //         <td colspan="8">
        //             <table width="100%">
        //                 <tr>
        //                     <th>Arrival</th>
        //                     <th>Stay</th>
        //                     <th>Departure</th>
        //                 </tr>
        //                 <tr>
        //                     <td>${arrivalDetails}</td>
        //                     <td>${stayDetails}</td>
        //                     <td>${departureDetails}</td>
        //                 </tr>
        //             </table>
        //         </td>
        //     </tr>
        //     `;
        // }

        // function formatTransportDetails(data, type) {
        //     const mode = data[`${type}_transport_mode`];
        //     let details = '<ul>';

        //     let dateField = data[`${type}_date`] || "";
        //     if (mode === "air") {
        //         dateField = data[`${type}_air_date`] || dateField;
        //     } else if (mode === "train") {
        //         dateField = data[`${type}_train_date`] || dateField;
        //     } else if (mode === "road") {
        //         if (data[`${type}_road_type`] === "bus") {
        //             dateField = data[`${type}_bus_date`] || dateField;
        //         }
        //     }

        //     let dateDisplay = dateField && dateField !== "0000-00-00" ? dateField : `<span style="color: red;">N/A</span>`;

        //     switch (mode) {
        //         case 'air':
        //             details += `
        //             <li>Air</li>
        //             <li>Flight No: ${data[`${type}_flight_no`] || '-'}</li>
        //             <li>Flight Name: ${data[`${type}_flight_name`] || '-'}</li>
        //             <li>Airport: ${data[`${type}_airport`] || '-'}</li>
        //             <li>Terminal: ${data[`${type}_terminal`] || '-'}</li>
        //             <li>Date: ${dateDisplay}</li>
        //             <li>Time: ${data[`${type}_air_to${type === 'arrival' ? 'a' : 'd'}`] || '-'}</li>
        //         `;
        //             break;
        //         case 'train':
        //             details += `
        //             <li>Train</li>
        //             <li>Train No: ${data[`${type}_train_no`] || '-'}</li>
        //             <li>Train Name: ${data[`${type}_train_name`] || '-'}</li>
        //             <li>Station: ${data[`${type}_station`] || '-'}</li>
        //             <li>Date: ${dateDisplay}</li>
        //             <li>Time: ${data[`${type}_train_to${type === 'arrival' ? 'a' : 'd'}`] || '-'}</li>
        //         `;
        //             break;
        //         case 'road':
        //             if (data[`${type}_road_type`] === 'bus') {
        //                 details += `
        //                 <li>Bus</li>
        //                 <li>Bus No: ${data[`${type}_bus_no`] || '-'}</li>
        //                 <li>Bus Name: ${data[`${type}_bus_name`] || '-'}</li>
        //                 <li>Bus Stop: ${data[`${type}_bus_stop`] || '-'}</li>
        //                 <li>Date: ${dateDisplay}</li>
        //                 <li>Time: ${data[`${type}_bus_to${type === 'arrival' ? 'a' : 'd'}`] || '-'}</li>
        //             `;
        //             } else {
        //                 details += `
        //                 <li>Self</li>
        //                 <li>Date: ${dateDisplay}</li>
        //                 <li>Time: ${data[`${type}_to${type === 'arrival' ? 'a' : 'd'}`] || '-'}</li>
        //             `;
        //             }
        //             break;
        //         default:
        //             details += '<li style="color: red;">N/A</li>';
        //     }
        //     details += '</ul>';
        //     return details;
        // }

        function loadEvents() {
            $.ajax({
                url: '<?= CONTROLLER_URL ?>/event/get-events.php',
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    if (response.data) {
                        response.data.sort((a, b) => a.event_name.localeCompare(b.event_name));
                        populateEventDropdown(response.data);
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
            fragment.appendChild($('<option value="" selected>Select an Event</option>')[0]);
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

        function loadFamilyName() {
            $.ajax({
                url: '<?= CONTROLLER_URL ?>/reports/get-family-name.php',
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success' && response.data) {
                        let $select = $('#familyNameFilter');
                        $select.empty();
                        $select.append('<option value="">Select Family Name</option>');
                        response.data.sort((a, b) => a.full_family_name.localeCompare(b.full_family_name));
                        response.data.forEach(familyName => {
                            $select.append(`<option value="${familyName.full_family_name}">${familyName.full_family_name}</option>`);
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error:', error);
                }
            });
        }

        // In the loadMembers function, update the visibility logic:
        function loadMembers(eventId) {
            if (!eventId) {
                $('#reportsTableContainer').hide();
                $('#noEventMessage').show();
                if (reportsTable) {
                    reportsTable.clear().draw();
                }
                return;
            }

            $('#noEventMessage').hide();
            $('#reportsTableContainer').show();

            $.ajax({
                url: '<?= CONTROLLER_URL ?>/reports/reports2-controller.php',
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
                    } else {
                        console.error('No valid data returned:', response);
                        $('#reportsTable').hide();
                        $('#noEventMessage').show();
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error:', error);
                    $('#reportsTable').hide();
                    $('#noEventMessage').show();
                }
            });
        }

        // In the document ready function, initialize with:
        $('#reportsTableContainer').hide();
        $('#noEventMessage').show();

        function loadEventPlaces(eventId) {
            // const eventId = $('#eventSelect').val();

            $.ajax({
                url: '<?= CONTROLLER_URL ?>/reports/get-places-by-event-id.php',
                type: 'POST',
                data: {
                    event_id: eventId
                },
                dataType: 'json',
                success: function(response) {
                    console.log(response);

                    // Clear existing options
                    $('#placeFilter').empty();

                    // Add a default option
                    $('#placeFilter').append('<option value="">Select a Place</option>');

                    // Check if there is data to populate
                    if (response.status === 'success' && Array.isArray(response.data)) {
                        response.data.sort((a, b) => a.place_name.localeCompare(b.place_name));
                        // Loop through each place and append it to the dropdown
                        response.data.forEach(function(place) {
                            $('#placeFilter').append('<option value="' + place.place_name + '">' + place.place_name + '</option>');
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.log('AJAX error: ' + status + ' - ' + error);
                }
            });
        }

        function loadRooms(placeName) {
            // const eventId = $('#eventSelect').val();

            $.ajax({
                url: '<?= CONTROLLER_URL ?>/reports/get-all-rooms-by-place-name.php',
                type: 'POST',
                data: {
                    place_name: placeName
                },
                dataType: 'json',
                success: function(response) {
                    console.log(response);

                    // Clear existing options
                    $('#roomFilter').empty();

                    // Add a default option
                    $('#roomFilter').append('<option value="">Select Room</option>');

                    // Check if there is data to populate
                    if (response.status === 'success' && Array.isArray(response.data)) {
                        response.data.sort((a, b) => a.room_number.localeCompare(b.room_number));
                        // Loop through each place and append it to the dropdown
                        response.data.forEach(function(room) {
                            $('#roomFilter').append('<option value="' + room.room_number + '">' + room.room_number + '</option>');
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.log('AJAX error: ' + status + ' - ' + error);
                }
            });
        }

        $('#eventSelect').on('change', function() {
            const eventId = $(this).val();
            loadMembers(eventId);
            // loadEventPlaces();
        });

        // When an event is selected
        $('#eventSelect').on('change', function() {
            const eventId = $(this).val();

            // Hide filters initially
            $('#placeFilterContainer').hide();
            $('#roomFilterContainer').hide();

            if (eventId) {
                // load place dropdown
                loadEventPlaces(eventId);
                // Show place filter
                $('#placeFilterContainer').show();

                // Load members for table
                loadMembers(eventId);
            } else {
                $('#reportsTableContainer').hide();
                $('#noEventMessage').show();
                if (reportsTable) reportsTable.clear().draw();
            }
        });

        // When a place is selected
        $('#placeFilter').on('change', function() {
            const selectedPlace = $(this).val();
            const eventId = $('#eventSelect').val();

            $('#roomFilterContainer').hide();
            $('#roomFilter').empty().append('<option value="">Select Room</option>');

            if (selectedPlace && eventId) {
                // load room dropdown
                loadRooms(selectedPlace);
                // Show room filter
                $('#roomFilterContainer').show();
            } else {
                // If no place selected, redraw table without place filter
                if (reportsTable) reportsTable.draw();
            }
        });

        // When room is selected
        $('#roomFilter').on('change', function() {
            if (reportsTable) reportsTable.draw();
        });

        $('#clearFilters').on('click', function() {
            $('#giftFilter').val([]).trigger('change');
            $('#eventSelect').val('').trigger('change');
            $('#familyNameFilter, #roomFilter, #placeFilter').val('').trigger('change');
            if (reportsTable) {
                reportsTable.draw();
            }
        });

        $('#familyNameFilter, #roomFilter, #placeFilter').on('change', function() {
            if (reportsTable) {
                reportsTable.draw();
            }
        });

        $('#downloadPDF').on('click', function() {
            if (reportsTable && typeof reportsTable.button === 'function') {
                reportsTable.button(0).trigger();
            } else {
                console.error('DataTable or Buttons extension not properly initialized:', reportsTable);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Please ensure the table is loaded before downloading.'
                });
            }
        });

        $('#downloadExcel').on('click', function() {
            if (reportsTable && typeof reportsTable.button === 'function') {
                reportsTable.button(1).trigger();
            } else {
                console.error('DataTable or Buttons extension not properly initialized:', reportsTable);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Please ensure the table is loaded before downloading.'
                });
            }
        });

        loadEvents();
        loadFamilyName();

        // Show the message initially since no event is selected
        $('#noEventMessage').show();

        // OverlayScrollbars Configuration
        const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
        const Default = {
            scrollbarTheme: 'os-theme-light',
            scrollbarAutoHide: 'leave',
            scrollbarClickScroll: true,
        };
        if (typeof OverlayScrollbarsGlobal?.OverlayScrollbars !== 'undefined') {
            OverlayScrollbarsGlobal.OverlayScrollbars(document.querySelector(SELECTOR_SIDEBAR_WRAPPER), {
                scrollbars: {
                    theme: Default.scrollbarTheme,
                    autoHide: Default.scrollbarAutoHide,
                    clickScroll: Default.scrollbarClickScroll,
                },
            });
        }

        // SortableJS Configuration
        document.querySelectorAll('.connectedSortable').forEach(connectedSortable => {
            new Sortable(connectedSortable, {
                group: 'shared',
                handle: '.card-header',
            });
        });
        document.querySelectorAll('.connectedSortable .card-header').forEach(cardHeader => {
            cardHeader.style.cursor = 'move';
        });
    });
</script>