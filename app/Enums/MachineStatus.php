<?php

namespace App\Enums;

enum MachineStatus: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case MAINTENANCE = 'maintenance';
    case DEFECTIVE = 'defective';
    case DECOMMISSIONED = 'decommissioned';
}