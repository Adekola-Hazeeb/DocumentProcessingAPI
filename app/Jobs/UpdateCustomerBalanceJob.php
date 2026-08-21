<?php

namespace App\Jobs;

use App\Models\Customer;
use App\Models\Import;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UpdateCustomerBalanceJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public array $backoff = [5, 15, 30]; 

    public function __construct(public array $rows, public Import $import) {}

    public function handle(): void
    {
        if ($this->batch()?->cancelled()) {
            Log::info("Batch for import #{$this->import->id} has been cancelled. Stopping job.");
            return;
        }

        DB::transaction(function () {
            foreach ($this->rows as [$name, $amount]) {
                $customer = Customer::firstOrCreate(
                    ['name' => trim($name)],
                    ['balance' => 0]
                );
                $customer->increment('balance', (float) $amount);
            }
        });

        $this->import->increment('processed_rows', count($this->rows));
    }

    public function failed(\Throwable $exception): void
    {        Log::error("Chunk failed for import #{$this->import->id}: {$exception->getMessage()}"); }
}