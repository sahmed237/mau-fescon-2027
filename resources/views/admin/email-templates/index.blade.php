@extends('layouts.admin')
@section('title', 'Email Templates')

@section('content')
<div class="page-header">
  <div>
    <h1>Email Templates &amp; Notifications</h1>
    <p>Customize automated emails sent for email verification, registration confirmation, abstract submission, approval, and payment receipts.</p>
  </div>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Template</th>
          <th>Subject Line</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach($templates as $tpl)
          <tr>
            <td>
              <strong>{{ $tpl->name }}</strong>
              <div style="font-size:0.78rem;color:var(--ink-500);">Slug: <code>{{ $tpl->slug }}</code></div>
            </td>
            <td>{{ $tpl->subject }}</td>
            <td>
              @if($tpl->is_active)
                <span class="badge badge-approved">Active</span>
              @else
                <span class="badge badge-neutral">Disabled</span>
              @endif
            </td>
            <td>
              <a href="{{ route('admin.email-templates.edit', $tpl) }}" class="btn btn-primary btn-sm">Edit Template</a>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
