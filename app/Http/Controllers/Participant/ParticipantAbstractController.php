<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\AbstractReviewLog;
use App\Models\AbstractSubmission;
use App\Models\Setting;
use App\Services\ConferenceMailer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ParticipantAbstractController extends Controller
{
    public function index(Request $request): View
    {
        return view('participant.abstracts.index', [
            'abstracts' => $request->user()->abstracts()->with('payments')->latest()->get(),
            'requireApproval' => Setting::getValue('require_approval_for_payment', '0') === '1',
        ]);
    }

    public function create(Request $request): View
    {
        return view('participant.abstracts.form', [
            'abstract' => null,
            'subThemes' => AbstractSubmission::SUB_THEMES,
            'selectedTheme' => $request->query('theme'),
            'user' => $request->user(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'sub_theme' => ['required', Rule::in(AbstractSubmission::SUB_THEMES)],
            'co_authors' => ['nullable', 'string', 'max:500'],
            'affiliation' => ['required', 'string', 'max:255'],
            'abstract_text' => ['required', 'string', 'min:40'],
            'keywords' => ['required', 'string', 'max:255'],
            'document' => ['nullable', 'file', 'mimes:doc,docx,pdf', 'max:5120'],
        ]);

        $filePath = null;
        $originalName = null;

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $originalName = $file->getClientOriginalName();
            $filePath = $file->store('abstracts', 'public');
        }

        $submission = $request->user()->abstracts()->create([
            'reference_code' => 'FES-2027-' . strtoupper(Str::random(5)),
            'title' => $validated['title'],
            'sub_theme' => $validated['sub_theme'],
            'co_authors' => $validated['co_authors'] ?? null,
            'affiliation' => $validated['affiliation'],
            'abstract_text' => $validated['abstract_text'],
            'keywords' => $validated['keywords'],
            'word_count' => str_word_count(strip_tags($validated['abstract_text'])),
            'file_path' => $filePath,
            'original_filename' => $originalName,
            'status' => 'pending',
        ]);

        $emailSent = ConferenceMailer::sendTemplate('abstract_submitted', $request->user(), [
            'name' => $request->user()->name,
            'reference_code' => $submission->reference_code,
            'title' => $submission->title,
            'sub_theme' => $submission->sub_theme,
        ]);

        $submission->reviewLogs()->create([
            'user_id' => $request->user()->id,
            'action' => 'submitted',
            'version_number' => 1,
            'previous_status' => null,
            'new_status' => 'pending',
            'notes' => 'Initial abstract submission (v1) by author.',
            'snapshot_title' => $submission->title,
            'snapshot_sub_theme' => $submission->sub_theme,
            'snapshot_abstract_text' => $submission->abstract_text,
            'snapshot_keywords' => $submission->keywords,
            'snapshot_file_path' => $submission->file_path,
            'snapshot_filename' => $submission->original_filename,
            'email_sent' => $emailSent,
        ]);

        ConferenceMailer::notifyAdmins('notify_on_abstract_submitted', 'admin_abstract_submitted', [
            'author_name' => $request->user()->name,
            'author_email' => $request->user()->email,
            'reference_code' => $submission->reference_code,
            'title' => $submission->title,
            'sub_theme' => $submission->sub_theme,
            'review_url' => route('admin.abstracts.show', $submission),
        ]);

        return redirect()->route('participant.abstracts.index')
            ->with('success', "Abstract submitted successfully! Reference Code: {$submission->reference_code}");
    }

    public function edit(Request $request, AbstractSubmission $abstract): View|RedirectResponse
    {
        if ($abstract->user_id !== $request->user()->id) {
            abort(403);
        }

        if (! in_array($abstract->status, ['pending', 'revision_requested'], true)) {
            return redirect()->route('participant.abstracts.index')
                ->with('error', 'Only pending abstracts or those with revisions requested can be edited.');
        }

        return view('participant.abstracts.form', [
            'abstract' => $abstract,
            'subThemes' => AbstractSubmission::SUB_THEMES,
            'selectedTheme' => $abstract->sub_theme,
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request, AbstractSubmission $abstract): RedirectResponse
    {
        if ($abstract->user_id !== $request->user()->id) {
            abort(403);
        }

        if (! in_array($abstract->status, ['pending', 'revision_requested'], true)) {
            return redirect()->route('participant.abstracts.index')
                ->with('error', 'This abstract can no longer be edited.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'sub_theme' => ['required', Rule::in(AbstractSubmission::SUB_THEMES)],
            'co_authors' => ['nullable', 'string', 'max:500'],
            'affiliation' => ['required', 'string', 'max:255'],
            'abstract_text' => ['required', 'string', 'min:40'],
            'keywords' => ['required', 'string', 'max:255'],
            'document' => ['nullable', 'file', 'mimes:doc,docx,pdf', 'max:5120'],
        ]);

        if ($request->hasFile('document')) {
            // Preserve previous uploaded file so historical versions remain downloadable in Review Logs
            $file = $request->file('document');
            $abstract->original_filename = $file->getClientOriginalName();
            $abstract->file_path = $file->store('abstracts', 'public');
        }

        $previousStatus = $abstract->status;
        $nextVersion = ((int) $abstract->reviewLogs()->max('version_number')) + 1;

        $abstract->fill([
            'title' => $validated['title'],
            'sub_theme' => $validated['sub_theme'],
            'co_authors' => $validated['co_authors'] ?? null,
            'affiliation' => $validated['affiliation'],
            'abstract_text' => $validated['abstract_text'],
            'keywords' => $validated['keywords'],
            'word_count' => str_word_count(strip_tags($validated['abstract_text'])),
            'status' => 'pending',
        ])->save();

        $abstract->reviewLogs()->create([
            'user_id' => $request->user()->id,
            'action' => 'resubmitted',
            'version_number' => $nextVersion,
            'previous_status' => $previousStatus,
            'new_status' => 'pending',
            'notes' => "Author updated and resubmitted the abstract (v{$nextVersion}).",
            'snapshot_title' => $abstract->title,
            'snapshot_sub_theme' => $abstract->sub_theme,
            'snapshot_abstract_text' => $abstract->abstract_text,
            'snapshot_keywords' => $abstract->keywords,
            'snapshot_file_path' => $abstract->file_path,
            'snapshot_filename' => $abstract->original_filename,
            'email_sent' => false,
        ]);

        ConferenceMailer::notifyAdmins('notify_on_abstract_resubmitted', 'admin_abstract_resubmitted', [
            'author_name' => $request->user()->name,
            'author_email' => $request->user()->email,
            'reference_code' => $abstract->reference_code,
            'version' => 'v' . $nextVersion,
            'title' => $abstract->title,
            'sub_theme' => $abstract->sub_theme,
            'review_url' => route('admin.abstracts.show', $abstract),
        ]);

        return redirect()->route('participant.abstracts.index')
            ->with('success', "Abstract {$abstract->reference_code} updated and resubmitted for review.");
    }

    public function download(Request $request, AbstractSubmission $abstract): StreamedResponse
    {
        if ($abstract->user_id !== $request->user()->id) {
            abort(403);
        }

        if (! $abstract->file_path || ! Storage::disk('public')->exists($abstract->file_path)) {
            abort(404, 'Uploaded file not found.');
        }

        return Storage::disk('public')->download($abstract->file_path, $abstract->original_filename ?? 'abstract-document');
    }

    public function history(Request $request, AbstractSubmission $abstract): View
    {
        if ($abstract->user_id !== $request->user()->id) {
            abort(403);
        }

        $abstract->load(['reviewLogs.actor.role']);

        return view('participant.abstracts.history', compact('abstract'));
    }

    public function downloadVersion(Request $request, AbstractSubmission $abstract, AbstractReviewLog $log): StreamedResponse
    {
        if ($abstract->user_id !== $request->user()->id || $log->abstract_submission_id !== $abstract->id) {
            abort(403);
        }

        if (! $log->snapshot_file_path || ! Storage::disk('public')->exists($log->snapshot_file_path)) {
            abort(404, 'Version file not found.');
        }

        $prefix = $log->version_number ? "v{$log->version_number}-" : '';

        return Storage::disk('public')->download($log->snapshot_file_path, $prefix . ($log->snapshot_filename ?? 'abstract-version'));
    }
}
