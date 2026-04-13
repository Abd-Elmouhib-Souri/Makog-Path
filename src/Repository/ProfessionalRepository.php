<?php
// src/Repository/ProfessionalRepository.php
namespace App\Repository;

use App\Entity\Professional;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Professional>
 */
class ProfessionalRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Professional::class);
    }

    public function save(Professional $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Professional $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findByService(string $serviceId): array
    {
        return $this->createQueryBuilder('p')
            ->where(':serviceId MEMBER OF p.specialties')
            ->setParameter('serviceId', $serviceId)
            ->getQuery()
            ->getResult();
    }

    public function search(string $query, int $page = 1, int $limit = 10): Paginator
    {
        $queryBuilder = $this->createQueryBuilder('p')
            ->where('p.name LIKE :query')
            ->orWhere(':query MEMBER OF p.specialties')
            ->setParameter('query', '%'.$query.'%')
            ->orderBy('p.createdAt', 'DESC');

        return $this->paginate($queryBuilder->getQuery(), $page, $limit);
    }

    private function paginate($dql, $page = 1, $limit = 10): Paginator
    {
        $paginator = new Paginator($dql);
        $paginator->getQuery()
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit);

        return $paginator;
    }

    public function findRecent(int $limit = 5): array
    {
        return $this->createQueryBuilder('p')
            ->orderBy('p.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}