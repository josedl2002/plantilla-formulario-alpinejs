<?php

declare(strict_types=1);

namespace App\Services\Contracts;

interface StatisticsServiceInterface
{
    public function aggregate(): array;
    public function dashboard(): array;
    public function pendingEntities(): int;
}
