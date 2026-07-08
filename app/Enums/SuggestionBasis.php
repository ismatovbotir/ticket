<?php

namespace App\Enums;

enum SuggestionBasis: string
{
    case Velocity = 'velocity';
    case Threshold = 'threshold';
    case None = 'none';
}
