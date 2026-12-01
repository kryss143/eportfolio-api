<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\WorkHistoryResource;
use App\Models\WorkHistory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class WorkHistoryController extends Controller
{
    use FallbackData;

    public function index(Request $request): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        $workHistories = $this->withFallback(
            fn () => WorkHistory::orderBy('order', 'asc')->orderBy('created_at', 'desc')->paginate($validated['per_page'] ?? 15),
            'work_histories'
        );

        return WorkHistoryResource::collection($workHistories);
    }

    public function show(string $id): WorkHistoryResource
    {
        $workHistory = $this->withFallbackSingle(
            fn () => WorkHistory::find($id),
            'work_histories',
            'id',
            $id
        );

        abort_unless($workHistory, 404, 'Work history not found.');

        return new WorkHistoryResource($workHistory);
    }
}
