<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class ImportBapGrades extends Command
{
    protected $signature = 'import:bapgrades';
    protected $description = 'Import BAP grades from JSON file';

    public function handle()
    {
        $file = storage_path('app/BAPgrade-1.json');

        if (!file_exists($file)) {
            $this->error("❌ File BAPgrade-1.json not found in storage/app/");
            return Command::FAILURE;
        }

        // Read file and remove BOM if present
        $json = file_get_contents($file);
        $json = preg_replace('/^\xEF\xBB\xBF/', '', $json);

        $data = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->error("❌ Failed to decode JSON file: " . json_last_error_msg());
            return Command::FAILURE;
        }

        // Normalize keys (replace spaces with underscore, lowercase)
        $normalized = collect($data)->map(function ($item) {
            $fixed = [];
            foreach ($item as $key => $value) {
                $newKey = strtolower(str_replace(' ', '_', $key));
                $fixed[$newKey] = $value;
            }
            return $fixed;
        });

        // 👉 Example insert to DB (adjust model/table as needed)
        foreach ($normalized as $row) {
            // Example: dd($row) para makita format
            // StudentGrade::create($row);
        }

        $this->info("✅ Imported " . count($normalized) . " records successfully!");
        return Command::SUCCESS;
    }
}
