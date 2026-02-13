<?php

namespace App\Controller\Pasteur;

use App\Repository\MembreRepository;
use App\Repository\EquipeDirigeanteRepository;
use App\Repository\ActiviteRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/pasteur')]
class DashboardController extends AbstractController
{
    #[Route('/', name: 'pasteur_dashboard')]
    public function index(
        MembreRepository $membreRepo,
        EquipeDirigeanteRepository $equipeRepo,
        ActiviteRepository $activiteRepo
    ): Response {
        $totalMembres = count($membreRepo->findAll());
        $totalEquipe = count($equipeRepo->findAll());
        $totalActivites = count($activiteRepo->findAll());

        return $this->render('pasteur/dashboard.html.twig', [
            'totalMembres' => $totalMembres,
            'totalEquipe' => $totalEquipe,
            'totalActivites' => $totalActivites,
        ]);
    }

    #[Route('/recherche', name: 'search_global', methods: ['GET'])]
    public function searchGlobal(
        Request $request,
        MembreRepository $membreRepo,
        EquipeDirigeanteRepository $equipeRepo,
        ActiviteRepository $activiteRepo
    ): Response {
        $query = $request->query->get('q', '');
        
        // Si la requête est vide, rediriger vers le dashboard
        if (empty(trim($query))) {
            return $this->redirectToRoute('pasteur_dashboard');
        }

        // ============================================
        // RECHERCHE DANS LES MEMBRES
        // ============================================
        $membres = $membreRepo->createQueryBuilder('m')
            ->where('LOWER(m.nomComplet) LIKE LOWER(:query)')
            ->orWhere('m.telephone LIKE :query')
            ->orWhere('LOWER(m.fonction) LIKE LOWER(:query)')
            ->orWhere('LOWER(m.lieuNaissance) LIKE LOWER(:query)')
            ->orWhere('LOWER(m.nomPere) LIKE LOWER(:query)')
            ->orWhere('LOWER(m.nomMere) LIKE LOWER(:query)')
            ->setParameter('query', '%' . $query . '%')
            ->setMaxResults(20)
            ->getQuery()
            ->getResult();

        // ============================================
        // RECHERCHE DANS L'ÉQUIPE DIRIGEANTE
        // ============================================
        $equipes = $equipeRepo->createQueryBuilder('e')
            ->where('LOWER(e.nomComplet) LIKE LOWER(:query)')
            ->orWhere('LOWER(e.role) LIKE LOWER(:query)')
            ->orWhere('LOWER(e.description) LIKE LOWER(:query)')
            ->orWhere('e.telephone LIKE :query')  // CORRIGÉ: 'm' -> 'e'
            ->setParameter('query', '%' . $query . '%')
            ->setMaxResults(20)
            ->getQuery()
            ->getResult();

        // ============================================
        // RECHERCHE DANS LES ACTIVITÉS
        // ============================================
        $activites = $activiteRepo->createQueryBuilder('a')
            ->where('LOWER(a.titre) LIKE LOWER(:query)')
            ->orWhere('LOWER(a.description) LIKE LOWER(:query)')
            ->setParameter('query', '%' . $query . '%')
            ->setMaxResults(20)
            ->getQuery()
            ->getResult();

        return $this->render('pasteur/search.html.twig', [  // CORRIGÉ: nom du template
            'query' => $query,
            'membres' => $membres,
            'equipes' => $equipes,
            'activites' => $activites,
            'totalResults' => count($membres) + count($equipes) + count($activites),
        ]);
    }
}