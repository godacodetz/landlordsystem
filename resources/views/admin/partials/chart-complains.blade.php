<div class="col-lg-4 col-md-6 mt-4 mb-4">
    <div class="card z-index-2">
        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2 bg-transparent">
            <div class="bg-gradient-dark shadow-dark border-radius-lg py-3 pe-1">
                <div class="chart">
                    <canvas id="chart-line-tasks" class="chart-canvas" height="170"></canvas>
                </div>
            </div>
        </div>
        <div class="card-body">
            <h6 class="mb-0">Landlord Complaint</h6>
            <p class="text-sm">
                Last complaint: 
                @if($lastComplaint)
                    <strong>{{ $lastComplaint->title }}</strong> 
                    ({{ ucfirst($lastComplaint->status) }})
                @else
                    None
                @endif
            </p>
            <hr class="dark horizontal">
            <div class="d-flex align-items-center">
                <i class="material-icons text-sm me-1">schedule</i>
                <p class="mb-0 text-sm">
                    {{ $resolvedComplaints }} resolved | 
                    {{ $pendingComplaints }} pending
                </p>
            </div>
        </div>
    </div>
</div>
