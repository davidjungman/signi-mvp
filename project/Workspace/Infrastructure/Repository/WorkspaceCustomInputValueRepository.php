<?php declare(strict_types = 1);

namespace App\Workspace\Infrastructure\Repository;

use App\Contact\Domain\Entity\Contact;
use App\Shared\Infrastructure\Repository\BaseRepository;
use App\Workspace\Domain\Entity\WorkspaceCustomInputValue;
use Doctrine\ORM\EntityManagerInterface;

/**
 * @extends BaseRepository<WorkspaceCustomInputValue>
 */
class WorkspaceCustomInputValueRepository extends BaseRepository
{
    public function __construct(
        EntityManagerInterface $registry,
    ) {
        parent::__construct($registry, WorkspaceCustomInputValue::class);
    }

    /**
     * @return WorkspaceCustomInputValue[]
     */
    public function findByContact(Contact $contact): array
    {
        $qb = $this->createQueryBuilder('workspaceCustomInputValue');

        $qb
            ->addSelect('workspaceCustomInput')
            ->addSelect('contact')
            ->addSelect('contactGroups')
            ->innerJoin('workspaceCustomInputValue.workspaceCustomInput', 'workspaceCustomInput')
            ->innerJoin('workspaceCustomInputValue.contact', 'contact')
            ->innerJoin('contact.contactGroups', 'contactGroups')
            ->andWhere('workspaceCustomInputValue.contact = :contact')
            ->setParameter('contact', $contact->getId());

        /** @var WorkspaceCustomInputValue[] $result */
        $result = $qb->getQuery()->getResult();

        return $result;
    }
}
