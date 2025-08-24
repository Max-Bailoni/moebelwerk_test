<?php

namespace App\Enum;

enum ProductColor: string
{
    case CUSTOM = 'custom'; // default
    case NATURAL_UNTREATED = 'natural_untreated';
    case NATURAL_TREATED = 'natural_treated'; // varnished, oiled, etc.
    case WHITE = 'white';
    case CREAM = 'cream';
    case GREY_LIGHT = 'grey_light';
    case GREY_MEDIUM = 'grey_medium';
    case GREY_DARK = 'grey_dark';
    case BLACK = 'black';
    // Add more as needed

    public function label(): string
    {
        return $this->value;
    }
}
