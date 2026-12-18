@extends('layouts.admin')
@section('title', 'Edit Email Template')

@section('content')
<div class="page-header">
  <div>
    <h1>Edit: {{ $template->name }}</h1>
    <p>Slug: <code>{{ $template->slug }}</code></p>
  </div>
  <a href="{{ route('admin.email-templates.index') }}" class="btn btn-outline">&larr; All Email Templates</a>
</div>

<div class="grid-2" style="align-items:start;">
  <div class="card">
    <form method="POST" action="{{ route('admin.email-templates.update', $template) }}">
      @csrf
      @method('PUT')

      <div class="form-group">
        <label for="name">Template Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $template->name) }}" class="form-control" required />
      </div>

      <div class="form-group">
        <label for="subject">Email Subject</label>
        <input type="text" id="subject" name="subject" value="{{ old('subject', $template->subject) }}" class="form-control" required />
      </div>

      <div class="form-group">
        <label for="body">HTML Body</label>
        <textarea id="body" name="body" rows="12" class="form-control" style="font-family:ui-monospace,monospace;font-size:0.86rem;" required>{{ old('body', $template->body) }}</textarea>
        <div class="form-hint">
          Available placeholders:
          @foreach($template->available_variables ?? [] as $var)
            <code style="background:#eef4f0;padding:2px 6px;border-radius:4px;margin-right:4px;">&#123;&#123;{{ $var }}&#125;&#125;</code>
          @endforeach
        </div>
      </div>

      <div class="form-group">
        <label class="checkbox-row">
          <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $template->is_active)) />
          <span>Enable this automated email notification</span>
        </label>
      </div>

      <button type="submit" class="btn btn-primary">Save Email Template</button>
    </form>
  </div>

  <div class="card">
    <h2 class="card-title">Live Preview</h2>
    <div style="border:1px solid var(--border);border-radius:10px;overflow:hidden;">
      <div style="background:{{ $siteSettings['theme_primary'] ?? '#0a3125' }};color:#fff;padding:18px 22px;border-bottom:4px solid {{ $siteSettings['theme_accent'] ?? '#e5a00d' }};">
        <div style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:{{ $siteSettings['theme_accent'] ?? '#e5a00d' }};font-weight:700;">Modibbo Adama University, Yola</div>
        <div style="font-family:var(--font-display);font-size:1.15rem;margin-top:4px;">{{ $siteSettings['site_name'] ?? 'FESCON 2027' }}</div>
      </div>
      <div style="padding:22px;font-size:0.92rem;line-height:1.65;color:#334155;">
        {!! $template->body !!}
      </div>
    </div>
  </div>
</div>
@endsection
