<?php

namespace App\Controller;

use App\Entity\Commentaire;
use App\Repository\CommentaireRepository;
use App\Repository\LivreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/commentaire')]
class CommentaireController extends AbstractController
{
    #[Route('/add/{id}', name: 'app_commentaire_add', methods: ['POST'])]
    public function add(int $id, Request $request, LivreRepository $livreRepository, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $livre = $livreRepository->find($id);

        if (!$livre) {
            throw $this->createNotFoundException('Livre non trouvé');
        }

        $contenu = $request->request->get('contenu');
        $note = (int) $request->request->get('note', 5);

        if ($note < 1 || $note > 5) {
            $note = 5;
        }

        $commentaire = new Commentaire();
        $commentaire->setUtilisateur($this->getUser());
        $commentaire->setLivre($livre);
        $commentaire->setContenu($contenu);
        $commentaire->setNote($note);
        $commentaire->setDateCommentaire(new \DateTime());
        $commentaire->setIsModere(false);

        $entityManager->persist($commentaire);
        $entityManager->flush();

        $this->addFlash('success', 'Commentaire ajouté avec succès !');
        return $this->redirectToRoute('app_livre_show', ['id' => $id]);
    }

    #[Route('/delete/{id}', name: 'app_commentaire_delete', methods: ['POST'])]
    public function delete(int $id, CommentaireRepository $commentaireRepository, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $commentaire = $commentaireRepository->find($id);

        if ($commentaire) {
            $entityManager->remove($commentaire);
            $entityManager->flush();
            $this->addFlash('success', 'Commentaire supprimé.');
        }

        return $this->redirectToRoute('app_admin_commentaires');
    }

    #[Route('/admin', name: 'app_admin_commentaires', methods: ['GET'])]
    public function adminCommentaires(CommentaireRepository $commentaireRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        return $this->render('commentaire/admin.html.twig', [
            'commentaires' => $commentaireRepository->findAll(),
        ]);
    }
}