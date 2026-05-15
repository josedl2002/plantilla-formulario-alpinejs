<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\Contracts\StatisticsServiceInterface;
use Illuminate\Http\JsonResponse;

class SseController extends Controller
{
    public function __construct(private readonly StatisticsServiceInterface $stats) {}

    public function poll(): JsonResponse
    {
        return response()->json($this->stats->aggregate());
    }
}
