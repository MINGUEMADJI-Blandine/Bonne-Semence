<?php

namespace App\Controller\Pasteur;

use App\Entity\Membre;
use App\Form\MembreType;
use App\Repository\MembreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/pasteur/membre')]
class MembreController extends AbstractController
{
    #[Route('/', name: 'pasteur_membre_index', methods: ['GET'])]
    public function index(MembreRepository $membreRepository): Response
    {
        return $this->render('pasteur/membre.html.twig', [
            'membres' => $membreRepository->findAllOrderedByName(),
        ]);
    }

    #[Route('/new', name: 'pasteur_membre_new', methods: ['GET', 'POST'])]
    public function new(Request $request, MembreRepository $membreRepository): Response
    {
        $membre = new Membre();
        $form = $this->createForm(MembreType::class, $membre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $membreRepository->save($membre, true);

            $this->addFlash('success', 'Le membre a été ajouté avec succès.');

            return $this->redirectToRoute('pasteur_membre_index');
        }

        return $this->render('pasteur/membre.html.twig', [
            'membre' => $membre,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'pasteur_membre_show', methods: ['GET'])]
    public function show(Membre $membre): Response
    {
        return $this->render('pasteur/membre.html.twig', [
            'membre' => $membre,
        ]);
    }

    #[Route('/{id}/edit', name: 'pasteur_membre_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Membre $membre, MembreRepository $membreRepository): Response
    {
        $form = $this->createForm(MembreType::class, $membre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $membreRepository->save($membre, true);

            $this->addFlash('success', 'Le membre a été modifié avec succès.');

            return $this->redirectToRoute('pasteur_membre_index');
        }

        return $this->render('pasteur/membre.html.twig', [
            'membre' => $membre,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'pasteur_membre_delete', methods: ['POST'])]
    public function delete(Request $request, Membre $membre, MembreRepository $membreRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$membre->getId(), $request->request->get('_token'))) {
            $membreRepository->remove($membre, true);
            
            $this->addFlash('success', 'Le membre a été supprimé avec succès.');
        }

        return $this->redirectToRoute('pasteur_membre_index');
    }
}