@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
/* Skeleton shimmer */
.skeleton {
  display: inline-block;
  height: 1em;
  width: 100%;
  background: #e2e2e2;
  position: relative;
  overflow: hidden;
  border-radius: 4px;
  margin-bottom: 0.5rem;
}
.skeleton::after {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
  animation: shimmer 1.5s infinite;
}
@keyframes shimmer { 100% { transform: translateX(100%); } }
</style>

<div class="container-fluid py-4">

    <!-- Revenue Summary -->
    <div class="row mb-4">
        <div class="col-xl-6 col-sm-6">
            <div class="card">
                <div class="card-header bg-gradient-success text-white py-2">
                    <h6 class="mb-0">Total Revenues</h6>
                </div>
                <div class="card-body">
                    <h4 class="mb-0">Tsh {{ number_format($totalRevenue, 2) }}</h4>
                </div>
            </div>
        </div>
        <div class="col-xl-6 col-sm-6">
            <div class="card">
                <div class="card-header bg-gradient-info text-white py-2">
                    <h6 class="mb-0">Monthly Revenues ({{ now()->format('F Y') }})</h6>
                </div>
                <div class="card-body">
                    <h4 class="mb-0">Tsh {{ number_format($monthlyRevenue, 2) }}</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Subscriptions Table -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
            <h6 class="mb-0 fw-bold">Subscriptions</h6>
        </div>

        <!-- Filters -->
        <div class="card-body border-bottom">
            <form id="filterForm" class="row g-3">
                <div class="col-md-4">
                    <input type="text" id="searchLandlord" name="landlord"
                           class="form-control" placeholder="Search by landlord name">
                </div>
                <div class="col-md-3">
                    <select name="month" id="monthFilter" class="form-select">
                        <option value="">-- Select Month --</option>
                        @foreach(range(1,12) as $m)
                            <option value="{{ $m }}">{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-secondary w-100">Reset</a>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="table-responsive p-2" id="subscriptionsTable">
            <table class="table table-hover align-middle mb-0" style="font-size: .875rem;">
                <thead class="bg-light">
                    <tr>
                        <th>#</th>
                        <th>Landlord</th>
                        <th>Amount Paid</th>
                        <th>Method</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="subscriptionsData">
                    @forelse($subscriptions as $index => $sub)
                        <tr>
                            <td>{{ $subscriptions->firstItem() + $index }}</td>
                            <td>{{ $sub->landlord->name ?? 'N/A' }}</td>
                            <td><strong class="text-success">Tsh {{ number_format($sub->amount, 2) }}</strong></td>
                            <td>{{ ucfirst($sub->method) }}</td>
                            <td>{{ $sub->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="javascript:void(0)" 
                                   class="text-primary view-subscription" 
                                   data-id="{{ $sub->id }}">
                                   <i class="bi bi-eye-fill fs-6"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">No subscriptions found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="m-3" id="paginationLinks">
                {{ $subscriptions->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Subscription Modal -->
<div class="modal fade" id="subscriptionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header  text-dark py-2">
        <h6 class="modal-title">
            Subscription Details
        </h6>
        <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="subscriptionModalContent">
            <!-- Skeleton shimmer -->
            <div class="skeleton" style="width: 50%; height: 20px;"></div>
            <div class="skeleton" style="width: 70%; height: 20px;"></div>
            <div class="skeleton" style="width: 30%; height: 20px;"></div>
            <div class="skeleton" style="width: 60%; height: 20px;"></div>
            <div class="skeleton" style="width: 80%; height: 20px;"></div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- JQuery & Bootstrap -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {

    // Real-time search and filter
    $('#searchLandlord, #monthFilter').on('keyup change', function() {
        fetchSubscriptions();
    });

    // Fetch data via AJAX
    function fetchSubscriptions(page = 1) {
        let query = $('#searchLandlord').val();
        let month = $('#monthFilter').val();

        $.ajax({
            url: "{{ route('admin.subscriptions.index') }}",
            type: "GET",
            data: { landlord: query, month: month, page: page },
            beforeSend: function() {
                $('#subscriptionsTable').html('<div class="text-center py-3 text-muted">Loading...</div>');
            },
            success: function(response) {
                $('#subscriptionsTable').html($(response).find('#subscriptionsTable').html());
            },
            error: function() {
                $('#subscriptionsTable').html('<div class="text-center py-3 text-danger">Failed to load data.</div>');
            }
        });
    }

    // Pagination dynamic
    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        let page = $(this).attr('href').split('page=')[1];
        fetchSubscriptions(page);
    });

    // Show subscription details modal with skeleton
    $(document).on('click', '.view-subscription', function() {
        let id = $(this).data('id');
        $('#subscriptionModal').modal('show');

        // Skeleton shimmer
        $('#subscriptionModalContent').html(`
            <div class="skeleton" style="width: 50%; height: 20px;"></div>
            <div class="skeleton" style="width: 70%; height: 20px;"></div>
            <div class="skeleton" style="width: 30%; height: 20px;"></div>
            <div class="skeleton" style="width: 60%; height: 20px;"></div>
            <div class="skeleton" style="width: 80%; height: 20px;"></div>
        `);

        $.ajax({
            url: "{{ url('admin/subscriptions') }}/" + id,
            type: "GET",
            success: function(data) {
                $('#subscriptionModalContent').html(data);
            },
            error: function() {
                $('#subscriptionModalContent').html('<div class="text-danger text-center py-3">Failed to load details.</div>');
            }
        });
    });
});
</script>
@endsection
