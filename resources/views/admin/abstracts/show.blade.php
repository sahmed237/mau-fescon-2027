@extends('layouts.admin')
@section('title', 'Review Abstract ' . $abstract->reference_code)

@section('content')
<div class="page-header">
  <div>
    <h1>Abstract {{ $abstract->reference_code }}</h1>
    <p>Submitted by <strong>{{ $abstract->user->name }}</strong> ({{ $abstract->user->email }}) on {{ $abstract->created_at->format('d M Y, h:i A') }}</p>
  </div>
  <a href="{{ route('admin.abstracts.index') }}" class="btn btn-outline">&larr; Back to Abstracts</a>
</div>

<div class="grid-2" style="grid-template-columns:1.35fr 0.85fr;align-items:start;">
  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
      <span class="badge badge-{{ $abstract->status }}">{{ $abstract->statusLabel() }}</span>
      <span style="font-size:0.84rem;color:var(--ink-500);">{{ $abstract->word_count }} words</span>
    </div>

    <h2 style="font-family:var(--font-display);font-size:1.45rem;margin-bottom:10px;">{{ $abstract->title }}</h2>
    <p style="font-size:0.9rem;color:var(--brand-primary);font-weight:700;margin-bottom:14px;">{{ $abstract->sub_theme }}</p>

    <div style="font-size:0.88rem;color:var(--ink-700);background:#f8faf9;padding:12px 14px;border-radius:8px;margin-bottom:16px;">
      <div><strong>Lead Author:</strong> {{ $abstract->user->name }}</div>
      @if($abstract->co_authors)
        <div><strong>Co-Authors:</strong> {{ $abstract->co_authors }}</div>
      @endif
      <div><strong>Affiliation:</strong> {{ $abstract->affiliation }}</div>
      <div><strong>Keywords:</strong> {{ $abstract->keywords }}</div>
    </div>

    <h3 style="font-size:0.92rem;text-transform:uppercase;letter-spacing:0.06em;color:var(--ink-500);margin-bottom:8px;">Abstract Body</h3>
    <div style="white-space:pre-line;font-size:0.95rem;color:var(--ink-900);line-height:1.7;margin-bottom:18px;">{{ $abstract->abstract_text }}</div>

    @if($abstract->file_path)
      <a href="{{ route('admin.abstracts.download', $abstract) }}" class="btn btn-outline btn-sm">Download Uploaded Document ({{ $abstract->original_filename }})</a>
    @endif
  </div>

  <div class="card">
    <h2 class="card-title">Review Decision</h2>
    <p style="font-size:0.86rem;color:var(--ink-500);margin-bottom:16px;">
      Updating the status automatically emails the author using the configured Email Template (Approved, Revision Requested, or Rejected).
    </p>

    <form method="POST" action="{{ route('admin.abstracts.review', $abstract) }}">
      @csrf
      <div class="form-group">
        <label for="status">Decision</label>
        <select id="status" name="status" class="form-control" required>
          <option value="approved" @selected($abstract->status === 'approved')>Approve Abstract</option>
          <option value="revision_requested" @selected($abstract->status === 'revision_requested')>Request Revision</option>
          <option value="rejected" @selected($abstract->status === 'rejected')>Reject Abstract</option>
          <option value="pending" @selected($abstract->status === 'pending')>Keep Pending</option>
        </select>
      </div>

      <div class="form-group">
        <label for="reviewer_notes">Reviewer Comments / Feedback</label>
        <textarea id="reviewer_notes" name="reviewer_notes" rows="5" class="form-control" placeholder="Feedback sent to the author...">{{ old('reviewer_notes', $abstract->reviewer_notes) }}</textarea>
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%;">Save Decision &amp; Notify Author</button>
    </form>

    @if($abstract->reviewed_at)
      <p class="form-hint" style="margin-top:12px;">
        Last reviewed by <strong>{{ $abstract->reviewer?->name ?? 'Admin' }}</strong> on {{ $abstract->reviewed_at->format('d M Y, h:i A') }}.
      </p>
    @endif
  </div>
</div>

<!-- Review History & Audit Logs -->
<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
    <h2 class="card-title" style="margin:0;">Review Logs ({{ $abstract->reviewLogs->count() }})</h2>
    <span style="font-size:0.82rem;color:var(--ink-500);">Chronological audit trail of submissions and editorial decisions</span>
  </div>

  @if($abstract->reviewLogs->isEmpty())
    <p style="color:var(--ink-500);font-size:0.9rem;">No review activity logged yet for this abstract.</p>
  @else
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Date &amp; Time</th>
            <th>Actor</th>
            <th>Action &amp; Transition</th>
            <th>Notes / Comments</th>
            <th>Notification</th>
          </tr>
        </thead>
        <tbody>
          @foreach($abstract->reviewLogs as $log)
            <tr>
              <td style="white-space:nowrap;font-size:0.84rem;">
                <strong>{{ $log->created_at->format('d M Y') }}</strong>
                <div style="color:var(--ink-500);font-size:0.78rem;">{{ $log->created_at->format('h:i A') }}</div>
              </td>
              <td>
                <strong>{{ $log->actor?->name ?? 'System' }}</strong>
                @if($log->actor?->role)
                  <div style="font-size:0.76rem;color:var(--ink-500);">{{ $log->actor->role->name }}</div>
                @endif
              </td>
              <td class="col-nowrap">
                @if($log->version_number)
                  <span class="badge badge-neutral" style="margin-right:4px;">v{{ $log->version_number }}</span>
                @endif
                <span class="badge badge-{{ $log->new_status }}">{{ $log->actionLabel() }}</span>
                @if($log->previous_status && $log->previous_status !== $log->new_status)
                  <div style="font-size:0.76rem;color:var(--ink-500);margin-top:4px;">
                    {{ str_replace('_', ' ', $log->previous_status) }} &rarr; {{ str_replace('_', ' ', $log->new_status) }}
                  </div>
                @endif
              </td>
              <td style="font-size:0.88rem;color:var(--ink-700);">
                <div>{{ $log->notes ?: '—' }}</div>
                @if($log->hasSnapshot())
                  <details style="margin-top:6px;">
                    <summary style="cursor:pointer;font-size:0.8rem;font-weight:700;color:var(--brand-primary);">
                      View v{{ $log->version_number }} Snapshot
                    </summary>
                    <div style="margin-top:6px;padding:10px;border-radius:8px;background:#f8faf9;border:1px solid var(--border);font-size:0.82rem;">
                      @if($log->snapshot_title)
                        <div><strong>Title:</strong> {{ $log->snapshot_title }}</div>
                      @endif
                      @if($log->snapshot_keywords)
                        <div><strong>Keywords:</strong> {{ $log->snapshot_keywords }}</div>
                      @endif
                      @if($log->snapshot_abstract_text)
                        <div style="white-space:pre-line;margin-top:6px;color:var(--ink-700);">{{ $log->snapshot_abstract_text }}</div>
                      @endif
                    </div>
                  </details>
                @endif
                @if($log->snapshot_file_path)
                  <div style="margin-top:6px;">
                    <a href="{{ route('admin.abstracts.version-download', [$abstract, $log]) }}" class="btn btn-outline btn-sm">
                      Download v{{ $log->version_number }} ({{ $log->snapshot_filename }})
                    </a>
                  </div>
                @endif
              </td>
              <td style="white-space:nowrap;">
                @if($log->email_sent)
                  <span class="badge badge-approved">Email Sent</span>
                @else
                  <span class="badge badge-neutral">No Email</span>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>
@endsection
