<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Jobs\SimularTelemetriasJob;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        // Ejecuta simulaciones cada 10s dentro de cada minuto, evitando solapamientos
        $schedule->call(function () {
            for ($i = 0; $i < 6; $i++) {
                // Ejecutar la lógica directamente sin depender de queue worker
                (new SimularTelemetriasJob())->handle();
                sleep(10);
            }
        })->everyMinute()->withoutOverlapping();
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}