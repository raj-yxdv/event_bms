<?php include 'layout/header.php'; ?>

<main class="app-main">
<div class="app-content-header">
        <div class="container-fluid">
            <div class=" row">
                <div class="col-sm-6">
                    <h1 class="mb-0 mx-3">Event</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item" style="color: #000000 !important;">
                            <a href="index.php" style="color: #000000 !important; text-decoration: none;">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Events </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div id="alertContainer"></div>
    <div class="D-flex">
        <button type="button" class="btn btn-primary mx-3 mt-3 btn-sm" data-bs-toggle="modal" data-bs-target="#addEventModal">
            <i class="bi bi-plus-lg"></i> Add
        </button>
    </div>

    <div class="container mt-4">
        <table class="table table-bordered" id="eventTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Event Name</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <td>Action</td>
                </tr>
            </thead>
            <tbody id="eventTableBody">
                <!-- Events will be loaded here dynamically -->
            </tbody>
        </table>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="addEventModal" tabindex="-1" aria-labelledby="addEventModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEventModalLabel">Add Event</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php include('forms/event-form.php'); ?>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editEventModal" tabindex="-1" aria-labelledby="editEventModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editEventModalLabel">Edit Event</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php include('forms/event-form.php'); ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'layout/footer.php'; ?>

<script>
    $(document).ready(function() {
        var $startDate = $("#eventStartDate");
        var $endDate = $("#eventEndDate");

        // Check if end date is before start date during add
        $endDate.on("change", function() {
            if ($endDate.val() < $startDate.val()) {
                Swal.fire({
                    title: "Invalid Date!",
                    text: "End date cannot be before the start date!",
                    icon: "warning"
                });
                $endDate.val(""); // Reset end date
            }
        });

        $('#addEventModal').on('show.bs.modal', function() {
            // $(this).find('form')[0].reset(); // Reset all input fields
            $('#updateEventButton').hide();
            $('#addEventButton').show();
        });

        // Initialize DataTable
        var eventTable = $('#eventTable').DataTable({
            "ajax": {
                "url": "../controller/event/get-events.php",
                "type": "GET",
                "dataType": "json",
                "error": function(xhr, status, error) {
                    console.log("AJAX Error:", xhr.responseText);
                }
            },
            "columns": [{
                    "data": null,
                    "render": function(data, type, row, meta) {
                        return meta.row + 1;
                    }
                },
                {
                    "data": "event_name"
                },
                {
                    "data": "start_date",
                    "render": function(data, type, row) {
                        return moment(data).format("DD-MM-YYYY");
                    }
                },
                {
                    "data": "end_date",
                    "render": function(data, type, row) {
                        return moment(data).format("DD-MM-YYYY");
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return `
                    <button class="btn btn-warning edit-btn btn-sm" data-id="${row.id}" data-event_name="${row.event_name}" data-start_date="${row.start_date}" data-end_date="${row.end_date}">
                        <i class="fa fa-edit"></i>
                    </button>
                    <button class="btn btn-danger delete-btn btn-sm" data-id="${row.id}">
                        <i class="fa fa-trash"></i>
                    </button>
                `;
                    }
                }
            ],
            "responsive": true,
            "processing": true,
            "language": {
                "emptyTable": "No events found"
            }
        });

        // Update Event Starts Here
        $('#eventTable').on('click', '.edit-btn', function() {
            var eventId = $(this).data('id');
            var eventName = $(this).data('event_name');
            var startDate = $(this).data('start_date');
            var endDate = $(this).data('end_date');

            var formattedStartDate = startDate.split(' ')[0];
            var formattedEndDate = endDate.split(' ')[0];

            // Pre-fill form fields
            $('#editEventModal #eventId').val(eventId);
            $('#editEventModal #eventName').val(eventName);
            $('#editEventModal #eventStartDate').val(formattedStartDate);
            $('#editEventModal #eventEndDate').val(formattedEndDate);
            $('#editEventModal #updateEventButton').show();
            $('#editEventModal #addEventButton').hide();
            $('#editEventModal').modal('show');
        });

        $('#editEventModal #eventForm').submit(function(e) {
            e.preventDefault();

            // Check if end date is before start date during update
            var editStartDate = $('#editEventModal #eventStartDate').val();
            var editEndDate = $('#editEventModal #eventEndDate').val();

            if (editEndDate < editStartDate) {
                Swal.fire({
                    title: "Invalid Date!",
                    text: "End date cannot be before the start date!",
                    icon: "warning"
                });
                $('#editEventModal #eventEndDate').val(""); // Reset end date
                return; // Stop form submission
            }

            var formData = $(this).serializeArray();
            console.log(formData);

            $.ajax({
                url: "../controller/event/update-event.php",
                type: "POST",
                data: $(this).serialize(),
                dataType: "json",
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            title: "Updated!",
                            text: "The event has been updated successfully.",
                            icon: "success",
                            timer: 2000,
                            showConfirmButton: false
                        });
                        $('#editEventModal').modal('hide'); // Close modal
                        eventTable.ajax.reload(); // Refresh table
                    } else {
                        Swal.fire({
                            title: "Error!",
                            text: response.message,
                            icon: "error"
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.log("AJAX Error:", xhr.responseText);
                    Swal.fire({
                        title: "Error!",
                        text: "An error occurred while updating the event.",
                        icon: "error"
                    });
                }
            });
        });

        // Delete Event Starts Here
        $('#eventTable').on('click', '.delete-btn', function() {
            var eventId = $(this).data('id');

            Swal.fire({
                title: "Are you sure?",
                text: "This action cannot be undone!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "../controller/event/delete-event.php",
                        type: "POST",
                        data: {
                            id: eventId
                        },
                        dataType: "json",
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: "Deleted!",
                                    text: "The event has been deleted.",
                                    icon: "success",
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                                $('#eventTable').DataTable().ajax.reload();
                            } else {
                                Swal.fire({
                                    title: "Error!",
                                    text: response.message,
                                    icon: "error"
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            console.log("AJAX Error:", xhr.responseText);
                            Swal.fire({
                                title: "Error!",
                                text: "An error occurred while deleting the event.",
                                icon: "error"
                            });
                        }
                    });
                }
            });
        });

        // Add event form submission Starts Here
        $("#eventForm").on("submit", function(e) {
            e.preventDefault();

            $(".invalid-feedback").empty();
            $(".form-control").removeClass("is-invalid");

            var formData = $(this).serialize();

            $.ajax({
                url: '../controller/event/add-event.php',
                method: 'POST',
                data: formData + "&event=addEvent",
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            title: "Success!",
                            text: response.message,
                            icon: "success",
                            timer: 2000,
                            showConfirmButton: false
                        });
                        $("#eventForm")[0].reset(); // Reset form fields
                        $("#addEventModal").modal("hide").removeClass("show").css("display", "none");
                        $(".modal-backdrop").remove(); // Remove modal overlay if stuck
                        $('#eventTable').DataTable().ajax.reload();
                        // Refresh page after 3 seconds
                        setTimeout(function() {}, 3000);
                    } else {
                        if (response.errors) {
                            $.each(response.errors, function(field, message) {
                                $("#" + field + "Error").text(message);
                                $("#" + field).addClass("is-invalid");
                            });
                        }
                    }
                },
                error: function() {
                    Swal.fire({
                        title: "Error!",
                        text: "An error occurred while submitting the form.",
                        icon: "error"
                    });
                }
            });
        });
    });
</script>