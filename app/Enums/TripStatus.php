<?php

namespace App\Enums;

enum TripStatus: string
{
    case Requested = 'requested';
    case Completed = 'completed';
}
