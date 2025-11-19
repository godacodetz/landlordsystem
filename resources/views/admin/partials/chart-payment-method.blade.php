<div class="col-lg-4 col-md-6 mt-4 mb-4">
    <div class="card z-index-2 border-0 shadow-sm">
        <!-- Chart Header -->
        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2 bg-transparent">
            <div class="bg-gradient-success shadow-success border-radius-lg py-3 pe-1">
                <div class="chart">
                    <canvas id="chart-line" class="chart-canvas" height="170"></canvas>
                </div>
            </div>
        </div>

        <!-- Card Body -->
        <div class="card-body">
            <h6 class="fw-bold text-success mb-1">Payment Methods</h6>
            <p class="text-sm text-muted mb-3">
                Payments via Cash increased by
                <span class="fw-bold text-success">+{{ $cashPercentage }}%</span>
            </p>

            <hr class="dark horizontal">

            <div class="d-flex align-items-center text-sm text-secondary">
                <i class="material-icons text-success me-2" style="font-size:16px;">schedule</i>
                <span>
                    Last payment via <strong class="text-dark">{{ $lastPaymentMethod }}</strong>
                    — <em>{{ $lastPaymentAgo }}</em>
                </span>
                
            </div>
        </div>
    </div>
</div>

<!-- ✅ ChartJS -->
<script src="{{ asset('assets/js/plugins/chartjs.min.js') }}"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    var ctx = document.getElementById("chart-line").getContext("2d");
    new Chart(ctx, {
        type: "line",
        data: {
            labels: @json($paymentMethods), // e.g. ["Cash", "Mobile", "Bank"]
            datasets: [{
                label: "Payments",
                data: @json($paymentsData),   // e.g. [10, 25, 15]
                borderColor: "#ffffff",
                backgroundColor: "rgba(255,255,255,0.3)",
                tension: 0.4,
                fill: true,
                borderWidth: 2,
                pointBackgroundColor: "#fff"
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
