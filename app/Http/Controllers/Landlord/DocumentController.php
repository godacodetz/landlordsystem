<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Document;
use App\Models\Property;
use Illuminate\Support\Facades\Storage;
use App\Models\LandlordSetting;
use Barryvdh\DomPDF\Facade\Pdf; 
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Unit;
use App\Models\Lease;
use Illuminate\Support\Facades\Mail;
use App\Mail\LeaseCreated;

class DocumentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:landlord']);
    }

    public function index(Request $request)
    {
        $landlordId = auth()->id();
        $search = trim($request->get('q', ''));
        $perPage = $request->get('per_page', 10);

        $documents = Document::with('property')
            ->where('landlord_id', $landlordId)
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhereHas('property', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    });
            })
            ->whereNull('deleted_at')
            ->latest()
            ->paginate($perPage)
            ->appends($request->all());

        $properties = Property::where('landlord_id', $landlordId)->get();

        return view('landlord.documents.index', compact('documents', 'search', 'perPage', 'properties'));
    }

   public function create()
    {
        $properties = Property::all();
        return view('landlord.documents.create', compact('properties'));
    }

   public function store(Request $request)
{
    $request->validate([
        'name'        => 'required|string|max:255',
        'property_id' => 'nullable|exists:properties,id',
        'tenant_id'   => 'nullable|exists:tenants,id',
        'file'        => 'required|file|mimes:pdf,jpg,jpeg,png,docx|max:2048',
    ]);

    $landlordId = auth()->id(); // ✅ weka hapa nje

    $path = $request->file('file')->store('documents', 'public');

    Document::create([
        'landlord_id' => $landlordId, // ✅ ongeza hapa
        'name'        => $request->name,
        'file_path'   => $path,
        'property_id' => $request->property_id,
        'tenant_id'   => $request->tenant_id,
    ]);

    return redirect()
        ->route('landlord.documents.index')
        ->with('success', 'Document uploaded successfully.');
}

    public function edit(Document $document)
    {
        $properties = Property::all();
        return view('landlord.documents.edit', compact('document', 'properties'));
    }

    public function update(Request $request, Document $document)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'property_id' => 'nullable|exists:properties,id',
            'tenant_id'   => 'nullable|exists:tenants,id',
            'file'        => 'nullable|file|mimes:pdf,jpg,jpeg,png,docx|max:2048',
        ]);

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($document->file_path);
            $path = $request->file('file')->store('documents', 'public');
            $document->file_path = $path;
        }

        $document->update([
            'name'        => $request->name,
            'property_id' => $request->property_id,
            'tenant_id'   => $request->tenant_id,
        ]);

        return redirect()->route('landlord.documents.index')->with('success', 'Document updated successfully.');
    }

    public function destroy(Document $document)
    {
        $document->delete();
        return back()->with('success', 'Document deleted (soft delete).');
    }

    // Trash list
    public function trash()
    {
        $documents = Document::onlyTrashed()->paginate(10);
        return view('landlord.documents.trash', compact('documents'));
    }

    public function restore($id)
    {
        Document::onlyTrashed()->findOrFail($id)->restore();
        return back()->with('success', 'Document restored successfully.');
    }

    public function forceDelete($id)
    {
        $doc = Document::onlyTrashed()->findOrFail($id);
        Storage::disk('public')->delete($doc->file_path);
        $doc->forceDelete();

        return back()->with('success', 'Document permanently deleted.');
    }
    // Generate Lease PDF
   public function generatePropertyDoc(Property $property)
{
    $landlord = $property->landlord;
    $units = $property->units; // ensure relation exists e.g. Property hasMany Unit

    // Calculate rent range
    $minRent = $units->min('rent_amount');
    $maxRent = $units->max('rent_amount');

    // Calculate total rent and average rent
    $totalRent = $units->sum('rent_amount');
    $averageRent = $units->avg('rent_amount');

    $pdf = Pdf::loadView('landlord.documents.property_pdf', compact(
        'property',
        'landlord',
        'units',
        'minRent',
        'maxRent',
        'totalRent',
        'averageRent'
    ));

    return $pdf->stream('Property_Report_' . $property->name . '.pdf');
}
}
