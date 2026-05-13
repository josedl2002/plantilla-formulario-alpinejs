<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\Contracts\StatisticsServiceInterface;
use Illuminate\View\View;

class ResultadosController extends Controller
{
    public function __construct(private readonly StatisticsServiceInterface $stats) {}

    public function index(): View
    {
        return view('resultados.index', $this->stats->dashboard());
    }
}
