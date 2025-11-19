
<!-- Bootstrap CSS (kama haipo) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid py-4">
    <h3 class="fw-bold mb-4 text-primary">
        <i class="bi bi-pencil-square"></i> Edit Invoice
    </h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('landlord.invoices.update', $invoice) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    {{-- Lease / Tenant --}}
                    <div class="col-md-6">
                        <label for="lease_id" class="form-label fw-bold">Lease / Tenant</label>
                        <select name="lease_id" class="form-select" required>
                            @foreach($leases as $lease)
                                <option value="{{ $lease->id }}" 
                                    @if($invoice->lease_id == $lease->id) selected @endif>
                                    {{ $lease->property->name ?? 'N/A' }} - {{ $lease->tenant->name ?? 'N/A' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Amount --}}
                    <div class="col-md-6">
                        <label for="amount" class="form-label fw-bold">Amount (Tsh)</label>
                        <input type="number" name="amount" class="form-control" 
                               value="{{ $invoice->amount }}" step="0.01" required>
                    </div>

                    {{-- Invoice Date --}}
                    <div class="col-md-6">
                        <label for="invoice_date" class="form-label fw-bold">Invoice Date</label>
                        <input type="date" name="invoice_date" class="form-control" 
                               value="{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('Y-m-d') }}" required>
                    </div>

                    {{-- Due Date --}}
                    <div class="col-md-6">
                        <label for="due_date" class="form-label fw-bold">Due Date</label>
                        <input type="date" name="due_date" class="form-control" 
                               value="{{ \Carbon\Carbon::parse($invoice->due_date)->format('Y-m-d') }}" required>
                    </div>

                    {{-- Status --}}
                    <div class="col-md-6">
                        <label for="status" class="form-label fw-bold">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="active" @if($invoice->status=='active') selected @endif>Active</option>
                            <option value="inactive" @if($invoice->status=='inactive') selected @endif>Inactive</option>
                        </select>
                    </div>

                    {{-- Type --}}
                    <div class="col-md-6">
                        <label for="type" class="form-label fw-bold">Type</label>
                        <select name="type" class="form-select" required>
                            <option value="nyumba" @if($invoice->type=='nyumba') selected @endif>Nyumba</option>
                            <option value="system" @if($invoice->type=='system') selected @endif>System</option>
                        </select>
                    </div>
                </div>

                {{-- Buttons --}}
                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-check-circle"></i> Update Invoice
                    </button>
                    <a href="{{ route('landlord.invoices.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left-circle"></i> Back
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
