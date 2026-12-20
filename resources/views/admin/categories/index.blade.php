@extends('layouts.admin')
@section('title', 'Categories & Fees')

@section('content')
<div class="page-header">
  <div>
    <h1>Participant Categories &amp; Fees</h1>
    <p>Dynamically manage conference registration categories and fees. Changes reflect on the landing page, signup form, and payment checkout.</p>
  </div>
</div>

<!-- Add New Category -->
<div class="card">
  <h2 class="card-title">Add New Participant Category</h2>
  <form method="POST" action="{{ route('admin.categories.store') }}">
    @csrf
    <div class="grid-3">
      <div class="form-group">
        <label>Category Label</label>
        <input type="text" name="label" class="form-control" required placeholder="e.g. Early Bird Local" />
      </div>
      <div class="form-group">
        <label>Badge Tag (Optional)</label>
        <input type="text" name="badge" class="form-control" placeholder="e.g. Standard, Academic, VIP" />
      </div>
      <div class="form-group">
        <label>Currency</label>
        <select name="currency" class="form-control" required>
          <option value="NGN">NGN (₦)</option>
          <option value="USD">USD (US$)</option>
        </select>
      </div>
      <div class="form-group">
        <label>Fee Amount</label>
        <input type="number" name="amount" step="0.01" min="0" class="form-control" required placeholder="e.g. 30000" />
      </div>
      <div class="form-group">
        <label>Display Order</label>
        <input type="number" name="sort_order" min="0" value="{{ ($categories->max('sort_order') ?? 0) + 1 }}" class="form-control" />
      </div>
      <div class="form-group">
        <label>Description</label>
        <input type="text" name="description" class="form-control" placeholder="Shown on the public fees card..." />
      </div>
    </div>

    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
      <label class="checkbox-row">
        <input type="checkbox" name="is_featured" value="1" />
        <span>Highlight as Featured Fee Card on landing page</span>
      </label>
      <button type="submit" class="btn btn-primary btn-sm">+ Add Category</button>
    </div>
  </form>
</div>

<!-- Existing Categories -->
<div class="card">
  <h2 class="card-title">Configured Categories ({{ $categories->count() }})</h2>
  <div style="display:flex;flex-direction:column;gap:16px;">
    @foreach($categories as $cat)
      <div style="border:1px solid var(--border);border-radius:12px;padding:18px;background:var(--bg-subtle);">
        <form method="POST" action="{{ route('admin.categories.update', $cat) }}">
          @csrf
          @method('PUT')

          <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:14px;">
            <div>
              <strong>{{ $cat->label }}</strong>
              <span style="font-size:0.78rem;color:var(--ink-500);margin-left:8px;">
                Slug: <code>{{ $cat->slug }}</code> &middot; {{ $userCounts[$cat->slug] ?? 0 }} user(s)
              </span>
            </div>
            <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap;">
              <label class="checkbox-row" style="font-size:0.84rem;">
                <input type="checkbox" name="is_featured" value="1" @checked($cat->is_featured) />
                <span>Featured</span>
              </label>
              <label class="checkbox-row" style="font-size:0.84rem;">
                <input type="checkbox" name="is_active" value="1" @checked($cat->is_active) />
                <span>Active</span>
              </label>
            </div>
          </div>

          <div class="grid-3">
            <div class="form-group">
              <label>Label</label>
              <input type="text" name="label" value="{{ $cat->label }}" class="form-control" required />
            </div>
            <div class="form-group">
              <label>Badge</label>
              <input type="text" name="badge" value="{{ $cat->badge }}" class="form-control" />
            </div>
            <div class="form-group">
              <label>Currency</label>
              <select name="currency" class="form-control" required>
                <option value="NGN" @selected($cat->currency === 'NGN')>NGN (₦)</option>
                <option value="USD" @selected($cat->currency === 'USD')>USD (US$)</option>
              </select>
            </div>
            <div class="form-group">
              <label>Amount</label>
              <input type="number" name="amount" step="0.01" min="0" value="{{ $cat->amount }}" class="form-control" required />
            </div>
            <div class="form-group">
              <label>Sort Order</label>
              <input type="number" name="sort_order" min="0" value="{{ $cat->sort_order }}" class="form-control" />
            </div>
            <div class="form-group">
              <label>Description</label>
              <input type="text" name="description" value="{{ $cat->description }}" class="form-control" />
            </div>
          </div>

          <div style="display:flex;justify-content:flex-end;gap:10px;">
            <button type="submit" class="btn btn-primary btn-sm">Save Changes</button>
          </div>
        </form>

        @if(($userCounts[$cat->slug] ?? 0) === 0)
          <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" style="margin-top:-32px;" onsubmit="return confirm('Delete this category?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
          </form>
        @endif
      </div>
    @endforeach
  </div>
</div>
@endsection
