<?php

namespace App\Enums;

enum BedStatus: string
{
    case Available = 'available';
    case Occupied = 'occupied';
    case Blocked = 'blocked';
    case Cleaning = 'cleaning';
    case Maintenance = 'maintenance';
}
