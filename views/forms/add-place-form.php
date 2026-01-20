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

    <!-- <div class="mb-3" id="hotelDetails" style="display: none;">
        <div class="row">
            <div class="col-md-6">
                <label for="noOfRooms">No. of Rooms</label>
                <input type="number" class="form-control" id="noOfRooms" name="noOfRooms">
                <span id="noOfRoomsError" class="text-danger"></span>
                <div class="invalid-feedback" id="noOfRoomsError"></div>
            </div>
            <div class="col-md-6">
                <label for="roomCapacity">Capacity per Room</label>
                <input type="number" class="form-control" id="roomCapacity" name="roomCapacity">
                <span id="roomCapacityError" class="text-danger"></span>
                <div class="invalid-feedback" id="roomCapacityError"></div>
            </div>
        </div>
    </div> -->

    <div class="mb-3" id="hotelDetails">
        <div id="roomFieldsContainer" class="mt-3"></div>
        <label for="room_count">Number of Rooms</label>
        <div class="form-group w-50">
            <div class="input-group">
                <input type="number" class="form-control" name="room_count" id="room_count" min="1" max="1000">
                <div class="input-group-append">
                    <button type="button" class="btn btn-primary" id="addRoomsBtn">Add Rooms</button>
                </div>
            </div>
            <span id="roomCountError" class="text-danger"></span>
            <div class="invalid-feedback" id="roomCountError"></div>
        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" id="addPlaceButton" class="btn btn-primary">Add</button>
        <button type="submit" id="updatePlaceButton" class="btn btn-primary">Update</button>
    </div>
</form>