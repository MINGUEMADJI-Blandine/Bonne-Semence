<?php

namespace App\Controller\Pasteur;

use App\Repository\MembreRepository;
use App\Repository\EquipeDirigeanteRepository;
use App\Repository\ActiviteRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/pasteur/api')]
class SearchController extends AbstractController
{
    #[Route('/search/suggestions', name: 'api_search_suggestions', methods: ['GET'])]
    public function suggestions(
        Request $request,
        MembreRepository $membreRepo,
        EquipeDirigeanteRepository $equipeRepo,
        ActiviteRepository $activiteRepo
    ): JsonResponse {
        $query = $request->query->get('q', '');
        
        // Si la requête est trop courte, ne rien retourner
        if (strlen(trim($query)) < 2) {
            return $this->json([]);
        }

        $suggestions = [];

        // ============================================
        // RECHERCHE DANS LES MEMBRES (limité à 5)
        // ============================================
        $membres = $membreRepo->createQueryBuilder('m')
            ->where('LOWER(m.nomComplet) LIKE LOWER(:query)')
            ->orWhere('m.telephone LIKE :query')
            ->orWhere('LOWER(m.fonction) LIKE LOWER(:query)')
            ->setParameter('query', '%' . $query . '%')
            ->setMaxResults(5)
            ->getQuery()
            ->getResult();

        foreach ($membres as $membre) {
            $suggestions[] = [
                'type' => 'membre',
                'icon' => 'bi-person-fill',
                'title' => $membre->getNomComplet(),
                'subtitle' => 'Membre - ' . ($membre->getTelephone() ?? 'N/A') . 
                             ($membre->getFonction() ? ' • ' . $membre->getFonction() : ''),
                'url' => $this->generateUrl('pasteur_membre_show', ['id' => $membre->getId()])
            ];
        }

        // ============================================
        // RECHERCHE DANS L'ÉQUIPE DIRIGEANTE (limité à 3)
        // ============================================
        $equipes = $equipeRepo->createQueryBuilder('e')
            ->where('LOWER(e.nomComplet) LIKE LOWER(:query)')
            ->orWhere('LOWER(e.role) LIKE LOWER(:query)')
            ->orWhere('LOWER(e.description) LIKE LOWER(:query)')
            ->setParameter('query', '%' . $query . '%')
            ->setMaxResults(3)
            ->getQuery()
            ->getResult();

        foreach ($equipes as $equipe) {
            $suggestions[] = [
                'type' => 'equipe',
                'icon' => 'bi-star-fill',
                'title' => $equipe->getNomComplet(),
                'subtitle' => 'Équipe - ' . $equipe->getRole(),
                'url' => $this->generateUrl('pasteur_equipe_show', ['id' => $equipe->getId()])
            ];
        }

        // ============================================
        // RECHERCHE DANS LES ACTIVITÉS (limité à 3)
        // ============================================
        $activites = $activiteRepo->createQueryBuilder('a')
            ->where('LOWER(a.titre) LIKE LOWER(:query)')
            ->orWhere('LOWER(a.description) LIKE LOWER(:query)')
            ->setParameter('query', '%' . $query . '%')
            ->setMaxResults(3)
            ->getQuery()
            ->getResult();

        foreach ($activites as $activite) {
            $suggestions[] = [
                'type' => 'activite',
                'icon' => 'bi-calendar-event',
                'title' => $activite->getNom(),
                'subtitle' => 'Activité',
                'url' => $this->generateUrl('pasteur_activite_show', ['id' => $activite->getId()])
            ];
        }

        return $this->json($suggestions);
    }
}
