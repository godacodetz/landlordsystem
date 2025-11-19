<div class="fixed-plugin">
    <!-- Toggle Button -->
    <a class="fixed-plugin-button text-dark position-fixed px-3 py-2">
        <i class="material-icons py-2">settings</i>
    </a>

    <div class="card shadow-lg border-0 rounded-3">
        <!-- Header -->
        <div class="card-header pb-2 pt-3 d-flex justify-content-between align-items-start">
            <div>
                <h6 class="mb-1">Tenant-System Configurator</h6>
                <small class="text-muted">Dashboard option settings</small>
            </div>
            <button class="btn btn-link text-dark p-0 fixed-plugin-close-button">
                <i class="material-icons">clear</i>
            </button>
        </div>

        <hr class="my-2">

        <div class="card-body pt-0">
            <!-- Sidebar Colors -->
            <h6 class="mb-2">Sidebar Color</h6>
            <div class="d-flex gap-2 flex-wrap mb-3">
                <span class="badge filter bg-gradient-primary active" data-color="primary" onclick="sidebarColor(this)"></span>
                <span class="badge filter bg-gradient-dark" data-color="dark" onclick="sidebarColor(this)"></span>
                <span class="badge filter bg-gradient-info" data-color="info" onclick="sidebarColor(this)"></span>
                <span class="badge filter bg-gradient-success" data-color="success" onclick="sidebarColor(this)"></span>
                <span class="badge filter bg-gradient-warning" data-color="warning" onclick="sidebarColor(this)"></span>
                <span class="badge filter bg-gradient-danger" data-color="danger" onclick="sidebarColor(this)"></span>
            </div>

            <!-- Sidenav Type -->
            <h6 class="mb-1">Sidenav Type</h6>
            <small class="text-muted">Choose sidebar theme</small>
            <div class="d-flex mt-2 mb-3">
                <button class="btn btn-outline-dark px-3 me-2 active" data-class="bg-gradient-dark" onclick="sidebarType(this)">Dark</button>
                <button class="btn btn-outline-secondary px-3 me-2" data-class="bg-transparent" onclick="sidebarType(this)">Transparent</button>
                <button class="btn btn-outline-light text-dark px-3" data-class="bg-white" onclick="sidebarType(this)">White</button>
            </div>

            <!-- Navbar Fixed -->
            <div class="d-flex align-items-center justify-content-between mt-3 mb-2">
                <h6 class="mb-0">Navbar Fixed</h6>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="navbar-fixed" onclick="navbarFixed(this)">
                </div>
            </div>

            <hr class="my-2">

            <!-- Light/Dark -->
            <div class="d-flex align-items-center justify-content-between mt-2 mb-2">
                <h6 class="mb-0">Light / Dark</h6>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="dark-mode" onclick="darkMode(this)">
                </div>
            </div>

            <hr class="my-2">

            <!-- Notifications -->
            <h6 class="mb-2">Notifications</h6>
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span>Email</span>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="notif-email" onclick="sendEmail(this)">
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between">
                <span>SMS</span>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="notif-sms" onclick="sendSMS(this)">
                </div>
            </div>
        </div>
    </div>
</div>
