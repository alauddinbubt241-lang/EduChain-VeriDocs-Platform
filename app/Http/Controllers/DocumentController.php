<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Support\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentController extends Controller
{
    private const APPLICATION_TYPES = [
        'Academic Transcript', 'Original Certificate', 'Provisional Certificate',
        'Testimonial', 'Enrollment Certificate', 'Migration Certificate',
        'Student ID Card', 'Character Certificate', 'Name Correction',
        'Duplicate Certificate', 'Result Correction',
    ];

    public function store(Request $request)
    {
        abort_unless($request->user()->role === 'student', 403);
        $data = $request->validate([
            'application_type' => ['required', 'string', 'in:'.implode(',', self::APPLICATION_TYPES)],
            'title' => ['nullable', 'string', 'max:160'],
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $file = $data['document'];
        $path = $file->store('private/documents');
        $title = $data['title'] ?: $data['application_type'];

        Document::create([
            'user_id' => $request->user()->id,
            'application_type' => $data['application_type'],
            'title' => $title,
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'sha256_hash' => hash_file('sha256', $file->getRealPath()),
            'status' => 'pending',
        ]);

        Activity::log('document_uploaded', 'Application submitted: '.$title);
        return back()->with('status', 'Application submitted. Waiting for Teacher/Department verification.');
    }

    public function download(Request $request, Document $document)
    {
        abort_unless($request->user()->role !== 'student' || $document->user_id === $request->user()->id, 403);
        abort_unless(Storage::exists($document->file_path), 404);
        return Storage::download($document->file_path, $document->original_name);
    }

    public function review(Request $request, Document $document)
    {
        $role = $request->user()->role;
        abort_unless(in_array($role, ['teacher', 'admin'], true), 403);

        $data = $request->validate([
            'decision' => ['required', 'in:teacher_approved,approved,rejected'],
            'review_note' => ['nullable', 'string', 'max:1000'],
        ]);
        $decision = $data['decision'];
        $note = $data['review_note'] ?? null;

        if ($decision === 'teacher_approved') {
            abort_unless($role === 'teacher' && $document->status === 'pending', 403);
            $document->update([
                'status' => 'teacher_verified',
                'teacher_reviewed_by' => $request->user()->id,
                'teacher_review_note' => $note,
                'teacher_reviewed_at' => now(),
            ]);
            Activity::log('teacher_verified', 'Teacher verified application: '.$document->title);
            return back()->with('status', 'Teacher verification completed. Sent to Registrar for final approval.');
        }

        if ($decision === 'approved') {
            abort_unless($role === 'admin' && $document->status === 'teacher_verified', 403);
            $document->update([
                'status' => 'approved',
                'reviewed_by' => $request->user()->id,
                'registrar_reviewed_by' => $request->user()->id,
                'registrar_review_note' => $note,
                'registrar_reviewed_at' => now(),
                'verification_code' => $document->verification_code ?: strtoupper(Str::random(12)),
                'certificate_issued_at' => now(),
            ]);
            Activity::log('registrar_approved', 'Registrar approved and issued certificate: '.$document->title);
            return back()->with('status', 'Final approval completed. Certificate is now available.');
        }

        // Either authorized reviewer may reject at their own stage.
        $allowed = ($role === 'teacher' && $document->status === 'pending')
            || ($role === 'admin' && $document->status === 'teacher_verified');
        abort_unless($allowed, 403);
        $document->update([
            'status' => 'rejected',
            'reviewed_by' => $request->user()->id,
            'review_note' => $note,
        ]);
        Activity::log('document_rejected', 'Application rejected: '.$document->title);
        return back()->with('status', 'Application rejected.');
    }
}
