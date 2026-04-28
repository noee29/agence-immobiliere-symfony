<?php

namespace App\Controller;

use App\Entity\Biens;
use App\Form\BiensType;
use App\Repository\BiensRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;

class AdminBiensController extends AbstractController
{
    private $biensRepository;
    private $entityManager;

    public function __construct(BiensRepository $biensRepository, EntityManagerInterface $entityManager)
    {
        $this->biensRepository = $biensRepository;
        $this->entityManager = $entityManager;
    }

    #[Route('/admin', name: 'admin_biens_index')]
    public function index(): Response
    {
        $biens = $this->biensRepository->findAll();
        return $this->render('admin/index.html.twig', [
            'biens' => $biens
        ]);
    }

    #[Route('/admin/ajouter', name: 'admin_ajouter_biens')]
    public function ajouter(Request $request): Response
    {
        $bien = new Biens();
        $form = $this->createForm(BiensType::class, $bien);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->persist($bien);
            $this->entityManager->flush();
            $this->addFlash('success', 'Le bien a été ajouté avec succès.');
            return $this->redirectToRoute('admin_biens_index');
        }

        return $this->render('admin/ajouter.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/admin/biens/{id}', name: 'admin_modifier_biens', methods: ['GET', 'POST'])]
    public function modifier(Request $request, Biens $biens): Response
    {
        $form = $this->createForm(BiensType::class, $biens);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->flush();
            $this->addFlash('success', 'Le bien a été modifié avec succès.');
            return $this->redirectToRoute('admin_biens_index');
        }

        return $this->render('admin/modifier.html.twig', [
            'bien' => $biens,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/admin/biens/{id}/supprimer', name: 'admin_supprimer_biens', methods: ['POST'])]
    public function supprimer(Request $request, ?Biens $biens): Response
    {
        if (!$biens) {
            $this->addFlash('error', 'Le bien que vous essayez de supprimer n\'existe pas.');
            return $this->redirectToRoute('admin_biens_index');
        }

        if ($this->isCsrfTokenValid('supprimer' . $biens->getId(), $request->request->get('_token'))) {
            $this->entityManager->remove($biens);
            $this->entityManager->flush();
            $this->addFlash('success', 'Le bien a été supprimé avec succès.');
        } else {
            $this->addFlash('error', 'Erreur lors de la suppression du bien : jeton CSRF invalide.');
        }
        return $this->redirectToRoute('admin_biens_index');
    }
}