<?php

namespace App\Jobs\Batch;

use App\Models\Import;
use Illuminate\Bus\Batch;
use Illuminate\Support\Facades\Log;
use Throwable;

class MarkImportFailed
{
    public function __construct(public Import $import) {}

    public function __invoke(Batch $batch, Throwable $e): void
    {
        $this->import->update(['status' => 'failed']);
        Log::error("Import #{$this->import->id} batch failed: {$e->getMessage()}");
    }
}