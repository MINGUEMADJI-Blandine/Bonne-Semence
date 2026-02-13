<?php

namespace App\Repository;

use App\Entity\Activite;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Activite>
 */
class ActiviteRepository extends ServiceEntityRepository
{
    // Ordre des jours de la semaine
    private const ORDER_DAYS = [
        'lundi' => 1,
        'mardi' => 2,
        'mercredi' => 3,
        'jeudi' => 4,
        'vendredi' => 5,
        'samedi' => 6,
        'dimanche' => 7,
    ];

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Activite::class);
    }

    /**
     * Trouve toutes les activités triées par jour (ordre chronologique) et heure
     * @return Activite[]
     */
    public function findAllOrdered(): array
    {
        $activites = $this->findAll();
        
        // Tri personnalisé pour respecter l'ordre des jours de la semaine
        usort($activites, function($a, $b) {
            // Comparer d'abord par jour
            $dayA = self::ORDER_DAYS[$a->getJourSemaine()] ?? 8;
            $dayB = self::ORDER_DAYS[$b->getJourSemaine()] ?? 8;
            
            if ($dayA !== $dayB) {
                return $dayA <=> $dayB;
            }
            
            // Si même jour, comparer par heure
            if ($a->getHeureDebut() && $b->getHeureDebut()) {
                return $a->getHeureDebut() <=> $b->getHeureDebut();
            }
            
            return 0;
        });
        
        return $activites;
    }

    /**
     * Trouve les activités par jour
     * @param string $jour
     * @return Activite[]
     */
    public function findByJour(string $jour): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.jourSemaine = :jour')
            ->setParameter('jour', $jour)
            ->orderBy('a.heureDebut', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve les activités actives
     * @return Activite[]
     */
    public function findActives(): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.estActive = :active')
            ->setParameter('active', true)
            ->orderBy('a.jourSemaine', 'ASC')
            ->addOrderBy('a.heureDebut', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function save(Activite $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Activite $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}