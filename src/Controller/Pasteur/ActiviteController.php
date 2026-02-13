<?php

namespace App\Controller\Pasteur;

use App\Entity\Activite;
use App\Form\ActiviteType;
use App\Repository\ActiviteRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/pasteur/activite')]
class ActiviteController extends AbstractController
{
    #[Route('/', name: 'pasteur_activite_index', methods: ['GET'])]
    public function index(ActiviteRepository $activiteRepository): Response
    {
        // Récupérer toutes les activités triées
        $activites = $activiteRepository->findAllOrdered();

        return $this->render('pasteur/activite.html.twig', [
            'activites' => $activites,
            'action' => 'index',
        ]);
    }

    #[Route('/new', name: 'pasteur_activite_new', methods: ['GET', 'POST'])]
    public function new(Request $request, ActiviteRepository $activiteRepository): Response
    {
        $activite = new Activite();
        
        // Valeurs par défaut
        $activite->setHeureDebut(new \DateTime('09:00:00'));
        $activite->setHeureFin(new \DateTime('10:00:00'));
        
        $form = $this->createForm(ActiviteType::class, $activite);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $activiteRepository->save($activite, true);

            $this->addFlash('success', 'L\'activité a été ajoutée avec succès.');

            return $this->redirectToRoute('pasteur_activite_index');
        }

        return $this->render('pasteur/activite.html.twig', [
            'activite' => $activite,
            'form' => $form->createView(),
            'action' => 'new',
        ]);
    }

    #[Route('/{id}', name: 'pasteur_activite_show', methods: ['GET'])]
    public function show(Activite $activite): Response
    {
        return $this->render('pasteur/activite.html.twig', [
            'activite' => $activite,
            'action' => 'show',
        ]);
    }

    #[Route('/{id}/edit', name: 'pasteur_activite_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Activite $activite, ActiviteRepository $activiteRepository): Response
    {
        $form = $this->createForm(ActiviteType::class, $activite);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $activiteRepository->save($activite, true);

            $this->addFlash('success', 'L\'activité a été modifiée avec succès.');

            return $this->redirectToRoute('pasteur_activite_index');
        }

        return $this->render('pasteur/activite.html.twig', [
            'activite' => $activite,
            'form' => $form->createView(),
            'action' => 'edit',
        ]);
    }

    #[Route('/{id}', name: 'pasteur_activite_delete', methods: ['POST'])]
    public function delete(Request $request, Activite $activite, ActiviteRepository $activiteRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$activite->getId(), $request->request->get('_token'))) {
            $activiteRepository->remove($activite, true);
            
            $this->addFlash('success', 'L\'activité a été supprimée avec succès.');
        }

        return $this->redirectToRoute('pasteur_activite_index');
    }
}