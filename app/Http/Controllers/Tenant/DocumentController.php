<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    // Onyesha list ya documents za tenant
    public function index()
    {
        $tenantId = Auth::id();
        // Pata documents ambazo tenant ana access
        $documents = Document::where('tenant_id', $tenantId)->latest()->get();

        return view('tenant.documents.index', compact('documents'));
    }

    // Download document
    public function download(Document $document)
    {
        $tenantId = Auth::id();

        // Hakikisha tenant ana access
        if ($document->tenant_id !== $tenantId) {
            abort(403, 'Unauthorized access to this document.');
        }

        return Storage::download($document->file_path, $document->name);
    }

    public function preview(Document $document)
{
    $tenantId = Auth::id();

    // Hakikisha tenant ana access
    if ($document->tenant_id !== $tenantId) {
        abort(403, 'Unauthorized access to this document.');
    }

    $path = storage_path('app/' . $document->file_path);

    if (!file_exists($path)) {
        abort(404, 'File not found.');
    }

    $mime = mime_content_type($path);

    return response()->file($path, [
        'Content-Type' => $mime
    ]);
}

}
