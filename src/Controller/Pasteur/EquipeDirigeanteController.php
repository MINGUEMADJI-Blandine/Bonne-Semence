<?php

namespace App\Controller\Pasteur;

use App\Entity\EquipeDirigeante;
use App\Form\EquipeDirigeanteType;
use App\Repository\EquipeDirigeanteRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;
use Symfony\Component\HttpFoundation\File\Exception\FileException;

#[Route('/pasteur/equipe')]
class EquipeDirigeanteController extends AbstractController
{
    #[Route('/', name: 'pasteur_equipe_index', methods: ['GET'])]
    public function index(EquipeDirigeanteRepository $equipeRepository): Response
    {
        $equipes = $equipeRepository->findAllOrdered();

        return $this->render('pasteur/equipedirigeante.html.twig', [
            'equipes' => $equipes,
        ]);
    }

    #[Route('/new', name: 'pasteur_equipe_new', methods: ['POST'])]
    public function new(Request $request, EquipeDirigeanteRepository $equipeRepository, SluggerInterface $slugger): Response
    {
        // Vérification du token CSRF
        if (!$this->isCsrfTokenValid('equipe_new', $request->request->get('_token'))) {
            $this->addFlash('error', 'Token CSRF invalide');
            return $this->redirectToRoute('pasteur_equipe_index');
        }

        $equipe = new EquipeDirigeante();
        
        // Récupération des données du formulaire
        $equipe->setNomComplet($request->request->get('nom'));
        $equipe->setRole($request->request->get('role'));
        
        // Conversion du téléphone en int (supprimer les espaces)
        $telephone = $request->request->get('telephone');
        if ($telephone) {
            // Supprimer tous les caractères non numériques
            $telephone = preg_replace('/[^0-9]/', '', $telephone);
            // Convertir en int
            $equipe->setTelephone((int) $telephone);
        }
        
        $equipe->setDescription($request->request->get('description'));

        $equipeRepository->save($equipe, true);
        $this->addFlash('success', 'Le membre de l\'équipe a été ajouté avec succès.');

        return $this->redirectToRoute('pasteur_equipe_index');
    }

    #[Route('/{id}/edit', name: 'pasteur_equipe_edit', methods: ['POST'])]
    public function edit(Request $request, EquipeDirigeante $equipe, EquipeDirigeanteRepository $equipeRepository, SluggerInterface $slugger): Response
    {
        // Vérification du token CSRF
        if (!$this->isCsrfTokenValid('edit'.$equipe->getId(), $request->request->get('_token'))) {
            $this->addFlash('error', 'Token CSRF invalide');
            return $this->redirectToRoute('pasteur_equipe_index');
        }

        // Mise à jour des données
        $equipe->setNomComplet($request->request->get('nom'));
        $equipe->setRole($request->request->get('role'));
        
        // Conversion du téléphone en int (supprimer les espaces)
        $telephone = $request->request->get('telephone');
        if ($telephone) {
            // Supprimer tous les caractères non numériques
            $telephone = preg_replace('/[^0-9]/', '', $telephone);
            // Convertir en int
            $equipe->setTelephone((int) $telephone);
        } else {
            $equipe->setTelephone(null);
        }
        
        $equipe->setDescription($request->request->get('description'));

        $equipeRepository->save($equipe, true);
        $this->addFlash('success', 'Le membre de l\'équipe a été modifié avec succès.');

        return $this->redirectToRoute('pasteur_equipe_index');
    }

    #[Route('/{id}', name: 'pasteur_equipe_delete', methods: ['POST'])]
    public function delete(Request $request, EquipeDirigeante $equipe, EquipeDirigeanteRepository $equipeRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$equipe->getId(), $request->request->get('_token'))) {
         
            $equipeRepository->remove($equipe, true);
            $this->addFlash('success', 'Le membre de l\'équipe a été supprimé avec succès.');
        } else {
            $this->addFlash('error', 'Token CSRF invalide');
        }

        return $this->redirectToRoute('pasteur_equipe_index');
    }
}