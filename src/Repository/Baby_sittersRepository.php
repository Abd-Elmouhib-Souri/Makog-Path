<?php
// src/Repository/Baby_sittersRepository.php

namespace App\Repository;

use App\Entity\Baby_sitters;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Baby_sitters>
 */
class Baby_sittersRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Baby_sitters::class);
    }

    // SAUVEGARDER (add / edit)
    public function save(Baby_sitters $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    // SUPPRIMER
    public function remove(Baby_sitters $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    // TOUTES LES BABY-SITTERS TRIÉES PAR DATE DE CRÉATION (plus récent en premier)
    public function findAllOrderedByIdDesc(): array
    {
        return $this->createQueryBuilder('b')
            ->join('b.professional', 'prof')
            ->addSelect('prof')
            ->orderBy('prof.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    // SEULEMENT LES BABY-SITTERS ACTIVES
    public function findActiveOrderedByIdDesc(): array
    {
        return $this->createQueryBuilder('b')
            ->join('b.professional', 'prof')
            ->where('b.isActive = :active')
            ->setParameter('active', true)
            ->orderBy('prof.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    // RECHERCHE PAR NOM, EMAIL OU TÉLÉPHONE
    public function search(string $query): array
    {
        return $this->createQueryBuilder('b')
            ->join('b.professional', 'prof')
            ->where('b.nom LIKE :query')
            ->orWhere('b.email LIKE :query')
            ->orWhere('b.telephone LIKE :query')
            ->setParameter('query', '%' . $query . '%')
            ->orderBy('prof.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    // BONUS : BABY-SITTERS AVEC FORMATION SECOURISME
    public function findWithSecourismeTraining(): array
    {
        return $this->createQueryBuilder('b')
            ->join('b.professional', 'prof')
            ->where('b.formation_secourisme = :trained')
            ->setParameter('trained', true)
            ->andWhere('b.isActive = :active')
            ->setParameter('active', true)
            ->orderBy('prof.id', 'DESC')
            ->getQuery()
            ->getResult();
    }
}