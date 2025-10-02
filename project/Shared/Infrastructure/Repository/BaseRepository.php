<?php declare(strict_types = 1);

namespace App\Shared\Infrastructure\Repository;

use App\Shared\Domain\Entity\IEntity;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityNotFoundException;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\ORM\NoResultException;
use Doctrine\ORM\QueryBuilder;

/**
 * @template TEntity of IEntity The type of the entity managed by this repository.
 */
abstract class BaseRepository
{
    /**
     * The underlying Doctrine EntityRepository instance configured for TEntity.
     * @var EntityRepository<TEntity>
     */
    private EntityRepository $repository;

    /**
     * Initializes the repository by obtaining the specific Doctrine EntityRepository
     * for the given entity class name from the EntityManager.
     *
     * @param EntityManagerInterface $entityManager The Doctrine EntityManager.
     * @param class-string<TEntity> $className The fully qualified class name of the entity (TEntity) this repository manages.
     */
    public function __construct(
        EntityManagerInterface $entityManager,
        protected readonly string $className,
    ) {
        /** @var EntityRepository<TEntity> $repository */
        $repository = $entityManager->getRepository($this->className);

        $this->repository = $repository;
    }

    /**
     * Finds an entity by its primary identifier (UUID).
     *
     * @return TEntity The found entity instance.
     * @throws EntityNotFoundException If no entity is found for the given ID.
     *         Note: Consider using a custom, potentially translatable exception here if needed.
     */
    public function find(int $id): IEntity
    {
        try {
            /** @var TEntity $result */
            $result = $this->createQueryBuilder('entity')
                ->andWhere('entity.id = :id')
                ->setParameter('id', $id)
                ->getQuery()
                ->getSingleResult();

            return $result;
        } catch (NoResultException $e) {
            throw new EntityNotFoundException(sprintf('Entity not found in %s by find() with id %s', $this->getEntityName(), $id));
        }
    }

    /**
     * Returns the fully qualified class name of the entity managed by this repository.
     *
     * @return class-string<TEntity>
     */
    public function getEntityName(): string
    {
        return $this->className;
    }

    /**
     * Retrieves all entities of the managed type.
     * Use with caution on large tables.
     *
     * @return array<int, TEntity> An array of all entity instances.
     */
    public function findAll(): array
    {
        /** @var array<int, TEntity> $result */
        $result = $this->createQueryBuilder('entity')
            ->getQuery()
            ->getResult();

        return $result;
    }

    /**
     * Counts all entities of the managed type.
     *
     * @return int<0, max> The total number of entities.
     * @throws NonUniqueResultException If the count query somehow returns non-unique result (highly unlikely).
     * @throws NoResultException If the count query returns no result (also unlikely for COUNT).
     */
    public function countAll(): int
    {
        /** @var int<0, max> $count */
        $count = $this->createQueryBuilder('entity')
            ->select('COUNT(entity.id)')
            ->getQuery()
            ->getSingleScalarResult();

        return $count;
    }

    /**
     * Finds a single entity that matches the given criteria.
     * Expects exactly one result.
     *
     * @param array<string, mixed> $criteria An array of field => value pairs to match. Handles NULL values correctly.
     * @param array<string, 'ASC'|'DESC'>|null $orderBy Optional ordering criteria (e.g., ['createdAt' => 'DESC']). Keys are field names, values are 'ASC' or 'DESC'.
     * @return TEntity The single entity matching the criteria.
     * @throws EntityNotFoundException If no entity matches the criteria.
     * @throws NonUniqueResultException If more than one entity matches the criteria.
     */
    public function findOneBy(array $criteria, array|null $orderBy = null): IEntity
    {
        $qb = $this->createQueryBuilder('entity');

        foreach ($criteria as $field => $value) {
            if ($value === null) {
                $qb->andWhere("entity.{$field} IS NULL");
                continue;
            }

            $qb->andWhere("entity.{$field} = :{$field}")
                ->setParameter($field, $value);
        }

        if ($orderBy !== null) {
            foreach ($orderBy as $field => $direction) {
                $qb->addOrderBy($field, $direction);
            }
        }

        try {
            /** @var TEntity $result */
            $result = $qb->getQuery()->getSingleResult();

            return $result;
        } catch (NoResultException $e) {
            throw new EntityNotFoundException(sprintf('Entity not found in %s by findOneBy method', $this->getEntityName()));
        }
    }

    /**
     * Creates a QueryBuilder instance for the managed entity.
     * This method serves as the primary factory for QueryBuilders within the repository.
     *
     * Subclasses can override this method to add default conditions (e.g., filtering soft-deleted items)
     * to *all* queries created through `getQueryBuilder` or internal methods like `find`, `findAll`, etc.
     * Any direct creation of QueryBuilder outside this method should be justified.
     *
     * @param string $alias The alias to use for the root entity in the query (defaults to 'e').
     * @return QueryBuilder A new QueryBuilder instance.
     */
    protected function createQueryBuilder(string $alias = 'e'): QueryBuilder
    {
        return $this->repository->createQueryBuilder("{$alias}");
    }
}
