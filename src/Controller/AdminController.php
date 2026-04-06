<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin')]
class AdminController extends AbstractController
{
    #[Route('/users', name: 'app_user_index', methods: ['GET'])]
    public function users(UserRepository $userRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        return $this->render('admin/users.html.twig', [
            'users' => $userRepository->findAll(),
        ]);
    }

    #[Route('/users/{id}/role', name: 'app_user_change_role', methods: ['POST'])]
    public function changeRole(int $id, Request $request, UserRepository $userRepository, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $user = $userRepository->find($id);

        if ($user) {
            $role = $request->request->get('role', 'ROLE_USER');
            $user->setRoles([$role]);
            $entityManager->flush();
            $this->addFlash('success', 'Rôle modifié avec succès !');
        }

        return $this->redirectToRoute('app_user_index');
    }

    #[Route('/reservations', name: 'app_admin_reservations', methods: ['GET'])]
    public function reservations(ReservationRepository $reservationRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        return $this->render('admin/reservations.html.twig', [
            'reservations' => $reservationRepository->findAll(),
        ]);
    }

    #[Route('/reservations/{id}/statut', name: 'app_admin_reservation_statut', methods: ['POST'])]
    public function changeStatut(int $id, Request $request, ReservationRepository $reservationRepository, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $reservation = $reservationRepository->find($id);

        if ($reservation) {
            $statut = $request->request->get('statut', 'en_attente');
            $reservation->setStatut($statut);
            $entityManager->flush();
            $this->addFlash('success', 'Statut modifié avec succès !');
        }

        return $this->redirectToRoute('app_admin_reservations');
    }
}