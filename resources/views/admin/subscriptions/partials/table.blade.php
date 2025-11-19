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
    <tbody>
        @forelse($subscriptions as $index => $sub)
        <tr>
            <td>{{ $subscriptions->firstItem() + $index }}</td>
            <td>{{ $sub->landlord->name ?? 'N/A' }}</td>
            <td><strong class="text-success">Tsh {{ number_format($sub->amount, 2) }}</strong></td>
            <td>{{ ucfirst($sub->method) }}</td>
            <td>{{ $sub->created_at->format('d M Y') }}</td>
            <td>
                <a href="javascript:void(0)" class="text-primary view-subscription" data-id="{{ $sub->id }}">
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
