<?php

namespace App\Http\Controllers;

use App\Application\ListProducerAwardIntervals;
use Illuminate\Http\JsonResponse;

final class ProducerAwardIntervalController extends Controller
{
    public function __invoke(ListProducerAwardIntervals $intervals): JsonResponse
    {
        return response()->json($intervals->list());
    }
}
