<?php

namespace App\Jobs\Batch;

use App\Jobs\GenerateImportSummaryJob;
use App\Models\Import;
use Illuminate\Bus\Batch;

class MarkImportCompleted
{
    public function __construct(public Import $import) {}

    public function __invoke(Batch $batch): void
    {
        GenerateImportSummaryJob::dispatch($this->import);
    }
}