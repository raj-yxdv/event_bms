<form id="categoriesForm">
    <div class="form-row">
        <div class="form-group col-md-6">
            <div class="form-check main_category">
                <input class="form-check-input main_category" type="radio" name="categoryType" checked>
                <label class="form-check-label" for="mainCategory">
                    Main Category
                </label>
            </div>
        </div>
        <div class="form-group col-md-6">
            <div class="form-check sub_category">
                <input class="form-check-input sub_category" type="radio" name="categoryType" >
                <label class="form-check-label" for="subCategory" >
                    Sub Category
                </label>
            </div>
        </div>
    </div>
    
    <input type="hidden" id="categoryId" name="categoryId">
    
    <div class="mb-3">
        <label for="categoriesName" class="form-label">Categories Name</label>
        <input type="text" class="form-control" name="categoriesName" id="categoriesName" aria-describedby="eventHelp" required>
        <div class="invalid-feedback" id="eventNameError"></div>
    </div>
    
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" id="addCategoryButton" class="btn btn-primary">Add</button>
        <button type="submit" id="updateCategoryButton" class="btn btn-primary" style="display: none;">Update</button>
    </div>
</form>