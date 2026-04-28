<?php

namespace App\Controller;

use App\Entity\Favori;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class UserController extends AbstractController
{
    #[Route('/mon-compte', name: 'mon_compte')]
    public function monCompte(): Response
    {
        // Vérifie si l'utilisateur est connecté
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY'); // Restreint aux utilisateurs connectés

        $user = $this->getUser();
        $favoris = $user->getFavoris(); // Récupère la liste des favoris

        return $this->render('User/mon_compte.html.twig', [
            'user' => $user,
            'favoris' => $favoris,
        ]);
    }

    #[Route('/mon-compte/favori/{id}/supprimer', name: 'mon_compte_supprimer_favori', methods: ['POST'])]
    public function supprimerFavori(Favori $favori, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY'); // Restreint aux utilisateurs connectés

        $user = $this->getUser();
        // Vérifie que le favori appartient bien à l'utilisateur connecté
        if ($favori->getUtilisateur() !== $user) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas supprimer ce favori.');
        }

        $em->remove($favori);
        $em->flush();

        $this->addFlash('success', 'Le bien a été retiré de vos favoris.');

        return $this->redirectToRoute('mon_compte');
    }
}