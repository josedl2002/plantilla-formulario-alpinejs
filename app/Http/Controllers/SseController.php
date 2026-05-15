<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\Contracts\StatisticsServiceInterface;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SseController extends Controller
{
    public function __construct(private readonly StatisticsServiceInterface $stats) {}

    public function stream(): StreamedResponse
    {
        return response()->stream(function () {
            session_write_close();
            set_time_limit(0);

            echo 'retry: 5000' . "\n\n";

            while (true) {
                if (connection_aborted()) break;

                $data = $this->stats->aggregate();
                echo 'data: ' . json_encode($data) . "\n\n";

                ob_flush();
                flush();

                sleep(5);
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no',
        ]);
    }
}
