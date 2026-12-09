<?php

namespace App\Enums;

enum ProductType: string
{
    case MACHINE = 'machine';
    case COFFEE = 'coffee';
    case SPARE_PART = 'spare_part';
    case ACCESSORY = 'accessory';
    case SERVICE = 'service';
    case OTHER = 'other';
}
