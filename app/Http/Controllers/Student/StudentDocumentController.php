<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StudentDocumentController extends Controller
{
    public function index(): View
    {
        $student = auth()->user()->student;
        abort_if(! $student, 403);

        $registration = DB::table('vw_student_dashboard')
            ->where('student_id', $student->student_id)
            ->orderByDesc('registration_id')
            ->first();

        $documents = collect();
        if ($registration) {
            $documents = DB::table('vw_document_status_per_registration')
                ->where('registration_id', $registration->registration_id)
                ->orderBy('document_type_name')
                ->get();
        }

        $documentTypeHints = DB::table('vw_active_document_types')
            ->orderBy('document_type_id')
            ->get()
            ->keyBy('document_type_id');

        return view('student.documents', [
            'registration' => $registration,
            'documents' => $documents,
            'documentTypeHints' => $documentTypeHints,
        ]);
    }

    public function resubmit(Request $request, Document $document): RedirectResponse
    {
        $this->authorizeDocument($document);

        $latest = $document->latestValidation();
        abort_if(! $latest || $latest->status !== 'resubmit', 403);

        $validated = $request->validate([
            'file' => ['required', 'file', 'max:10240', 'mimes:pdf,jpeg,jpg,png'],
        ]);

        $dt = $document->documentType;
        $file = $validated['file'];
        $ext = strtolower($file->getClientOriginalExtension());

        $document->version_no = $document->version_no + 1;
        $dir = 'documents/'.$document->registration_id.'/'.$document->document_type_id;
        $filename = 'v'.$document->version_no.'.'.$ext;
        Storage::disk('local')->putFileAs($dir, $file, $filename);
        $document->file_path = $dir.'/'.$filename;
        $document->save();

        $document->validations()->create([
            'validated_by' => null,
            'status' => 'pending',
            'remarks' => null,
        ]);

        return back()->with('status', 'Document resubmitted.');
    }

    public function view(Document $document): BinaryFileResponse
    {
        $this->authorizeDocument($document);

        abort_if(! $document->file_path || ! Storage::disk('local')->exists($document->file_path), 404);

        return response()->file(Storage::disk('local')->path($document->file_path));
    }

    protected function authorizeDocument(Document $document): void
    {
        $student = auth()->user()->student;
        abort_if(! $student, 403);
        abort_if((int) $document->registration->student_id !== (int) $student->student_id, 403);
    }
}
