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

        let availableEventIds = new Set(); // Store event IDs globally

        // function loadEvents(selectedEventId) {
        //     return new Promise((resolve, reject) => {
        //         $.ajax({
        //             url: '<?= CONTROLLER_URL ?>/event/get-events.php',
        //             type: 'POST',
        //             dataType: 'json',
        //             success: function(response) {
        //                 if (response.data) {
        //                     $('.selectEvent').empty().append('<option value="">Select an Event</option>');
        //                     availableEventIds.clear(); // Reset stored event IDs

        //                     var today = new Date();
        //                     today.setHours(0, 0, 0, 0);

        //                     response.data.forEach(function(event) {
        //                         var eventDate = new Date(event.start_date);
        //                         if (!isNaN(eventDate) && eventDate >= today) {
        //                             availableEventIds.add(event.id); // Store valid event IDs
        //                             const selected = (event.id == selectedEventId) ? 'selected' : '';
        //                             $('.selectEvent').append(`<option value="${event.id}" ${selected}>${event.event_name}</option>`);
        //                         }
        //                     });

        //                     resolve();
        //                 } else {
        //                     reject("No event data found");
        //                 }
        //             },
        //             error: function(xhr, status, error) {
        //                 console.log("Error fetching events:", error);
        //                 reject(error);
        //             }
        //         });
        //     });
        // }
        // function loadEvents(selectedEventId = null) {
        //     return new Promise((resolve, reject) => {
        //         $.ajax({
        //             url: '<?= CONTROLLER_URL ?>/event/get-events.php',
        //             type: 'POST',
        //             dataType: 'json',
        //             success: function(response) {
        //                 if (response.data) {
        //                     $('.selectEvent').empty();
        //                     $('.selectEvent').append('<option value="">Select an Event</option>');

        //                     var today = new Date();
        //                     today.setHours(0, 0, 0, 0);

        //                     response.data.forEach(function(event) {
        //                         var eventDate = new Date(event.start_date);
        //                         if (!isNaN(eventDate) && eventDate >= today) {
        //                             var selected = (event.id == selectedEventId) ? 'selected' : '';
        //                             $('.selectEvent').append('<option value="' + event.id + '" ' + selected + '>' + event.event_name + '</option>');
        //                         }
        //                     });
        //                     resolve(response);
        //                 } else {
        //                     reject("No event data found");
        //                 }
        //             },
        //             error: function(xhr, status, error) {
        //                 console.log("Error fetching events:", error);
        //                 reject(error);
        //             }
        //         });
        //     });
        // }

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
                    render: (data, type, row, meta) => meta.row + 1,
                    width: "20px"
                },
                {
                    data: 'place_name'
                },
                {
                    data: 'place_type_name'
                },
                {
                    data: "event_name"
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
                                data-event-id="${row.event_id}">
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
            },
            order: [
                [0, "desc"]
            ]
        });

        // Edit Button Click Handler
        $('#placeTable').on('click', '.edit-btn', function() {
            const id = $(this).data('id');
            const placeName = $(this).data('place-name');
            const placeTypeId = $(this).data('place-type-id');
            const placeContact = $(this).data('place-contact');
            const event_id = $(this).data('event-id');

            $('#placeId').val(id);
            $('#eventPlace').val(placeName);
            $('#placeContact').val(placeContact);
            $('#placeModalLabel').text('Update Place');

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

        // Add Place Button Click Handler
        $('.btn-primary[data-bs-toggle="modal"]').click(function() {
            resetForm();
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
            $('.error-message').text(''); // Clear all validation messages
        }

        // Close Modal Event - Clear Form & Errors
        $('#placeModal').on('hidden.bs.modal', function() {
            resetForm();
        });

        // Form Submission Handler
        $('#eventForm').on('submit', function(e) {
            e.preventDefault();

            let eventPlace = $('#eventPlace').val().trim();
            let placeType = $('#placeType').val();


            // Validation
            let valid = true;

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
        $('#eventPlace').on('input', function() {
            if ($(this).val().trim() !== '') {
                $(this).removeClass('is-invalid');
                $('#eventNameError').text('').hide();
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
    });
</script>