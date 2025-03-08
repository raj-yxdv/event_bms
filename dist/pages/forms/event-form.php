<form id="eventForm">
    <input type="hidden" id="eventId" name="id">
    <div class="mb-3">
        <label for="eventName" class="form-label">Event Name</label>
        <input type="text" class="form-control" name="eventName" id="eventName" aria-describedby="eventHelp" required>
        <div class="invalid-feedback" id="eventNameError"></div>

    </div>
    <div class="mb-3">
        <label for="eventPlace" class="form-label">Event Place</label>
        <input type="text" class="form-control" name="eventPlace" id="eventPlace" aria-describedby="eventHelp" required>
        <div class="invalid-feedback" id="eventLocationError"></div>
    </div>
    <div class="row">
        <div class="mb-3 col-6">
            <label for="eventStartDate" class="form-label">Start Date</label>
            <input type="date" class="form-control" name="eventStartDate" id="eventStartDate" aria-describedby="eventHelp" required>
            <div class="invalid-feedback" id="eventStartDateError"></div>
        </div>
        <div class="mb-3 col-6">
            <label for="eventEndDate" class="form-label">End Date</label>
            <input type="date" class="form-control" name="eventEndDate" id="eventEndDate" aria-describedby="eventHelp" required>
            <div class="invalid-feedback" id="eventEndDateError"></div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" id="addEventButton" class="btn btn-primary">Add</button>
        <button type="submit" id="updateEventButton" class="memberUpdateButton btn btn-primary" >Update</button>
    </div>
</form>