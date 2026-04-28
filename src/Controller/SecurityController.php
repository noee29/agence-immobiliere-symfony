<?php
namespace App\Controller;

use App\Entity\Utilisateur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route('/login', name: 'login')]
    public function login(AuthenticationUtils $authenticationUtils, Request $request): Response
    {
        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        if (!$this->getUser() && !$error) {
            $this->addFlash('info', 'Vous devez vous connecter pour accéder à cette page.');
        }

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route('/register', name: 'register')]
    public function register(Request $request, UserPasswordHasherInterface $passwordHasher, EntityManagerInterface $entityManager): Response
    {
        if ($request->isMethod('POST')) {
            $utilisateur = new Utilisateur();
            $utilisateur->setPrenom($request->request->get('prenom'));
            $utilisateur->setNom($request->request->get('nom'));
            $utilisateur->setEmail($request->request->get('email'));
            $hashedPassword = $passwordHasher->hashPassword($utilisateur, $request->request->get('password'));
            $utilisateur->setPassword($hashedPassword);
            $utilisateur->setRole(0); // Par défaut, ROLE_USER (0)

            $entityManager->persist($utilisateur);
            $entityManager->flush();

            return $this->redirectToRoute('login');
        }

        return $this->render('security/register.html.twig');
    }

    #[Route('/home', name: 'home')]
    public function home(EntityManagerInterface $entityManager): Response
    {
        $biens = $entityManager->getRepository('App\Entity\Biens')->findBy(['vendu' => 0], ['id' => 'DESC']);
        return $this->render('pages/home.html.twig', ['biens' => $biens]);
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {

    }

    #[Route('/admin', name: 'admin')]
    public function admin(): Response
    {
        return $this->render('admin/index.html.twig');
    }
}