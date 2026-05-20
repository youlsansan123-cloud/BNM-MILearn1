<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Annotation;
use App\Models\Resource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OfflineSyncController extends Controller
{
    public function syncResources(Request $request): JsonResponse
    {
        $resources = Resource::with(['module', 'auteur'])
            ->publie()
            ->where('is_offline_available', true)
            ->when($request->filled('updated_since'), function ($query) use ($request) {
                $query->where('updated_at', '>=', $request->date('updated_since'));
            })
            ->latest('updated_at')
            ->get();

        return response()->json([
            'resources' => $resources,
            'synced_at' => now()->toIso8601String(),
        ]);
    }

    public function syncAnnotations(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'annotations' => 'required|array',
            'annotations.*.resource_id' => 'required|exists:resources,id',
            'annotations.*.page' => 'nullable|integer|min:1',
            'annotations.*.contenu' => 'required|string',
            'annotations.*.position' => 'nullable|array',
            'annotations.*.type' => 'required|in:note,surlignage,marqueur',
        ]);

        $saved = collect($validated['annotations'])->map(function (array $annotation) use ($request) {
            return Annotation::updateOrCreate(
                [
                    'user_id' => $request->user()->id,
                    'resource_id' => $annotation['resource_id'],
                    'page' => $annotation['page'] ?? null,
                    'contenu' => $annotation['contenu'],
                    'type' => $annotation['type'],
                ],
                [
                    'position' => $annotation['position'] ?? null,
                ]
            );
        });

        return response()->json([
            'message' => 'Annotations synchronisees avec succes.',
            'annotations' => $saved,
        ]);
    }
}
