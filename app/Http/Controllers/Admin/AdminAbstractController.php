<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AbstractReviewLog;
use App\Models\AbstractSubmission;
use App\Services\ConferenceMailer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminAbstractController extends Controller
{
    public function index(Request $request): View
    {
        $query = AbstractSubmission::with(['user', 'reviewer'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('search')) {
            $term = '%' . $request->string('search') . '%';
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                    ->orWhere('reference_code', 'like', $term)
                    ->orWhere('sub_theme', 'like', $term)
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $term)->orWhere('email', 'like', $term));
            });
        }

        return view('admin.abstracts.index', [
            'abstracts' => $query->paginate(15)->withQueryString(),
            'statuses' => AbstractSubmission::STATUSES,
        ]);
    }

    public function show(AbstractSubmission $abstract): View
    {
        $abstract->load(['user', 'reviewer', 'reviewLogs.actor.role']);

        return view('admin.abstracts.show', compact('abstract'));
    }

    public function review(Request $request, AbstractSubmission $abstract): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:approved,revision_requested,rejected,pending'],
            'reviewer_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $previousStatus = $abstract->status;

        $abstract->update([
            'status' => $validated['status'],
            'reviewer_notes' => $validated['reviewer_notes'] ?? null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        $templateMap = [
            'approved' => 'abstract_approved',
            'revision_requested' => 'abstract_revision',
            'rejected' => 'abstract_rejected',
        ];

        $emailSent = false;
        if (isset($templateMap[$validated['status']])) {
            $emailSent = ConferenceMailer::sendTemplate($templateMap[$validated['status']], $abstract->user, [
                'name' => $abstract->user->name,
                'reference_code' => $abstract->reference_code,
                'title' => $abstract->title,
                'reviewer_notes' => $validated['reviewer_notes'] ?: 'No additional comments provided.',
            ]);
        }

        $abstract->reviewLogs()->create([
            'user_id' => $request->user()->id,
            'action' => $validated['status'],
            'previous_status' => $previousStatus,
            'new_status' => $validated['status'],
            'notes' => $validated['reviewer_notes'] ?? null,
            'email_sent' => $emailSent,
        ]);

        return redirect()->route('admin.abstracts.show', $abstract)
            ->with('success', "Abstract {$abstract->reference_code} marked as {$abstract->statusLabel()} and logged.");
    }

    public function download(AbstractSubmission $abstract): StreamedResponse
    {
        if (! $abstract->file_path || ! Storage::disk('public')->exists($abstract->file_path)) {
            abort(404, 'Uploaded file not found.');
        }

        return Storage::disk('public')->download($abstract->file_path, $abstract->original_filename ?? 'abstract-document');
    }

    public function downloadVersion(AbstractSubmission $abstract, AbstractReviewLog $log): StreamedResponse
    {
        if ($log->abstract_submission_id !== $abstract->id) {
            abort(404);
        }

        if (! $log->snapshot_file_path || ! Storage::disk('public')->exists($log->snapshot_file_path)) {
            abort(404, 'Version file not found.');
        }

        $prefix = $log->version_number ? "v{$log->version_number}-" : '';

        return Storage::disk('public')->download($log->snapshot_file_path, $prefix . ($log->snapshot_filename ?? 'abstract-version'));
    }
}
