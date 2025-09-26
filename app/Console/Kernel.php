<?php
namespace App\Console;

use App\Models\ClientRegistration;
use App\Models\FinishedClientRegistration;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->call(function () {
            $registrations = ClientRegistration::whereNull('rejection_reason')->get();

            foreach ($registrations as $registration) {
                $programDurationWeeks = $registration->program->duration_weeks ?? 12; // default 12 weeks
                $startDate            = $registration->updated_at;
                $endDate              = now();

                if ($startDate->diffInWeeks($endDate) >= $programDurationWeeks) {
                    // Move to finished table
                    FinishedClientRegistration::create([
                        'user_id'       => $registration->user_id,
                        'original_data' => json_encode($registration->toArray()),
                        'finished_at'   => now(),
                    ]);

                                             // Optional: delete or archive the old record
                    $registration->delete(); // or update a `status` column instead
                }
            }
        })->daily();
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
