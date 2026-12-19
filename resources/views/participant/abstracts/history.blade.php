@extends('layouts.participant')
@section('title', 'Version & Review History — ' . $abstract->reference_code)

@section('content')
<div class="page-header">
  <div>
    <h1>History &amp; Versions ({{ $abstract->reference_code }})</h1>
    <p>{{ $abstract->title }}</p>
  </div>
  <div style="display:flex;gap:10px;flex-wrap:wrap;">
    @if(in_array($abstract->status, ['pending', 'revision_requested'], true))
      <a href="{{ route('participant.abstracts.edit', $abstract) }}" class="btn btn-primary">Upload New Version</a>
    @endif
    <a href="{{ route('participant.abstracts.index') }}" class="btn btn-outline">&larr; Back to My Abstracts</a>
  </div>
</div>

<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;flex-wrap:wrap;gap:10px;">
    <div>
      <span class="badge badge-{{ $abstract->status }}">{{ $abstract->statusLabel() }}</span>
      <span style="margin-left:8px;font-size:0.86rem;color:var(--ink-500);">{{ $abstract->sub_theme }}</span>
    </div>
    <span style="font-size:0.84rem;color:var(--ink-500);">{{ $abstract->reviewLogs->count() }} log entr{{ $abstract->reviewLogs->count() === 1 ? 'y' : 'ies' }}</span>
  </div>

  @if($abstract->reviewLogs->isEmpty())
    <p style="color:var(--ink-500);font-size:0.9rem;">No history recorded yet for this abstract.</p>
  @else
    <div style="display:flex;flex-direction:column;gap:16px;">
      @foreach($abstract->reviewLogs as $log)
        <div style="border:1px solid var(--border);border-radius:10px;padding:18px;background:var(--bg-subtle);">
          <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:8px;">
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
              @if($log->version_number)
                <span class="badge badge-neutral" style="font-weight:800;">v{{ $log->version_number }}</span>
              @endif
              <span class="badge badge-{{ $log->new_status }}">{{ $log->actionLabel() }}</span>
              <span style="font-size:0.84rem;color:var(--ink-700);">
                by <strong>{{ $log->actor?->name ?? 'System' }}</strong>
                @if($log->actor?->role && $log->actor->role->slug !== 'participant')
                  <span style="color:var(--ink-500);">({{ $log->actor->role->name }})</span>
                @endif
              </span>
            </div>
            <span style="font-size:0.8rem;color:var(--ink-500);">{{ $log->created_at->format('d M Y, h:i A') }}</span>
          </div>

          @if($log->notes)
            <p style="font-size:0.9rem;color:var(--ink-700);margin-bottom:10px;">{{ $log->notes }}</p>
          @endif

          @if($log->hasSnapshot())
            <details style="margin-top:8px;">
              <summary style="cursor:pointer;font-size:0.84rem;font-weight:700;color:var(--brand-primary-light);">
                View Version {{ $log->version_number ? 'v' . $log->version_number : '' }} Snapshot &amp; File
              </summary>
              <div style="margin-top:10px;padding:14px;border-radius:8px;background:var(--bg-card);border:1px solid var(--border);font-size:0.88rem;">
                @if($log->snapshot_title)
                  <div style="margin-bottom:6px;"><strong>Title:</strong> {{ $log->snapshot_title }}</div>
                @endif
                @if($log->snapshot_keywords)
                  <div style="margin-bottom:8px;"><strong>Keywords:</strong> {{ $log->snapshot_keywords }}</div>
                @endif
                @if($log->snapshot_abstract_text)
                  <div style="white-space:pre-line;color:var(--ink-700);line-height:1.6;margin-bottom:10px;">{{ $log->snapshot_abstract_text }}</div>
                @endif
                @if($log->snapshot_file_path)
                  <a href="{{ route('participant.abstracts.version-download', [$abstract, $log]) }}" class="btn btn-outline btn-sm">
                    Download {{ $log->version_number ? 'v' . $log->version_number : '' }} File ({{ $log->snapshot_filename }})
                  </a>
                @endif
              </div>
            </details>
          @endif
        </div>
      @endforeach
    </div>
  @endif
</div>
@endsection
