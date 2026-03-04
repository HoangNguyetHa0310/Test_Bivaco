<?php

namespace App\Console\Commands;

use App\Services\BonusCalculationService;
use Illuminate\Console\Command;

class CalculateBonusCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bonus:calculate {month} {year}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate bonus sharing for a specific month and year';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $month = $this->argument('month');
        $year = $this->argument('year');

        $service = app(BonusCalculationService::class);
        $service->calculateMonthlyBonus($month, $year);

        $this->info("Bonus calculated successfully for $month/$year");
    }
}
