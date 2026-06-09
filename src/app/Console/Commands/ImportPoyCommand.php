<?php

namespace App\Console\Commands;

use App\Models\Player;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ImportPoyCommand extends Command
{
    protected $signature = 'wsop:import-poy {--source= : URL to fetch POY scores from}';

    protected $description = 'Import POY scores from external resource (runs hourly)';

    public function handle()
    {
        $source = $this->option('source');

        if ($source) {
            $this->importFromUrl($source);
        } else {
            $this->importRandom();
        }

        $this->info('POY scores updated successfully.');
    }

    /**
     * Import POY scores from an external URL.
     * Expected JSON format: [{"name": "Player Name", "score": 100}, ...]
     */
    protected function importFromUrl(string $url): void
    {
        try {
            $response = Http::timeout(30)->get($url);

            if (!$response->successful()) {
                $this->error("Failed to fetch data from {$url}: HTTP {$response->status()}");
                Log::error("POY import failed: HTTP {$response->status()} from {$url}");
                return;
            }

            $data = $response->json();

            if (!is_array($data)) {
                $this->error('Invalid response format. Expected JSON array.');
                Log::error('POY import: invalid response format');
                return;
            }

            $updated = 0;
            foreach ($data as $entry) {
                if (!isset($entry['name']) || !isset($entry['score'])) {
                    continue;
                }

                $player = Player::where('name', $entry['name'])->first();
                if ($player) {
                    $player->update([
                        'poy_score' => (int) $entry['score'],
                        'poy_updated_at' => now(),
                    ]);
                    $updated++;
                }
            }

            $this->info("Updated {$updated} players.");
            Log::info("POY import: updated {$updated} players from {$url}");

        } catch (\Exception $e) {
            $this->error("Import failed: {$e->getMessage()}");
            Log::error("POY import exception: {$e->getMessage()}");
        }
    }

    /**
     * Generate random POY scores for all players (for demo/testing).
     */
    protected function importRandom(): void
    {
        $players = Player::all();
        $updated = 0;

        foreach ($players as $player) {
            $player->update([
                'poy_score' => rand(0, 500),
                'poy_updated_at' => now(),
            ]);
            $updated++;
        }

        $this->info("Generated random POY scores for {$updated} players.");
        Log::info("POY import: random scores generated for {$updated} players");
    }
}
