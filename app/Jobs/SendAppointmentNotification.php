<?php

namespace App\Jobs;

use App\Models\Patient;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Bus\Dispatchable;

class SendAppointmentNotification implements ShouldQueue
{
   use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

   public Patient $patient;

    /**
     * Create a new job instance.
     */
    public function __construct(Patient $patient)
    {
        //

        $this->patient = $patient;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //

         logger('Notification sent for appointment ID: ' . $this->patient->name);
    }
}
