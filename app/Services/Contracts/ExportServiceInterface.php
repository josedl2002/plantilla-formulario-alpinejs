<?php

declare(strict_types=1);

namespace App\Services\Contracts;

use Symfony\Component\HttpFoundation\StreamedResponse;

interface ExportServiceInterface
{
    public function toExcel(): StreamedResponse;
}
