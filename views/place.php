<?php include 'layout/header.php'; ?>
<?php
if (isset($_SESSION['alert'])) {
    $alertType = $_SESSION['alert']['type'];
    $alertMessage = $_SESSION['alert']['message'];
    unset($_SESSION['alert']);
}
?>
<?php
if (isset($_SESSION['alert'])) {
    $alertType = $_SESSION['alert']['type'];
    $alertMessage = $_SESSION['alert']['message'];
    unset($_SESSION['alert']);
}
?>

<style>
    .disabled-btn {
        /*pointer-events: none;*/
        opacity: 0.6;
        cursor: not-allowed;
    }
</style>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 mx-3">Place</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item" style="color: #000000 !important;">
                            <a href="index.php" style="color: #000000 !important; text-decoration: none;">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Place </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="arrivalDetailsModal" tabindex="-1" aria-labelledby="arrivalDetailsLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="arrivalDetailsLabel">Arrival Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="arrivalDetailsForm">
                        <input type="hidden" name="memberId" id="arrivalMemberId">
                        <input type="hidden" name="familyMemberId" id="arrivalFamilyMemberId">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="travelMode">Travel Mode</label>
                                <select id="travelMode" class="form-select" required>
                                    <option value="">Select Travel Mode</option>
                                    <option value="air">Air</option>
                                    <option value="train">Train</option>
                                    <option value="road">Road</option>
                                </select>
                            </div>
                            <div class="col-md-8" id="dynamicFields"></div>
                        </div>
                        <div class="row" id="arrivalDetailsRow"></div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="saveArrivalDetails">Save</button>
                </div>
            </div>
        </div>
    </div>

    <div class="dt-layout-row">
        <button type="button" class="btn btn-primary mx-3 mt-3 btn-sm" data-bs-toggle="modal"
            data-bs-target="#placeModal">
            <i class="bi bi-plus-lg"></i> Add
        </button>
    </div>
    <div class="modal fade" id="placeModal" tabindex="-1" aria-labelledby="placeModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="placeModalLabel">Add Place</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php include 'forms/add-place-form.php'; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <table id="placeTable" class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Sr.No</th>
                    <th>Place Name</th>
                    <th>Place Type</th>
                    <th>Event</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- Data will be populated here via AJAX -->
            </tbody>
        </table>
    </div>
</main>

<?php include 'layout/footer.php'; ?>
<script>
    $(document).ready(function() {


        function loadPlaceTypes(selectedId = null) {
            return new Promise((resolve, reject) => {
                $.ajax({
                    url: "<?= CONTROLLER_URL ?>/place/get-place-types.php",
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        $('#placeType').empty().append('<option value="">Please select type</option>');
                        response.forEach(place => {
                            const isSelected = (place.id == selectedId) ? 'selected' : '';
                            $('#placeType').append(`<option value="${place.id}" ${isSelected}>${place.place_type}</option>`);
                        });
                        resolve();
                    },
                    error: function(xhr, status, error) {
                        console.error("Error loading place types:", status, error, xhr.responseText);
                        reject(error);
                    }
                });
            });
        }

        // let availableEventIds = new Set(); // Store event IDs globally

        function loadEvents(selectedEventId = null) {
            return new Promise((resolve, reject) => {
                $.ajax({
                    url: '<?= CONTROLLER_URL ?>/event/get-events.php',
                    type: 'POST',
                    dataType: 'json',
                    success: function(response) {
                        if (response.data) {
                            $('.selectEvent').empty();
                            $('.selectEvent').append('<option value="">Select an Event</option>');

                            var today = new Date();
                            today.setHours(0, 0, 0, 0);

                            response.data.forEach(function(event) {
                                var endDate = new Date(event.end_date);
                                endDate.setHours(0, 0, 0, 0); // Ensure end date is comparable

                                if (!isNaN(endDate) && endDate >= today) {
                                    var selected = (event.id == selectedEventId) ? 'selected' : '';
                                    $('.selectEvent').append('<option value="' + event.id + '" ' + selected + '>' + event.event_name + '</option>');
                                }
                            });
                            resolve(response);
                        } else {
                            reject("No event data found");
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log("Error fetching events:", error);
                        reject(error);
                    }
                });
            });
        }



        // Initialize DataTable
        let placeTable = $('#placeTable').DataTable({
            ajax: {
                url: '<?= CONTROLLER_URL ?>/place/get-places.php',
                type: "GET",
                dataType: "json",
                error: function(xhr, status, error) {
                    console.error("DataTable AJAX Error:", status, error, xhr.responseText);
                }
            },
            columns: [{
                    data: null,
                    "render": function(data, type, row, meta) {
                            // return meta.row + 1;
                            let eventDate = new Date(row.event_start_date);
                            let today = new Date();
                            today.setHours(0, 0, 0, 0);
                            const isPast = !isNaN(eventDate) && eventDate < today;
                            
                            return `<span ${isPast ? 'class="text-muted"' : ''}>${meta.row + 1}</span>`;
                        },
                    width: "20px"
                },
                {
                    data: 'place_name',
                    render: function(data, type, row) {
                        let eventDate = new Date(row.event_start_date);
                        let today = new Date();
                        today.setHours(0, 0, 0, 0);
                        const isPast = !isNaN(eventDate) && eventDate < today;
                        
                        return `<span ${isPast ? 'class="text-muted"' : ''}>${data}</span>${isPast ? ' <span class="badge bg-secondary">Past</span>' : ''}`;
                    }
                },
                {
                    data: 'place_type_name',
                    render: function(data, type, row) {
                        let eventDate = new Date(row.event_start_date);
                        let today = new Date();
                        today.setHours(0, 0, 0, 0);
                        const isPast = !isNaN(eventDate) && eventDate < today;
                        
                        return `<span ${isPast ? 'class="text-muted"' : ''}>${data}</span>`;
                    }
                },
                {
                    data: "event_name",
                    render: function(data, type, row) {
                        let eventDate = new Date(row.event_start_date);
                        let today = new Date();
                        today.setHours(0, 0, 0, 0);
                        const isPast = !isNaN(eventDate) && eventDate < today;
                        
                        return `<span ${isPast ? 'class="text-muted"' : ''}>${data}</span>`;
                    }
                },
                {
                    data: null,
                    render: function(data, type, row) {
                        let editButton = "";
                        // Debug logging
                        let eventDate = new Date(row.event_start_date);
                        let today = new Date();
                        today.setHours(0, 0, 0, 0);

                        if (!isNaN(eventDate) && eventDate >= today) {
                            editButton = `
                        <button class="btn btn-warning btn-sm edit-btn" 
                                data-id="${data.id}" 
                                data-place-name="${row.place_name}" 
                                data-place-type-id="${row.place_type_id}"
                                data-place-contact="${row.place_contact}"
                                data-event-id="${row.event_id}"
                                data-room-count="${row.room_count}">
                                <i class="fa fa-edit"></i>
                        </button>`;
                        }

                        return `
                            ${editButton}
                            <button class="btn btn-danger btn-sm delete-btn" data-id="${row.id}">
                                <i class="fa fa-trash"></i>
                            </button>
                            `;
                    }
                }

            ],
            responsive: true,
            language: {
                processing: "Loading places..."
            },
            "language": {
                "lengthMenu": "Show _MENU_ Entries"
            }
        });

        // Add Rooms Button Click Handler
        $(document).on("click", "#addRoomsBtn", function() {
            let $modal = $(this).closest('.modal');
            let $roomCountInput = $modal.find("#room_count");
            let $container = $modal.find("#roomFieldsContainer");
            let roomCount = parseInt($roomCountInput.val()) || 0;

            if (roomCount <= 0) {
                $container.empty();
                // $container.html("<p>Please enter a valid number greater than 0.</p>");
                $('#roomCountError').text('Please enter a number greater than 0.').show();
                $roomCountInput.addClass('is-invalid');
                return;
            } else {
                $roomCountInput.removeClass('is-invalid');
                $('#roomCountError').text('').hide();
            }

            let existingFields = $container.find(".room-entry").length;

            if (roomCount > existingFields) {
                if ($container.find("label.room-label").length === 0) {
                    let newLabel = `<label class="room-label">Room Numbers & their Capacity</label>`;
                    $container.append(newLabel);
                }
                for (let i = existingFields + 1; i <= roomCount; i++) {
                    let newFields = `
                    <div class="row mb-2 room-entry" id="room_${i}">
                        <div class="col-md-5">
                            <input type="text" class="form-control" name="rooms[${i}][room_number]" placeholder="Room Number" required>
                        </div>
                        <div class="col-md-5">
                            <input type="number" class="form-control" name="rooms[${i}][capacity]" placeholder="Room Capacity" min="1" max="100" required>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger btn-sm remove-room" data-id="room_${i}">x</button>
                        </div>
                    </div>
                    `;
                    $container.append(newFields);
                }
            } else if (roomCount < existingFields) {
                for (let i = existingFields; i > roomCount; i--) {
                    $container.find("#room_" + i).remove();
                }
            }

            // if (roomCount <= 0) {
            //     $container.empty();
            //     $container.find("label.room-label").remove(); // remove label here
            //     $('#roomCountError').text('Please enter a number greater than 0.').show();
            //     $roomCountInput.addClass('is-invalid');
            //     return;
            // }

            // // Remove label if no entries remain
            // console.log("Outside all fields and label");
            // if ($container.find(".room-entry").length === 0) {
            //     console.log("removed all fields and label");
            //     $container.find("label.room-label").remove();
            // }

            $roomCountInput.val($container.find(".room-entry").length);
        });

        // Remove Room Button Click Handler
        $(document).on("click", ".remove-room", function() {
            let assignedCount = parseInt($(this).data('assigned-count')) || 0;
            let familyMembers = $(this).data('family-members') || '';
            
            if (assignedCount > 0) {
                let message = `Delete action cannot be performed since room is already assigned to the ${assignedCount} family member(s)`;
                if (familyMembers) {
                    message += `: ${familyMembers}`;
                }
                message += '. Assign them a different room and then perform the delete action.';
                
                Swal.fire({
                    icon: 'warning',
                    title: 'Cannot Delete',
                    text: message,
                    confirmButtonText: 'OK'
                });
                return; // Prevent removal
            }
            
            // Confirmation Swal for unassigned rooms
            Swal.fire({
                title: "Are you sure?",
                text: "You want to delete this room entry?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No"
            }).then((result) => {
                if (result.isConfirmed) {
                    let $modal = $(this).closest('.modal');
                    let $container = $modal.find("#roomFieldsContainer");
                    let $roomCountInput = $modal.find("#room_count");
                    // Remove the entry
                    $(this).closest('.room-entry').remove();

                    // $roomCountInput.val($container.find(".room-entry").length);
                    // // if no more room entries remain, remove the label
                    // if ($container.find(".room-entry").length === 0) {
                    //     $container.find("label.room-label").remove();
                    // }
                    
                    // Update both room_count and original data value
                    let newCount = $container.find(".room-entry").length;
                    $roomCountInput.val(newCount);
                    $roomCountInput.data('original', newCount); // keep synced for tooltip logic
                    // Trigger the input event handler to re-check disable/enable logic
                    $roomCountInput.trigger('input');

                    // Remove label if none remain
                    if (newCount === 0) {
                        $container.find("label.room-label").remove();
                    }
                }
            });
        });

        // Edit Button Click Handler
        $('#placeTable').on('click', '.edit-btn', function() {
            const id = $(this).data('id');
            const placeName = $(this).data('place-name');
            const placeTypeId = $(this).data('place-type-id');
            const event_id = $(this).data('event-id');
            const roomCount = $(this).data('room-count');

            $('#placeId').val(id);
            $('#eventPlace').val(placeName);
            $('#room_count').val(roomCount);
            $('#room_count').data('original', roomCount);
            $('#room_count').data('edit-mode', true);
            $('#placeModalLabel').text('Update Place');

            // Fetch room data for the place
            $.ajax({
                url: '<?= CONTROLLER_URL ?>/place/get-rooms.php',
                type: 'GET',
                data: { place_id: id },
                dataType: 'json',
                success: function(response) {
                    $('#roomFieldsContainer').empty();
                    if (response.success && response.data) {
                        $('#room_count').val(response.data.length);
                        // add label only once
                        if(response.data.length>0){
                            $('#roomFieldsContainer').append('<label class="room-label">Room Numbers & their Capacity</label>');
                        }
                        response.data.forEach((room, index) => {
                            let newFields = `
                            <div class="row mb-2 room-entry" id="room_${index + 1}">
                                <div class="col-md-5">
                                    <input type="text" class="form-control" name="rooms[${index + 1}][room_number]" value="${room.room_number}" placeholder="Room Number" required>
                                </div>
                                <div class="col-md-5">
                                    <input type="number" class="form-control" name="rooms[${index + 1}][capacity]" value="${room.capacity}" placeholder="Room Capacity" min="1" max="1000" required>
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn ${room.assigned_count > 0 ? 'btn-secondary' : 'btn-danger'} btn-sm remove-room"
                                        data-id="room_${index + 1}"
                                        data-assigned-count="${room.assigned_count || 0}"
                                        data-family-members="${room.family_members || ''}"
                                        title="${room.assigned_count > 0 ? `Assigned to: ${room.family_members || room.assigned_count}` : 'Remove room'}">x</button>
                                </div>
                            </div>
                            `;
                            $('#roomFieldsContainer').append(newFields);
                        });
                    } else {
                        $('#room_count').val('');
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching rooms:", status, error, xhr.responseText);
                    $('#room_count').val('');
                    $('#roomFieldsContainer').empty();
                }
            });

            loadEvents(event_id)
                .then(() => {
                    $('#selectEvent').val(event_id); // Set the selected event
                    return loadPlaceTypes(placeTypeId);
                })
                .then(() => {
                    $('#addPlaceButton').hide();
                    $('#updatePlaceButton').show();
                    $('#placeModal').modal('show');
                })
                .catch(error => console.error('Error:', error));
        });

        // Watch for room_count input changes
        $(document).on('input', '#room_count', function() {
            const isEdit = $(this).data('edit-mode') === true; // check if edit mode
            if (!isEdit) return; // Skip logic if it's Add Place

            const currentVal = parseInt($(this).val()) || 0;
            const originalVal = parseInt($(this).data('original')) || 0;
            const $addBtn = $('#addRoomsBtn');

            if (originalVal > 0 && currentVal < originalVal) {
                // visually disable
                $addBtn.addClass('disabled-btn');
                // configure Bootstrap tooltip
                $addBtn.attr({
                    'data-bs-toggle': 'tooltip',
                    'data-bs-placement': 'right',
                    'data-bs-title': `Number of rooms should be more than ${originalVal}`
                }).tooltip('dispose').tooltip(); // re-init tooltip safely
            } else {
                $addBtn.removeClass('disabled-btn');
                // remove tooltip attributes and hide any shown tooltip
                $addBtn.removeAttr('data-bs-toggle data-bs-placement data-bs-title');
                $addBtn.tooltip('dispose');
            }
        });


        // Add Place Button Click Handler
        $('.btn-primary[data-bs-toggle="modal"]').click(function() {
            resetForm();
            $('#room_count').removeData('original');  // clear original
            $('#room_count').data('edit-mode', false); // flag as not edit
            loadPlaceTypes().then(() => {
                $('#placeModal').modal('show');
            });
        });

        // Reset Form & Clear Validation Messages
        function resetForm() {
            $('#eventForm')[0].reset();
            $('#placeId').val('');
            $('#placeModalLabel').text('Add Place');
            $('#addPlaceButton').show();
            $('#updatePlaceButton').hide();
            $('#roomFieldsContainer').empty();
            $('#room_count').val('');
            $('#room_count').removeClass('is-invalid');
            $('#roomCountError').text('').hide();
            $('#selectEvent').val('');
            $('#selectEvent').removeClass('is-invalid');
            $('#selectEventError').text('').hide();
            $('#eventPlace').removeClass('is-invalid');
            $('#eventNameError').text('').hide();
            $('#placeType').removeClass('is-invalid');
            $('#placeTypeError').text('').hide();
            $('.error-message').text(''); // Clear all validation messages
        }

        // Close Modal Event - Clear Form & Errors
        $('#placeModal').on('hidden.bs.modal', function() {
            resetForm();
            // Reset Add Rooms button state
            const $addBtn = $('#addRoomsBtn');
            $addBtn.removeClass('disabled-btn').removeAttr('data-bs-toggle data-bs-placement data-bs-title');
            $addBtn.tooltip('dispose'); // fully remove tooltip
            $('#room_count').removeData('original').removeData('edit-mode');
        });

        // Form Submission Handler
        $('#eventForm').on('submit', function(e) {
            e.preventDefault();

            let selectEvent = $('#selectEvent').val ();
            let eventPlace = $('#eventPlace').val().trim();
            let placeType = $('#placeType').val();
            let roomCount = $('#room_count').val();

            // Validation
            let valid = true;
            if (!selectEvent) {
                $('#selectEvent').addClass('is-invalid');
                $('#selectEventError').text('Please select an event.').show();
                valid = false;
            } else {
                $('#eventNameError').text('');
            }

            if (!eventPlace) {
                $('#eventPlace').addClass('is-invalid');
                $('#eventNameError').text('Please enter a place name is required.').show();
                valid = false;
            } else {
                $('#eventNameError').text('');
            }

            if (!placeType) {
                $('#placeType').addClass('is-invalid');
                $('#placeTypeError').text('Please select a place type.').show();
                valid = false;
            } else {
                $('#placeTypeError').text('');
            }

            if (roomCount === '' || roomCount < 1 || roomCount > 100) {
                $('#room_count').addClass('is-invalid');
                $('#roomCountError').text('Please enter a number between 1 and 100.').show();
                valid = false;
            } else {
                $('#roomCountError').text('');
            }

            let roomEntries = $('#roomFieldsContainer .room-entry');
            roomEntries.each(function() {
                let roomNumber = $(this).find('input[name$="[room_number]"]').val();
                let capacity = $(this).find('input[name$="[capacity]"]').val();
                if (!roomNumber) {
                    $(this).find('input[name$="[room_number]"]').addClass('is-invalid');
                    valid = false;
                }
                if (!capacity || capacity < 1 || capacity > 10) {
                    $(this).find('input[name$="[capacity]"]').addClass('is-invalid');
                    valid = false;
                }
            });

            if (!valid) return;

            const formData = $(this).serialize();
            const url = $('#placeId').val() ?
                '<?= CONTROLLER_URL ?>/place/update-place.php' :
                '<?= CONTROLLER_URL ?>/place/add-place.php';


            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            confirmButtonText: 'OK'
                        }).then(() => {
                            placeTable.ajax.reload();
                            $('#placeModal').modal('hide');
                            $('#roomFieldsContainer').empty();
                            // $('#hotelDetails').css('display', 'none');
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message || 'Something went wrong.',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Form submission error:", status, error, xhr.responseText);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to submit data: ' + error,
                        confirmButtonText: 'OK'
                    });
                }
            });
        });


        // Remove validation error as user types or changes selection
        $('#selectEvent').on('change', function() {
            if ($(this).val() !== '') {
                $(this).removeClass('is-invalid');
                $('#selectEventError').text('').hide();
            }
        });

        $('#eventPlace').on('input', function() {
            if ($(this).val().trim() !== '') {
                $(this).removeClass('is-invalid');
                $('#eventNameError').text('').hide();
            }
        });

        $('#room_count').on('input', function() {
            if ($(this).val().trim() !== '') {
                $(this).removeClass('is-invalid');
                $('#roomCountError').text('').hide();
            }
        });

        $(document).on('input', 'input[name$="[room_number]"]', function() {
            if ($(this).val().trim() !== '') {
                $(this).removeClass('is-invalid');
            }
        });

        $(document).on('input', 'input[name$="[capacity]"]', function() {
            if ($(this).val().trim() !== '' && $(this).val() >= 1 && $(this).val() <= 10) {
                $(this).removeClass('is-invalid');
            }
        });

        $('#placeType').on('change', function() {
            if ($(this).val() !== '') {
                $(this).removeClass('is-invalid');
                $('#placeTypeError').text('').hide();
            }
        });


        $('#placeTable').on('click', '.delete-btn', function() {
            const id = $(this).data('id');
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
                        url: '<?= CONTROLLER_URL ?>/place/delete-place.php',
                        type: 'POST',
                        data: {
                            id: id
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: response.message,
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    placeTable.ajax.reload();
                                    $('#placeModal').modal('hide');
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: response.message || 'Something went wrong.',
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error("Form submission error:", status, error, xhr.responseText);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Failed to submit data: ' + error,
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                }
            });
        });

        loadEvents();
        // Load place types on page load
        loadPlaceTypes().then(() => {}).catch(error => console.error('Initial load error:', error));

        // Initialize Bootstrap tooltips globally (runs once)
        $(function () {
        $('[data-bs-toggle="tooltip"]').tooltip();
        });

    });
</script>