<?php declare(strict_types = 1);

namespace App\Contact\Infrastructure\Repository;

use App\Contact\Domain\Entity\Contact;
use App\Shared\Infrastructure\Repository\BaseRepository;
use Doctrine\ORM\EntityManagerInterface;

/** @extends BaseRepository<Contact>
 */
class ContactRepository extends BaseRepository
{
    public function __construct(
        EntityManagerInterface $registry,
    ) {
        parent::__construct($registry, Contact::class);
    }

    /**
     * @return Contact[]
     */
    public function search(
        int $workspaceId,
        ?string $firstname,
        ?string $lastname,
        ?string $email,
    ): array {
        $qb = $this->createQueryBuilder('contact');

        // this additional select is here just to solve doctrines N+1 issue
        // could be added to createQueryBuilder and override it for parent
        // imo not necessary for this MVP
        $qb
            ->innerJoin('contact.workspace', 'workspace')
            ->addSelect('workspace');

        $qb
            ->andWhere('contact.workspace = :workspace')
            ->setParameter('workspace', $workspaceId);

        if ($firstname !== null) {
            $qb->andWhere('contact.firstname = :firstname')
                ->setParameter('firstname', $firstname);
        }

        if ($lastname !== null) {
            $qb->andWhere('contact.lastname = :lastname')
                ->setParameter('lastname', $lastname);
        }

        if ($email !== null) {
            $qb->andWhere('contact.email = :email')
                ->setParameter('email', $email);
        }

        /** @var Contact[] $result */
        $result = $qb->getQuery()->getResult();

        return $result;
    }
}
