@extends('layouts.admin')
@section('title', 'Abstract Reviews')

@section('content')
<div class="page-header">
  <div>
    <h1>Abstract Submissions</h1>
    <p>Review submitted abstracts and approve, request revisions, or decline with automated email notifications.</p>
  </div>
</div>

<div class="card">
  <form method="GET" class="filter-bar">
    <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search title, ref, author..." />
    <select name="status" class="form-control">
      <option value="">All Statuses</option>
      @foreach($statuses as $key => $label)
        <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
      @endforeach
    </select>
    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
    @if(request()->hasAny(['search', 'status']))
      <a href="{{ route('admin.abstracts.index') }}" class="btn btn-outline btn-sm">Reset</a>
    @endif
  </form>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Ref</th>
          <th>Author</th>
          <th>Title &amp; Sub-Theme</th>
          <th>Words</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @forelse($abstracts as $abs)
          <tr>
            <td class="col-nowrap"><strong>{{ $abs->reference_code }}</strong><br><span style="font-size:0.78rem;color:var(--ink-500);">{{ $abs->created_at->format('d M Y') }}</span></td>
            <td class="col-nowrap">
              <strong>{{ $abs->user?->name }}</strong>
              <div style="font-size:0.8rem;color:var(--ink-500);">{{ $abs->user?->email }}</div>
            </td>
            <td class="col-wrap">
              <strong>{{ $abs->title }}</strong>
              <div style="font-size:0.8rem;color:var(--ink-500);">{{ $abs->sub_theme }}</div>
            </td>
            <td class="col-nowrap">{{ $abs->word_count }}</td>
            <td class="col-nowrap"><span class="badge badge-{{ $abs->status }}">{{ $abs->statusLabel() }}</span></td>
            <td class="col-nowrap">
              <a href="{{ route('admin.abstracts.show', $abs) }}" class="btn btn-primary btn-sm">Review</a>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" style="color:var(--ink-500);text-align:center;padding:24px;">No abstract submissions found.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div style="margin-top:16px;">{{ $abstracts->links() }}</div>
</div>
@endsection
