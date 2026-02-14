<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Events\AppointmentCreated;
use App\Listeners\SendAppointmentEmail;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        //
         AppointmentCreated::class => [
            SendAppointmentEmail::class,
        ],
    ];

    public function boot(): void
    {
        //
    }
}
