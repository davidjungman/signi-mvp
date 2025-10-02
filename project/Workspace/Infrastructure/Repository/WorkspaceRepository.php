<?php declare(strict_types = 1);

namespace App\Workspace\Infrastructure\Repository;

use App\Shared\Infrastructure\Repository\BaseRepository;
use App\Workspace\Domain\Entity\Workspace;
use Doctrine\ORM\EntityManagerInterface;

/**
 * @extends BaseRepository<Workspace>
 */
class WorkspaceRepository extends BaseRepository
{
    public function __construct(
        EntityManagerInterface $registry,
    ) {
        parent::__construct($registry, Workspace::class);
    }
}
