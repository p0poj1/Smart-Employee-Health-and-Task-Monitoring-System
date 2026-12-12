<?php

use App\Services\BurnoutAiService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('sehtms:run-ai', function (BurnoutAiService $ai) {
    $count = $ai->evaluateAllEmployees();
    $this->info("Automated AI assessed {$count} employee(s) successfully.");
})->purpose('Run automated native Laravel burnout AI for all employees');

// Automatically sweep & assess all employees every 5 minutes in the background
Schedule::command('sehtms:run-ai')->everyFiveMinutes()->withoutOverlapping();