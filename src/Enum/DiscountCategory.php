<?php

namespace App\Enum;

enum DiscountCategory: string
{
    case PERCENTAGE = 'percentage'; // default
    case FIXED = 'fixed'; // fixed amount off
    case FREE_SHIPPING = 'free_shipping'; // free shipping
}
