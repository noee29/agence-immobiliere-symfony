<?php

namespace App\Controller;

use App\Entity\Biens;
use App\Entity\Favori;
use App\Repository\BiensRepository;
use App\Repository\FavoriRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;

class BiensController extends AbstractController
{
    #[Route('/biens', name: 'biens')]
    public function index(Request $request, BiensRepository $biensRepository): Response
    {
        $queryBuilder = $biensRepository->createQueryBuilder('b')
            ->orderBy('b.id', 'DESC');

        if ($prixMin = $request->query->get('prix_min')) {
            $queryBuilder->andWhere('b.prix >= :prixMin')
                ->setParameter('prixMin', $prixMin);
        }
        if ($prixMax = $request->query->get('prix_max')) {
            $queryBuilder->andWhere('b.prix <= :prixMax')
                ->setParameter('prixMax', $prixMax);
        }
        if ($ville = $request->query->get('ville')) {
            $queryBuilder->andWhere('b.ville LIKE :ville')
                ->setParameter('ville', '%' . $ville . '%');
        }
        if ($surfaceMin = $request->query->get('surface_min')) {
            $queryBuilder->andWhere('b.surface >= :surfaceMin')
                ->setParameter('surfaceMin', $surfaceMin);
        }
        if ($surfaceMax = $request->query->get('surface_max')) {
            $queryBuilder->andWhere('b.surface <= :surfaceMax')
                ->setParameter('surfaceMax', $surfaceMax);
        }
        if ($nombrePieces = $request->query->get('nombre_pieces')) {
            if ($nombrePieces === '6+') {
                $queryBuilder->andWhere('b.nombrePieces >= :nombrePieces')
                    ->setParameter('nombrePieces', 6);
            } else {
                $queryBuilder->andWhere('b.nombrePieces = :nombrePieces')
                    ->setParameter('nombrePieces', $nombrePieces);
            }
        }
        if ($statut = $request->query->get('statut')) {
            if ($statut === 'disponible') {
                $queryBuilder->andWhere('b.vendu = :vendu')
                    ->setParameter('vendu', false);
            } elseif ($statut === 'vendu') {
                $queryBuilder->andWhere('b.vendu = :vendu')
                    ->setParameter('vendu', true);
            }
        }

        $biens = $queryBuilder->getQuery()->getResult();

        return $this->render('biens/index.html.twig', [
            'biens' => $biens,
        ]);
    }

    #[Route('/biens/{slug}-{id}', name: 'biens.show')]
    public function show(string $slug, Biens $biens): Response
    {
        if ($biens->getSlug() !== $slug) {
            return $this->redirectToRoute('biens.show', [
                'id' => $biens->getId(),
                'slug' => $biens->getSlug()
            ], 301);
        }

        return $this->render('biens/show.html.twig', [
            'bien' => $biens,
        ]);
    }

    #[Route('/biens/{id}/favori', name: 'biens.favori', methods: ['POST'])]
    public function toggleFavori(Biens $bien, EntityManagerInterface $em, FavoriRepository $favoriRepository, Request $request): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY'); // Restreint aux utilisateurs connectés

        $user = $this->getUser();
        $favori = $favoriRepository->findOneBy(['utilisateur' => $user, 'bien' => $bien]);

        if ($favori) {
            // Supprime le favori si déjà existant
            $em->remove($favori);
            $message = 'Bien retiré des favoris.';
        } else {
            // Ajoute le favori
            $favori = new Favori();
            $favori->setUtilisateur($user);
            $favori->setBien($bien);
            $em->persist($favori);
            $message = 'Bien ajouté aux favoris !';
        }

        $em->flush();
        $this->addFlash('success', $message);

        return $this->redirectToRoute('biens.show', [
            'id' => $bien->getId(),
            'slug' => $bien->getSlug()
        ]);
    }
}