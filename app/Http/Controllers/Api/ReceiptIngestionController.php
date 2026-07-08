<?php

namespace App\Http\Controllers\Api;

use App\Enums\IngestionSource;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ReceiptIngestionRequest;
use App\Jobs\ProcessReceiptIngestion;
use App\Models\ApiIngestionLog;
use App\Models\Pos;
use Illuminate\Http\JsonResponse;

class ReceiptIngestionController extends Controller
{
    public function __invoke(ReceiptIngestionRequest $request): JsonResponse
    {
        /** @var Pos $pos */
        $pos = $request->attributes->get('pos');

        $data = $request->validated();

        $log = ApiIngestionLog::create([
            'source' => IngestionSource::ShopReceipt,
            'location_id' => $pos->location_id,
            'payload' => $data,
        ]);

        ProcessReceiptIngestion::dispatch($log->id, $pos->location_id, $pos->id, $data);

        return response()->json(['status' => 'accepted'], 202);
    }
}
