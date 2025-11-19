<!-- ✅ Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="row">
    <!-- 🟦 CARD 1: MONTHLY PAYMENTS -->
    <div class="col-lg-4 col-md-6 mt-4 mb-4">
        <div class="card z-index-2">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2 bg-transparent">
                <div class="bg-gradient-primary shadow-primary border-radius-lg py-3 pe-1">
                    <div class="chart">
                        <canvas id="chart-bars" class="chart-canvas" height="170"></canvas>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <h6 class="mb-0 fw-bold text-primary">Landlord Payments</h6>
                <p class="text-sm mb-2">Monthly payment summary</p>
                <hr class="dark horizontal">
                <div class="d-flex justify-content-between">
                    <span class="text-sm"><i class="bi bi-cash-stack me-1"></i>Last Payment</span>
                    <span class="fw-bold">{{ $lastPaymentAgo }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 🟩 CARD 2: PAYMENT METHODS -->
    <div class="col-lg-4 col-md-6 mt-4 mb-4">
        <div class="card z-index-2">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2 bg-transparent">
                <div class="bg-gradient-success shadow-success border-radius-lg py-3 pe-1">
                    <div class="chart">
                        <canvas id="chart-line" class="chart-canvas" height="170"></canvas>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <h6 class="mb-0 fw-bold text-success">Payment Methods</h6>
                <p class="text-sm mb-2">
                    Cash Payments: <span class="fw-bold text-success">+{{ $cashPercentage }}%</span>
                </p>
                <hr class="dark horizontal">
                <div class="d-flex justify-content-between">
                    <span class="text-sm"><i class="bi bi-clock me-1"></i>Last Payment via</span>
                    <span class="fw-bold">{{ $lastPaymentMethod }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 🟨 CARD 3: COMPLAINTS -->
    <div class="col-lg-4 col-md-6 mt-4 mb-4">
        <div class="card z-index-2">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2 bg-transparent">
                <div class="bg-gradient-warning shadow-warning border-radius-lg py-3 pe-1">
                    <div class="chart">
                        <canvas id="chart-line-tasks" class="chart-canvas" height="170"></canvas>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <h6 class="mb-0 fw-bold text-warning">Complaints Overview</h6>
                <p class="text-sm mb-2">Resolved vs Pending issues</p>
                <hr class="dark horizontal">
                <div class="d-flex justify-content-between">
                    <span class="text-sm"><i class="bi bi-check-circle me-1"></i>Resolved</span>
                    <span class="fw-bold">{{ $resolvedComplaints }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-sm"><i class="bi bi-exclamation-circle me-1"></i>Pending</span>
                    <span class="fw-bold">{{ $pendingComplaints }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ✅ ChartJS -->
<script src="{{ asset('assets/js/plugins/chartjs.min.js') }}"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    // ===== BAR: Monthly Payments =====
    var ctx = document.getElementById("chart-bars").getContext("2d");
    new Chart(ctx, {
        type: "bar",
        data: {
            labels: @json($months),
            datasets: [{
                label: "Monthly Payments (TZS)",
                backgroundColor: "rgba(202,202,237,0.8)",
                borderColor: "rgba(255,255,255,0.9)",
                data: @json($monthlyPayments),
                borderWidth: 2
            }]
        },
        options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
    });

    // ===== LINE: Payment Methods =====
    var ctx2 = document.getElementById("chart-line").getContext("2d");
    new Chart(ctx2, {
        type: "line",
        data: {
            labels: @json($paymentMethods),
            datasets: [{
                label: "Payment Count",
                data: @json($paymentsData),
                borderColor: "#fff",
                backgroundColor: "rgba(255,255,255,0.3)",
                fill: true,
                tension: 0.4
            }]
        },
        options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
    });

    // ===== LINE: Complaints =====
    var ctx3 = document.getElementById("chart-line-tasks").getContext("2d");
    new Chart(ctx3, {
        type: "line",
        data: {
            labels: ["Resolved", "Pending"],
            datasets: [{
                label: "Complaints",
                data: [{{ $resolvedComplaints }}, {{ $pendingComplaints }}],
                borderColor: "#fff",
                backgroundColor: "rgba(255,255,255,0.3)",
                fill: true,
                tension: 0.4
            }]
        },
        options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
    });
});
</script>
