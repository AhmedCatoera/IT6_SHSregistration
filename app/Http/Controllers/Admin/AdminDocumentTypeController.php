<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDocumentTypeController extends Controller
{
    public function index(): View
    {
        $documentTypes = DocumentType::query()->orderBy('document_type_id')->paginate(20);

        return view('admin.document-types.index', compact('documentTypes'));
    }

    public function create(): View
    {
        return view('admin.document-types.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'allowed_format' => ['required', 'string', 'max:255'],
            'max_file_size' => ['required', 'integer', 'min:1024'],
            'is_required' => ['required', 'boolean'],
            'is_active' => ['required', 'boolean'],
        ]);

        DocumentType::query()->create($data);

        return redirect()->route('admin.document-types.index')->with('status', 'Document type created.');
    }

    public function edit(DocumentType $documentType): View
    {
        return view('admin.document-types.edit', compact('documentType'));
    }

    public function update(Request $request, DocumentType $documentType): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'allowed_format' => ['required', 'string', 'max:255'],
            'max_file_size' => ['required', 'integer', 'min:1024'],
            'is_required' => ['required', 'boolean'],
            'is_active' => ['required', 'boolean'],
        ]);

        $documentType->update($data);

        return redirect()->route('admin.document-types.index')->with('status', 'Document type updated.');
    }

    public function destroy(DocumentType $documentType): RedirectResponse
    {
        $documentType->delete();

        return redirect()->route('admin.document-types.index')->with('status', 'Document type deleted.');
    }

    public function toggleActive(DocumentType $documentType): RedirectResponse
    {
        $documentType->update(['is_active' => ! $documentType->is_active]);

        return back()->with('status', 'Document type updated.');
    }
}
