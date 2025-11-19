<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Complaint;
use App\Models\Expense;
use App\Models\Messages;
use Carbon\Carbon;
use App\Models\Activity;
use App\Models\Invoice;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index()
    {
        // Counts
        $landlordsCount = User::where('role', 'landlord')->count();
        $tenantsCount   = User::where('role', 'tenant')->count();
        
        // Monthly system subscription
        $monthlySub = Expense::where('type', 'system')
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('amount');
                              
        // Total revenues
        $revenues = Expense::where('type', 'system')->sum('amount');

        // Last month revenues
        $lastMonth = Expense::where('type', 'system')
            ->whereMonth('created_at', Carbon::now()->subMonth()->month)
            ->whereYear('created_at', Carbon::now()->subMonth()->year)
            ->sum('amount');
        
        $growth = $lastMonth > 0 ? round((($monthlySub - $lastMonth) / $lastMonth) * 100, 2) : 0;

        // Complaints
        $totalComplaints = Complaint::count();
        $resolvedComplaints = Complaint::where('status', 'resolved')->count();
        $pendingComplaints = Complaint::where('status', 'pending')->count();
        $lastComplaint = Complaint::latest()->first();

        // Last 6 months payments (from expenses)
        $monthlyPayments = [];
        $months = [];

        for ($i = 5; $i >= 0; $i--) {
            $monthName = Carbon::now()->subMonths($i)->format('M');
            $amount = Expense::where('type', 'system')
                ->whereMonth('created_at', Carbon::now()->subMonths($i)->month)
                ->whereYear('created_at', Carbon::now()->subMonths($i)->year)
                ->sum('amount');
            $months[] = $monthName;
            $monthlyPayments[] = $amount;
        }

        // Last payment
        $lastSystemPayment = Expense::where('type', 'system')
            ->latest('created_at')
            ->first();

        $lastPaymentAgo = $lastSystemPayment
            ? $lastSystemPayment->created_at->diffForHumans()
            : 'No payments yet';

        $lastPaymentMethod = $lastSystemPayment
            ? $lastSystemPayment->method
            : 'N/A';
        
        // Payment methods totals
        $paymentMethods = ['M-pesa', 'MiXx by Yas', 'CRDB', 'NMB', 'Cash', 'Cheque'];
        $paymentsData = [];

        foreach ($paymentMethods as $method) {
            $paymentsData[] = Expense::where('method', $method)
                ->where('type', 'system')
                ->sum('amount');
        }

        $totalPayments = Expense::where('type', 'system')->sum('amount');
        $cashPayments = Expense::where('type', 'system')
            ->where('method', 'Cash')
            ->sum('amount');
        $cashPercentage = $totalPayments > 0 ? round(($cashPayments / $totalPayments) * 100, 2) : 0;

        // Landlords and their system payments
        $landlords = User::where('role', 'landlord')
            ->with(['properties' => function ($q) {
                $q->withCount('units');
            }])->get();

        $landlordPayments = [];
        foreach ($landlords as $landlord) {
            $total = Expense::where('landlord_id', $landlord->id)
                ->where('type', 'system')
                ->sum('amount');
            $landlordPayments[$landlord->id] = $total;
        }

        // Messages & activities
        $newSms = Messages::whereDate('created_at', today())->count();
        $unreadSmsCount = Messages::where('read', 0)->count();
        $activities = Activity::with('user')
            ->latest()
            ->take(10)
            ->get();
        
        return view('admin.dashboard', compact(
            'landlordsCount',
            'tenantsCount',
            'totalComplaints',
            'resolvedComplaints',
            'pendingComplaints',
            'lastComplaint',
            'newSms',
            'unreadSmsCount',
            'revenues',
            'monthlySub',
            'growth',
            'months',
            'monthlyPayments',
            'lastPaymentAgo',
            'lastPaymentMethod',
            'paymentMethods',
            'paymentsData',
            'cashPercentage',
            'landlords',
            'landlordPayments',
            'activities'
        ));
    }

    // CRUD for landlords
    public function landlords()
    {
        $landlords = User::where('role', 'landlord')->latest()->get();
        return view('admin.landlords.index', compact('landlords'));
    }

    public function createLandlord()
    {
        return view('admin.landlords.create');
    }

    public function storeLandlord(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'busness_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'landlord',
            'location'=> $request->location,
            'phone'=> '',
            'busness_name' => $request->busness_name,
            'status'=> 'inactive',
            'code_id'=>'00000',
        ]);

        return redirect()->route('admin.landlords.index')->with('success', 'Landlord created successfully');
    }

    public function editLandlord($id)
    {
        $landlord = User::where('role', 'landlord')->findOrFail($id);
        return view('admin.landlords.edit', compact('landlord'));
    }

    public function updateLandlord(Request $request, $id)
    {
        $landlord = User::where('role', 'landlord')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'busness_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $landlord->id,
            'password' => 'nullable|min:6',
        ]);

        $landlord->update([
            'name' => $request->name,
            'email' => $request->email,
            'busness_name' => $request->busness_name,
            'password' => $request->password ? bcrypt($request->password) : $landlord->password,
            'location' => $request->location,
        ]);

        return redirect()->route('admin.landlords.index')->with('success', 'Landlord updated successfully');
    }

    public function destroyLandlord($id)
    {
        $landlord = User::where('role', 'landlord')->findOrFail($id);
        $landlord->delete();
        return redirect()->route('admin.landlords.index')->with('success', 'Landlord deleted successfully');
    }

    // Subscriptions page
    public function subscriptions(Request $request)
    {
        $query = Expense::whereNotNull('landlord_id')->where('type', 'system');

        if ($request->filled('landlord')) {
            $query->whereHas('landlord', function($q) use ($request) {
                $q->where('name', 'like', '%'.$request->landlord.'%');
            });
        }

        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month)
                ->whereYear('created_at', now()->year);
        }

        $subscriptions = $query->orderBy('created_at', 'desc')->paginate(10);
        $totalRevenue = Expense::whereNotNull('landlord_id')
            ->where('type', 'system')
            ->sum('amount');
        $monthlyRevenue = Expense::whereNotNull('landlord_id')
            ->where('type', 'system')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');

        return view('admin.subscriptions.index', compact('subscriptions', 'totalRevenue', 'monthlyRevenue'));
    }

    public function showSubscription($id)
    {
         $subscription = Subscription::with(['landlord.properties'])->findOrFail($id);
        return view('admin.subscriptions.show', compact('subscription'));
    }

    public function subscription(Request $request)
    {
        $query = Expense::with('landlord')->where('type', 'system');

        if ($request->filled('landlord')) {
            $query->whereHas('landlord', function($q) use ($request) {
                $q->where('name', 'like', '%'.$request->landlord.'%');
            });
        }

        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month)
                ->whereYear('created_at', Carbon::now()->year);
        }

        $subscriptions = $query->orderBy('created_at', 'desc')->paginate(10);

        $totalRevenue   = Expense::sum('amount');
        $monthlyRevenue = Expense::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('amount');

        return view('admin.subscriptions.index', compact('subscriptions', 'totalRevenue', 'monthlyRevenue'));
    }

    public function landlordTransactions(Request $request)
    {
        $query = Expense::whereNotNull('landlord_id')->where('type', 'system');

        if ($request->filled('landlord')) {
            $query->whereHas('landlord', function($q) use ($request) {
                $q->where('name', 'like', '%'.$request->landlord.'%');
            });
        }

        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month)
                ->whereYear('created_at', now()->year);
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.transactions.landlord', compact('transactions'));
    }

    public function generateCode(Request $request, $id)
    {
        $request->validate(['password' => 'required']);

        if (!Hash::check($request->password, Auth::user()->password)) {
            return back()->with('error', 'Password incorrect');
        }

        $landlord = User::findOrFail($id);

        if ($landlord->role !== 'landlord') {
            return back()->with('error', 'This user is not a landlord.');
        }

        if ($landlord->code_id && $landlord->code_expires_at 
            && Carbon::parse($landlord->code_expires_at)->isFuture()) {
            return back()->with('error', 'Landlord already has a valid code until ' 
                . Carbon::parse($landlord->code_expires_at)->format('Y-m-d'));
        }

        $code = rand(10000, 99999);

        DB::transaction(function () use ($landlord, $code) {
            $landlord->code_id = $code;
            $landlord->status = 'active';
            $landlord->code_expires_at = now()->addYear();
            $landlord->save();

            \App\Models\Tenant::where('landlord_id', $landlord->id)
                ->update(['code_id' => $code]);
        });

        return back()->with('success', "Landlord code generated successfully: {$code}");
    }

    public function revealCode(Request $request, $id)
    {
        $request->validate(['password' => 'required']);

        if (!Hash::check($request->password, Auth::user()->password)) {
            return back()->with('error', 'Password incorrect');
        }

        $landlord = User::findOrFail($id);

        if ($landlord->role !== 'landlord') {
            return back()->with('error', 'This user is not a landlord.');
        }

        if (!$landlord->code_id) {
            return back()->with('error', 'Landlord does not have a code yet.');
        }

        return back()->with('success', "Landlord code is: {$landlord->code_id}");
    }
}
