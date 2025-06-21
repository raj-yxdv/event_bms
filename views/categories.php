<?php include 'layout/header.php'; ?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class=" row">
                <div class="col-sm-6">
                    <h1 class="mb-0 mx-3">Categories</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item" style="color: #000000 !important;">
                            <a href="index.php" style="color: #000000 !important; text-decoration: none;">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Categories </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div id="alertContainer"></div>
    <div class="d-flex">
        <button type="button" class="btn btn-primary mx-3 mt-3 btn-sm" data-bs-toggle="modal" data-bs-target="#categoryModal">
            <i class="bi bi-plus-lg"></i> Add
        </button>
    </div>

    <div class="container mt-4">
        <table id="categoriesTable" class="table table-striped table-bordered" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                    <th>Category Type</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

    <!-- Single Modal for Add/Update -->
    <div class="modal fade " id="categoryModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="categoryModalLabel">Add Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php include('forms/categories-form.php'); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Sub Category Model -->
    <div class="modal fade" id="subCategoryModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="subCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="subCategoryModalLabel">Add Sub Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php include('forms/sub-category-form.php'); ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'layout/footer.php'; ?>

<script>
    $(document).ready(function() {
        $(".main_category").on("click", function() {
            $('#subCategoryModal').modal('hide');
            $('#categoriesForm')[0].reset(); // Reset form when opening for new main category
            $('#categoryId').val(''); // Clear hidden ID field
            $('#addCategoryButton').show();
            $('#updateCategoryButton').hide();
            $('#categoryModalLabel').text('Add Category');
            setTimeout(() => $('#categoryModal').modal('show'), 300);
        });

        $(".sub_category").on("click", function() {
            loadParentCategories();
            $('#categoryModal').modal('hide');
            $('#subCategoryForm')[0].reset(); // Reset form when opening for new sub-category
            $('#subCategoryId').val(''); // Clear hidden ID field
            $('#addSubCategoryButton').show();
            $('#updateSubCategoryButton').hide();
            $('#subCategoryModalLabel').text('Add Sub Category');
            setTimeout(() => $('#subCategoryModal').modal('show'), 300);
        });


        let table = $('#categoriesTable').DataTable({
            ajax: {
                url: '<?= CONTROLLER_URL ?>/categories/get-categories.php',
                dataSrc: ''
            },
            columns: [{
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + 1; // Row number
                    }
                },
                {
                    data: 'category_name' // Category name
                },
                {
                    data: 'category_type', // Category type (Main Category or Sub Category)
                    render: function(data, type, row) {
                        return row.category_type === 'Main Category' ? 'Main Category' : 'Sub Category';
                    }

                },
                {
                    data: null,
                    render: function(data, type, row) {
                        return `
                    <button class="btn btn-sm btn-warning edit-btn" onclick="editCategory(${row.id}, '${row.category_name}', '${row.category_type}', ${row.parent_category_id})">
                        <i class="fa fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger delete-btn" onclick="deleteCategory(${row.id}, '${row.category_type}')">
                        <i class="fa fa-trash"></i>
                    </button>
                `;
                    }
                }
            ],
            language: {
                lengthMenu: "Show _MENU_ entries",
            },
            responsive: true,

        });

        // Optional: Function to refresh table
        function refreshTable() {
            table.ajax.reload(null, false);
        }


        function loadParentCategories() {
            $.ajax({
                url: '<?= CONTROLLER_URL ?>/categories/get-categories.php',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    // console.log("response", response);

                    let options = '<option value="">Select Category</option>';

                    // Filter the categories where category_type is "Main Category"
                    response.forEach(category => {
                        if (category.category_type === "Main Category") {
                            // console.log("Main Category", category);
                            options += `<option value="${category.id}">${category.category_name}</option>`;
                        }
                    });

                    // Update the select element with the new options
                    $('#parentCategory').html(options);
                }
            });
        }



        // Edit Category Function
        window.editCategory = function(id, category_name, categoryType, parent_category_id) {
            if (categoryType === 'Main Category') {
                $('#categoryId').val(id);
                $('#categoriesName').val(category_name);
                $('#addCategoryButton').hide();
                $('#updateCategoryButton').show();
                $('#categoryModalLabel').text('Update Category');
                $('#categoryModal').modal('show');
            } else {
                console.log("Sub Category ID:", id);
                console.log("Sub Category Name:", category_name);
                console.log("Parent Category ID:", parent_category_id);
                $.ajax({
                    url: '<?= CONTROLLER_URL ?>/sub-category/old-sub-category.php',
                    type: 'POST',
                    data: {
                        parent_category_id: parent_category_id
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            let categories = response.categories;
                            let selectedCategoryId = response.selected_category_id;

                            let options = `<option value="">Select Category</option>`; // Default option

                            categories.forEach(category => {
                                let isSelected = (category.id == selectedCategoryId) ? 'selected' : '';
                                options += `<option value="${category.id}" ${isSelected}>${category.category_name}</option>`;
                            });

                            $('#parentCategory').html(options);
                        } else {
                            console.log("Error: ", response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log("AJAX error: ", error);
                    }
                });



                $('#subCategoryId').val(id);
                $('#subCategoryName').val(category_name);
                $('#parentCategory').val(parent_category_id);
                $('#addSubCategoryButton').hide();
                $('#updateSubCategoryButton').show();
                $('#subCategoryModalLabel').text('Update Sub Category');
                // loadParentCategories();
                $('#subCategoryModal').modal('show');

            }
        };


        // Handle Form Submission (Add/Update)
        $('#categoriesForm').submit(function(e) {
            e.preventDefault();

            let formData = new FormData(this);
            let url = $('#categoryId').val() ? '<?= CONTROLLER_URL ?>/categories/update-categories.php' : '<?= CONTROLLER_URL ?>/categories/add-categories.php';

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message,
                            confirmButtonColor: '#3085d6'
                        }).then(() => {
                            $('#categoryModal').modal('hide');
                            table.ajax.reload(null, false);
                        });
                    } else {
                        if (response.errors && response.errors.categoriesName) {
                            $('#eventNameError').text(response.errors.categoriesName);
                            $('#categoriesName').addClass('is-invalid');
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: response.message
                            });
                        }
                    }
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Something went wrong! Please try again.'
                    });
                }
            });
        });

        $('#subCategoryForm').submit(function(e) {
            e.preventDefault();

            let formData = new FormData(this);
            let subCategoryId = $('#subCategoryId').val();
            let url = subCategoryId ? '<?= CONTROLLER_URL ?>/sub-category/update-sub-categories.php' : '<?= CONTROLLER_URL ?>/sub-category/add-sub-categories.php';

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message,
                            confirmButtonColor: '#3085d6'
                        }).then(() => {
                            $('#subCategoryModal').modal('hide');
                            table.ajax.reload(null, false);
                        });
                    } else {
                        // Clear previous error states
                        $('.is-invalid').removeClass('is-invalid');

                        if (response.errors) {
                            if (response.errors.subCategoryName) {
                                $('#subCategoryNameError').text(response.errors.subCategoryName);
                                $('#subCategoryName').addClass('is-invalid');
                            }
                            if (response.errors.parentCategory) {
                                $('#parentCategoryError').text(response.errors.parentCategory);
                                $('#parentCategory').addClass('is-invalid');
                            }
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: response.message
                            });
                        }
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Something went wrong! Please try again.'
                    });
                }
            });
        });

        // Delete Category Function
        window.deleteCategory = function(id, categoryType) {
            Swal.fire({
                title: 'Are you sure?',
                text: categoryType === 'Main Category' ? "This will delete the main category and its subcategories!" : "This will delete the subcategory!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No'
            }).then((result) => {
                if (result.isConfirmed) {
                    let url = categoryType === 'Main Category' ? '<?= CONTROLLER_URL ?>/categories/delete-categories.php' : '<?= CONTROLLER_URL ?>/sub-category/delete-sub-category.php';
                    let dataKey = categoryType === 'Main Category' ? 'id' : 'subCategoryId';

                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: {
                            [dataKey]: id
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                Swal.fire('Deleted!', response.message, 'success');
                                refreshTable();
                            } else {
                                Swal.fire('Error!', response.message, 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('Error!', 'Something went wrong!', 'error');
                        }
                    });
                }
            });
        };


    });
</script>