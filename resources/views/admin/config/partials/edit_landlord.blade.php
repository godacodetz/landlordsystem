<form id="editLandlordForm">
    @csrf
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-semibold">Full Name</label>
            <input type="text" name="name" value="{{ $landlord->name }}" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">Business Name</label>
            <input type="text" name="busness_name" value="{{ $landlord->busness_name }}" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" name="email" value="{{ $landlord->email }}" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">Phone</label>
            <input type="text" name="phone" value="{{ $landlord->phone }}" class="form-control">
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">Location</label>
            <input type="text" name="location" value="{{ $landlord->location }}" class="form-control">
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">Status</label>
            <select name="status" class="form-select">
                <option value="active" {{ $landlord->status == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ $landlord->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-end">
        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary" id="updateLandlordBtn">
            <i class="bi bi-check-circle me-1"></i> Update
        </button>
    </div>
</form>

<script>
$(function(){
    $('#editLandlordForm').submit(function(e){
        e.preventDefault();
        const form = $(this);
        const id = "{{ $landlord->id }}";
        const btn = $('#updateLandlordBtn');

        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Updating...');

        $.post(`/admin/config/${id}/update`, form.serialize())
            .done(res => {
                btn.prop('disabled', false).html('<i class="bi bi-check-circle me-1"></i> Update');
                $('#adminModal').modal('hide');
                showToast(res.success);
                setTimeout(() => location.reload(), 700);
            })
            .fail(() => {
                btn.prop('disabled', false).html('<i class="bi bi-check-circle me-1"></i> Update');
                showToast('Update failed.');
            });
    });
});
</script>
