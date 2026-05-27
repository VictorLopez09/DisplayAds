<?php

namespace App\Http\Controllers;

use App\Models\AdCollection;
use App\Models\AdMedia;
use Illuminate\Http\Request;

class PublicAdScreenController extends Controller
{
    public function show(string $slug)
    {
        $now = now();

        $collection = AdCollection::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->where(function ($query) use ($now) {
                $query->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', $now);
            })
            ->firstOrFail();

        $mediaQuery = $collection->media()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id');

        if ($collection->display_mode === 'video') {
            $mediaQuery->where('type', 'video');
        }

        $mediaItems = $mediaQuery
            ->get()
            ->filter(function (AdMedia $item) use ($now) {
                return $item->isVisibleAt($now) && filled($item->src);
            })
            ->values()
            ->map(function (AdMedia $item) use ($collection) {
                return [
                    'id' => $item->id,
                    'type' => $item->type,
                    'src' => $item->src,
                    'title' => $item->title ?: $collection->title,
                    'caption' => $item->caption,
                    'link_url' => $item->link_url,
                    'duration_seconds' => $item->duration_seconds ?: $collection->default_duration_seconds,
                ];
            })
            ->values();

        return view('screens.ads-show', [
            'collection' => $collection,
            'mediaItems' => $mediaItems,
        ]);
    }
}