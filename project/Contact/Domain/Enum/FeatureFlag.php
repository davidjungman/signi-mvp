<?php declare(strict_types = 1);

namespace App\Contact\Domain\Enum;

enum FeatureFlag: int
{
    case IS_EDITABLE = 0;
    case UNKNOWN_FIRST_FLAG = 1;
    case UNKNOWN_SECOND_FLAG = 2;
}
