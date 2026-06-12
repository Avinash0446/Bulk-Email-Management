<?php

namespace App\Services;

use App\Repositories\Contracts\ContactRepositoryInterface;

class ContactImportService
{
    public function __construct(
        protected ContactRepositoryInterface $repo
    ) {}

    public function process(string $path): void
    {
        logger('CSV IMPORT STARTED');
        $file = fopen($path, 'r');
        if (!$file) {
            logger('Unable to open file');
            return;
        }
        $header = fgetcsv($file);
        if (!$header) {
            logger('Empty CSV header');
            return;
        }

        $header = array_map(fn($h) => strtolower(trim($h)), $header);
        $contacts = [];
        while (($row = fgetcsv($file)) !== false) {
            if (count($row) !== count($header)) {
                continue;
            }
            $row = array_combine($header, $row);
            if (empty($row['email'])) {
                continue;
            }
            $email = $row['email'];
            unset($row['email']);
            $contacts[] = [
                'email' => $email,
                'custom_fields' => json_encode($row),
                'created_at' => now(),
                'updated_at' => now(),
            ];
            if (count($contacts) >= 500) {
                $this->repo->insertMany($contacts);
                $contacts = [];
            }
        }

        fclose($file);
        if (!empty($contacts)) {
            $this->repo->insertMany($contacts);
        }
        logger('CSV IMPORT COMPLETED');
    }
}