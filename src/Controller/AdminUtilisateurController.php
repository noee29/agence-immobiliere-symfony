<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\UtilisateurType;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/utilisateurs')]
class AdminUtilisateurController extends AbstractController
{
    private $utilisateurRepository;
    private $entityManager;

    public function __construct(UtilisateurRepository $utilisateurRepository, EntityManagerInterface $entityManager)
    {
        $this->utilisateurRepository = $utilisateurRepository;
        $this->entityManager = $entityManager;
    }

    #[Route('/', name: 'admin_utilisateurs_index', methods: ['GET'])]
    public function index(): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN'); // Restreint aux admins

        $utilisateurs = $this->utilisateurRepository->findAll();
        return $this->render('admin/utilisateurs/index.html.twig', [
            'utilisateurs' => $utilisateurs,
        ]);
    }

    #[Route('/{id}/modifier', name: 'admin_utilisateurs_modifier', methods: ['GET', 'POST'])]
    public function modifier(Request $request, Utilisateur $utilisateur): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN'); // Restreint aux admins

        $form = $this->createForm(UtilisateurType::class, $utilisateur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->flush();
            $this->addFlash('success', 'L\'utilisateur a été modifié avec succès.');
            return $this->redirectToRoute('admin_utilisateurs_index');
        }

        return $this->render('admin/utilisateurs/modifier.html.twig', [
            'utilisateur' => $utilisateur,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}/supprimer', name: 'admin_utilisateurs_supprimer', methods: ['POST'])]
    public function supprimer(Request $request, Utilisateur $utilisateur): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN'); // Restreint aux admins

        if ($this->isCsrfTokenValid('supprimer' . $utilisateur->getId(), $request->request->get('_token'))) {
            // Supprime les favoris associés à l'utilisateur pour éviter les erreurs d'intégrité
            foreach ($utilisateur->getFavoris() as $favori) {
                $this->entityManager->remove($favori);
            }
            $this->entityManager->remove($utilisateur);
            $this->entityManager->flush();
            $this->addFlash('success', 'L\'utilisateur a été supprimé avec succès.');
        } else {
            $this->addFlash('error', 'Erreur lors de la suppression : jeton CSRF invalide.');
        }

        return $this->redirectToRoute('admin_utilisateurs_index');
    }
}