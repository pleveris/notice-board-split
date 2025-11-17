<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\UserGroupMembership;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<UserGroupMembership>
 *
 * @method UserGroupMembership|null find(int|string $id, $lockMode = null, $lockVersion = null)
 * @method UserGroupMembership|null findOneBy(array<string, mixed> $criteria, ?array<string, string> $orderBy = null)
 * @method UserGroupMembership[]    findAll()
 * @method UserGroupMembership[]    findBy(array<string, mixed> $criteria, ?array<string, string> $orderBy = null, ?int $limit = null, ?int $offset = null)
 */
class UserGroupMembershipRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UserGroupMembership::class);
    }

    public function save(UserGroupMembership $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(UserGroupMembership $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
