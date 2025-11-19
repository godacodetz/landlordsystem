<aside
 class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3"
    id="sidenav-main"
    style="background-color:#27ccf5;">

    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-white opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
           aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand m-0 d-flex text-wrap align-items-center" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('assets/img/logo-ct.png') }}" class="navbar-brand-img h-100" alt="main_logo">
            <span class="ms-2 font-weight-bold text-white">Tenant-System Oneclickafrica.co.tz</span>
        </a>
    </div>

    <hr class="horizontal light mt-0 mb-2">

    <div class="collapse navbar-collapse w-auto max-height-vh-100" id="sidenav-collapse-main">
        <ul class="navbar-nav">

            {{-- Owner Panel --}}
            @can('isAdmin')
                <li class="nav-item mt-3">
                    <h6 class="ps-4 ms-2 text-uppercase text-xs text-white font-weight-bolder opacity-8">Owner Panel</h6>
                </li>

                {{-- Dashboard --}}
                <li class="nav-item">
                    <a class="nav-link text-white {{ Route::is('dashboard') ? 'active bg-gradient-primary' : '' }}"
                       href="{{ route('admin.dashboard') }}">
                        <i class="material-icons opacity-10 me-2">dashboard</i> Dashboard
                    </a>
                </li>

                {{-- Landlords --}}
                <li class="nav-item">
                    <a class="nav-link text-white d-flex justify-content-between align-items-center"
                       data-bs-toggle="collapse" href="#landlordMenu" role="button"
                       aria-expanded="false" aria-controls="landlordMenu">
                        <div class="d-flex align-items-center">
                            <i class="material-icons opacity-10 me-2">business</i>
                            <span class="nav-link-text ms-1">Landlords</span>
                        </div>
                    </a>
                    <div class="collapse" id="landlordMenu" data-bs-parent="#sidenav-collapse-main">
                        <ul class="nav flex-column ms-4">
                            <li class="nav-item">
                                <a class="nav-link text-white {{ Route::is('admin.landlords.index') ? 'active bg-gradient-primary' : '' }}" 
                                href="{{ route('admin.landlords.index') }}">
                                    <i class="material-icons opacity-10 me-2">list</i> Manage Landlords
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ Route::is('admin.subscriptions.index') ? 'active bg-gradient-primary' : '' }}" 
                                href="{{ route('admin.subscriptions.index') }}">
                                    <i class="material-icons opacity-10 me-2">credit_card</i> Subscriptions
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                
                {{-- Properties Module --}}
                <li class="nav-item">
                    <a class="nav-link text-white d-flex justify-content-between align-items-center"
                    data-bs-toggle="collapse" href="#adminPropertiesMenu" role="button"
                    aria-expanded="false" aria-controls="adminPropertiesMenu">
                    <div class="d-flex align-items-center">
                        <i class="material-icons opacity-10 me-2">apartment</i>
                        <span class="nav-link-text ms-1">Properties</span>
                    </div>
                    <i class="material-icons opacity-10">expand_more</i>
                </a>
                <div class="collapse" id="adminPropertiesMenu" data-bs-parent="#sidenav-collapse-main">
                    <ul class="nav flex-column ms-4">
                        <li class="nav-item">
                            <a class="nav-link text-white {{ Route::is('admin.properties.index') ? 'active bg-gradient-primary' : '' }}"
                            href="{{ route('admin.properties.index') }}">
                            <i class="material-icons opacity-10 me-2">home</i> Manage Properties
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white {{ Route::is('admin.units.index') ? 'active bg-gradient-primary' : '' }}"
                        href="{{ route('admin.units.index') }}">
                        <i class="material-icons opacity-10 me-2">domain</i> Units
                    </a>
                </li>
            </ul>
        </div>
    </li>

                {{-- Plans & Billing --}}
                <li class="nav-item">
                    <a class="nav-link text-white d-flex justify-content-between align-items-center"
                       data-bs-toggle="collapse" href="#plansMenu" role="button"
                       aria-expanded="false" aria-controls="plansMenu">
                        <div class="d-flex align-items-center">
                            <i class="material-icons opacity-10 me-2">payments</i>
                            <span class="nav-link-text ms-1">Plans & Billing</span>
                        </div>
                    </a>
                    <div class="collapse" id="plansMenu" data-bs-parent="#sidenav-collapse-main">
                        <ul class="nav flex-column ms-4">
                            <li class="nav-item">
                                <a class="nav-link text-white {{ Route::is('admin.plans.index') ? 'active bg-gradient-primary' : '' }}" 
                                href="{{ route('admin.plans.index') }}">
                                    <i class="material-icons opacity-10 me-2">layers</i> Plans
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ Route::is('admin.transactions.index') ? 'active bg-gradient-primary' : '' }}" 
                                href="{{ route('admin.transactions.index') }}">
                                    <i class="material-icons opacity-10 me-2">receipt_long</i> Transactions
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                {{-- System Settings --}}
                <li class="nav-item">
                    <a class="nav-link text-white d-flex justify-content-between align-items-center"
                       data-bs-toggle="collapse" href="#settingsMenu" role="button"
                       aria-expanded="false" aria-controls="settingsMenu">
                        <div class="d-flex align-items-center">
                            <i class="material-icons opacity-10 me-2">settings</i>
                            <span class="nav-link-text ms-1">System Settings</span>
                        </div>
                        
                    </a>
                    <div class="collapse" id="settingsMenu" data-bs-parent="#sidenav-collapse-main">
                        <ul class="nav flex-column ms-4">
                            <li class="nav-item">
                                <a class="nav-link text-white {{ Route::is('admin.settings.payment') ? 'active bg-gradient-primary' : '' }}" 
                                href="{{ route('admin.settings.payment') }}">
                                    <i class="material-icons opacity-10 me-2">account_balance</i> Payment Gateways
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ Route::is('admin.settings.sms') ? 'active bg-gradient-primary' : '' }}" 
                                href="{{ route('admin.settings.sms') }}">
                                    <i class="material-icons opacity-10 me-2">sms</i> SMS & Email
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ Route::is('admin.settings.storage') ? 'active bg-gradient-primary' : '' }}" 
                                href="{{ route('admin.settings.storage') }}">
                                    <i class="material-icons opacity-10 me-2">cloud</i> File Storage
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                {{-- Audit & Logs --}}
                <li class="nav-item">
                    <a class="nav-link text-white d-flex justify-content-between align-items-center"
                       data-bs-toggle="collapse" href="#auditMenu" role="button"
                       aria-expanded="false" aria-controls="auditMenu">
                        <div class="d-flex align-items-center">
                            <i class="material-icons opacity-10 me-2">fact_check</i>
                            <span class="nav-link-text ms-1">Audit & Logs</span>
                        </div>
                    </a>
                    <div class="collapse" id="auditMenu" data-bs-parent="#sidenav-collapse-main">
                        <ul class="nav flex-column ms-4">
                            <li class="nav-item">
                                <a class="nav-link text-white {{ request()->is('admin/audit-logs*') ? 'active' : '' }}"
                                   href="{{ route('admin.audit.logs') }}">
                                    <i class="material-icons opacity-10 me-2">assignment</i> Audit Logs
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ request()->is('admin/setting-logs*') ? 'active' : '' }}"
                                   href="{{ route('admin.setting.logs') }}">
                                    <i class="material-icons opacity-10 me-2">bug_report</i> System Logs
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                {{-- Support --}}
                <li class="nav-item">
                    <a class="nav-link text-white d-flex justify-content-between align-items-center"
                       data-bs-toggle="collapse" href="#supportMenu" role="button"
                       aria-expanded="false" aria-controls="supportMenu">
                        <div class="d-flex align-items-center">
                            <i class="material-icons opacity-10 me-2">support_agent</i>
                            <span class="nav-link-text ms-1">Support</span>
                        </div>
                        
                    </a>
                    <div class="collapse" id="supportMenu" data-bs-parent="#sidenav-collapse-main">
                        <ul class="nav flex-column ms-4">
                            <li class="nav-item">
                                <a class="nav-link text-white {{ Route::is('admin.support.index') ? 'active bg-gradient-primary' : '' }}" 
                                href="{{ route('admin.support.index') }}">
                                    <i class="material-icons opacity-10 me-2">help</i> Support Tickets
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white" href="#">
                                    <i class="material-icons opacity-10 me-2">update</i> Release Notes
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            @endcan



            {{-- Landlord Panel --}}
            @can('isLandlord')
                <li class="nav-item mt-3">
                    <h6 class="ps-4 ms-2 text-uppercase text-xs text-white font-weight-bolder opacity-8">Landlord Panel</h6>
                </li>

                {{-- Dashboard --}}
                <li class="nav-item">
                    <a class="nav-link text-white {{ Route::is('landlord.dashboard') ? 'active bg-gradient-primary' : '' }}"
                       href="{{ route('landlord.dashboard') }}">
                        <i class="material-icons opacity-10 me-2">dashboard</i> Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#manageUsersMenu" role="button" aria-expanded="false" aria-controls="manageUsersMenu">
                        <div class="d-flex align-items-center">
                            <i class="material-icons opacity-10 me-2">people</i>
                            <span class="nav-link-text ms-1">Manage Users</span>
                         </div>
                    </a>
                    <div class="collapse" id="manageUsersMenu" data-bs-parent="#sidenav-collapse-main">
                        <ul class="nav flex-column ms-4">
                            <li class="nav-item">
                               <a class="nav-link text-white {{ Route::is('landlord.users.index') ? 'active bg-gradient-primary' : '' }}"
                                href="{{ route('landlord.users.index') }}">
                                   <i class="material-icons opacity-10 me-2">person</i> Users
                                </a>
                             </li>
                             
                         </ul>
                    </div>          
                </li>

                {{-- Properties --}}
                <li class="nav-item">
                    <a class="nav-link text-white d-flex justify-content-between align-items-center"
                       data-bs-toggle="collapse" href="#propertiesMenu" role="button"
                       aria-expanded="false" aria-controls="propertiesMenu">
                        <div class="d-flex align-items-center">
                            <i class="material-icons opacity-10 me-2">apartment</i>
                            <span class="nav-link-text ms-1">Properties</span>
                        </div>
                        
                    </a>
                    <div class="collapse" id="propertiesMenu" data-bs-parent="#sidenav-collapse-main">
                        <ul class="nav flex-column ms-4">
                            <li class="nav-item">
                                <a class="nav-link text-white {{ Route::is('landlord.properties.index') ? 'active bg-gradient-primary' : '' }}"
                                 href="{{ route('landlord.properties.index') }}">
                                    <i class="material-icons opacity-10 me-2">home</i> Manage Properties
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ Route::is('landlord.units.index') ? 'active bg-gradient-primary' : '' }}" 
                                href="{{ route('landlord.units.index') }}">
                                    <i class="material-icons opacity-10 me-2">domain</i> Units
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ Route::is('landlord.documents.index') ? 'active bg-gradient-primary' : '' }}"
                                 href="{{ route('landlord.documents.index') }}">
                                    <i class="material-icons opacity-10 me-2">description</i> Documents
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>



                {{-- Tenants --}}
                <li class="nav-item">
                    <a class="nav-link text-white d-flex justify-content-between align-items-center"
                       data-bs-toggle="collapse" href="#tenantsMenu" role="button"
                       aria-expanded="false" aria-controls="tenantsMenu">
                        <div class="d-flex align-items-center">
                            <i class="material-icons opacity-10 me-2">people</i>
                            <span class="nav-link-text ms-1">Tenants</span>
                        </div>
                        
                    </a>
                    <div class="collapse" id="tenantsMenu" data-bs-parent="#sidenav-collapse-main">
                        <ul class="nav flex-column ms-4">
                            <li class="nav-item">
                                <a class="nav-link text-white {{ Route::is('landlord.tenants.index') ? 'active bg-gradient-primary' : '' }}" 
                                href="{{ route('landlord.tenants.index') }}">
                                    <i class="material-icons opacity-10 me-2">group</i> Manage Tenants
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ Route::is('landlord.leases.index') ? 'active bg-gradient-primary' : '' }}"
                                 href="{{ route('landlord.leases.index') }}">
                                    <i class="material-icons opacity-10 me-2">assignment</i> Leases / Contracts
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                {{-- Invoices & Payments --}}
                <li class="nav-item">
                    <a class="nav-link text-white d-flex justify-content-between align-items-center"
                       data-bs-toggle="collapse" href="#billingMenu" role="button"
                       aria-expanded="false" aria-controls="billingMenu">
                        <div class="d-flex align-items-center">
                            <i class="material-icons opacity-10 me-2">receipt</i>
                            <span class="nav-link-text ms-1">Invoices & Payments</span>
                        </div>
                        
                    </a>
                    <div class="collapse" id="billingMenu" data-bs-parent="#sidenav-collapse-main">
                        <ul class="nav flex-column ms-4">
                            <li class="nav-item">
                                <a class="nav-link text-white {{ Route::is('landlord.leases.index') ? 'active bg-gradient-primary' : '' }}" 
                                href="{{ route('landlord.invoices.index') }}">
                                    <i class="material-icons opacity-10 me-2">receipt_long</i> Invoices
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ Route::is('landlord.payments.index') ? 'active bg-gradient-primary' : '' }}"
                                href="{{ route('landlord.payments.index') }}">
                                    <i class="material-icons opacity-10 me-2">payments</i> Payments
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ Route::is('landlord.expensess.index') ? 'active bg-gradient-primary' : '' }}"
                                 href="{{ route('landlord.expenses.index') }}">
                                    <i class="material-icons opacity-10 me-2">money_off</i> Expenses
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                {{-- Maintenance --}}
                <li class="nav-item">
                    <a class="nav-link text-white {{ Route::is('landlord.maintenance.index') ? 'active bg-gradient-primary' : '' }}"
                     href="{{ route('landlord.maintenance.index') }}">
                        <i class="material-icons opacity-10 me-2">build</i> Maintenance
                    </a>
                </li>

                {{-- Reports Dropdown --}}
                <li class="nav-item">
                    <a class="nav-link text-white d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#reportsMenu" role="button" aria-expanded="false" aria-controls="reportsMenu">
                        <div class="d-flex align-items-center">
                            <i class="material-icons opacity-10 me-2">bar_chart</i>
                            <span class="nav-link-text ms-1">Reports</span>
                        </div>
                    </a>
                    <div class="collapse" id="reportsMenu" data-bs-parent="#sidenav-collapse-main">
                        <ul class="nav flex-column ms-4">
                            <li class="nav-item">
                                <a class="nav-link text-white {{ Route::is('landlord.financial.index') ? 'active bg-gradient-primary' : '' }}" href="{{ route('landlord.financial.index') }}">
                                    <i class="material-icons opacity-10 me-2">attach_money</i> Financial Report
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ Route::is('landlord.properties.index') ? 'active bg-gradient-primary' : '' }}" href="{{ route('landlord.properties.index') }}">
                                    <i class="material-icons opacity-10 me-2">apartment</i> Property Report
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ Route::is('landlord.units.index') ? 'active bg-gradient-primary' : '' }}"  href="{{ route('landlord.units.index') }}">
                                    <i class="material-icons opacity-10 me-2">domain</i> Unit Report
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white {{ Route::is('landlord.expenses.index') ? 'active bg-gradient-primary' : '' }}" href="{{ route('landlord.expenses.index') }}">
                                    <i class="material-icons opacity-10 me-2">money_off</i> Expense Report
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-white" href="">
                                    <i class="material-icons opacity-10 me-2">system_update_alt</i> System Recharge
                                </a>
                            </li>
                        </ul>
                    </div>
                    {{-- Settings --}}
                    <li class="nav-item">
                        <a class="nav-link text-white" href="">
                            <i class="material-icons opacity-10 me-2">settings</i> Settings
                        </a>
                    </li>
                    @endcan

                    {{-- Manager Panel --}}
                    @can('isManager')
                    <li class="nav-item mt-3">
                        <h6 class="ps-4 ms-2 text-uppercase text-xs text-white font-weight-bolder opacity-8"> 
                            Manager Panel

                        </h6>
                    </li>
                    {{-- Dashboard (moja kwa moja bila submenu) --}}
                    <li class="nav-item">
                        <a class="nav-link text-white {{ Route::is('manager.dashboard') ? 'active bg-gradient-primary' : '' }}" href="{{ route('manager.dashboard') }}">
                            <i class="material-icons opacity-10 me-2">dashboard</i> Dashboard
                        </a>
                    </li>
                    {{-- Properties --}}
                    <li class="nav-item">
                        <a class="nav-link text-white d-flex justify-content-between align-items-center {{ Route::is('manager.properties.*') || Route::is('manager.units.*') ? 'active bg-gradient-primary' : '' }}"  data-bs-toggle="collapse" href="#propertiesMenu" role="button" aria-expanded="false" aria-controls="propertiesMenu">
                            <span>
                                <i class="material-icons opacity-10 me-2">apartment</i> Properties
                            </span>
                            <i class="material-icons opacity-10">expand_more</i>
                        </a>
                        <div class="collapse ps-4 {{ Route::is('manager.properties.*') || Route::is('manager.units.*') ? 'show' : '' }}" id="propertiesMenu">
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link text-white {{ Route::is('manager.properties.index') ? 'active bg-gradient-primary' : '' }}"  href="{{ route('manager.properties.index') }}">
                                        <i class="material-icons opacity-10 me-2">home_work</i> All Properties
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white {{ Route::is('manager.units.index') ? 'active bg-gradient-primary' : '' }}"  href="{{ route('manager.units.index') }}">
                                        <i class="material-icons opacity-10 me-2">view_module</i> Units
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    {{-- Tenants --}}
                    <li class="nav-item">
                        <a class="nav-link text-white d-flex justify-content-between align-items-center {{ Route::is('manager.tenants.*') ? 'active bg-gradient-primary' : '' }}"  data-bs-toggle="collapse" href="#tenantsMenu" role="button" aria-expanded="false" aria-controls="tenantsMenu">
                            <span>
                                <i class="material-icons opacity-10 me-2">group</i> Tenants
                            </span>
                            <i class="material-icons opacity-10">expand_more</i>
                        </a>
                        <div class="collapse ps-4 {{ Route::is('manager.tenants.*') ? 'show' : '' }}" id="tenantsMenu">
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link text-white {{ Route::is('manager.tenants.index') ? 'active bg-gradient-primary' : '' }}" href="{{ route('manager.tenants.index') }}"> 
                                        <i class="bi bi-list-check me-2"></i> View All Tenants
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white {{ Route::is('manager.tenants.create') ? 'active bg-gradient-primary' : '' }}" href="{{ route('manager.tenants.create') }}">
                                        <i class="bi bi-plus-circle me-2"></i> Add New Tenant
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white {{ Route::is('manager.tenants.inactive') ? 'active bg-gradient-primary' : '' }}" href="{{ route('manager.tenants.inactive') }}">
                                        <i class="bi bi-person-x me-2"></i> Inactive Tenants
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white" href="">
                                        <i class="bi bi-house-door me-2"></i> Manage Tenant Units
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    
                    {{-- Invoices --}}
                    <li class="nav-item">
                        <a class="nav-link text-white d-flex justify-content-between align-items-center {{ Route::is('manager.invoices.*') ? 'active bg-gradient-primary' : '' }}" data-bs-toggle="collapse" href="#invoicesMenu" role="button" aria-expanded="false" aria-controls="invoicesMenu"> 
                            <span>
                                <i class="material-icons opacity-10 me-2">receipt_long</i> Invoices
                            </span>
                            <i class="material-icons opacity-10">expand_more</i>
                        </a>
                        <div class="collapse ps-4 {{ Route::is('manager.invoices.*') ? 'show' : '' }}" id="invoicesMenu">
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link text-white {{ Route::is('manager.invoices.unpaid') ? 'active bg-gradient-primary' : '' }}" href="{{ route('manager.invoices.unpaid') }}"> 
                                        <i class="bi bi-x-circle me-2"></i> Unpaid
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white {{ Route::is('manager.invoices.paid') ? 'active bg-gradient-primary' : '' }}" href="{{ route('manager.invoices.paid') }}">
                                        <i class="bi bi-check-circle me-2"></i>  Paid
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white {{ Route::is('manager.invoices.partial') ? 'active bg-gradient-primary' : '' }}" href="{{ route('manager.invoices.partial') }}">
                                        <i class="bi bi-circle-half me-2"></i> Partially Paid
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    {{-- Payments --}}
                    <li class="nav-item">
                        <a class="nav-link text-white d-flex justify-content-between align-items-center {{ Route::is('manager.payments.*') ? 'active bg-gradient-primary' : '' }}" data-bs-toggle="collapse" href="#paymentsMenu" role="button" aria-expanded="false" aria-controls="paymentsMenu">
                            <span><i class="material-icons opacity-10 me-2">payments</i> Payments</span>
                            <i class="material-icons opacity-10">expand_more</i>
                        </a>
                        <div class="collapse ps-4 {{ Route::is('manager.payments.*') ? 'show' : '' }}" id="paymentsMenu">
                             <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link text-white {{ Route::is('manager.payments.complete') ? 'active bg-gradient-primary' : '' }}" href="{{ route('manager.payments.complete') }}">
                                        <i class="bi bi-check-circle me-2"></i>  Complete
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white {{ Route::is('manager.payments.incomplete') ? 'active bg-gradient-primary' : '' }}" href="{{ route('manager.payments.incomplete') }}"> 
                                        <i class="bi bi-exclamation-circle me-2"></i>Incomplete
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white {{ Route::is('manager.payments.expenses') ? 'active bg-gradient-primary' : '' }}"  href="{{ route('manager.payments.expenses') }}">
                                        <i class="bi bi-cash-stack me-2"></i> Paid Out / Expenses
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    
                    {{-- Reports --}}
                    <li class="nav-item">
                        <a class="nav-link text-white d-flex justify-content-between align-items-center {{ Route::is('manager.reports.*') ? 'active bg-gradient-primary' : '' }}"  data-bs-toggle="collapse" href="#reportsMenu" role="button" aria-expanded="false" aria-controls="reportsMenu">
                            <span><i class="material-icons opacity-10 me-2">bar_chart</i> Reports</span>
                            <i class="material-icons opacity-10">expand_more</i>
                        </a>
                        <div class="collapse ps-4 {{ Route::is('manager.reports.*') ? 'show' : '' }}" id="reportsMenu">
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link text-white {{ Route::is('manager.reports.financial') ? 'active bg-gradient-primary' : '' }}" href="{{ route('manager.reports.financial') }}">
                                        <i class="material-icons opacity-10 me-2">analytics</i> Financial Report
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white {{ Route::is('manager.reports.tenants') ? 'active bg-gradient-primary' : '' }}" href="{{ route('manager.reports.tenants') }}">
                                        <i class="material-icons opacity-10 me-2">groups</i> Tenants Report
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white {{ Route::is('manager.reports.properties') ? 'active bg-gradient-primary' : '' }}" href="{{ route('manager.reports.properties') }}">
                                        <i class="material-icons opacity-10 me-2">apartment</i> Properties Report
                                    </a>
                                </li>
                                {{-- ongeza zingine hapa --}}
                            </ul>
                        </div>
                    </li>
                    @endcan




                    {{-- Cashier Panel --}}
                    @can('isCashier')
                    <li class="nav-item mt-3">
                        <h6 class="ps-4 ms-2 text-uppercase text-xs text-white font-weight-bolder opacity-8">Cashier Panel</h6>
                    </li>
                    {{-- Dashboard --}}
                    <li class="nav-item">
                        <a class="nav-link text-white {{ Route::is('cashier.dashboard') ? 'active bg-gradient-primary' : '' }}"  href="{{ route('cashier.dashboard') }}">
                            <i class="material-icons opacity-10 me-2">dashboard</i>Dashboard
                        </a>
                    </li>
                    {{-- Payments (dropdown) --}}
                    <li class="nav-item">
                        <a class="nav-link text-white d-flex align-items-center" data-bs-toggle="collapse" href="#paymentsMenu" role="button" aria-expanded="false" aria-controls="paymentsMenu">
                            <i class="material-icons opacity-10 me-2">payments</i> Payments
                            <i class="material-icons ms-auto">expand_more</i>
                        </a>
                        <div class="collapse {{ Route::is('cashier.payments.*') ? 'show' : '' }}" id="paymentsMenu" data-bs-parent="#sidebarNav">
                            <ul class="nav flex-column ms-4">
                                <li class="nav-item">
                                    <a class="nav-link text-white {{ Route::is('cashier.payments.index') ? 'active bg-gradient-primary' : '' }}" href="{{ route('cashier.payments.index') }}">
                                        <i class="material-icons opacity-10 me-2">list</i> All Payments
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    
                    {{-- Invoices (dropdown) --}}
                    <li class="nav-item">
                        <a class="nav-link text-white d-flex align-items-center" data-bs-toggle="collapse" href="#invoicesMenu" role="button" aria-expanded="false" aria-controls="invoicesMenu">
                            <i class="material-icons opacity-10 me-2">receipt_long</i> Invoices
                            <i class="material-icons ms-auto">expand_more</i>
                        </a>
                        <div class="collapse {{ Route::is('cashier.invoices.*') ? 'show' : '' }}" id="invoicesMenu" data-bs-parent="#sidebarNav">
                            <ul class="nav flex-column ms-4">
                                <li class="nav-item">
                                    <a class="nav-link text-white {{ Route::is('cashier.invoices.index') ? 'active bg-gradient-primary' : '' }}" href="{{ route('cashier.invoices.index') }}">
                                        <i class="material-icons opacity-10 me-2">list</i> All Invoices
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    {{-- Tenants (dropdown) --}}
                    <li class="nav-item">
                        <a class="nav-link text-white d-flex align-items-center" data-bs-toggle="collapse" href="#tenantsMenu" role="button" aria-expanded="false" aria-controls="tenantsMenu">
                            <i class="material-icons opacity-10 me-2">people</i> Tenants
                            <i class="material-icons ms-auto">expand_more</i>
                        </a>
                        <div class="collapse {{ Route::is('cashier.tenants.*') ? 'show' : '' }}" id="tenantsMenu" data-bs-parent="#sidebarNav">
                            <ul class="nav flex-column ms-4">
                                <li class="nav-item">
                                    <a class="nav-link text-white {{ Route::is('cashier.tenants.index') ? 'active bg-gradient-primary' : '' }}" href="{{ route('cashier.tenants.index') }}">
                                        <i class="material-icons opacity-10 me-2">list</i> All Tenants
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>


                    {{-- Reports (dropdown) --}}
                    <li class="nav-item">
                        <a class="nav-link text-white d-flex align-items-center" data-bs-toggle="collapse" href="#reportsMenu" role="button" aria-expanded="false" aria-controls="reportsMenu">
                            <i class="material-icons opacity-10 me-2">bar_chart</i> Reports
                            <i class="material-icons ms-auto">expand_more</i>
                        </a>
                        <div class="collapse {{ Route::is('cashier.reports.*') ? 'show' : '' }}" id="reportsMenu" data-bs-parent="#sidebarNav">
                            <ul class="nav flex-column ms-4">
                                <li class="nav-item">
                                    <a class="nav-link text-white {{ Route::is('cashier.reports.index') ? 'active bg-gradient-primary' : '' }}" href="{{ route('cashier.reports.index') }}">
                                        <i class="material-icons opacity-10 me-2">list</i> All Reports
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white {{ Route::is('cashier.report.cashier_expenses') ? 'active bg-gradient-primary' : '' }}" href="{{ route('cashier.report.cashier_expenses') }}">
                                        <i class="material-icons opacity-10 me-2">money_off</i> Expenses Report
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    
                    
                    @endcan


                    {{-- Tenant Panel --}}
                    @can('isTenant')
                    <li class="nav-item mt-3">
                        <h6 class="ps-4 ms-2 text-uppercase text-xs text-white font-weight-bolder opacity-8">Tenant Panel</h6>
                    </li>
                    
                    {{-- Dashboard --}}
                    <li class="nav-item">
                        <a class="nav-link text-white {{ Route::is('tenant.dashboard') ? 'active bg-gradient-primary' : '' }}"  href="{{ route('tenant.dashboard') }}">
                            <i class="material-icons opacity-10 me-2">dashboard</i>
                            <span class="nav-link-text">Dashboard</span>
                        </a>
                    </li>
                    
                    {{-- My Lease Dropdown --}}
                    <li class="nav-item">
                        <a class="nav-link text-white d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#tenantLeaseMenu" role="button" aria-expanded="{{ Route::is('tenant.leases.index') || Route::is('tenant.leases.expired') ? 'true' : 'false' }}"  aria-controls="tenantLeaseMenu">
                            <div class="d-flex align-items-center">
                                <i class="material-icons opacity-10 me-2">assignment</i>
                                <span class="nav-link-text">My Lease</span>
                            </div>
                            <i class="material-icons opacity-10">expand_more</i>
                        </a>
                            <div class="collapse {{ Route::is('tenant.leases.index') || Route::is('tenant.leases.expired') ? 'show' : '' }}"  id="tenantLeaseMenu" data-bs-parent="#sidenav-collapse-main">
                                <ul class="nav flex-column ms-4">
                                    <li class="nav-item">
                                        <a class="nav-link text-white {{ Route::is('tenant.leases.index') ? 'active bg-gradient-primary' : '' }}" href="{{ route('tenant.leases.index') }}">
                                            <i class="material-icons opacity-10 me-2">check_circle</i> Active Lease
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link text-white {{ Route::is('tenant.leases.expired') ? 'active bg-gradient-primary' : '' }}"  href="{{ route('tenant.leases.expired') }}">
                                            <i class="material-icons opacity-10 me-2">cancel</i> Archieve $leases
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link text-white {{ Route::is('tenant.documents.index') ? 'active bg-gradient-primary' : '' }}" href="{{ route('tenant.documents.index') }}">
                                            <i class="material-icons opacity-10 me-2">description</i> Generate Lease
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        
                        {{-- Invoices & Payments Dropdown --}}
                        <li class="nav-item">
                            <a class="nav-link text-white d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#tenantBillingMenu" role="button" aria-expanded="{{ Route::is('tenant.invoices.index') || Route::is('tenant.payments.index') ? 'true' : 'false' }}" aria-controls="tenantBillingMenu">
                                <div class="d-flex align-items-center">
                                    <i class="material-icons opacity-10 me-2">receipt</i>
                                    <span class="nav-link-text">Invoices & Payments</span>
                                </div>
                                <i class="material-icons opacity-10">expand_more</i>
                            </a>
                            <div class="collapse {{ Route::is('tenant.invoices.index') || Route::is('tenant.payments.index') ? 'show' : '' }}"  id="tenantBillingMenu" data-bs-parent="#sidenav-collapse-main">
                                <ul class="nav flex-column ms-4">
                                    <li class="nav-item">
                                        <a class="nav-link text-white {{ Route::is('tenant.invoices.index') ? 'active bg-gradient-primary' : '' }}" href="{{ route('tenant.invoices.index') }}">
                                            <i class="material-icons opacity-10 me-2">receipt_long</i> Invoices
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link text-white {{ Route::is('tenant.payments.index') ? 'active bg-gradient-primary' : '' }}" href="{{ route('tenant.payments.index') }}">
                                            <i class="material-icons opacity-10 me-2">payments</i> Payments
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        
                        
                        {{-- Maintenance Requests --}}
                         <li class="nav-item">
                            <a class="nav-link text-white {{ Route::is('tenant.maintenance.index') ? 'active bg-gradient-primary' : '' }}"  href="{{ route('tenant.maintenance.index') }}">
                                <i class="material-icons opacity-10 me-2">build</i>
                                <span class="nav-link-text">Maintenance Requests</span>
                            </a>
                        </li>
                        
                        
                        {{-- Messages --}}
                        <li class="nav-item">
                            <a class="nav-link text-white {{ Route::is('tenant.messages.index') ? 'active bg-gradient-primary' : '' }}" href="{{ route('tenant.messages.index') }}">
                                <i class="material-icons opacity-10 me-2">chat</i>
                                <span class="nav-link-text">Messages</span>
                            </a>
                        </li>
                        
                        
                        @endcan
                        {{-- Profile --}}
                        <li class="nav-item">
                            <a class="nav-link text-white {{ Route::is('profile.index') ? 'active bg-gradient-primary' : '' }}" href="{{ route('profile.index') }}">
                                <i class="material-icons opacity-10 me-2">person</i>
                                <span class="nav-link-text">Profile</span>
                            </a>
                        </li>
                        {{-- Logout --}}
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{ route('logout') }}">
                                <i class="material-icons opacity-10 me-2">logout</i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
    <style>
    /* Rangi na uzito wa maandishi kwa sidenav */
    #sidenav-main,
    #sidenav-main .nav-link,
    #sidenav-main .nav-link i,
    #sidenav-main .navbar-brand,
    #sidenav-main h6,
    #sidenav-main .nav-link-text {
        color: #fff !important;       /* maandiko yote yawe meupe */
        font-weight: 600 !important;  /* yawe bold kidogo */
    }

    /* active nav */
    #sidenav-main .nav-link.active,
    #sidenav-main .nav-link.active i {
        background-color: rgba(255,255,255,0.15) !important; /* background ya active */
        color: #fff !important;
    }

    /* divider line */
    #sidenav-main hr {
        border-color: rgba(255,255,255,0.3);
    }
</style>

</aside>

