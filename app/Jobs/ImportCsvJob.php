<?php

namespace App\Jobs;

use App\Models\Import;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Storage;
use App\Jobs\Batch\MarkImportCompleted;
use App\Jobs\Batch\MarkImportFailed;

class ImportCsvJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;

    public function __construct(public Import $import) {}

    public function handle(): void
    {
        $fullPath = Storage::disk('local')->path($this->import->file_path);
        $handle = fopen($fullPath, 'r');
        fgetcsv($handle);

        $rows = [];
        while (($row = fgetcsv($handle)) !== false) {
            $rows[] = $row;
        }
        fclose($handle);

        $this->import->update(['total_rows' => count($rows), 'status' => 'processing']);

        
        $chunks = array_chunk($rows, 5);
        $jobs = collect($chunks)->map(fn ($chunk) => new UpdateCustomerBalanceJob($chunk, $this->import));

Bus::batch($jobs)
    ->then(new MarkImportCompleted($this->import))
    ->catch(new MarkImportFailed($this->import))
    ->name("Import #{$this->import->id}")
    ->dispatch();
    }
}