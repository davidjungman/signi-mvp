<?php declare(strict_types = 1);

namespace App\Contact\Domain\Dto\ContactView;

readonly class Group
{
    public function __construct(
        public int $id,
        public string $name,
    ) {
    }
}
