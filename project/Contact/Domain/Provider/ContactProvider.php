<?php declare(strict_types = 1);

namespace App\Contact\Domain\Provider;

use App\Contact\Domain\Dto\ContactView\ResponseDto;
use App\Contact\Domain\Transformer\ContactTransformer;
use App\Contact\Infrastructure\Repository\ContactRepository;
use App\Workspace\Infrastructure\Repository\WorkspaceCustomInputValueRepository;

class ContactProvider
{
    public function __construct(
        protected readonly ContactRepository $contactRepository,
        protected readonly WorkspaceCustomInputValueRepository $workspaceCustomInputValueRepository,
        protected readonly ContactTransformer $contactTransformer,
    ) {
    }

    /**
     * @return ResponseDto[]
     */
    public function provide(
        int $workspaceId,
        ?string $firstname,
        ?string $lastname,
        ?string $email,
    ): array {
        $contacts = $this->contactRepository->search($workspaceId, $firstname, $lastname, $email);
        $data = [];

        // we could fetch all customInputValues and group them by contact if performance issues occur
        // imo its overengineering if this issue does not appear / we are not sure if we have high dozens or hundreds of results per request
        // if that would happen, we would still need to implement pagination
        // currently on my local machine have 200ms per request, which is nothing
        // 1 second if I fetch it with no filters - meaning we are looking for entire database - probably not our case here
        foreach ($contacts as $contact) {
            $workspaceCustomInputValues = $this->workspaceCustomInputValueRepository->findByContact($contact);
            $data[] = $this->contactTransformer->transform($contact->getWorkspace(), $contact, $workspaceCustomInputValues);
        }

        return $data;
    }
}
