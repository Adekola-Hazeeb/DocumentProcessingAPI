<?php

namespace App\Console\Commands;

use App\Models\Customer;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

#[Signature('app:add-daily-interest')]
#[Description('Command description')]
class AddDailyInterest extends Command
{
    protected $signature = 'add-daily-interest';
    protected $description = 'Add daily interest to all customers';
    public function handle()
    {
        $count = Customer::query()->increment('balance', 10);
        Log::info("Added daily interest to {$count} customers.");
        $this->info("Added daily interest to {$count} customers.");
    }
}
