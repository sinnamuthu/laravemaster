<?php

namespace App\Services;

use App\Models\Patient;

class AppointmentService
{
    public function create(array $data)
    {
        return Patient::create($data);

        echo json_encode($data);
    }


}
