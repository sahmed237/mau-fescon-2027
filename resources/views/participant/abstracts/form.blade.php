@extends('layouts.participant')
@section('title', $abstract ? 'Edit Abstract' : 'Submit Abstract')

@section('content')
<div class="page-header">
  <div>
    <h1>{{ $abstract ? 'Update Abstract (' . $abstract->reference_code . ')' : 'Submit Abstract' }}</h1>
    <p>Guidelines: ~250 words, single spacing, Times New Roman 12pt (.doc/.docx or PDF), 3–5 keywords.</p>
  </div>
  <a href="{{ route('participant.abstracts.index') }}" class="btn btn-outline">&larr; My Abstracts</a>
</div>

<div class="card">
  <form method="POST" action="{{ $abstract ? route('participant.abstracts.update', $abstract) : route('participant.abstracts.store') }}" enctype="multipart/form-data">
    @csrf
    @if($abstract)
      @method('PUT')
    @endif

    <div class="form-group">
      <label for="title">Paper Title</label>
      <input type="text" id="title" name="title" value="{{ old('title', $abstract?->title) }}" class="form-control" required />
    </div>

    <div class="form-group">
      <label for="sub_theme">Conference Sub-Theme</label>
      <select id="sub_theme" name="sub_theme" class="form-control" required>
        @foreach($subThemes as $theme)
          <option value="{{ $theme }}" @selected(old('sub_theme', $selectedTheme) === $theme)>{{ $theme }}</option>
        @endforeach
      </select>
    </div>

    <div class="grid-2">
      <div class="form-group">
        <label for="co_authors">Co-Authors (Optional)</label>
        <input type="text" id="co_authors" name="co_authors" value="{{ old('co_authors', $abstract?->co_authors) }}" class="form-control" placeholder="e.g. Prof. J. Musa, Dr. S. Ibrahim" />
      </div>
      <div class="form-group">
        <label for="affiliation">Affiliation / Institution</label>
        <input type="text" id="affiliation" name="affiliation" value="{{ old('affiliation', $abstract?->affiliation ?? $user->affiliation) }}" class="form-control" required />
      </div>
    </div>

    <div class="form-group">
      <div style="display:flex;justify-content:space-between;align-items:center;">
        <label for="abstract_text">Abstract Body</label>
        <span id="wordCountBadge" style="font-size:0.8rem;font-weight:700;color:var(--brand-primary);">0 / 250 words</span>
      </div>
      <textarea id="abstract_text" name="abstract_text" rows="7" class="form-control" required placeholder="Enter your abstract text...">{{ old('abstract_text', $abstract?->abstract_text) }}</textarea>
    </div>

    <div class="grid-2">
      <div class="form-group">
        <label for="keywords">Keywords (3 – 5, comma-separated)</label>
        <input type="text" id="keywords" name="keywords" value="{{ old('keywords', $abstract?->keywords) }}" class="form-control" placeholder="e.g. Climate resilience, GIS, Smart cities" required />
      </div>
      <div class="form-group">
        <label for="document">Upload Formatted File (.doc, .docx, .pdf — max 5MB)</label>
        <input type="file" id="document" name="document" class="form-control" accept=".doc,.docx,.pdf" />
        @if($abstract?->original_filename)
          <div class="form-hint">Current file: <strong>{{ $abstract->original_filename }}</strong></div>
        @endif
      </div>
    </div>

    <div style="display:flex;gap:12px;margin-top:8px;">
      <button type="submit" class="btn btn-primary">{{ $abstract ? 'Save & Resubmit Abstract' : 'Submit Abstract for Review' }}</button>
      <a href="{{ route('participant.abstracts.index') }}" class="btn btn-outline">Cancel</a>
    </div>
  </form>
</div>

<script>
  (function () {
    const textarea = document.getElementById('abstract_text');
    const badge = document.getElementById('wordCountBadge');
    function updateCount() {
      const words = textarea.value.trim() ? textarea.value.trim().split(/\s+/).length : 0;
      badge.textContent = words + ' / 250 words';
      badge.style.color = words > 250 ? '#dc2626' : 'var(--brand-primary)';
    }
    textarea.addEventListener('input', updateCount);
    updateCount();
  })();
</script>
@endsection
