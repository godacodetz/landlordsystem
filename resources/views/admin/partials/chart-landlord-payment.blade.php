<div class="col-lg-4 col-md-6 mt-4 mb-4">
    <div class="card z-index-2 border-0 shadow-sm">
        <!-- Chart Header -->
        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2 bg-transparent">
            <div class="bg-gradient-primary shadow-primary border-radius-lg py-3 pe-1">
                <div class="chart">
                    <canvas id="chart-bars" class="chart-canvas" height="170"></canvas>
                </div>
            </div>
        </div>

        <!-- Card Body -->
        <div class="card-body">
            <h6 class="fw-bold text-primary mb-1">Landlord Payments</h6>
            <p class="text-sm text-muted mb-3">Summary of landlord system payments</p>

            <hr class="dark horizontal">

            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-sm">
                    <i class="material-icons text-primary me-2" style="font-size:16px;">payments</i>
                    Total Payments
                </span>
                <span class="fw-bold text-dark">
                    TZS {{ number_format($totalPayments ?? 0, 0) }}
                </span>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-sm">
                    <i class="material-icons text-success me-2" style="font-size:16px;">trending_up</i>
                    Monthly Growth
                </span>
                <span class="fw-bold text-{{ ($growth ?? 0) >= 0 ? 'success' : 'danger' }}">
                    {{ $growth ?? 0 }}%
                </span>
            </div>

            <div class="d-flex align-items-center text-sm text-secondary">
                <i class="material-icons text-primary me-2" style="font-size:16px;">schedule</i>
                <span>Last payment sent <strong class="text-dark">{{ $lastPaymentAgo }}</strong></span>
            </div>
        </div>
    </div>
</div>

<!-- ✅ ChartJS -->
<script src="{{ asset('assets/js/plugins/chartjs.min.js') }}"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById("chart-bars").getContext("2d");
    new Chart(ctx, {
        type: "bar",
        data: {
            labels: @json($months ?? []), // mfano: ["Jan", "Feb", "Mar", "Apr"]
            datasets: [{
                label: "Payments (TZS)",
                data: @json($monthlyPayments ?? []), // mfano: [120000, 90000, 150000]
                backgroundColor: "rgba(255,255,255,0.8)",
                borderColor: "#fff",
                borderWidth: 1,
                borderRadius: 5,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: "rgba(255,255,255,0.1)" } },
                x: { grid: { display: false }, ticks: { color: "#fff" } }
            }
        }
    });
});
</script>
