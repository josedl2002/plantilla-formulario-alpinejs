<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\Contracts\StatisticsServiceInterface;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SseController extends Controller
{
    public function __construct(private readonly StatisticsServiceInterface $stats) {}

    public function sse(): StreamedResponse
    {
        $response = new StreamedResponse(function () {
            set_time_limit(0);

            $lastHash = null;

            while (true) {
                $data = $this->stats->aggregate();
                $hash = md5(json_encode($data));

                if ($hash !== $lastHash) {
                    echo 'data: ' . json_encode($data) . "\n\n";
                    if (ob_get_level()) ob_flush();
                    flush();
                    $lastHash = $hash;
                }

                sleep(5);

                if (connection_aborted()) break;
            }
        });

        $response->headers->set('Content-Type', 'text/event-stream');
        $response->headers->set('Cache-Control', 'no-cache');
        $response->headers->set('Connection', 'keep-alive');
        $response->headers->set('X-Accel-Buffering', 'no');

        return $response;
    }
}
