<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\AbstractSubmission;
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
            'abstracts' => $request->user()->abstracts()->latest()->get(),
            'hasPaid' => $request->user()->hasPaidRegistration(),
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

        ConferenceMailer::sendTemplate('abstract_submitted', $request->user(), [
            'name' => $request->user()->name,
            'reference_code' => $submission->reference_code,
            'title' => $submission->title,
            'sub_theme' => $submission->sub_theme,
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
            if ($abstract->file_path) {
                Storage::disk('public')->delete($abstract->file_path);
            }
            $file = $request->file('document');
            $abstract->original_filename = $file->getClientOriginalName();
            $abstract->file_path = $file->store('abstracts', 'public');
        }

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
}
