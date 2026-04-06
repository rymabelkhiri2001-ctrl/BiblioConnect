<?php

namespace App\Controller;

use App\Entity\Favori;
use App\Repository\FavoriRepository;
use App\Repository\LivreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/favori')]
class FavoriController extends AbstractController
{
    #[Route('/add/{id}', name: 'app_favori_add', methods: ['POST'])]
    public function add(int $id, LivreRepository $livreRepository, FavoriRepository $favoriRepository, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $livre = $livreRepository->find($id);

        if (!$livre) {
            throw $this->createNotFoundException('Livre non trouvé');
        }

        // Vérifier si déjà en favori
        $existingFavori = $favoriRepository->findOneBy([
            'utilisateur' => $this->getUser(),
            'livre' => $livre,
        ]);

        if ($existingFavori) {
            $this->addFlash('error', 'Ce livre est déjà dans vos favoris.');
            return $this->redirectToRoute('app_livre_show', ['id' => $id]);
        }

        $favori = new Favori();
        $favori->setUtilisateur($this->getUser());
        $favori->setLivre($livre);
        $favori->setDateAjout(new \DateTime());

        $entityManager->persist($favori);
        $entityManager->flush();

        $this->addFlash('success', 'Livre ajouté aux favoris !');
        return $this->redirectToRoute('app_user_favoris');
    }

    #[Route('/mes-favoris', name: 'app_user_favoris', methods: ['GET'])]
    public function mesFavoris(FavoriRepository $favoriRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $favoris = $favoriRepository->findBy([
            'utilisateur' => $this->getUser()
        ]);

        return $this->render('favori/mes_favoris.html.twig', [
            'favoris' => $favoris,
        ]);
    }

    #[Route('/remove/{id}', name: 'app_favori_remove', methods: ['POST'])]
    public function remove(int $id, FavoriRepository $favoriRepository, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $favori = $favoriRepository->find($id);

        if ($favori && $favori->getUtilisateur() === $this->getUser()) {
            $entityManager->remove($favori);
            $entityManager->flush();
            $this->addFlash('success', 'Livre retiré des favoris.');
        }

        return $this->redirectToRoute('app_user_favoris');
    }
}