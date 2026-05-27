<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AdCollection;
use Illuminate\Support\Str;

class AdCollectionController extends Controller
{
    //
    public function index()
    {
        $collections = AdCollection::withCount('media')
            ->orderBy('sort_order')
            ->latest()
            ->paginate(15);

        return view('admin.ads.index', compact('collections'));
    }

    public function create()
    {
        return view('admin.ads.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
            'display_mode' => ['required', 'in:carousel,video'],
            'default_duration_seconds' => ['required', 'integer', 'min:2', 'max:120'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);

        $baseSlug = Str::slug($data['title']);
        $slug = $baseSlug;
        $counter = 1;

        while (AdCollection::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $data['slug'] = $slug;
        $data['is_active'] = $request->boolean('is_active');

        $collection = AdCollection::create($data);

        return redirect()
            ->route('admin.ads.media.create', $collection)
            ->with('success', 'Colección creada. Ahora sube imágenes o videos.');
    }
}
