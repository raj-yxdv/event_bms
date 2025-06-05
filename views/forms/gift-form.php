<form id="giftForm">
    <div class="mb-3">
        <label for="gift_name" class="form-label">Gift Name</label>
        <input type="text" class="form-control" name="gift_name" id="gift_name" aria-describedby="giftHelp" required>
        <div class="invalid-feedback " id="giftNameError"></div>

    </div>
    <div class="mb-3">
        <label for="select_event" class="form-label">Event</label>
        <select name="select_event" class="form-select select_event" id="select_event">
            <option value="">Select Event</option>
        </select>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" id="addGiftButton" class="btn btn-primary">Add</button>
        <button type="button" id="updateGiftButton" class="btn btn-primary" style="display: none;">Update</button>
    </div>
</form>