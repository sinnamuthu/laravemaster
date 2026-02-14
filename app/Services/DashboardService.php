<?php

namespace App\Services;

use App\Models\Patient;
use Illuminate\Support\Facades\Cache;

class DashboardService
{
    public function getTotalPatients()
    {
        return Cache::remember('total_patients', now()->addMinutes(5), function () {
            return Patient::count();
        });
    }
}
