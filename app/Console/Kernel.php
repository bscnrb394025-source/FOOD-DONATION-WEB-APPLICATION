<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        $schedule->call(function () {
            \App\Models\Donation::where('status', 'pledged')
                ->whereDate('expiry_date', '<', now()->toDateString())
                ->update(['status' => 'expired']);
        })->daily();
    }
}
