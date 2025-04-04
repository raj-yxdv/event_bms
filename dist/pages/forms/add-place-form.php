<form id="eventForm">
    <input type="hidden" id="placeId" name="placeId">
    <div class="mb-3">
        <label for="selectEvent">Select Event</label>
        <select class="form-select selectEvent" id="selectEvent" name="selectEvent">
            <option value="">Please select type</option>
        </select>
        <span id="selectEventError" class="text-danger"></span>
        <div class="invalid-feedback" id="selectEventError"></div>
    </div>
    <div class="mb-3">
        <label for="eventPlace">Place Name</label>
        <input type="text" class="form-control" id="eventPlace" name="eventPlace">
        <span id="eventNameError" class="text-danger"></span>
        <div class="invalid-feedback" id="eventNameError"></div>
    </div>

    <div class="mb-3">
        <label for="placeType">Place Type</label>
        <select class="form-select" id="placeType" name="placeType">
            <option value="">Please select type</option>
        </select>
        <span id="placeTypeError" class="text-danger"></span>
        <div class="invalid-feedback" id="placeTypeError"></div>
    </div>

    <div class="mb-3">
        <label for="placeContact">Place Contact</label>
        <!-- Input with numeric validation and max length of 10 -->
        <input type="text" class="form-control" id="placeContact" name="placeContact" maxlength="10" pattern="\d{10}" title="Only numeric values are allowed, with a maximum length of 10 digits.">
        <span id="eventNameError" class="text-danger"></span>
        <div class="invalid-feedback" id="eventContactError"></div>
    </div>


    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" id="addPlaceButton" class="btn btn-primary">Add</button>
        <button type="submit" id="updatePlaceButton" class="btn btn-primary">Update</button>
    </div>
</form>