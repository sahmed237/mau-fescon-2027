<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ParticipantCategory;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminCategoryController extends Controller
{
    public function index(): View
    {
        $categories = ParticipantCategory::orderBy('sort_order')->orderBy('id')->get();
        $userCounts = User::selectRaw('participant_category, count(*) as total')
            ->groupBy('participant_category')
            ->pluck('total', 'participant_category');

        return view('admin.categories.index', [
            'categories' => $categories,
            'userCounts' => $userCounts,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:120'],
            'badge' => ['nullable', 'string', 'max:40'],
            'currency' => ['required', 'in:NGN,USD'],
            'amount' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $baseSlug = Str::slug($validated['label'], '_');
        $slug = $baseSlug;
        $i = 1;
        while (ParticipantCategory::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '_' . $i++;
        }

        ParticipantCategory::create([
            'slug' => $slug,
            'label' => $validated['label'],
            'badge' => $validated['badge'] ?? null,
            'currency' => $validated['currency'],
            'symbol' => $validated['currency'] === 'USD' ? 'US$' : '₦',
            'amount' => $validated['amount'],
            'description' => $validated['description'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => true,
            'sort_order' => (int) ($validated['sort_order'] ?? (ParticipantCategory::max('sort_order') + 1)),
        ]);

        ParticipantCategory::clearCache();

        return back()->with('success', "Participant category \"{$validated['label']}\" created.");
    }

    public function update(Request $request, ParticipantCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:120'],
            'badge' => ['nullable', 'string', 'max:40'],
            'currency' => ['required', 'in:NGN,USD'],
            'amount' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $category->update([
            'label' => $validated['label'],
            'badge' => $validated['badge'] ?? null,
            'currency' => $validated['currency'],
            'symbol' => $validated['currency'] === 'USD' ? 'US$' : '₦',
            'amount' => $validated['amount'],
            'description' => $validated['description'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($validated['sort_order'] ?? $category->sort_order),
        ]);

        ParticipantCategory::clearCache();

        return back()->with('success', "Category \"{$category->label}\" updated.");
    }

    public function destroy(ParticipantCategory $category): RedirectResponse
    {
        $inUse = User::where('participant_category', $category->slug)->count();
        if ($inUse > 0) {
            return back()->with('error', "Cannot delete \"{$category->label}\" because {$inUse} user(s) are assigned to it. You can uncheck Active to hide it from new signups instead.");
        }

        $category->delete();
        ParticipantCategory::clearCache();

        return back()->with('success', "Category \"{$category->label}\" deleted.");
    }
}
