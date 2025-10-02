<?php declare(strict_types = 1);

namespace App\Contact\App\Api;

use App\Contact\Domain\Dto\ContactView\ResponseDto;
use App\Contact\Domain\Provider\ContactProvider;
use App\Workspace\Domain\Entity\Workspace;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Get(
    path: '/api/v1/workspace/{workspaceId}/contact',
    summary: 'List contacts for a workspace',
    tags: ['Contact'],
    parameters: [
        new OA\Parameter(
            name: 'workspaceId',
            in: 'path',
            required: true,
            schema: new OA\Schema(type: 'integer')
        ),
        new OA\Parameter(
            name: 'firstname',
            description: 'If not provided, this parameter is ignored.',
            in: 'query',
            required: false,
            schema: new OA\Schema(type: 'string')
        ),
        new OA\Parameter(
            name: 'lastname',
            description: 'If not provided, this parameter is ignored.',
            in: 'query',
            required: false,
            schema: new OA\Schema(type: 'string')
        ),
        new OA\Parameter(
            name: 'email',
            description: 'If not provided, this parameter is ignored.',
            in: 'query',
            required: false,
            schema: new OA\Schema(type: 'string')
        ),
    ],
    responses: [
        new OA\Response(
            response: 200,
            description: 'List of contacts',
            content: new Model(type: ResponseDto::class)
        ),
    ]
)]
class ListContactController extends AbstractController
{
    public function __construct(
        protected readonly ContactProvider $contactProvider,
    ) {
    }

    // I could use Symfony Convertor to fetch me Workspace entity, but that would make addition select to db
    // but let's assume we want to minimize the requests to db
    // I was also thinking about making the parameters dynamic if there would be more than 3
    // with validation check against configuration, but I believe in our case this is more readable.
    #[Route('/api/v1/workspace/{workspaceId}/contact', methods: ['GET'])]
    public function list(
        int $workspaceId,
        #[MapQueryParameter]
        ?string $firstname = null,
        #[MapQueryParameter]
        ?string $lastname = null,
        #[MapQueryParameter]
        ?string $email = null,
    ): JsonResponse {
        $data = $this->contactProvider->provide($workspaceId, $firstname, $lastname, $email);

        return $this->json($data);
    }
}
