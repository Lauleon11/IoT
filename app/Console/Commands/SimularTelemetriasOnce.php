<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\SimularTelemetriasJob;

class SimularTelemetriasOnce extends Command
{
    protected $signature = 'iot:simulate-once';
    protected $description = 'Ejecuta una simulación de telemetrías para dispositivos simulados';

    public function handle(): int
    {
        (new SimularTelemetriasJob())->handle();
        $this->info('Simulación ejecutada.');
        return self::SUCCESS;
    }
}