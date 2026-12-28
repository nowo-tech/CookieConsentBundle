<?php

declare(strict_types=1);

namespace Nowo\CookieConsentBundle\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;
use LogicException;
use Nowo\CookieConsentBundle\Cache\ProfilesInvalidator;
use Nowo\CookieConsentBundle\Concurrency\RowVersionGuard;
use Nowo\CookieConsentBundle\Concurrency\StaleVersionException;
use Nowo\CookieConsentBundle\Doctrine\BundleManagerGuard;
use Nowo\CookieConsentBundle\Entity\CookieConsentConfig;
use Nowo\CookieConsentBundle\Entity\CookieDefinition;
use Nowo\TransactionDoctrine\DoctrineTransactionRunner;
use SortDirection;

use function iterator_to_array;
use function max;

/**
 * Doctrine repository for {@see CookieDefinition} entities.
 *
 * @extends ServiceEntityRepository<CookieDefinition>
 */
class CookieDefinitionRepository extends ServiceEntityRepository
{
    /**
     * Creates a new cookie definition repository.
     *
     * @param ManagerRegistry $registry The Doctrine manager registry
     * @param object|null $hostFlushReporter @deprecated since 2.0, ignored (the 1.35 host-flush probe of the removed host mode); removed in 3.0
     * @param ProfilesInvalidator|null $invalidator 2.4.0: DEL #2 of the profiles' process cache after {@see self::saveEdit()}'s runner returns
     */
    public function __construct(ManagerRegistry $registry, ?object $hostFlushReporter = null, private readonly ?ProfilesInvalidator $invalidator = null)
    {
        unset($hostFlushReporter);
        parent::__construct($registry, CookieDefinition::class);
    }

    /**
     * Saves the admin edit of an existing cookie definition in one transaction (1.33, REQ-RUNTIME-003 rules 1 and 4).
     *
     * The definition's row version is checked and advanced first (compare-and-swap, which also takes the row lock),
     * then the unit of work is flushed (the definition and its translations). A definition saved by someone else
     * since the page was opened throws {@see StaleVersionException} and nothing is written; a lock conflict is thrown
     * as `TransientStorageFailure` (409 + CONFLICT_001 on the admin route). The manager is never cleared or reset.
     *
     * @param CookieDefinition $definition The edited definition (managed by `$entityManager`, with the form's changes)
     * @param EntityManagerInterface $entityManager The manager of the bundle entities
     * @param int $expectedVersion The row version of the edited page (the form's hidden token)
     *
     * @throws LogicException 2.0: when `$entityManager` is not the bundle's manager or does not hold the entity (nothing is written)
     * @throws StaleVersionException when `$expectedVersion` is no longer the definition's version
     */
    public function saveEdit(CookieDefinition $definition, EntityManagerInterface $entityManager, int $expectedVersion): void
    {
        BundleManagerGuard::assertBundleManager($entityManager, $this->getEntityManager(), $definition, __METHOD__);

        DoctrineTransactionRunner::forConnection($entityManager->getConnection())->run(static function () use ($definition, $entityManager, $expectedVersion): void {
            RowVersionGuard::advance($entityManager, $definition, $expectedVersion);
            $entityManager->flush();
        });
        $this->invalidator?->writeReturned($entityManager->getConnection());
    }

    /**
     * Returns cookie definitions for a configuration profile ordered for display.
     *
     * @param CookieConsentConfig $config The consent configuration profile
     *
     * @return list<CookieDefinition> Ordered cookie definitions
     */
    public function findByConfigOrdered(CookieConsentConfig $config): array
    {
        return $this->findByConfigOrderedPaginated($config);
    }

    /**
     * 2.4.0: the cookie definitions of a profile by its id, ordered for display, translations eager-loaded. Works for an
     * unmanaged profile copy (the process cache): the query binds the id, never the entity.
     *
     * @return list<CookieDefinition>
     */
    public function findByConfigIdOrdered(int $configId): array
    {
        /** @var list<CookieDefinition> $definitions */
        $definitions = $this->orderedByConfigId($configId)->getQuery()->getResult();

        return $definitions;
    }

    /**
     * 2.4.0: whether a profile, by its id, has at least one cookie definition (see {@see self::findByConfigIdOrdered()}).
     */
    public function existsByConfigId(int $configId): bool
    {
        return (int) $this->createQueryBuilder('d')
            ->select('COUNT(d.id)')
            ->andWhere('IDENTITY(d.config) = :configId')
            ->setParameter('configId', $configId)
            ->getQuery()
            ->getSingleScalarResult() > 0;
    }

    private function orderedByConfigId(int $configId): QueryBuilder
    {
        return $this->createQueryBuilder('d')
            ->leftJoin('d.translations', 't')
            ->addSelect('t')
            ->andWhere('IDENTITY(d.config) = :configId')
            ->setParameter('configId', $configId)
            ->orderBy('d.sortOrder', SortDirection::Ascending)
            ->addOrderBy('d.name', SortDirection::Ascending);
    }

    /**
     * Returns a page of cookie definitions for a profile, with translations eager-loaded.
     *
     * @param CookieConsentConfig $config The consent configuration profile
     * @param int $page 1-based page number
     * @param int|null $pageSize Null returns all matching rows
     *
     * @return list<CookieDefinition> Ordered cookie definitions for the page
     */
    public function findByConfigOrderedPaginated(CookieConsentConfig $config, int $page = 1, ?int $pageSize = null): array
    {
        $qb = $this->createQueryBuilder('d')
            ->leftJoin('d.translations', 't')
            ->addSelect('t')
            ->andWhere('d.config = :config')
            ->setParameter('config', $config)
            ->orderBy('d.sortOrder', SortDirection::Ascending)
            ->addOrderBy('d.name', SortDirection::Ascending);

        if ($pageSize === null) {
            /** @var list<CookieDefinition> $definitions */
            $definitions = $qb->getQuery()->getResult();

            return $definitions;
        }

        $page     = max(1, $page);
        $pageSize = max(1, $pageSize);
        $qb->setFirstResult(($page - 1) * $pageSize)
            ->setMaxResults($pageSize);

        // The translations are fetch-joined: limit definitions, not SQL rows (one row per translation).
        /** @var list<CookieDefinition> $definitions */
        $definitions = iterator_to_array(new Paginator($qb->getQuery(), true), false);

        return $definitions;
    }

    /**
     * Returns whether at least one cookie definition exists for a configuration profile.
     *
     * Prefer this over loading the full inventory when only presence matters.
     */
    public function existsByConfig(CookieConsentConfig $config): bool
    {
        return $this->countByConfig($config) > 0;
    }

    /**
     * Counts cookie definitions for a configuration profile.
     */
    public function countByConfig(CookieConsentConfig $config): int
    {
        return (int) $this->createQueryBuilder('d')
            ->select('COUNT(d.id)')
            ->andWhere('d.config = :config')
            ->setParameter('config', $config)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
