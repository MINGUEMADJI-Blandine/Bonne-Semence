<?php

namespace App\Repository;

use App\Entity\EquipeDirigeante;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class EquipeDirigeanteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EquipeDirigeante::class);
    }

    public function save(EquipeDirigeante $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(EquipeDirigeante $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findAllOrdered(): array
    {
        return $this->createQueryBuilder('e')
            ->orderBy('e.ordre', 'ASC')
            ->addOrderBy('e.nomComplet', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère les membres groupés par catégorie
     */
    public function findAllGroupedByCategory(): array
    {
        $members = $this->findAllOrdered();
        $grouped = [];
        
        foreach ($members as $member) {
            $category = $member->getCategory();
            if (!isset($grouped[$category])) {
                $grouped[$category] = [];
            }
            $grouped[$category][] = $member;
        }
        
        return $grouped;
    }

    /**
     * Récupère les membres par rôle
     */
    public function findByRole(string $role): array
    {
        return $this->createQueryBuilder('e')
            ->where('e.role = :role')
            ->setParameter('role', $role)
            ->orderBy('e.ordre', 'ASC')
            ->getQuery()
            ->getResult();
    }
}