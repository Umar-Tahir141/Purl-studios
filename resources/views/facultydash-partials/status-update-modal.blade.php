{{-- resources/views/facultydash-partials/status-update-modal.blade.php --}}
<div class="modal-overlay" id="modal-faculty-status" data-turbo-permanent style="display:none;">
    <div class="modal-box" style="max-width:420px;">
        <h3 class="modal-title" id="fs-modal-title">Update Status</h3>
        <form id="fs-status-form">
            <div id="fs-status-options" style="display:flex;flex-direction:column;gap:10px;margin-bottom:20px;"></div>
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <button type="button" class="btn-outline" onclick="closeFacultyStatusModal()">Cancel</button>
                <button type="submit" class="btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>