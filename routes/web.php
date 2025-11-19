<?php

use Illuminate\Support\Facades\Route;
use App\Http\Livewire\Auth\ForgotPassword;
use App\Http\Livewire\Auth\Login;
use App\Http\Livewire\Auth\Register;
use App\Http\Livewire\Auth\ResetPassword;
use App\Http\Livewire\Billing;
use App\Http\Livewire\Dashboard;
use App\Http\Livewire\ExampleLaravel\UserManagement;
use App\Http\Livewire\ExampleLaravel\UserProfile;
use App\Http\Livewire\Notifications;
use App\Http\Livewire\Profile;
use App\Http\Livewire\RTL;
use App\Http\Livewire\StaticSignIn;
use App\Http\Livewire\StaticSignUp;
use App\Http\Livewire\Tables;
use App\Http\Livewire\VirtualReality;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LandlordController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\SupportController;
use App\Http\Controllers\Tenant\TenantDashboardController;
use App\Http\Controllers\Landlord\PropertyController;
use App\Http\Controllers\Landlord\UnitController;
use App\Http\Controllers\Landlord\DocumentController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Tenant\InvoiceController;
use App\Http\Controllers\MaintenanceRequestController;
use App\Http\Controllers\TenantDocumentController;
use App\Http\Controllers\TenantMessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Landlord\ExpenseController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\FinancialReportController;
use App\Http\Controllers\Landlord\LandlordInvoiceController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\Manager\ManagerPropertyController;
use App\Http\Controllers\Manager\ManagerTenantController;
use App\Http\Controllers\Manager\LeaseController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\CashierPaymentController;
use App\Http\Controllers\AdminPropertyController;
use App\Http\Controllers\AdminUnitController;
use App\Http\Controllers\Manager\PaymentsController;
use App\Http\Controllers\ManagerUnitController;
use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Http\Controllers\LeaseViewController;
use App\Http\Controllers\ManagerReportController;
use App\Http\Controllers\Admin\AdminConfigController;
use App\Http\Controllers\TenantMaintenanceController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect homepage to sign-in
Route::get('/', function() {
    return redirect()->route('login');
});

Route::get('/login', function() {
    return view('livewire.auth.login');
})->name('login');

Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'store'])->name('login.store');

Route::get('/login', Login::class)->name('login');

Route::get('/dashboard', function () {
    return view('dashboard'); // tengeneza dashboard.blade.php
})->middleware('auth');

// ======================

Route::get('/dashboard', function () {
    $user = auth()->user();

    if (!$user) {
    return redirect()->route('login');
}

switch ($user->role) {
    case 'admin':
        return redirect()->route('admin.dashboard');
    case 'landlord':
        return redirect()->route('landlord.dashboard');
    case 'tenant':
        return redirect()->route('tenant.dashboard');
    case 'manager':
        return redirect()->route('manager.dashboard');
    case 'cashier':
        return redirect()->route('cashier.dashboard');
    default:
        abort(403, 'Unauthorized');
}

})->middleware('auth')->name('dashboard');

// ======================

// Admin routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    // Manage Landlords
    Route::get('/admin/landlords', [AdminController::class, 'landlords'])->name('admin.landlords.index');
    Route::get('/admin/landlords/create', [AdminController::class, 'createLandlord'])->name('admin.landlords.create');
    Route::post('/admin/landlords', [AdminController::class, 'storeLandlord'])->name('admin.landlords.store');
    Route::get('/admin/landlords/{id}/edit', [AdminController::class, 'editLandlord'])->name('admin.landlords.edit');
    Route::put('/admin/landlords/{id}', [AdminController::class, 'updateLandlord'])->name('admin.landlords.update');
    Route::delete('/admin/landlords/{id}', [AdminController::class, 'destroyLandlord'])->name('admin.landlords.destroy');
    Route::post('/admin/landlords/{id}/generate-code', [AdminController::class, 'generateCode'])
    ->name('admin.landlords.generate-code');
    Route::post('/admin/landlords/{id}/reveal-code', [AdminController::class, 'revealCode'])
     ->name('admin.landlords.reveal-code');

    //Route::post('/landlords/{id}/generate-code', [LandlordController::class, 'generateCode'])
     //->name('landlords.generateCode');


    // Subscription 
    Route::get('/admin/subscriptions', [AdminController::class, 'subscriptions'])->name('admin.subscriptions.index');
    Route::get('/admin/subscriptions/{id}', [AdminController::class, 'showSubscription'])->name('admin.subscriptions.show');
    


    // Plans and Transaction
    // Plans
    Route::get('/admin/plans', [PlanController::class, 'index'])->name('admin.plans.index');
    Route::get('/admin/plans/create', [PlanController::class, 'create'])->name('admin.plans.create');
    Route::post('/admin/plans', [PlanController::class, 'store'])->name('admin.plans.store');
    Route::get('/admin/plans/{id}/edit', [PlanController::class, 'edit'])->name('admin.plans.edit');
    Route::put('/admin/plans/{id}', [PlanController::class, 'update'])->name('admin.plans.update');
    Route::delete('/admin/plans/{id}', [PlanController::class, 'destroy'])->name('admin.plans.destroy');

    // Transactions
    Route::get('/admin/transactions', [TransactionController::class, 'index'])->name('admin.transactions.index');
    Route::get('/admin/transactions', [TransactionController::class,'index'])->name('admin.transactions.index');
    Route::post('/admin/transactions', [TransactionController::class,'store'])->name('admin.transactions.store');
    Route::put('/admin/transactions/{id}', [TransactionController::class,'update'])->name('admin.transactions.update');
    Route::delete('/admin/transactions/{id}', [TransactionController::class,'destroy'])->name('admin.transactions.destroy');

    // System settings
    Route::get('/payment-gateways', [\App\Http\Controllers\Admin\SettingsController::class, 'paymentGateways'])->name('admin.settings.payment');
    Route::post('/payment-gateways', [\App\Http\Controllers\Admin\SettingsController::class, 'updatePaymentGateways']);

    Route::get('/sms-email', [\App\Http\Controllers\Admin\SettingsController::class, 'smsEmail'])->name('admin.settings.sms');
    Route::post('/sms-email', [\App\Http\Controllers\Admin\SettingsController::class, 'updateSmsEmail']);

    Route::get('/file-storage', [\App\Http\Controllers\Admin\SettingsController::class, 'fileStorage'])->name('admin.settings.storage');
    Route::post('/file-storage', [\App\Http\Controllers\Admin\SettingsController::class, 'updateFileStorage']);
    
    //   Audiet and login 
    Route::get('audit-logs', [App\Http\Controllers\Admin\AuditController::class, 'auditLogs'])->name('admin.audit.logs');
    Route::get('setting-logs', [App\Http\Controllers\Admin\AuditController::class, 'settingLogs'])->name('admin.setting.logs');

    // support 
    Route::get('/support', [SupportController::class, 'index'])->name('support.index');
    Route::get('/support/{ticket}', [SupportController::class, 'show'])->name('support.show');
    Route::post('/support/{ticket}/reply', [SupportController::class, 'reply'])->name('support.reply');
    Route::post('/support/{ticket}/close', [SupportController::class, 'close'])->name('support.close');
     // New/Add ticket
    Route::post('support/store', [SupportController::class, 'store'])->name('admin.support.store');

    // Edit ticket
    Route::post('/admin/support/update/{id}', [SupportController::class, 'update'])->name('admin.support.update');


    Route::get('/settings', [SettingsController::class, 'index'])->name('admin.settings.index');
    Route::get('/settings/{id}/edit', [SettingsController::class, 'edit'])->name('admin.settings.edit');
    Route::put('/settings/{id}', [SettingsController::class, 'update'])->name('admin.settings.update');

    Route::resource('admin/properties', AdminPropertyController::class)->names(['index' => 'admin.properties.index',
                                                                                'create' => 'admin.properties.create',
                                                                                'store' => 'admin.properties.store',
                                                                                'show' => 'admin.properties.show',
                                                                                'edit' => 'admin.properties.edit',
                                                                                'update' => 'admin.properties.update',
                                                                                'destroy' => 'admin.properties.destroy',

   ]);
   Route::get('/admin/landlords/{landlord}/properties', [AdminPropertyController::class, 'getByLandlord']);

   
    Route::resource('admin/units', AdminUnitController::class)->names([ 'index' => 'admin.units.index', 
                                                                        'create' => 'admin.units.create',
                                                                        'store' => 'admin.units.store',
                                                                        'show' => 'admin.units.show',
                                                                        'edit' => 'admin.units.edit',
                                                                        'update' => 'admin.units.update',
                                                                        'destroy' => 'admin.units.destroy',
    ]);


   
});




// Support Tickets
Route::prefix('admin/support')->name('admin.support.')->group(function () {
    Route::get('/', [SupportController::class, 'index'])->name('index');
    Route::get('/{ticket}', [SupportController::class, 'show'])->name('show');
    Route::post('/{ticket}/reply', [SupportController::class, 'reply'])->name('reply');
    Route::post('/{ticket}/close', [SupportController::class, 'close'])->name('close');
});
Route::middleware(['auth', 'role:landlord'])->group(function () {
    Route::get('/units-by-property', [UnitController::class, 'getUnitsByProperty'])
        ->name('get.units.by.property');
});

Route::prefix('admin/config')->middleware('auth')->group(function() {
    Route::get('/', [AdminConfigController::class, 'index'])->name('admin.config.index');
    Route::get('/create', [AdminConfigController::class, 'create'])->name('admin.config.create');
    Route::post('/store', [AdminConfigController::class, 'store'])->name('admin.config.store');
    Route::get('/{id}/edit', [AdminConfigController::class, 'edit'])->name('admin.config.edit');
    Route::post('/{id}/update', [AdminConfigController::class, 'update'])->name('admin.config.update');
    Route::post('/{id}/toggle-status', [AdminConfigController::class, 'toggleStatus'])->name('admin.config.toggle');
    Route::delete('/{id}/delete', [AdminConfigController::class, 'destroy'])->name('admin.config.delete');
    Route::post('/{id}/restore', [AdminConfigController::class, 'restore'])->name('admin.config.restore');
    Route::post('/{id}/subscription', [AdminConfigController::class, 'setSubscriptionDuration'])->name('admin.config.subscription');
});


// Landlord routes
Route::middleware(['auth', 'role:landlord'])->prefix('landlord')->name('landlord.')->group(function () {

        // Dashboard
        Route::get('/dashboard', [LandlordController::class, 'index'])->name('dashboard');

        // Users CRUD
        Route::resource('users', \App\Http\Controllers\Landlord\UserController::class);

        // Roles (optional)
        Route::get('roles', [\App\Http\Controllers\Landlord\RoleController::class, 'index'])->name('roles.index');

        // Invoices
        Route::resource('invoices', LandlordInvoiceController::class)->only([
            'index', 'create', 'store', 'show', 'edit', 'update', 'destroy','restore'
        ]);
       
        // Extra route kwa AJAX fetch units za property
       // Route::get('/units-by-property', [UnitController::class, 'getUnitsByProperty'])->name('get.units.by.property');
        Route::get('invoices/{invoice}/print', [LandlordInvoiceController::class, 'print'])->name('invoices.print');
        Route::delete('invoices/{invoice}', [LandlordInvoiceController::class, 'destroy'])->name('invoices.destroy');
        Route::patch('invoices/{id}/restore', [LandlordInvoiceController::class, 'restore'])->name('invoices.restore');

        
        // Settings
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [SettingsController::class, 'index'])->name('index');
            Route::get('/payment', [SettingsController::class, 'payment'])->name('payment');
            Route::post('/payment', [SettingsController::class, 'updatePaymentGateways'])->name('payment.update');
            Route::post('/sms-email', [SettingsController::class, 'updateSmsEmail'])->name('sms-email.update');
            Route::post('/storage', [SettingsController::class, 'updateStorage'])->name('storage.update');
        });
        // Tenant CSV Import
        Route::post('/tenants/import/csv', [\App\Http\Controllers\Landlord\TenantController::class, 'importCsv'])
            ->name('tenants.import.csv');
        
        // ✅ Tenant CSV Export
        Route::get('/tenants/export/csv', [\App\Http\Controllers\Landlord\TenantController::class, 'exportCsv'])
           ->name('tenants.export.csv');
        Route::post('expenses/{id}/restore', [ExpenseController::class, 'restore'])->name('expenses.restore');
        Route::delete('expenses/{id}/force-delete', [ExpenseController::class, 'forceDelete'])->name('expenses.forceDelete');

        // Other CRUD resources
        Route::get('export-csv', [UnitController::class, 'exportCsv'])->name('units.exportCsv');
        Route::post('import-csv', [UnitController::class, 'importCsv'])->name('units.importCsv');
        Route::resources([
            'expenses'    => ExpenseController::class,
            'properties'  => PropertyController::class,
            'units'       => UnitController::class,
            'documents'   => DocumentController::class,
            'tenants'     => \App\Http\Controllers\Landlord\TenantController::class,
            'leases'      => \App\Http\Controllers\Landlord\LeaseController::class,
            'maintenance' => \App\Http\Controllers\Landlord\MaintenanceController::class,
            'payments'    => PaymentController::class,
        ]);



        

        // Custom lease actions
        Route::prefix('leases')->name('leases.')->group(function () {
            Route::get('{lease}/edit-duration', [\App\Http\Controllers\Landlord\LeaseController::class, 'editDuration'])->name('editDuration');
            Route::put('{lease}/update-duration', [\App\Http\Controllers\Landlord\LeaseController::class, 'updateDuration'])->name('updateDuration');
            Route::get('{lease}/change-unit', [\App\Http\Controllers\Landlord\LeaseController::class, 'editUnit'])->name('editUnit');
            Route::put('{lease}/update-unit', [\App\Http\Controllers\Landlord\LeaseController::class, 'updateUnit'])->name('updateUnit');
            Route::post('{lease}/terminate-confirm', [\App\Http\Controllers\Landlord\LeaseController::class, 'terminateConfirm'])->name('terminateConfirm');
            Route::get('/landlord/units/available', [\App\Http\Controllers\Landlord\LeaseController::class, 'getAvailableUnits'])->name('get.available.units');

        });

        // Financial Reports
        Route::prefix('financial')->name('financial.')->group(function () {
            Route::get('/', [FinancialReportController::class, 'index'])->name('index');
            Route::get('/pdf', [FinancialReportController::class, 'exportPdf'])->name('pdf');
        });
});

Route::middleware(['auth', 'role:landlord'])->prefix('landlord')->name('landlord.')->group(function () {
    Route::resource('documents', App\Http\Controllers\Landlord\DocumentController::class);

    // hii ndiyo route iliyokosekana
    Route::get('/documents/generate-property-doc/{property_id}', [App\Http\Controllers\Landlord\DocumentController::class, 'generatePropertyDoc'])
        ->name('documents.generatePropertyDoc');
});


// ======================
// Manager routes
// ======================
Route::middleware(['auth', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
        // Dashboard
        Route::get('/dashboard', [ManagerController::class, 'dashboard'])->name('dashboard');

        // CRUD Resources
        Route::resource('users', ManagerUserController::class);
        Route::resource('properties', ManagerPropertyController::class);
        Route::resource('tenants', ManagerTenantController::class);

        // Reports
        Route::get('reports', [ManagerReportController::class, 'index'])->name('reports.index');

        // ================== Invoices ==================
        Route::prefix('invoices')->name('invoices.')->group(function () {
            Route::get('/unpaid', [\App\Http\Controllers\Manager\InvoiceController::class, 'unpaid'])->name('unpaid');
            Route::get('/paid', [\App\Http\Controllers\Manager\InvoiceController::class, 'paid'])->name('paid');
            Route::get('/partial', [\App\Http\Controllers\Manager\InvoiceController::class, 'partial'])->name('partial');
            // routes/web.php
            Route::get('/{id}/download', [App\Http\Controllers\Manager\InvoiceController::class, 'downloadPDF'])
                ->name('download'); // jina la route la sub-group

           
             

            // Invoice CRUD (basic)
            Route::get('/{invoice}/edit', [\App\Http\Controllers\Manager\InvoiceController::class, 'edit'])->name('edit');
            Route::put('/{invoice}', [\App\Http\Controllers\Manager\InvoiceController::class, 'update'])->name('update');
            Route::delete('/{invoice}', [\App\Http\Controllers\Manager\InvoiceController::class, 'destroy'])->name('destroy');
            Route::get('/paid/{invoice}/view', [\App\Http\Controllers\Manager\InvoiceController::class, 'viewPaidInvoice'])->name('paid.view');

            Route::get('/paid/{id}/download', [\App\Http\Controllers\Manager\InvoiceController::class, 'downloadPaidPDF'])->name('paid.download');
            // Print
            Route::get('/{invoice}/print', [\App\Http\Controllers\Manager\InvoiceController::class, 'print'])->name('print');
        });

        // ================== Payments ==================
        Route::prefix('payments')->name('payments.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Manager\PaymentController::class, 'index'])->name('index'); // main list
            Route::get('/complete', [\App\Http\Controllers\Manager\PaymentController::class, 'complete'])->name('complete');
            Route::get('/incomplete', [\App\Http\Controllers\Manager\PaymentController::class, 'incomplete'])->name('incomplete');
            Route::get('/expenses', [\App\Http\Controllers\Manager\PaymentController::class, 'expenses'])->name('expenses');

            // CRUD
           Route::get('/{payment}/edit', [\App\Http\Controllers\Manager\PaymentController::class, 'edit'])->name('edit');
            Route::put('/{payment}', [\App\Http\Controllers\Manager\PaymentController::class, 'update'])->name('update');
            Route::delete('/{payment}', [\App\Http\Controllers\Manager\PaymentController::class, 'destroy'])->name('destroy');

           // Route::get('/tenants/{tenant}/payments', [\App\Http\Controllers\Manager\PaymentController::class, 'payments'])->name('tenants.payments');
            //Route::delete('/manager/tenants/{tenant}/terminate', [\App\Http\Controllers\Manager\PaymentControllerr::class, 'terminate'])->name('tenants.terminate');
            

        });
    });

Route::middleware(['auth', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::resource('invoices', App\Http\Controllers\Manager\InvoiceController::class);

    // Hii inafanya kazi kwa method unpaidshow()
    Route::get('invoices/unpaid/{id}', [App\Http\Controllers\Manager\InvoiceController::class, 'unpaidshow'])
        ->name('invoices.unpaidshow');
});



Route::delete('/tenants/{tenant}/terminate', [\App\Http\Controllers\Manager\PaymentController::class, 'terminate'])
    ->name('manager.tenants.terminate')
    ->middleware(['auth','role:manager']);

Route::prefix('manager')->middleware(['auth','role:manager'])->name('manager.')->group(function () {
    // Tenant payments page
    Route::get('/tenants/{tenant}/payments', [\App\Http\Controllers\Manager\PaymentController::class, 'payments'])
         ->name('tenants.payments');
});


Route::get('/manager/leases/{lease}', [LeaseViewController::class, 'show'])
    ->name('manager.leases.show')
    ->middleware(['auth','role:manager']);

Route::middleware(['auth','role:manager'])->group(function() {
    Route::get('/properties', [ManagerPropertyController::class, 'index'])->name('manager.properties.index');
    Route::get('/properties/{property}', [ManagerPropertyController::class, 'show'])->name('manager.properties.show');
    Route::get('/properties/{propertyId}/units', [ManagerPropertyController::class, 'propertyUnits']);
    Route::get('/units/{unitId}/tenant', [ManagerPropertyController::class, 'unitTenant']);
    
});
Route::prefix('manager')->name('manager.')->middleware(['auth','role:manager'])->group(function () {
    // Units page
    Route::get('/units', [ManagerUnitController::class, 'index'])->name('units.index');
    // Request payment
    Route::post('/units/{unit}/request-payment', [ManagerUnitController::class, 'requestPayment'])->name('units.requestPayment');
});
//Route::middleware(['auth','role:manager'])->group(function () {
 //   Route::get('/manager/reports', [ManagerReportController::class, 'index'])->name('manager.reports.index');
//});

Route::prefix('manager/reports')->name('manager.reports.')->group(function () {
    // view pages
    Route::get('/financial', [ManagerReportController::class,'financial'])->name('financial');
    Route::get('/tenants', [ManagerReportController::class,'tenants'])->name('tenants');
    Route::get('/properties', [ManagerReportController::class,'properties'])->name('properties');

    // exports – usiweke tena "manager/reports" kwenye path
    Route::get('/financial/pdf', [ManagerReportController::class, 'financialPdf'])->name('financial.pdf');
    Route::get('/financial/csv', [ManagerReportController::class, 'financialCsv'])->name('financial.csv');
    
    // Route::get('/tenants', [ManagerReportController::class,'tenants'])->name('tenants');
    Route::get('/tenants/pdf', [ManagerReportController::class,'tenantsPdf'])->name('tenants.pdf');
    Route::get('/tenants/csv', [ManagerReportController::class,'tenantsCsv'])->name('tenants.csv');

    //Route::get('/properties', [ManagerReportController::class,'properties'])->name('properties');
    Route::get('/properties/pdf', [ManagerReportController::class,'propertiesPdf'])->name('properties.pdf');
    Route::get('/properties/csv', [ManagerReportController::class,'propertiesCsv'])->name('properties.csv');
});

Route::prefix('manager')->middleware(['auth','role:manager'])->name('manager.')->group(function () {
    Route::get('/tenants', [ManagerTenantController::class, 'index'])->name('tenants.index');
    Route::get('/tenants/inactive', [ManagerTenantController::class, 'inactive'])->name('tenants.inactive');
    Route::get('/tenants/create', [ManagerTenantController::class, 'create'])->name('tenants.create');
    Route::post('/tenants', [ManagerTenantController::class, 'store'])->name('tenants.store');

    Route::get('/tenants/{tenant}', [ManagerTenantController::class, 'show'])->name('tenants.show');
    Route::get('/tenants/{tenant}/edit', [ManagerTenantController::class, 'edit'])->name('tenants.edit');
    Route::put('/tenants/{tenant}', [ManagerTenantController::class, 'update'])->name('tenants.update');
    Route::delete('/tenants/{tenant}', [ManagerTenantController::class,'destroy'])->name('tenants.destroy'); // 👈 ongeza hii

    
    
    Route::get('/property-units', [ManagerTenantController::class, 'propertyUnits'])->name('properties.units');
   // Route::get('/tenants/{tenant}/contract', [ManagerTenantController::class, 'downloadContract'])->name('tenants.contract');
});





Route::middleware(['auth','role:manager'])->prefix('manager')->group(function () {

    // route zingine za manager…

    Route::get('/leases/{lease}/download', [LeaseController::class, 'downloadContract'])
         ->name('manager.leases.downloadContract');

});



// ======================
// Cashier routes
// ======================
Route::middleware(['auth', 'role:cashier'])
    ->prefix('cashier')
    ->name('cashier.')
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [CashierController::class, 'index'])->name('dashboard');

        // Payments
        Route::get('/payments', [CashierPaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/create', [CashierPaymentController::class, 'create'])->name('payments.create');
        Route::post('/payments', [CashierPaymentController::class, 'store'])->name('payments.store');
        //Route::post('/store', [CashierPaymentController::class, 'store'])->name('store');

        // Export route
        Route::get('/payments/export/{format}', [CashierPaymentController::class, 'export'])->name('payments.export');
        
         // Ajax route for tenant invoices
         Route::get('/tenant/{tenant}/invoices', [CashierPaymentController::class, 'tenantInvoices']);

        // Invoices
        Route::get('/invoices', [\App\Http\Controllers\Cashier\InvoiceController::class, 'index'])->name('invoices.index');
        Route::post('/invoices', [\App\Http\Controllers\Cashier\InvoiceController::class, 'store'])->name('invoices.store');

        // Tenants
        Route::get('/tenants', [\App\Http\Controllers\Cashier\TenantController::class, 'index'])->name('tenants.index');
        
        // Reports
        Route::get('/reports', [\App\Http\Controllers\Cashier\ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export-pdf', [\App\Http\Controllers\Cashier\ReportController::class, 'exportPdf'])
               ->name('reports.exportPdf');

        Route::get('/reports/expenses', [\App\Http\Controllers\Cashier\ReportController::class, 'expensesPage'])
       ->name('report.cashier_expenses');
        Route::post('/expenses/store', [\App\Http\Controllers\Cashier\ReportController::class, 'store'])->name('expenses.store');

        Route::get('reports/expenses-pdf', [\App\Http\Controllers\Cashier\ReportController::class, 'expensesPdf'])
        ->name('report.cashier_expenses_pdf');

 
});

Route::middleware(['auth', 'role:cashier'])
    ->prefix('cashier')
    ->name('cashier.')
    ->group(function () {
        
        // Invoice routes
        Route::get('/invoices', [\App\Http\Controllers\Cashier\InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('/invoices/{invoice}', [\App\Http\Controllers\Cashier\InvoiceController::class, 'show'])->name('invoices.show');
        Route::get('/invoices/export/{format}', [\App\Http\Controllers\Cashier\InvoiceController::class, 'export'])->name('invoices.export');
        
        // Ajax (optional) - fetch tenant invoices dynamically
        Route::get('/tenant/{tenant}/invoices', [\App\Http\Controllers\Cashier\InvoiceController::class, 'tenantInvoices']);
});

// ======================
// Cashier Tenant routes
// ======================
Route::middleware(['auth', 'role:cashier'])
    ->prefix('cashier')
    ->name('cashier.')
    ->group(function () {
        
        // Tenants
        Route::get('/tenants', [\App\Http\Controllers\Cashier\TenantController::class, 'index'])->name('tenants.index');
        Route::get('/tenants/{tenant}', [\App\Http\Controllers\Cashier\TenantController::class, 'show'])->name('tenants.show');

        // Export
        Route::get('/tenants/export/{format}', [\App\Http\Controllers\Cashier\TenantController::class, 'export'])->name('tenants.export');
});



// Profile
Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'index'])->name('profile.index');

// Logout
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');




// Tenant routes
Route::middleware(['auth', 'role:tenant'])->group(function () {
    Route::get('/tenant/dashboard', [TenantController::class, 'index'])->name('tenant.dashboard');

    // My leases
    Route::get('/tenant/leases', [TenantController::class, 'leases'])->name('tenant.leases.index');
     Route::get('leases/expired', [TenantController::class, 'expired'])->name('tenant.leases.expired');
    // Invoices
    Route::get('/tenant/invoices', [InvoiceController::class, 'index'])->name('tenant.invoices.index');
    Route::get('/tenant/invoices/create', [InvoiceController::class, 'create'])->name('tenant.invoices.create');
    Route::post('/tenant/invoices', [InvoiceController::class, 'store'])->name('tenant.invoices.store');
    Route::post('/tenant/invoices/{invoice}/extend', [InvoiceController::class,'extend'])->name('tenant.invoices.extend');
    Route::delete('/tenant/invoices/{invoice}', [InvoiceController::class,'destroy'])->name('tenant.invoices.destroy');

    // Payments
    Route::get('/tenant/payments', [PaymentController::class,'index'])->name('tenant.payments.index');

    
    // Documents
    Route::get('/tenant/documents', [TenantDocumentController::class, 'index'])->name('tenant.documents.index');
    Route::get('/tenant/documents/create', [TenantDocumentController::class, 'create'])->name('tenant.documents.create');
    Route::post('/tenant/documents', [TenantDocumentController::class, 'store'])->name('tenant.documents.store');
    Route::get('/tenant/documents/{document}/preview', [TenantDocumentController::class, 'preview'])->name('tenant.documents.preview');
    Route::get('/tenant/documents/{document}/download', [TenantDocumentController::class, 'download'])->name('tenant.documents.download');
    // routes/web.php
    Route::get('/tenant/contracts/{lease}', [TenantContractController::class, 'show'])->name('tenant.contracts.show');
    Route::get('/tenant/contracts/{lease}/download', [TenantContractController::class, 'downloadPdf'])->name('tenant.contracts.download');
    Route::post('/tenant/documents/generate', [TenantDocumentController::class, 'generate'])->name('tenant.documents.generate');


    // Messages
    Route::get('/tenant/messages', [TenantMessageController::class, 'index'])->name('tenant.messages.index');
    Route::post('/tenant/messages/send', [TenantMessageController::class, 'send'])->name('tenant.messages.send');
});

Route::middleware(['auth', 'role:tenant'])->group(function () {
    Route::get('/tenant/maintenance', [TenantMaintenanceController::class, 'index'])->name('tenant.maintenance.index');
    Route::get('/tenant/maintenance/create', [TenantMaintenanceController::class, 'create'])->name('tenant.maintenance.create');
    Route::post('/tenant/maintenance', [TenantMaintenanceController::class, 'store'])->name('tenant.maintenance.store');
});

// ======================
// Guest routes (auth pages)
// ======================
Route::middleware('guest')->group(function () {
    Route::get('login', Login::class)->name('login');
    Route::get('sign-up', Register::class)->name('register');
    Route::get('forgot-password', ForgotPassword::class)->name('password.forgot');
});

// ======================
// Authenticated user routes (general)


Route::middleware(['auth'])->group(function() {

    // Admin routes
    Route::middleware(['can:isAdmin'])->group(function() {
        Route::get('/admin/settings', [AdminSettingsController::class,'index'])->name('admin.settings');
        Route::post('/admin/settings/update', [AdminSettingsController::class,'update'])->name('admin.settings.update');
        Route::post('/user/{id}/block', [AdminUserController::class,'block'])->name('user.block');
        Route::post('/user/{id}/unblock', [AdminUserController::class,'unblock'])->name('user.unblock');
    });

    // Landlord routes
    Route::middleware(['can:isLandlord'])->group(function() {
        Route::get('/landlord/settings', [LandlordSettingsController::class,'index'])->name('landlord.settings');
        Route::post('/landlord/settings/update', [LandlordSettingsController::class,'update'])->name('landlord.settings.update');
        Route::post('/tenant/{id}/block', [TenantController::class,'block'])->name('tenant.block');
        Route::post('/tenant/{id}/unblock', [TenantController::class,'unblock'])->name('tenant.unblock');
    });

    // Tenant routes
    Route::middleware(['can:isTenant'])->group(function() {
        Route::get('/tenant/settings', [TenantSettingsController::class,'index'])->name('tenant.settings');
        Route::post('/tenant/settings/update', [TenantSettingsController::class,'update'])->name('tenant.settings.update');
    });

    // Payments CRUD
     Route::resource('payments', PaymentController::class);
     Route::get('/profile', [ProfileController::class,'index'])->name('profile.index');
     Route::post('/profile/password', [ProfileController::class,'updatePassword'])->name('profile.update.password');
     Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
     Route::get('/settings/{id}/edit', [SettingsController::class, 'edit'])->name('settings.edit');
     Route::put('/settings/{id}', [SettingsController::class, 'update'])->name('settings.update');
     // Logout
     Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

});

