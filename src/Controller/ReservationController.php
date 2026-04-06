<?php

namespace App\Controller;

use App\Entity\Reservation;
use App\Repository\ReservationRepository;
use App\Repository\LivreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/reservation')]
class ReservationController extends AbstractController
{
    #[Route('/new/{id}', name: 'app_reservation_new', methods: ['POST'])]
    public function new(int $id, LivreRepository $livreRepository, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $livre = $livreRepository->find($id);

        if (!$livre) {
            throw $this->createNotFoundException('Livre non trouvé');
        }

        if ($livre->getStock() <= 0) {
            $this->addFlash('error', 'Ce livre n\'est plus disponible.');
            return $this->redirectToRoute('app_livre_show', ['id' => $id]);
        }

        $reservation = new Reservation();
        $reservation->setUtilisateur($this->getUser());
        $reservation->setLivre($livre);
        $reservation->setDateReservation(new \DateTime());
        $reservation->setStatut('en_attente');

        // Diminuer le stock
        $livre->setStock($livre->getStock() - 1);

        $entityManager->persist($reservation);
        $entityManager->flush();

        $this->addFlash('success', 'Réservation effectuée avec succès !');
        return $this->redirectToRoute('app_user_reservations');
    }

    #[Route('/mes-reservations', name: 'app_user_reservations', methods: ['GET'])]
    public function mesReservations(ReservationRepository $reservationRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $reservations = $reservationRepository->findBy([
            'utilisateur' => $this->getUser()
        ]);

        return $this->render('reservation/mes_reservations.html.twig', [
            'reservations' => $reservations,
        ]);
    }
}