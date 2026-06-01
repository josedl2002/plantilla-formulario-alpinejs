<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Services\Contracts\ExportServiceInterface;
use Symfony\Component\HttpFoundation\StreamedResponse;
class ExportarController extends Controller
{
    public function __construct(
        private readonly ExportServiceInterface $export
    ) {}
    public function excel(): StreamedResponse
    {
        return $this->export->toExcel();
    }
}
