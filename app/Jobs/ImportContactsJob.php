<?php

namespace App\Jobs;

use App\Services\ContactImportService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class ImportContactsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public string $path;

    public function __construct(string $path)
    {
        $this->path = $path;
    }

public function handle(ContactImportService $service): void
{
    logger('Job started');
    logger('Stored path from DB: ' . $this->path);
    logger('Exists in job: ' . (Storage::exists($this->path) ? 'YES' : 'NO'));
    logger('Resolved path: ' . Storage::path($this->path));

    if (!Storage::exists($this->path)) {
        logger('CSV file not found');
        return;
    }

    $service->process(Storage::path($this->path));
}
}
