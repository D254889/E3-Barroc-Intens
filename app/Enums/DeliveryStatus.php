<?php

namespace App\Enums;

enum DeliveryStatus: string
{
    case PLANNED = 'planned';
    case PREPARED = 'prepared';
    case SHIPPED = 'shipped';
    case DELIVERED = 'delivered';
    case PARTIALLY_DELIVERED = 'partially_delivered';
    case CANCELLED = 'cancelled';
}