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
@endsection
