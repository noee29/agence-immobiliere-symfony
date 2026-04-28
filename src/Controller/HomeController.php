<?php
namespace App\Controller;

use App\Repository\BiensRepository;
use Symfony\Component\HttpFoundation\Response;
use Twig\Environment;
use Symfony\Component\Routing\Annotation\Route;

class HomeController
{
    /**
     * @var Environment
     */
    private $twig;

    public function __construct(Environment $twig)
    {
        $this->twig = $twig;
    }

    #[Route('/', name: 'home')]
    public function index(BiensRepository $repository): Response
    {
        $biens = $repository->findLatest();

        return new Response(
            $this->twig->render('pages/home.html.twig', [
                'biens' => $biens
            ]),
            200 // Code de statut HTTP
        );
    }
}