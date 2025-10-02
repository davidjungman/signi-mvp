<?php declare(strict_types = 1);

namespace App\Workspace\Domain\Enum;

enum LegalType: string
{
    case NATURE_PERSON = 'nature';
    case LEGAL_PERSON = 'legal';
    case CITIZEN = 'citizen';
}
