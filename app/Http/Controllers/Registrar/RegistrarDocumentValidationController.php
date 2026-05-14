<?php

namespace App\Http\Controllers\Registrar;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class RegistrarDocumentValidationController extends Controller
{
    protected function registrarEmployeeId(): int
    {
        $emp = auth()->user()->employee;
        abort_if(! $emp, 403);

        return (int) $emp->employee_id;
    }

    public function validateDocument(Request $request, Document $document): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected,resubmit'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        $document->validations()->create([
            'validated_by' => $this->registrarEmployeeId(),
            'status' => $validated['status'],
            'remarks' => $validated['remarks'] ?? null,
        ]);

        return back()->with('status', 'Document validation saved.');
    }

    public function viewDocument(Document $document): BinaryFileResponse
    {
        abort_if(! $document->file_path || ! Storage::disk('local')->exists($document->file_path), 404);

        return response()->file(Storage::disk('local')->path($document->file_path));
    }
}