<?php

namespace App\Enums;

enum AdmissionStatus: string
{
    case Admitted = 'admitted';
    case DischargeRequested = 'discharge_requested';
    case Discharged = 'discharged';
    case Cancelled = 'cancelled';
}
