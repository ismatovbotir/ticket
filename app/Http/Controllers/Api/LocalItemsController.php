<?php

namespace App\Http\Controllers\Api;

use App\Enums\IngestionSource;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LocalItemsRequest;
use App\Jobs\ProcessLocalItemsBatch;
use App\Models\ApiIngestionLog;
use Illuminate\Http\JsonResponse;

class LocalItemsController extends Controller
{
    public function __invoke(LocalItemsRequest $request): JsonResponse
    {
        $items = $request->validated('items');

        $log = ApiIngestionLog::create([
            'source' => IngestionSource::LocalItems,
            'payload' => $items,
        ]);

        ProcessLocalItemsBatch::dispatch($log->id, $items);

        return response()->json(['status' => 'accepted'], 202);
    }
}
