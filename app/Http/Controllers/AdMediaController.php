<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AdCollection;
use App\Models\AdMedia;
use Illuminate\Support\Facades\Storage;

class AdMediaController extends Controller
{
    public function create(AdCollection $collection)
    {
        $collection->load('media');

        return view('admin.ads.media-create', compact('collection'));
    }

    public function store(Request $request, AdCollection $collection)
    {
        $data = $request->validate([
            'files' => ['required', 'array'],
            'files.*' => [
                'required',
                'file',
                'mimetypes:image/jpeg,image/png,image/webp,image/gif,video/mp4,video/webm,video/quicktime',
                'max:204800',
            ],
            'link_url' => ['nullable', 'url', 'max:500'],
            'duration_seconds' => ['nullable', 'integer', 'min:2', 'max:300'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'daily_start_time' => ['nullable', 'date_format:H:i'],
            'daily_end_time' => ['nullable', 'date_format:H:i'],
            'weekdays' => ['nullable', 'array'],
            'weekdays.*' => ['integer', 'between:1,7'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $nextOrder = (int) $collection->media()->max('sort_order');

        foreach ($request->file('files') as $file) {
            $mime = $file->getMimeType();

            $type = str_starts_with($mime, 'video/')
                ? 'video'
                : 'image';

            $path = $file->store('ads/' . $collection->id, 'public');

            $nextOrder++;

            AdMedia::create([
                'ad_collection_id' => $collection->id,
                'type' => $type,
                'disk' => 'public',
                'path' => $path,
                'url' => null,

                'duration_seconds' => $data['duration_seconds'] ?? $collection->default_duration_seconds,
                'link_url' => $data['link_url'] ?? null,

                'starts_at' => $data['starts_at'] ?? null,
                'ends_at' => $data['ends_at'] ?? null,
                'daily_start_time' => $data['daily_start_time'] ?? null,
                'daily_end_time' => $data['daily_end_time'] ?? null,
                'weekdays' => $data['weekdays'] ?? null,

                'sort_order' => $nextOrder,
                'is_active' => true,
            ]);
        }

        return back()->with('success', 'Archivos subidos correctamente.');
    }

    public function edit(AdMedia $media)
    {
        $media->load('collection');

        return view('admin.ads.media-edit', compact('media'));
    }

    public function update(Request $request, AdMedia $media)
    {
        $data = $request->validate([
            'file' => [
                'nullable',
                'file',
                'mimetypes:image/jpeg,image/png,image/webp,image/gif,video/mp4,video/webm,video/quicktime',
                'max:204800',
            ],
            'type' => ['required', 'in:image,video'],
            'url' => ['nullable', 'url', 'max:500'],
            'title' => ['nullable', 'string', 'max:255'],
            'caption' => ['nullable', 'string'],
            'link_url' => ['nullable', 'url', 'max:500'],
            'duration_seconds' => ['nullable', 'integer', 'min:2', 'max:300'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'daily_start_time' => ['nullable', 'date_format:H:i'],
            'daily_end_time' => ['nullable', 'date_format:H:i'],
            'weekdays' => ['nullable', 'array'],
            'weekdays.*' => ['integer', 'between:1,7'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $collection = $media->collection;

        $updateData = [
            'type' => $data['type'],
            'url' => $data['url'] ?? null,
            'title' => $data['title'] ?? null,
            'caption' => $data['caption'] ?? null,
            'link_url' => $data['link_url'] ?? null,
            'duration_seconds' => $data['duration_seconds'] ?? null,
            'starts_at' => $data['starts_at'] ?? null,
            'ends_at' => $data['ends_at'] ?? null,
            'daily_start_time' => $data['daily_start_time'] ?? null,
            'daily_end_time' => $data['daily_end_time'] ?? null,
            'weekdays' => $data['weekdays'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->has('is_active'),
        ];

        if ($request->hasFile('file')) {
            if ($media->path && Storage::disk($media->disk ?: 'public')->exists($media->path)) {
                Storage::disk($media->disk ?: 'public')->delete($media->path);
            }

            $file = $request->file('file');
            $mime = $file->getMimeType();

            $type = str_starts_with($mime, 'video/')
                ? 'video'
                : 'image';

            $path = $file->store('ads/' . $media->ad_collection_id, 'public');

            $updateData['type'] = $type;
            $updateData['disk'] = 'public';
            $updateData['path'] = $path;
            $updateData['url'] = null;
        }

        $media->update($updateData);

        return redirect()
            ->route('admin.ads.media.create', $collection)
            ->with('success', 'Publicidad actualizada correctamente.');
    }

    public function destroy(AdMedia $media)
    {
        if ($media->path && Storage::disk($media->disk ?: 'public')->exists($media->path)) {
            Storage::disk($media->disk ?: 'public')->delete($media->path);
        }

        $media->delete();

        return back()->with('success', 'Archivo eliminado correctamente.');
    }
}