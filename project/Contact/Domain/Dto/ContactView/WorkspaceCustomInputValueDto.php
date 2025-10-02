<?php declare(strict_types = 1);

namespace App\Contact\Domain\Dto\ContactView;

readonly class WorkspaceCustomInputValueDto
{
    public function __construct(
        public int $id,
        public string $value,
        public ?int $workspaceCustomInputId,
        public ?string $workspaceCustomInputName,
        public ?int $userId,
        public int $contactId,
    ) {
    }
}
