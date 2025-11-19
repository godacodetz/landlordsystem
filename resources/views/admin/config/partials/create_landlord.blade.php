<form id="createLandlordForm" enctype="multipart/form-data">
    @csrf
    <div class="row g-3">

        <div class="col-md-6">
            <label class="form-label fw-semibold">Full Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter landlord full name" required>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">Business Name</label>
            <input type="text" name="busness_name" class="form-control" placeholder="Business name" required>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" name="email" class="form-control" placeholder="example@email.com" required>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">Phone</label>
            <input type="text" name="phone" class="form-control" placeholder="07XXXXXXXX" required>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">Location</label>
            <input type="text" name="location" class="form-control" placeholder="Dar es Salaam">
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">Status</label>
            <select name="status" class="form-select">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">Business Logo</label>
            <input type="file" name="busness_logo" class="form-control">
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">Subscription (Months)</label>
            <input type="number" name="subscription_months" class="form-control" min="1" max="12" value="6">
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">Password</label>
            <input type="password" name="password" class="form-control" required placeholder="Default password">
        </div>

    </div>

    <div class="mt-4 d-flex justify-content-end">
        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary" id="saveLandlordBtn">
            <i class="bi bi-check-circle me-1"></i> Save
        </button>
    </div>
</form>

<script>
$(document).ready(function(){
    $('#createLandlordForm').submit(function(e){
        e.preventDefault();

        const form = $(this);
        const btn = $('#saveLandlordBtn');
        const formData = new FormData(this);

        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Saving...');

        $.ajax({
            url: "{{ route('admin.config.store') }}",
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(res){
                btn.prop('disabled', false).html('<i class="bi bi-check-circle me-1"></i>Save');
                if(res.success){
                    $('#adminModal').modal('hide');
                    showToast(res.success);
                    setTimeout(()=> location.reload(), 800);
                } else {
                    showToast('Error: '+(res.error || 'Unknown error.'));
                }
            },
            error: function(xhr){
                btn.prop('disabled', false).html('<i class="bi bi-check-circle me-1"></i>Save');
                if(xhr.status === 422){
                    const errors = xhr.responseJSON.errors;
                    let msg = '';
                    for(let field in errors){ msg += errors[field][0] + '\n'; }
                    showToast(msg);
                } else {
                    showToast('Failed to save landlord.');
                }
            }
        });
    });
});
</script>
