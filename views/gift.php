<?php include 'layout/header.php'; ?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 mx-3">Gift</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item">
                            <a href="index.php" style="color: #000000 !important; text-decoration: none;">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Gift</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="d-flex">
        <button type="button" class="btn btn-primary mx-3 mt-3 btn-sm giftButton" data-bs-toggle="modal"
            data-bs-target="#giftModal">
            <i class="bi bi-plus-lg"></i> Add
        </button>
    </div>
    <div class="modal fade" id="giftModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="giftModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="giftModalLabel">Add Gift</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php include 'forms/gift-form.php'; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <table id="giftTable" class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Gift type</th>
                    <th>Event</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <!-- Data will be inserted via AJAX -->
            </tbody>
        </table>
    </div>
</main>

<?php include 'layout/footer.php'; ?>

<script>
    $(document).ready(function() {

        let giftTable = $('#giftTable').DataTable({
            ajax: {
                url: '<?= CONTROLLER_URL ?>/gift/get-gifts.php',
                type: 'GET',
                dataSrc: 'data' // expects your JSON to have { data: [...] }
            },
            responsive: true,
            columns: [{
                    data: null,
                    render: function(data, type, row, meta) {
                        // return meta.row + 1;
                        let eventDate = new Date(row.event_start_date);
                        let today = new Date();
                        today.setHours(0, 0, 0, 0);
                        const isPast = !isNaN(eventDate) && eventDate < today;
                        
                        return `<span ${isPast ? 'class="text-muted"' : ''}>${meta.row + 1}</span>`;
                    }
                },
                {
                    data: "gift_name",
                    width: "350px",
                    render: function(data, type, row) {
                        let eventDate = new Date(row.event_start_date);
                        let today = new Date();
                        today.setHours(0, 0, 0, 0);
                        const isPast = !isNaN(eventDate) && eventDate < today;
                        
                        return `<span ${isPast ? 'class="text-muted"' : ''}>${data}</span>${isPast ? ' <span class="badge bg-secondary">Past</span>' : ''}`;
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
                        let eventDate = new Date(row.event_start_date);
                        let today = new Date();
                        today.setHours(0, 0, 0, 0);

                        if (!isNaN(eventDate) && eventDate >= today) {
                            editButton = `
                        <button class="btn btn-warning btn-sm edit-btn" 
                                data-id="${row.id}" 
                                data-gift_name="${row.gift_name}" 
                                data-select_event="${row.event_id}">
                            <i class="fa fa-edit"></i>
                        </button>`;
                        }

                        return `
                    ${editButton}
                    <button class="btn btn-danger btn-sm delete-btn" 
                            data-id="${row.id}">
                        <i class="fa fa-trash"></i>
                    </button>`;
                    }
                }
            ],
            language: {
                processing: "Loading gifts...",
                lengthMenu: "Show _MENU_ gifts per page",
            },
            // order: [[0, "desc"]],
        });


        // Variable to store the current gift ID being edited
        let currentGiftId = null;

        // Reset modal to "Add" mode when closed
        $('#giftModal').on('hidden.bs.modal', function() {
            $('#giftForm')[0].reset();
            $('#giftNameError').text('');
            $('#addGiftButton').show();
            $('#updateGiftButton').hide();
            $('#giftModalLabel').text('Add Gift');
            currentGiftId = null;
        });

        // Edit button click handler
        $(document).on('click', '.edit-btn', function() {
            currentGiftId = $(this).data('id');
            // console.log("efit button id",    currentGiftId);

            let gift_name = $(this).data('gift_name');
            let select_event = $(this).data('select_event')
            // console.log("select_event", select_event);
            $('#select_event').val(select_event);
            $('#gift_name').val(gift_name);
            $('#addGiftButton').hide();
            $('#updateGiftButton').show();
            $('#giftModalLabel').text('Update Gift');
            $('#giftModal').modal('show');
        });


        // Function to handle both add and update AJAX calls
        function submitGiftForm(action, giftId = null) {
            let gift_name = $('#gift_name').val().trim();
            const select_event = $('#select_event').val();
            if (gift_name === '') {
                $('#gift_name').addClass('is-invalid');
                $('#giftNameError').text('Gift is required').show();
                return;
            }

            let formData = {
                action: action, // 'add_gift' or 'update_gift'
                gift_name: gift_name,
                select_event: select_event
            };
            if (giftId) {
                formData.id = giftId; // Include ID for updates
            }

            $.ajax({
                url: '<?= CONTROLLER_URL ?>/gift/gift-controller.php',
                type: 'POST',
                data: formData,
                dataType: 'json',
                beforeSend: function() {
                    let button = (action === 'add_gift') ? '#addGiftButton' : '#updateGiftButton';
                    $(button).prop('disabled', true);
                    $(button).text('Submitting...');
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: action === 'add_gift' ? 'Gift added successfully' : 'Gift updated successfully',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            $('#giftModal').modal('hide');
                            $('#giftForm')[0].reset();
                            giftTable.ajax.reload();
                        });
                    } else {
                        $('#gift_name').addClass('is-invalid');
                        $('#giftNameError').text(response.message || 'An error occurred').show();
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Something went wrong! Please try again.',
                    });
                    console.error('AJAX Error:', error);
                },
                complete: function() {
                    let button = (action === 'add_gift') ? '#addGiftButton' : '#updateGiftButton';
                    $(button).prop('disabled', false);
                    $(button).text(action === 'add_gift' ? 'Add' : 'Update');
                }
            });
        }

        // Delete button click handler
        $(document).on('click', '.delete-btn', function() {
            let giftId = $(this).data('id');
            // console.log("git id ", giftId);
            // console.log("gift id ", giftId);
            
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= CONTROLLER_URL ?>/gift/gift-controller.php',
                        type: 'POST',
                        data: {
                            action: 'delete_gift',
                            id: giftId
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success!',
                                    text: 'Gift deleted successfully',
                                    timer: 2000,
                                    showConfirmButton: false
                                }).then(() => {
                                    giftTable.ajax.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Oops...',
                                    text: 'Something went wrong! Please try again.',
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Something went wrong! Please try again.',
                            });
                            console.error('AJAX Error:', error);
                        }
                    });
                }
            });

        });

        function loadEvents() {
            $.ajax({
                url: '<?= CONTROLLER_URL ?>/event/get-events.php',
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    if (response.data) {
                        // console.log(response.data);
                        $('#select_event').empty();
                        $('#select_event').append('<option value="">Select an Event</option>');

                        var today = new Date();
                        today.setHours(0, 0, 0, 0);

                        response.data.forEach(function(event) {
                            var eventDate = new Date(event.start_date);
                            // console.log('eventDate',eventDate);

                            if (!isNaN(eventDate) && eventDate >= today) {
                                var selected = (event.is_active === "YES") ? 'selected' : '';
                                $('#select_event').append('<option value="' + event.id + '" ' + selected + '>' + event.event_name + '</option>');
                            }
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.log("Error fetching events:", error);
                }
            });
        }

        // Handle Add Gift Button
        $('#addGiftButton').on('click', function(e) {
            e.preventDefault();
            submitGiftForm('add_gift');
        });

        // Handle Update Gift Button
        $('#updateGiftButton').on('click', function(e) {
            e.preventDefault();
            submitGiftForm('update_gift', currentGiftId);
        });
        loadEvents();
    });
</script>