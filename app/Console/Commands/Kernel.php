<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Registrar comandos personalizados
     */
    protected $commands = [
        \App\Console\Commands\CrearAdmin::class,
    ];

    /**
     * Definir el horario de ejecución de tareas programadas
     */
    protected function schedule(Schedule $schedule): void
    {
        //
    }

    /**
     * Registrar los comandos de Artisan
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
