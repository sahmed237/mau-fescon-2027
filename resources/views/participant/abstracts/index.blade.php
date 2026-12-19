@extends('layouts.participant')
@section('title', 'My Abstracts')

@section('content')
<div class="page-header">
  <div>
    <h1>My Abstract Submissions</h1>
    <p>Track review status, read reviewer feedback, and resubmit if revisions are requested.</p>
  </div>
  <a href="{{ route('participant.abstracts.create') }}" class="btn btn-primary">+ Submit New Abstract</a>
</div>

<div class="card">
  @if($abstracts->isEmpty())
    <p style="color:var(--ink-500);font-size:0.95rem;">
      You haven't submitted any abstracts yet.
      <a href="{{ route('participant.abstracts.create') }}" style="color:var(--brand-primary);font-weight:700;">Submit an abstract now &rarr;</a>
    </p>
  @else
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Reference</th>
            <th>Title &amp; Sub-Theme</th>
            <th>Words</th>
            <th>Status</th>
            <th>Reviewer Notes</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($abstracts as $abs)
            <tr>
              <td class="col-nowrap">
                <strong>{{ $abs->reference_code }}</strong>
                <div style="font-size:0.78rem;color:var(--ink-500);">{{ $abs->created_at->format('d M Y') }}</div>
              </td>
              <td class="col-wrap">
                <strong>{{ $abs->title }}</strong>
                <div style="font-size:0.82rem;color:var(--ink-500);">{{ $abs->sub_theme }}</div>
              </td>
              <td class="col-nowrap">{{ $abs->word_count }}</td>
              <td class="col-nowrap"><span class="badge badge-{{ $abs->status }}">{{ $abs->statusLabel() }}</span></td>
              <td style="font-size:0.86rem;color:var(--ink-700);">{{ $abs->reviewer_notes ?: '—' }}</td>
              <td class="col-nowrap">
                <a href="{{ route('participant.abstracts.history', $abs) }}" class="btn btn-outline btn-sm">History</a>
                @if(in_array($abs->status, ['pending', 'revision_requested'], true))
                  <a href="{{ route('participant.abstracts.edit', $abs) }}" class="btn btn-outline btn-sm">Edit</a>
                @endif
                @if($abs->file_path)
                  <a href="{{ route('participant.abstracts.download', $abs) }}" class="btn btn-outline btn-sm">File</a>
                @endif
                @if($abs->status === 'approved' && ! $hasPaid)
                  <a href="{{ route('participant.payments.index') }}" class="btn btn-accent btn-sm">Pay Fee</a>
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
