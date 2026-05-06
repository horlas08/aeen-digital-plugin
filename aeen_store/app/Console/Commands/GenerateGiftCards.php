<?php

namespace App\Console\Commands;

use App\Services\GiftCardService;
use Illuminate\Console\Command;

class GenerateGiftCards extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'aeen:generate-gift-cards {name} {balance} {count=10}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Bulk generate unique gift card codes.';

    /**
     * Execute the console command.
     */
    public function handle(GiftCardService $service)
    {
        $name = $this->argument('name');
        $balance = (float) $this->argument('balance');
        $count = (int) $this->argument('count');

        $this->info("Generating {$count} gift cards for '{$name}' with balance of {$balance}...");

        $bar = $this->output->createProgressBar($count);
        $bar->start();

        for ($i = 0; $i < $count; $i++) {
            $service->create($name, $balance);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("Successfully generated {$count} gift cards.");
    }
}
