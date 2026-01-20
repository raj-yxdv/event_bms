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
                    <h1 class="mb-0 mx-3">General Reports</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item">
                            <a href="index.php" style="color: #000000 !important; text-decoration: none;">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">General Reports</li>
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

        <div class="row mb-3 col-md-12">
            <div class="col-md-4">
                <label>Event</label>
                <select id="eventSelect" class="form-select">
                    <option value="">Select an Event</option>
                </select>
            </div>
            <div class="col-md-6">
                <label>Gift</label>
                <select id="giftFilter" class="form-select">
                    <option value="">Select Gift(s)</option>
                </select>
            </div>
        </div>

        <div class="row mb-3 col-md-12">
            <div class="col-md-3">
                <label>Family Name</label>
                <select id="familyNameFilter" class="form-select" style="width: 240px;">
                    <option value="">Select Family Name</option>
                </select>
            </div>
            <div class="col-md-2">
                <label>Category</label>
                <select id="categoryFilter" class="form-select">
                    <option value="">Select Category</option>
                </select>
            </div>
            <div class="col-md-3">
                <label>Sub Category</label>
                <select id="subCategoryFilter" class="form-select">
                    <option value="">Select Sub Category</option>
                </select>
            </div>
            <div class="col-md-2">
                <label>Tiffin</label>
                <select id="tiffinFilter" class="form-select">
                    <option value="">Tiffin </option>
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                </select>
            </div>
            <div class="col-md-2">
                <label>Place</label>
                <select id="placeFilter" class="form-select">
                    <option value="">Select Place</option>
                </select>
            </div>
        </div>

        <div class="row mb-3 col-md-12">
            <div class="col-md-3">
                <label for="arrivalStartDate" class="form-label">Arrival Start Date</label>
                <input type="date" id="arrivalStartDate" class="form-control">
            </div>
            <div class="col-md-3">
                <label for="arrivalEndDate" class="form-label">Arrival End Date</label>
                <input type="date" id="arrivalEndDate" class="form-control">
            </div>
            <div class="col-md-3">
                <label for="departureStartDate" class="form-label">Departure Start Date</label>
                <input type="date" id="departureStartDate" class="form-control">
            </div>
            <div class="col-md-3">
                <label for="departureEndDate" class="form-label">Departure End Date</label>
                <input type="date" id="departureEndDate" class="form-control">
            </div>
        </div>

        <!-- <div class="row col-md-12">
            <div class="col-md-2">
                <select id="arrivalDateFilter" class="form-select">
                    <option value="">Arrival</option>
                    <option value="">Air</option>
                    <option value="">Train</option>
                    <option value="">Road</option>
                </select>
            </div>
            <div class="col-md-2">
                <select id="departureDateFilter" class="form-select">
                    <option value="">Departure</option>
                    <option value="">Air</option>
                    <option value="">Train</option>
                    <option value="">Road</option>
                </select>
            </div>
        </div> -->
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
    </div>
</main>

<?php include 'layout/footer.php'; ?>
<script>
    $(document).ready(function() {
        let reportsTable;
        let invitedMembers = new Set();
        let invitedFamilyMembers = new Set();

        // Initialize Select2 for giftFilter
        $('#giftFilter').select2({
            theme: 'bootstrap-5',
            placeholder: 'Select Gift(s)',
            multiple: true,
            width: '100%'
        });

        // Helper: Get effective arrival date string based on mode (DD-MM-YYYY)
        function getEffectiveArrivalDate(rowData) {
            if (!rowData) return '';
            const mode = rowData.arrival_transport_mode || '';
            switch (mode) {
                case 'air':
                    return rowData.arrival_air_date || rowData.arrival_date || '';
                case 'train':
                    return rowData.arrival_train_date || rowData.arrival_date || '';
                case 'road':
                    if (rowData.arrival_road_type === 'bus') {
                        return rowData.arrival_bus_date || rowData.arrival_date || '';
                    }
                    return rowData.arrival_date || ''; // Self or unknown road
                default:
                    return rowData.arrival_date || '';
            }
        }

        // Helper: Get effective departure date string based on mode (DD-MM-YYYY)
        function getEffectiveDepartureDate(rowData) {
            if (!rowData) return '';
            const mode = rowData.departure_transport_mode || '';
            switch (mode) {
                case 'air':
                    return rowData.departure_air_date || rowData.departure_date || '';
                case 'train':
                    return rowData.departure_train_date || rowData.departure_date || '';
                case 'road':
                    if (rowData.departure_road_type === 'bus') {
                        return rowData.departure_bus_date || rowData.departure_date || '';
                    }
                    return rowData.departure_date || ''; // Self or unknown road
                default:
                    return rowData.departure_date || '';
            }
        }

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
                        columns: ':visible'
                    },
                    customize: function(doc) {
                        doc.styles.tableHeader.fillColor = '#d3d3d3';
                        doc.defaultStyle.fontSize = 12;
                        doc.styles.tableHeader.fontSize = 10;
                        doc.pageMargins = [20, 30, 20, 30];

                        const tableBody = [];

                        function formatTransportDetails(row, type) {
                            const mode = row[`${type}_transport_mode`];
                            let details = [];

                            let dateField = row[`${type}_date`] || "";
                            if (mode === "air") {
                                dateField = row[`${type}_air_date`] || dateField;
                            } else if (mode === "train") {
                                dateField = row[`${type}_train_date`] || dateField;
                            } else if (mode === "road") {
                                if (row[`${type}_road_type`] === "bus") {
                                    dateField = row[`${type}_bus_date`] || dateField;
                                }
                            }

                            let dateDisplay = dateField && dateField !== "0000-00-00" ? dateField : "N/A";

                            switch (mode) {
                                case 'air':
                                    details = [
                                        `Air`,
                                        `Flight No: ${row[`${type}_flight_no`] || '-'}`,
                                        `Flight Name: ${row[`${type}_flight_name`] || '-'}`,
                                        `Airport: ${row[`${type}_airport`] || '-'}`,
                                        `Terminal: ${row[`${type}_terminal`] || '-'}`,
                                        `Date: ${dateDisplay}`,
                                        `Time: ${row[`${type}_air_to${type === 'arrival' ? 'a' : 'd'}`] || '-'}`
                                    ];
                                    break;
                                case 'train':
                                    details = [
                                        `Train`,
                                        `Train No: ${row[`${type}_train_no`] || '-'}`,
                                        `Train Name: ${row[`${type}_train_name`] || '-'}`,
                                        `Station: ${row[`${type}_station`] || '-'}`,
                                        `Date: ${dateDisplay}`,
                                        `Time: ${row[`${type}_train_to${type === 'arrival' ? 'a' : 'd'}`] || '-'}`
                                    ];
                                    break;
                                case 'road':
                                    if (row[`${type}_road_type`] === 'bus') {
                                        details = [
                                            `Bus`,
                                            `Bus No: ${row[`${type}_bus_no`] || '-'}`,
                                            `Bus Name: ${row[`${type}_bus_name`] || '-'}`,
                                            `Bus Stop: ${row[`${type}_bus_stop`] || '-'}`,
                                            `Date: ${dateDisplay}`,
                                            `Time: ${row[`${type}_bus_to${type === 'arrival' ? 'a' : 'd'}`] || '-'}`
                                        ];
                                    } else {
                                        details = [
                                            `Self`,
                                            `Date: ${dateDisplay}`,
                                            `Time: ${row[`${type}_to${type === 'arrival' ? 'a' : 'd'}`] || '-'}`
                                        ];
                                    }
                                    break;
                                default:
                                    details = ['N/A'];
                            }
                            return details.map(item => ({
                                text: item
                            }));
                        }

                        function formatStayList(stays) {
                            if (!Array.isArray(stays)) {
                                stays = [];
                            }

                            if (stays.length === 0) {
                                return [{
                                    ul: [{
                                        text: '-'
                                    }]
                                }];
                            }

                            return stays.map((stay, index) => {
                                const stayItems = [
                                    `Place: ${stay.place_name || stay.place || '-'}`,
                                    `Room No: ${stay.room_no || stay.room || '-'}`,
                                    // `Address: ${stay.address || '-'}`,
                                    `Check-in: ${stay.check_in_date || stay.check_in || '-'}`,
                                    `Check-out: ${stay.check_out_date || stay.check_out || '-'}`,
                                ];

                                if (stays.length > 1) {
                                    return {
                                        margin: [0, 0, 0, 6],
                                        stack: [{
                                                text: `Stay ${index + 1}:`,
                                                bold: true
                                            },
                                            {
                                                ul: stayItems.map(item => ({
                                                    text: item
                                                }))
                                            }
                                        ]
                                    };
                                } else {
                                    return {
                                        margin: [0, 0, 0, 6],
                                        ul: stayItems.map(item => ({
                                            text: item
                                        }))
                                    };
                                }
                            });
                        }

                        tableBody.push([{
                                text: '#',
                                style: 'tableHeader',
                                fillColor: '#d3d3d3'
                            },
                            {
                                text: 'Family Member Name',
                                style: 'tableHeader',
                                fillColor: '#d3d3d3'
                            },
                            {
                                text: 'Family Name',
                                style: 'tableHeader',
                                fillColor: '#d3d3d3'
                            },
                            {
                                text: 'Mobile No',
                                style: 'tableHeader',
                                fillColor: '#d3d3d3'
                            },
                            {
                                text: 'Category',
                                style: 'tableHeader',
                                fillColor: '#d3d3d3'
                            },
                            {
                                text: 'Subcategory',
                                style: 'tableHeader',
                                fillColor: '#d3d3d3'
                            },
                            {
                                text: 'Tiffin',
                                style: 'tableHeader',
                                fillColor: '#d3d3d3'
                            },
                            {
                                text: 'Gift',
                                style: 'tableHeader',
                                fillColor: '#d3d3d3'
                            }
                        ]);

                        reportsTable.rows({
                            search: 'applied'
                        }).data().each(function(row, i) {
                            let stayArray = [];
                            if (row.place_names) {
                                const placeNames = row.place_names.split(',');
                                // const placeAddresses = (row.place_address || '').split(',');
                                const placeRooms = (row.place_room_no || '').split(',');
                                const checkIns = (row.check_in_date || '').split(',');
                                const checkOuts = (row.check_out_date || '').split(',');

                                stayArray = placeNames.map((place, index) => ({
                                    place_name: place.trim(),
                                    // address: (placeAddresses[index] || '').trim(),
                                    room_no: (placeRooms[index] || '').trim(),
                                    check_in_date: (checkIns[index] || '').trim(),
                                    check_out_date: (checkOuts[index] || '').trim(),
                                }));


                            }

                            tableBody.push([{
                                    text: i + 1,
                                    fillColor: '#e0e0e0'
                                },
                                {
                                    text: row.family_member_name || '',
                                    fillColor: '#e0e0e0'
                                },
                                {
                                    text: row.full_family_name || '',
                                    fillColor: '#e0e0e0'
                                },
                                {
                                    text: row.family_member_mobile_no || '',
                                    fillColor: '#e0e0e0'
                                },
                                {
                                    text: row.category_name || '',
                                    fillColor: '#e0e0e0'
                                },
                                {
                                    text: row.sub_category_name || 'N/A',
                                    fillColor: '#e0e0e0'
                                },
                                {
                                    text: row.tiffin || '',
                                    fillColor: '#e0e0e0'
                                },
                                {
                                    text: row.gift_names || '',
                                    fillColor: '#e0e0e0'
                                }
                            ]);

                            const innerRow = [{
                                colSpan: 8,
                                margin: [0, 5],
                                table: {
                                    widths: ['33%', '34%', '33%'],
                                    body: [
                                        [{
                                                text: 'Arrival',
                                                bold: true
                                            },
                                            {
                                                text: 'Stay',
                                                bold: true
                                            },
                                            {
                                                text: 'Departure',
                                                bold: true
                                            }
                                        ],
                                        [{
                                                ul: formatTransportDetails(row, 'arrival')
                                            },
                                            {
                                                stack: formatStayList(stayArray)
                                            },
                                            {
                                                ul: formatTransportDetails(row, 'departure')
                                            }
                                        ]
                                    ]
                                },
                                layout: {
                                    hLineWidth: () => 0.5,
                                    vLineWidth: () => 0.5,
                                    paddingTop: () => 4,
                                    paddingBottom: () => 4,
                                    paddingLeft: () => 6,
                                    paddingRight: () => 6
                                }
                            }];
                            tableBody.push(innerRow);
                        });

                        doc.content[1].table.body = tableBody;
                        doc.content[1].table.widths = ['5%', '15%', '15%', '15%', '10%', '15%', '10%', '15%'];
                        doc.content[1].width = '90%';
                        doc.content[1].layout = {
                            hLineWidth: () => 0.5,
                            vLineWidth: () => 0.5,
                            paddingLeft: () => 4,
                            paddingRight: () => 4,
                            paddingTop: () => 3,
                            paddingBottom: () => 3
                        };
                    }
                },
                // {
                //     extend: 'excelHtml5',
                //     text: 'Download Excel',
                //     title: 'Event Report',
                //     filename: 'Event_Report',
                //     action: function (e, dt, button, config) {
                //         const filteredData = dt.rows({ search: 'applied' }).data().toArray();
                        
                //         const header = [
                //             'Sr.No',
                //             'Family Member Name',
                //             'Family Name',
                //             'Mobile',
                //             'Category',
                //             'Sub Category',
                //             'Tiffin',
                //             'Gifts',
                //             'Arrival Details',
                //             'Stay Details',
                //             'Departure Details'
                //         ];
                        
                //         const body = filteredData.map((row, i) => [
                //             i + 1, // Sr.No
                //             row.family_member_name || '',
                //             row.full_family_name || '',
                //             row.family_member_mobile_no || '',
                //             row.category_name || '',
                //             row.sub_category_name || 'N/A',
                //             row.tiffin || '',
                //             row.gift_names || '',
                //             formatArrivalDetailsText(row),
                //             formatStayDetailsText(row),
                //             formatDepartureDetailsText(row)
                //         ]);
                        
                //         const ws_data = [header, ...body];
                        
                //         const wb = XLSX.utils.book_new();
                //         const ws = XLSX.utils.aoa_to_sheet(ws_data);

                //         // Auto-width columns based on content (no cap for full visibility)
                //         const numCols = header.length;
                //         const colWidths = new Array(numCols).fill(0);
                //         ws_data.forEach(row => {
                //             row.forEach((cell, col) => {
                //                 const cellStr = (cell || '').toString();
                //                 const len = cellStr.length;
                //                 if (len > colWidths[col]) {
                //                     colWidths[col] = len;
                //                 }
                //             });
                //         });
                //         ws['!cols'] = colWidths.map(w => ({ wch: w + 2 })); // +2 for padding, no cap

                //         // Enable text wrapping for detail columns (indices 8,9,10) to handle multi-line
                //         const detailCols = [8, 9, 10]; // 0-based: Arrival, Stay, Departure
                //         for (let R = 0; R < ws_data.length; ++R) {
                //             detailCols.forEach(C => {
                //                 const cell_address = XLSX.utils.encode_cell({c: C, r: R});
                //                 if (ws[cell_address]) {
                //                     if (!ws[cell_address].s) ws[cell_address].s = {};
                //                     ws[cell_address].s.wrapText = true;
                //                 }
                //             });
                //         }

                //         // Bold header style
                //         const headerRange = XLSX.utils.decode_range(ws['!ref']);
                //         for (let C = headerRange.s.c; C <= headerRange.e.c; ++C) {
                //             const cell_address = XLSX.utils.encode_cell({c: C, r: 0});
                //             if (!ws[cell_address].s) ws[cell_address].s = {};
                //             ws[cell_address].s.bold = true;
                //         }

                //         // Set row heights: header fixed taller, data rows auto-sized based on max lines in detail cells
                //         const rowHeights = [{ hpt: 20 }]; // Header row
                //         body.forEach(rowData => {
                //             // Compute max lines across the three detail cells
                //             const details = [rowData[8], rowData[9], rowData[10]];
                //             const maxLines = Math.max(...details.map(d => (d || '').toString().split('\n').length));
                //             rowHeights.push({ hpt: Math.max(15, 15 * maxLines) }); // Base 15pt per line, min 15pt
                //         });
                //         ws['!rows'] = rowHeights;
                //         XLSX.utils.book_append_sheet(wb, ws, 'Sheet1');
                //         XLSX.writeFile(wb, config.filename + '.xlsx');
                //     }
                // }
                {
                    extend: 'excelHtml5',
                    text: 'Download Excel',
                    title: 'Event Report',
                    filename: 'Event_Report',
                    action: function (e, dt, button, config) {
                        const filteredData = dt.rows({ search: 'applied' }).data().toArray();

                        const header = [
                            'Sr.No',
                            'Family Member Name',
                            'Family Name',
                            'Mobile',
                            'Category',
                            'Sub Category',
                            'Tiffin',
                            'Gifts',
                            'Arrival Transport Mode',
                            'Arrival Flight No',
                            'Arrival Flight Name',
                            'Arrival Airport',
                            'Arrival Terminal',
                            'Arrival Air Date',
                            'Time of Air',
                            'Arrival Train Number',
                            'Arrival Train Name',
                            'Arrival Station',
                            'Arrival Train Date',
                            'Arrival Time of Train',
                            'Arrival Road Type',
                            'Arrival Bus No',
                            'Arrival Bus Name',
                            'Arrival Bus Stop',
                            'Arrival Bus Date',
                            'Arrival Time of Bus',
                            'Arrival Date (self)',
                            'Time of Arrival (Self)',
                            'Place',
                            'Stay',
                            'Room',
                            'Check in',
                            'Check out',
                            'Departure Transport Mode',
                            'Departure Flight No',
                            'Departure Flight Name',
                            'Departure Airport',
                            'Departure Terminal',
                            'Departure Air Date',
                            'Departure Time of Air',
                            'Departure Train No',
                            'Departure Train Name',
                            'Departure Station',
                            'Departure Train Date',
                            'Departure Time of Train',
                            'Departure Road Type',
                            'Departure Bus No',
                            'Departure Bus Name',
                            'Departure Bus Stop',
                            'Departure Bus Date',
                            'Departure Time of Bus',
                            'Departure Date (Self)',
                            'Time of Departure(Self)',
                        
                        ];

                        const body = filteredData.map((row, i) => {
                            // handle multi-value matching of place_category_names + place_names
                            const categories = (row.place_category_names || '')
                                .split(',')
                                .map(s => s.trim())
                                .filter(Boolean);

                            const places = (row.place_names || '')
                                .split(',')
                                .map(s => s.trim())
                                .filter(Boolean);

                            const combinedPlaces = categories.map((cat, idx) => {
                                const place = places[idx] || '';
                                return [cat, place].filter(Boolean).join(' ');
                            }).join(', ');

                            return [
                                i + 1, // Sr.No
                                row.family_member_name || '',
                                row.full_family_name || '',
                                row.family_member_mobile_no || '',
                                row.category_name || '',
                                row.sub_category_name || 'N/A',
                                row.tiffin || '',
                                row.gift_names || '',
                                row.arrival_transport_mode || '',
                                row.arrival_flight_no || '',
                                row.arrival_flight_name || '',
                                row.arrival_airport || '',
                                row.arrival_terminal || '',
                                row.arrival_air_date || '',
                                row.arrival_air_toa || '',
                                row.arrival_train_no || '',
                                row.arrival_train_name || '',
                                row.arrival_station || '',
                                row.arrival_train_date || '',
                                row.arrival_train_toa || '',
                                row.arrival_road_type || '',
                                row.arrival_bus_no || '',
                                row.arrival_bus_name || '',
                                row.arrival_bus_stop || '',
                                row.arrival_bus_date || '',
                                row.arrival_bus_toa || '',
                                row.arrival_date || '',
                                row.arrival_toa || '',
                                row.event_place || '',
                                combinedPlaces || '',
                                row.place_room_no || '',
                                row.check_in_date || '',
                                row.check_out_date || '',
                                row.departure_transport_mode || '',
                                row.departure_flight_no || '',
                                row.departure_flight_name || '',
                                row.departure_airport || '',
                                row.departure_terminal || '',
                                row.departure_air_date || '',
                                row.departure_air_tod || '',
                                row.departure_train_no || '',
                                row.departure_train_name || '',
                                row.departure_station || '',
                                row.departure_train_date || '',
                                row.departure_train_tod || '',
                                row.departure_road_type || '',
                                row.departure_bus_no || '',
                                row.departure_bus_name || '',
                                row.departure_bus_stop || '',
                                row.departure_bus_date || '',
                                row.departure_bus_tod || '',
                                row.departure_date || '',
                                row.departure_tod || '',
                                
                            ];
                        });

                        const ws_data = [header, ...body];

                        const wb = XLSX.utils.book_new();
                        const ws = XLSX.utils.aoa_to_sheet(ws_data);

                        // Auto-width columns based on content
                        const numCols = header.length;
                        const colWidths = new Array(numCols).fill(0);
                        ws_data.forEach(row => {
                            row.forEach((cell, col) => {
                                const cellStr = (cell || '').toString();
                                const len = cellStr.length;
                                if (len > colWidths[col]) {
                                    colWidths[col] = len;
                                }
                            });
                        });
                        ws['!cols'] = colWidths.map(w => ({ wch: w + 2 }));

                        // Optional styling
                        const headerRange = XLSX.utils.decode_range(ws['!ref']);
                        for (let C = headerRange.s.c; C <= headerRange.e.c; ++C) {
                            const cell_address = XLSX.utils.encode_cell({ c: C, r: 0 });
                            if (!ws[cell_address].s) ws[cell_address].s = {};
                            ws[cell_address].s.bold = true;
                        }

                        XLSX.utils.book_append_sheet(wb, ws, 'Sheet1');
                        XLSX.writeFile(wb, config.filename + '.xlsx');
                    }
                }
                ],
                "columns": [{
                        data: null,
                        width: "20px"
                    },
                    {
                        data: "family_member_name",
                        width: "150px"
                    },
                    {
                        data: "full_family_name"
                    },
                    {
                        data: "family_member_mobile_no",
                        defaultContent: "N/A",
                        width: "150px"
                    },
                    {
                        data: "category_name",
                        width: "120px"
                    },
                    {
                        data: "sub_category_name",
                        defaultContent: "N/A",
                        width: "120px"
                    },
                    {
                        data: "tiffin",
                        width: "120px"
                    },
                    {
                        data: "gift_names"
                    }, {
                        data: 'place_type_id',
                        visible: false
                    }
                ],

                "rowCallback": function(row, data, index) {
                    $('td:eq(0)', row).html(index + 1);
                    const giftNames = data.gift_names ? data.gift_names.split(',').map(name => name.trim()).join(', ') : 'No gifts';
                    $('td:eq(7)', row).html(giftNames);
                    const detailsHtml = formatDetails(data);
                    const childRow = $(detailsHtml);
                    $(row).after(childRow);
                    const api = new $.fn.dataTable.Api(reportsTable);
                    api.row(row).child(childRow).show();
                },

                "initComplete": function() {}
            });

            $.fn.dataTable.ext.search.push(
                function(settings, data, dataIndex) {
                    let selectedCategory = $('#familyNameFilter').val();
                    let category = data[2];
                    return (!selectedCategory || selectedCategory === '') ? true : category === selectedCategory;
                },
                function(settings, data, dataIndex) {
                    let selectedCategory = $('#categoryFilter').val();
                    let category = data[4];
                    return (!selectedCategory || selectedCategory === '') ? true : category === selectedCategory;
                },
                function(settings, data, dataIndex) {
                    let selectedSubCategory = $('#subCategoryFilter').val();
                    let subCategory = data[5];
                    return (!selectedSubCategory || selectedSubCategory === '') ? true : subCategory === selectedSubCategory;
                },
                function(settings, data, dataIndex) {
                    let selectedTiffin = $('#tiffinFilter').val();
                    let tiffin = data[6];
                    return (!selectedTiffin || selectedTiffin === '') ? true : tiffin === selectedTiffin;
                },
                function(settings, data, dataIndex) {
                    let selectedPlace = $('#placeFilter').val();
                    let rowData = reportsTable.row(dataIndex).data();
                    let places = rowData.place_names ? rowData.place_names.split(',').map(p => p.trim()) : [];
                    return (!selectedPlace || selectedPlace === '') ? true : places.includes(selectedPlace);
                },
                function(settings, data, dataIndex) {
                    let selectedGifts = $('#giftFilter').val() || [];
                    let rowData = reportsTable.row(dataIndex).data();
                    let gifts = rowData.gift_names ? rowData.gift_names.split(',').map(g => g.trim()) : [];
                    // return selectedGifts.length === 0 ? true : selectedGifts.every(gift => gifts.includes(gift));
                    
                    // If no gifts are selected, show all rows
                    if (selectedGifts.length === 0) {
                        return true;
                    }

                    // Single gift selection: Show rows where the gift list exactly matches the selected gift
                    if (selectedGifts.length === 1) {
                        // return gifts.length === 1 && gifts[0] === selectedGifts[0];
                        return gifts.includes(selectedGifts[0]);
                    }

                    // Multiple gift selections: Show rows where ALL selected gifts are present
                    return selectedGifts.every(gift => gifts.includes(gift));
                },
                function(settings, data, dataIndex) {
                    const arrivalStartStr = $('#arrivalStartDate').val();
                    const arrivalEndStr = $('#arrivalEndDate').val();
                    const rowData = reportsTable.row(dataIndex).data();
                    const rowArrivalStr = getEffectiveArrivalDate(rowData); // Now mode-aware!
                    
                    const arrivalStart = parseYYYYMMDD(arrivalStartStr);
                    const arrivalEnd = parseYYYYMMDD(arrivalEndStr);
                    const rowArrival = parseDDMMYYYY(rowArrivalStr);
                    
                    // // If row has no valid date, include it
                    // if (!rowArrival) return true;
                    
                    // Exclude N/A only if at least one filter date is set
                    const isFilterActive = arrivalStart || arrivalEnd;
                    if (!rowArrival && isFilterActive) return false;
                    if (!rowArrival) return true;  // Include if no filter active
                                           
                    // Check start: Exclude if row date < start date
                    if (arrivalStart && rowArrival < arrivalStart) {
                        return false;
                    }
                    // Check end: Exclude if row date > end date
                    if (arrivalEnd && rowArrival > arrivalEnd) {
                        return false;
                    }
                    return true;
                },
                function(settings, data, dataIndex) {
                    const departureStartStr = $('#departureStartDate').val();
                    const departureEndStr = $('#departureEndDate').val();
                    const rowData = reportsTable.row(dataIndex).data();
                    const rowDepartureStr = getEffectiveDepartureDate(rowData); // Now mode-aware!
                    
                    const departureStart = parseYYYYMMDD(departureStartStr);
                    const departureEnd = parseYYYYMMDD(departureEndStr);
                    const rowDeparture = parseDDMMYYYY(rowDepartureStr);
                    
                    // // If row has no valid date, include it
                    // if (!rowDeparture) return true;
                    
                    // Exclude N/A only if at least one filter date is set
                    const isFilterActive = departureStart || departureEnd;
                    if (!rowDeparture && isFilterActive) return false;
                    if (!rowDeparture) return true;  // Include if no filter active
                       
                    // Check start: Exclude if row date < start date
                    if (departureStart && rowDeparture < departureStart) {
                        return false;
                    }
                    // Check end: Exclude if row date > end date
                    if (departureEnd && rowDeparture > departureEnd) {
                        return false;
                    }
                    return true;
                }
            );
        }

        // Helper: Parse DD-MM-YYYY string to Date object
        function parseDDMMYYYY(dateStr) {
            if (!dateStr) return null;
            const parts = dateStr.split('-');
            if (parts.length !== 3) return null;
            const day = parseInt(parts[0], 10);
            const month = parseInt(parts[1], 10) - 1; // JS months are 0-indexed
            const year = parseInt(parts[2], 10);
            if (isNaN(day) || isNaN(month) || isNaN(year) || month < 0 || month > 11) return null;
            const date = new Date(year, month, day);
            if (date.getFullYear() !== year || date.getMonth() !== month || date.getDate() !== day) return null; // Invalid date check
            return date;
        }

        // Helper: Parse YYYY-MM-DD string to Date object (simpler, since it's ISO)
        function parseYYYYMMDD(dateStr) {
            if (!dateStr) return null;
            const date = new Date(dateStr + 'T00:00:00'); // Append time to make it a full date
            if (isNaN(date.getTime())) return null;
            return date;
        }

        function formatArrivalDetailsText(data) {
            const mode = data.arrival_transport_mode;
            let details = '';

            let dateField = data.arrival_date || "";
            if (mode === "air") {
                dateField = data.arrival_air_date || dateField;
            } else if (mode === "train") {
                dateField = data.arrival_train_date || dateField;
            } else if (mode === "road") {
                if (data.arrival_road_type === "bus") {
                    dateField = data.arrival_bus_date || dateField;
                }
            }

            let dateDisplay = dateField && dateField !== "0000-00-00" ? dateField : "N/A";

            switch (mode) {
                case 'train':
                    details = `Train No: ${data.arrival_train_no || '-'}, Train Name: ${data.arrival_train_name || '-'}, Station: ${data.arrival_station || '-'}, Date: ${dateDisplay}, Time: ${data.arrival_train_toa || '-'}`;
                    break;
                case 'air':
                    details = `Flight No: ${data.arrival_flight_no || '-'}, Flight Name: ${data.arrival_flight_name || '-'}, Airport: ${data.arrival_airport || '-'}, Terminal: ${data.arrival_terminal || '-'}, Date: ${dateDisplay}, Time: ${data.arrival_air_toa || '-'}`;
                    break;
                case 'road':
                    if (data.arrival_road_type === 'bus') {
                        details = `Bus No: ${data.arrival_bus_no || '-'}, Bus Name: ${data.arrival_bus_name || '-'}, Bus Stop: ${data.arrival_bus_stop || '-'}, Date: ${dateDisplay}, Time: ${data.arrival_bus_toa || '-'}`;
                    } else {
                        details = `Self - Date: ${dateDisplay}, Time: ${data.arrival_toa || '-'}`;
                    }
                    break;
                default:
                    details = 'N/A';
            }
            return details;
        }

        function formatStayDetailsText(data) {
            const places = (data.place_names || '-').split(',').map((place, index) => {
                const categories = (data.place_category_names || '-').split(',');
                return `${place.trim()} ${categories[index] || ''}`.trim();
            });
            const rooms = (data.place_room_no || '-').split(',');
            // const addresses = (data.place_address || '-').split(',');
            const checkIns = (data.check_in_date || '-').split(',');
            const checkOuts = (data.check_out_date || '-').split(',');
            // addresses.length,
            const stayCount = Math.max(places.length, rooms.length, checkIns.length, checkOuts.length);
            let stayDetails = '';

            if (stayCount <= 1) {
                //  Address: ${addresses[0] || '-'},
                stayDetails = `Place: ${data.event_place || '-'}, Stay: ${places[0] || '-'}, Room: ${rooms[0] || '-'}, Check in: ${checkIns[0] || '-'}, Check out: ${checkOuts[0] || '-'}`;
            } else {
                //  Address: ${addresses[i] || '-'},
                for (let i = 0; i < stayCount; i++) {
                    stayDetails += `\n${i + 1} Place: ${places[i] || '-'}, Room: ${rooms[i] || '-'}, Check in: ${checkIns[i] || '-'}, Check out: ${checkOuts[i] || '-'}`;
                }
            }
            return stayDetails.trim();
        }

        function formatDepartureDetailsText(data) {
            const mode = data.departure_transport_mode;
            let details = '';

            let dateField = data.departure_date || "";
            if (mode === "air") {
                dateField = data.departure_air_date || dateField;
            } else if (mode === "train") {
                dateField = data.departure_train_date || dateField;
            } else if (mode === "road") {
                if (data.departure_road_type === "bus") {
                    dateField = data.departure_bus_date || dateField;
                }
            }

            let dateDisplay = dateField && dateField !== "0000-00-00" ? dateField : "N/A";

            switch (mode) {
                case 'train':
                    details = `Train No: ${data.departure_train_no || '-'}, Train Name: ${data.departure_train_name || '-'}, Station: ${data.departure_station || '-'}, Date: ${dateDisplay}, Time: ${data.departure_train_tod || '-'}`;
                    break;
                case 'air':
                    details = `Flight No: ${data.departure_flight_no || '-'}, Flight Name: ${data.departure_flight_name || '-'}, Airport: ${data.departure_airport || '-'}, Terminal: ${data.departure_terminal || '-'}, Date: ${dateDisplay}, Time: ${data.departure_air_tod || '-'}`;
                    break;
                case 'road':
                    if (data.departure_road_type === 'bus') {
                        details = `Bus No: ${data.departure_bus_no || '-'}, Bus Name: ${data.departure_bus_name || '-'}, Bus Stop: ${data.departure_bus_stop || '-'}, Date: ${dateDisplay}, Time: ${data.departure_bus_tod || '-'}`;
                    } else {
                        details = `Self - Date: ${dateDisplay}, Time: ${data.departure_tod || '-'}`;
                    }
                    break;
                default:
                    details = 'N/A';
            }
            return details;
        }

        function formatTransportText(data, type) {
            let mode = data[`${type}_transport_mode`];
            let transport = '';
            let date = data[`${type}_date`] || '';
            let timeKey = `${type}_${mode}_to${type === 'arrival' ? 'a' : 'd'}`;

            switch (mode) {
                case 'air':
                    transport += `Air\nFlight No: ${data[`${type}_flight_no`] || '-'}\nFlight Name: ${data[`${type}_flight_name`] || '-'}\nAirport: ${data[`${type}_airport`] || '-'}\nTerminal: ${data[`${type}_terminal`] || '-'}\nDate: ${data[`${type}_air_date`] || '-'}\nTime: ${data[timeKey] || '-'}`;
                    break;
                case 'train':
                    transport += `Train\nTrain No: ${data[`${type}_train_no`] || '-'}\nTrain Name: ${data[`${type}_train_name`] || '-'}\nStation: ${data[`${type}_station`] || '-'}\nDate: ${data[`${type}_train_date`] || '-'}\nTime: ${data[timeKey] || '-'}`;
                    break;
                case 'road':
                    if (data[`${type}_road_type`] === 'bus') {
                        transport += `Bus\nBus No: ${data[`${type}_bus_no`] || '-'}\nBus Name: ${data[`${type}_bus_name`] || '-'}\nBus Stop: ${data[`${type}_bus_stop`] || '-'}\nDate: ${data[`${type}_bus_date`] || '-'}\nTime: ${data[timeKey] || '-'}`;
                    } else {
                        transport += `Self\nDate: ${date || '-'}\nTime: ${data[`${type}_to${type === 'arrival' ? 'a' : 'd'}`] || '-'}`;
                    }
                    break;
                default:
                    transport += 'N/A';
            }

            return transport;
        }

        function formatStayText(data) {
            let stays = data.stay_data || [];
            if (!Array.isArray(stays)) stays = [];

            if (stays.length === 0) return 'N/A';

            return stays.map((stay, i) => {
                // \nAddress: ${stay.address || '-'}
                return `${i + 1}\nPlace: ${stay.place || '-'}\nRoom: ${stay.room || '-'}\nCheck in: ${stay.check_in || '-'}\nCheck out: ${stay.check_out || '-'}`;
            }).join('\n\n');
        }

        function formatDetails(data) {
            const arrivalDetails = formatTransportDetails(data, 'arrival');
            const departureDetails = formatTransportDetails(data, 'departure');

            const places = (data.place_names || '-').split(',').map((place, index) => {
                const categories = (data.place_category_names || '-').split(',');
                return `${place.trim()} ${categories[index] || ''}`.trim();
            });
            const rooms = (data.place_room_no || '-').split(',');
            // const addresses = (data.place_address || '-').split(',');
            const checkIns = (data.check_in_date || '-').split(',');
            const checkOuts = (data.check_out_date || '-').split(',');

            const stayCount = Math.max(places.length, rooms.length, checkIns.length, checkOuts.length);
            // addresses.length,
            let stayDetails = '';
            if (stayCount <= 1) {
                stayDetails = `
                <div class="stay-block">
                    <ul>
                        <li>Place: ${data.event_place || '-'}</li>
                        <li>Stay: ${places[0] || '-'}</li>
                        <li>Room: ${rooms[0] || '-'}</li>
                        <li>Check in: ${checkIns[0] || '-'}</li>
                        <li>Check out: ${checkOuts[0] || '-'}</li>
                    </ul>
                </div>
            `;
                // <li>Address: ${addresses[0] || '-'}</li>
            } else {
                let allSamePlace = places.every(place => place === places[0]);

                for (let i = 0; i < stayCount; i++) {
                    let placeToShow = allSamePlace ? places[0] : (places[i] || '-');

                    stayDetails += `
            <div class="stay-block">
                <h4>${i + 1}</h4>
                <ul>
                    <li>Place: ${data.event_place || '-'}</li>
                    <li>Stay: ${placeToShow}</li>
                    <li>Room: ${rooms[i] || '-'}</li>
                    <li>Check in: ${checkIns[i] || '-'}</li>
                    <li>Check out: ${checkOuts[i] || '-'}</li>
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
                url: '<?= CONTROLLER_URL ?>/reports/reports-contoller.php',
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

        function loadSubCategories() {
            $.ajax({
                url: '<?= CONTROLLER_URL ?>/reports/get-sub-categories.php',
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success' && response.data) {
                        let $select = $('#subCategoryFilter');
                        $select.empty();
                        $select.append('<option value="">Select Sub Category</option>');
                        response.data.sort((a, b) => a.sub_category_name.localeCompare(b.sub_category_name));
                        response.data.forEach(subCategory => {
                            $select.append(`<option value="${subCategory.sub_category_name}">${subCategory.sub_category_name}</option>`);
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error:', error);
                }
            });
        }

        function loadCategories() {
            $.ajax({
                url: '<?= CONTROLLER_URL ?>/reports/get-categories.php',
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success' && response.data) {
                        let $select = $('#categoryFilter');
                        $select.empty();
                        $select.append('<option value="">Select Category</option>');
                        response.data.sort((a, b) => a.category_name.localeCompare(b.category_name));
                        response.data.forEach(category => {
                            $select.append(`<option value="${category.category_name}">${category.category_name}</option>`);
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error:', error);
                }
            });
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

        function loadEventPlaces() {
            // const eventId = $('#eventSelect').val();

            $.ajax({
                url: '<?= CONTROLLER_URL ?>/place/get-event-place.php',
                type: 'POST',
                // data: {
                //     event_id: eventId
                // },
                dataType: 'json',
                success: function(response) {
                    console.log(response);

                    // Clear existing options
                    $('#placeFilter').empty();

                    // Add a default option
                    $('#placeFilter').append('<option value="">Select Place</option>');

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

        // function populatePlaceFilter(data) {
        //     let $select = $('#placeFilter');
        //     $select.empty();
        //     $select.append('<option value="">Stay</option>');
        //     let uniquePlaces = new Set();
        //     data.forEach(row => {
        //         if (row.place_names) {
        //             row.place_names.split(',').forEach(place => uniquePlaces.add(place.trim()));
        //         }
        //     });
        //     uniquePlaces.forEach(place => {
        //         $select.append(`<option value="${place}">${place}</option>`);
        //     });
        // }


        // function populateGiftFilter(data) {
        //     let $select = $('#giftFilter');
        //     $select.empty();
        //     let uniqueGifts = new Set();
        //     data.forEach(row => {
        //         if (row.gift_names) {
        //             row.gift_names.split(',').forEach(gift => uniqueGifts.add(gift.trim()));
        //         }
        //     });
        //     let sortedGifts = Array.from(uniqueGifts).sort((a, b) => a.localeCompare(b));
        //     sortedGifts.forEach(gift => {
        //         $select.append(`<option value="${gift}">${gift}</option>`);
        //     });
        //     $select.trigger('change');
        // }

        $('#eventSelect').on('change', function() {
            const eventId = $(this).val();
            loadMembers(eventId);
            loadGifts();
            // loadEventPlaces();
        });

        $('#clearFilters').on('click', function() {
            $('#giftFilter').val([]).trigger('change');
            $('#eventSelect').val('').trigger('change');
            $('#familyNameFilter, #categoryFilter, #subCategoryFilter, #tiffinFilter, #placeFilter').val('').trigger('change');
            $('#arrivalStartDate, #arrivalEndDate, #departureStartDate, #departureEndDate').val('').trigger('change');
            if (reportsTable) {
                reportsTable.draw();
            }
        });

        $('#familyNameFilter, #subCategoryFilter, #categoryFilter, #tiffinFilter, #placeFilter, #giftFilter, #arrivalStartDate, #arrivalEndDate, #departureStartDate, #departureEndDate').on('change', function() {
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
        loadSubCategories();
        loadCategories();
        loadFamilyName();
        loadEventPlaces();
        loadGifts();

        // Show the message initially since no event is selected
        $('#noEventMessage').show();

        function loadGifts() {
            // const eventId = $('#eventSelect').val();
            // if (!eventId) {
            //     $('#giftCheckboxes').html('<p>Please select an event to see available gifts</p>');
            //     return;
            // }

            $.ajax({
                url: '<?= CONTROLLER_URL ?>/gift/get-gifts.php',
                type: 'POST',
                // data: {
                //     event_id: eventId
                // },
                dataType: 'json',
                beforeSend: function() {
                    $('#giftCheckboxes').html('<p>Loading gifts...</p>');
                },
                success: function(response) {
                    console.log(response);
                    $('#giftFilter').empty().append('<option value="">Gift</option>');

                    if (response.success && response.data) {
                        response.data.sort((a, b) => a.gift_name.localeCompare(b.gift_name));
                        response.data.forEach(gift => {
                            $('#giftFilter').append(`<option value="${gift.gift_name}">${gift.gift_name}</option>`);
                        });

                        // Refresh Select2 if used
                        $('#giftFilter').trigger('change');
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