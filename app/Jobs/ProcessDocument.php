<?php

namespace App\Jobs;

use App\Models\Document;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProcessDocument implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Document $document) {}

    public function handle(): void
    {
        $this->document->update(['status' => 'processing']);

        sleep(5);

        $contents = Storage::disk('public')->get($this->document->file_path);
        $wordCount = str_word_count(strip_tags($contents));

        $this->document->update([
            'status' => 'processed',
            'word_count' => $wordCount,
        ]);

        Log::info("Document #{$this->document->id} ({$this->document->original_name}) processed. Word count: {$wordCount}");
    }
}