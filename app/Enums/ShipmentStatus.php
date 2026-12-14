<?php

namespace App\Enums;

enum ShipmentStatus: string
{
    case PLANNED = 'planned';
    case PREPARED = 'prepared';
    case SHIPPED = 'shipped';
    case DELIVERED = 'delivered';
    case CANCELLED = 'cancelled';
}