<?php declare(strict_types = 1);

namespace App\Contact\Domain\Dto\ContactView;

readonly class FeatureFlag
{
    public function __construct(
        public bool $isEditable,
    ) {
    }
}
