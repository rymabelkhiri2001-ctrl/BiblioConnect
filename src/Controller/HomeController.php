<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        // Redirection selon le rôle
        if ($this->isGranted('ROLE_ADMIN')) {
            return $this->redirectToRoute('app_admin_dashboard');
        }

        if ($this->isGranted('ROLE_LIBRARIAN')) {
            return $this->redirectToRoute('app_librarian_dashboard');
        }

        if ($this->isGranted('ROLE_USER')) {
            return $this->redirectToRoute('app_user_dashboard');
        }

        // Si non connecté → page d'accueil publique
        return $this->render('home/index.html.twig');
    }

    #[Route('/user/dashboard', name: 'app_user_dashboard')]
    public function userDashboard(): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        return $this->render('dashboard/user.html.twig');
    }

    #[Route('/librarian/dashboard', name: 'app_librarian_dashboard')]
    public function librarianDashboard(): Response
    {
        $this->denyAccessUnlessGranted('ROLE_LIBRARIAN');
        return $this->render('dashboard/librarian.html.twig');
    }

    #[Route('/admin/dashboard', name: 'app_admin_dashboard')]
    public function adminDashboard(): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        return $this->render('dashboard/admin.html.twig');
    }
}