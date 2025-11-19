<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use App\Models\Lease;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class TenantDocumentController extends Controller
{
    public function index()
    {
        $documents = Document::where('tenant_id', auth()->id())->get();
        return view('tenant.documents.index', compact('documents'));
    }

   public function download(Document $document)
{
    return Storage::disk('public')->download($document->file_path, $document->name);
}

public function preview(Document $document)
{
    $path = Storage::disk('public')->path($document->file_path);

    if (!file_exists($path)) {
        abort(404, 'File not found.');
    }

    $mime = mime_content_type($path);
    return response()->file($path, ['Content-Type' => $mime]);
}


    public function create()
    {
        $leases = auth()->user()->leases;

        return view('tenant.documents.create', compact('leases'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'file' => 'required|file|mimes:pdf,doc,docx,jpg,png',
            'lease_id' => 'required|exists:leases,id',
        ]);

        $path = $request->file('file')->store('documents', 'public');

        // ✅ Pata landlord kupitia lease->property->landlord
        $lease = Lease::with('property')->findOrFail($request->lease_id);
        $landlordId = $lease->property->landlord_id;

        Document::create([
            'name'        => $request->name,
            'file_path'   => $path,
            'lease_id'    => $request->lease_id,
            'tenant_id'   => auth()->id(),
            'landlord_id' => $landlordId,  // 👈 hii ndo ilikuwa inakosekana
        ]);

        return redirect()->route('tenant.documents.index')->with('success', 'Document uploaded successfully.');
    }

     public function show(Lease $lease)
    {
        // hakikisha ni tenant wa lease hii
        if ($lease->tenant_id !== auth()->id()) {
            abort(403);
        }

        $lease->load(['property.landlord', 'unit', 'tenant.user']);
        return view('tenant.contracts.show', compact('lease'));
    }

    public function downloadPdf(Lease $lease)
    {
        if ($lease->tenant_id !== auth()->id()) {
            abort(403);
        }

        $lease->load(['property.landlord', 'unit', 'tenant.user']);

        $pdf = \PDF::loadView('tenant.contracts.show', compact('lease'))
            ->setPaper('A4');

        return $pdf->download('Lease_Agreement_'.$lease->id.'.pdf');
    }

public function generate(Request $request)
{
    $request->validate([
        'lease_id' => 'required|exists:leases,id',
    ]);

    // Pata lease pamoja na landlord, property, unit, na tenant
    $lease = Lease::with(['property.landlord', 'unit', 'tenant'])->findOrFail($request->lease_id);

    // Generate PDF using Dompdf
    $pdf = \PDF::loadView('tenant.contracts.show', compact('lease'));
    //$pdf = \PDF::loadView('tenant.contracts.pdf', compact('lease')); // tumia view ya pdf iliyopangwa vizuri
    $fileName = 'Lease_Contract_'.$lease->id.'.pdf';
    $filePath = 'documents/'.$fileName;

    // Hifadhi PDF kwenye storage/public/documents
    Storage::disk('public')->put($filePath, $pdf->output());

    // Hifadhi kwenye documents table
    Document::create([
        'tenant_id' => auth()->id(),
        'property_id' => $lease->property->id,
        'landlord_id' => $lease->property->landlord_id,
        'name' => $fileName,
        'file_path' => $filePath,
    ]);

    // Hifadhi path kwenye leases table (contract_file)
    $lease->contract_file = $filePath;
    $lease->save();

    return redirect()->route('tenant.documents.index')
                     ->with('success', 'Lease contract generated and saved successfully.');
}

}
