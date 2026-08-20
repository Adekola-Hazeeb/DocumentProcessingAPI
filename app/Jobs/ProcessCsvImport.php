<?php

namespace App\Jobs;

use App\Models\Customer;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProcessCsvImport implements ShouldQueue
{
    use Queueable, Dispatchable, InteractsWithQueue, SerializesModels;

    public function __construct(public string $filePath)
    {
    }
    public function handle(): void
    {
        $fullPath = Storage::disk('local')->path($this->filePath);
        $handle = fopen($fullPath, 'r');
        $header = fgetcsv($handle);
        $processedCount = 0;
        while (($row = fgetcsv($handle)) !== false) {
            [$name, $balance] = $row;
            $customer = Customer::firstOrCreate(['name' => trim($name)], ['balance' => $balance]);
            $customer->increment('balance', (float) $balance);
        }
        $processedCount++;
        fclose($handle);
        Log::info("CSV Import successful. Processed $processedCount rows from CSV file: {$this->filePath}");
    }
}
