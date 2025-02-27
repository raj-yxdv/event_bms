    <form id="subCategoryForm">
    <div class="form-row">
        <div class="form-group col-md-6">
            <div class="form-check main_category">
                <input class="form-check-input main_category" type="radio" name="categoryType" >
                <label class="form-check-label" for="mainCategory">
                    Main Category
                </label>
            </div>
        </div>
        <div class="form-group col-md-6">
            <div class="form-check ">
                <input class="form-check-input sub_category" type="radio" name="categoryType" checked>
                <label class="form-check-label" for="subCategory" >
                    Sub Category
                </label>
            </div>
        </div>
    </div>

        <input type="hidden" id="subCategoryId" name="subCategoryId">

        <div class="mb-3">
            <label for="parentCategory" class="form-label">Parent Category</label>
            <select class="form-control" name="parentCategory" id="parentCategory" required>
                <option value="">Select Category</option>
                <!-- Options should be populated dynamically via AJAX -->
            </select>
            <div class="invalid-feedback" id="parentCategoryError"></div>
        </div>

        <div class="mb-3">
            <label for="subCategoryName" class="form-label">Sub Category Name</label>
            <input type="text" class="form-control" name="subCategoryName" id="subCategoryName" required>
            <div class="invalid-feedback" id="subCategoryNameError"></div>
        </div>



        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" id="addSubCategoryButton" class="btn btn-primary">Add</button>
            <button type="submit" id="updateSubCategoryButton" class="btn btn-primary" style="display: none;">Update</button>
        </div>
    </form>