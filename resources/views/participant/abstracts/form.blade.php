@extends('layouts.participant')
@section('title', $abstract ? 'Edit Abstract' : 'Submit Abstract')

@section('content')
<div class="page-header">
  <div>
    <h1>{{ $abstract ? 'Update Abstract (' . $abstract->reference_code . ')' : 'Submit Abstract' }}</h1>
    <p>Prepare and upload your paper abstract for editorial peer review.</p>
  </div>
  <a href="{{ route('participant.abstracts.index') }}" class="btn btn-outline">&larr; Back to My Abstracts</a>
</div>

<div class="grid-2" style="grid-template-columns:1.55fr 0.75fr;align-items:start;">
  <div class="card">
    <form method="POST" action="{{ $abstract ? route('participant.abstracts.update', $abstract) : route('participant.abstracts.store') }}" enctype="multipart/form-data" id="abstractSubmitForm">
      @csrf
      @if($abstract)
        @method('PUT')
      @endif

      <div class="form-group">
        <label for="title">Paper Title</label>
        <input type="text" id="title" name="title" value="{{ old('title', $abstract?->title) }}" class="form-control" placeholder="Enter the full title of your paper" required />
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
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
          <label for="abstract_text" style="margin:0;">Abstract Body</label>
          <span id="wordCountBadge" class="badge badge-neutral">0 / 250 words</span>
        </div>
        <textarea id="abstract_text" name="abstract_text" rows="7" class="form-control" required placeholder="Write or paste your abstract (not more than 250 words)...">{{ old('abstract_text', $abstract?->abstract_text) }}</textarea>
      </div>

      <!-- Professional Interactive Keyword Tag-Chips Input -->
      <div class="form-group">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
          <label for="keywordRawInput" style="margin:0;">Keywords (3 – 5 required)</label>
          <span id="keywordCountBadge" class="badge badge-neutral">0 / 5 keywords</span>
        </div>

        <input type="hidden" id="keywordsHidden" name="keywords" value="{{ old('keywords', $abstract?->keywords) }}" required />

        <div class="tag-input-box" id="tagInputBox" role="group" aria-label="Abstract keywords">
          <input
            type="text"
            id="keywordRawInput"
            class="tag-raw-input"
            placeholder="Type a keyword and press Enter or comma..."
            autocomplete="off"
          />
        </div>

        <div class="form-hint" id="keywordHint">Press <strong>Enter</strong> or <strong>,</strong> to add a tag. Click &times; or press Backspace to remove.</div>

        <div class="tag-suggestions" aria-label="Suggested keywords">
          <span style="font-size:0.74rem;color:var(--ink-500);font-weight:600;">Suggestions:</span>
          @foreach(['Climate Resilience', 'GIS & Remote Sensing', 'Smart Cities', 'Sustainability', 'Disaster Risk Reduction', 'Circular Economy', 'Biodiversity'] as $sug)
            <button type="button" class="tag-suggestion-btn" data-suggest="{{ $sug }}">+ {{ $sug }}</button>
          @endforeach
        </div>
      </div>

      <div class="form-group">
        <label for="document">Upload Formatted Document (.doc, .docx, .pdf — max 5MB)</label>
        <input type="file" id="document" name="document" class="form-control" accept=".doc,.docx,.pdf" />
        @if($abstract?->original_filename)
          <div class="form-hint">Current uploaded file: <strong>{{ $abstract->original_filename }}</strong></div>
        @endif
      </div>

      <div style="display:flex;gap:12px;margin-top:12px;">
        <button type="submit" class="btn btn-primary">{{ $abstract ? 'Save & Resubmit Abstract' : 'Submit Abstract for Review' }}</button>
        <a href="{{ route('participant.abstracts.index') }}" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>

  <!-- Sidebar Guidelines Card -->
  <aside class="card" style="position:sticky;top:88px;">
    <h2 class="card-title">Formatting Checklist</h2>
    <ul style="margin:0;padding-left:18px;display:flex;flex-direction:column;gap:10px;font-size:0.88rem;color:var(--ink-700);">
      <li><strong>Length:</strong> Not more than 250 words (single spacing)</li>
      <li><strong>Font:</strong> Times New Roman, 12pt</li>
      <li><strong>Language:</strong> English</li>
      <li><strong>Keywords:</strong> 3 to 5 descriptive keywords</li>
      <li><strong>File Format:</strong> Microsoft Word (<code>.doc</code> / <code>.docx</code>) or <code>.pdf</code></li>
      <li><strong>Include:</strong> Title, author(s), affiliation(s), and contact details inside the uploaded document.</li>
    </ul>

    <div style="margin-top:18px;padding-top:14px;border-top:1px solid var(--border);font-size:0.82rem;color:var(--ink-500);">
      <strong>Key Deadlines</strong>
      <div style="margin-top:6px;">Abstracts Open: <strong>10 Jan 2027</strong></div>
      <div>Acceptance Notice: <strong>31 Mar 2027</strong></div>
      <div>Full Paper Due: <strong>15 Apr 2027</strong></div>
    </div>
  </aside>
</div>

<script>
  (function () {
    // 1. Live Word Counter
    const textarea = document.getElementById('abstract_text');
    const wordBadge = document.getElementById('wordCountBadge');
    function updateWordCount() {
      const words = textarea.value.trim() ? textarea.value.trim().split(/\s+/).length : 0;
      wordBadge.textContent = words + ' / 250 words';
      wordBadge.className = 'badge ' + (words > 250 ? 'badge-rejected' : (words >= 40 ? 'badge-approved' : 'badge-neutral'));
    }
    textarea.addEventListener('input', updateWordCount);
    updateWordCount();

    // 2. Professional Keyword Tag-Chip Component
    const box = document.getElementById('tagInputBox');
    const rawInput = document.getElementById('keywordRawInput');
    const hiddenInput = document.getElementById('keywordsHidden');
    const countBadge = document.getElementById('keywordCountBadge');
    const form = document.getElementById('abstractSubmitForm');

    const MAX_TAGS = 5;
    let tags = [];

    function normalizeTag(str) {
      return str.replace(/\s+/g, ' ').trim();
    }

    function syncHiddenAndBadge() {
      hiddenInput.value = tags.join(', ');
      const n = tags.length;
      countBadge.textContent = n + ' / ' + MAX_TAGS + ' keywords';
      if (n >= 3 && n <= MAX_TAGS) {
        countBadge.className = 'badge badge-approved';
      } else if (n > MAX_TAGS) {
        countBadge.className = 'badge badge-rejected';
      } else {
        countBadge.className = 'badge badge-pending';
      }
      rawInput.placeholder = n >= MAX_TAGS ? 'Maximum 5 keywords reached' : 'Type a keyword and press Enter or comma...';
    }

    function renderTags() {
      box.querySelectorAll('.tag-chip').forEach((el) => el.remove());
      tags.forEach((tag, idx) => {
        const chip = document.createElement('span');
        chip.className = 'tag-chip';
        chip.textContent = tag;

        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'tag-chip-remove';
        removeBtn.setAttribute('aria-label', 'Remove ' + tag);
        removeBtn.innerHTML = '&times;';
        removeBtn.addEventListener('click', (e) => {
          e.stopPropagation();
          tags.splice(idx, 1);
          renderTags();
          rawInput.focus();
        });

        chip.appendChild(removeBtn);
        box.insertBefore(chip, rawInput);
      });
      syncHiddenAndBadge();
    }

    function addTagsFromString(str) {
      str.split(',').forEach((part) => {
        const clean = normalizeTag(part);
        if (!clean) return;
        const exists = tags.some((t) => t.toLowerCase() === clean.toLowerCase());
        if (!exists && tags.length < MAX_TAGS) {
          tags.push(clean);
        }
      });
      renderTags();
    }

    // Hydrate initial values (old() or existing abstract)
    if (hiddenInput.value.trim()) {
      addTagsFromString(hiddenInput.value);
    } else {
      syncHiddenAndBadge();
    }

    box.addEventListener('click', () => rawInput.focus());

    rawInput.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ',' || e.key === 'Tab') {
        if (rawInput.value.trim()) {
          e.preventDefault();
          addTagsFromString(rawInput.value);
          rawInput.value = '';
        }
      } else if (e.key === 'Backspace' && rawInput.value === '' && tags.length > 0) {
        tags.pop();
        renderTags();
      }
    });

    rawInput.addEventListener('blur', () => {
      if (rawInput.value.trim()) {
        addTagsFromString(rawInput.value);
        rawInput.value = '';
      }
    });

    rawInput.addEventListener('paste', (e) => {
      const pasted = (e.clipboardData || window.clipboardData).getData('text');
      if (pasted && pasted.includes(',')) {
        e.preventDefault();
        addTagsFromString(pasted);
      }
    });

    document.querySelectorAll('[data-suggest]').forEach((btn) => {
      btn.addEventListener('click', () => {
        addTagsFromString(btn.getAttribute('data-suggest'));
        rawInput.focus();
      });
    });

    form.addEventListener('submit', () => {
      if (rawInput.value.trim()) {
        addTagsFromString(rawInput.value);
        rawInput.value = '';
      }
    });
  })();
</script>
@endsection
