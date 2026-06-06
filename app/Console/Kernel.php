<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
  /**
   * The Artisan commands provided by your application.
   *
   * @var array
   */
  protected $commands = [
    //
  ];

  /**
   * Define the application's command schedule.
   *
   * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
   * @return void
   */
  protected function schedule(Schedule $schedule)
  {
    // Settle Co-op STK payments whose callback never arrived (callbacks are unreliable).
    $schedule->command('coop:reconcile-stk')
      ->everyTwoMinutes()
      ->withoutOverlapping()
      ->runInBackground();

    // Nightly database + uploads backup (off-box if BACKUP_DISK is configured).
    $schedule->command('backup:run')
      ->dailyAt('02:30')
      ->withoutOverlapping()
      ->runInBackground();
  }

  /**
   * Register the commands for the application.
   *
   * @return void
   */
  protected function commands()
  {
    $this->load(__DIR__ . '/Commands');

    require base_path('routes/console.php');
  }
}
