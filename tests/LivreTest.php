<?php

namespace App\Tests;

use App\Entity\Livre;
use App\Entity\Auteur;
use App\Entity\Categorie;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class LivreTest extends KernelTestCase
{
    public function testAjoutLivre(): void
    {
        self::bootKernel();
        $container = static::getContainer();

        $entityManager = $container->get(EntityManagerInterface::class);

        // Créer un auteur de test
        $auteur = new Auteur();
        $auteur->setNom('Hugo');
        $auteur->setPrenom('Victor');
        $auteur->setBiographie('Écrivain français');

        $entityManager->persist($auteur);

        // Créer une catégorie de test
        $categorie = new Categorie();
        $categorie->setNom('Roman');
        $categorie->setDescription('Romans littéraires');

        $entityManager->persist($categorie);

        // Créer un livre de test
        $livre = new Livre();
        $livre->setTitre('Les Misérables');
        $livre->setDescription('Un grand roman français');
        $livre->setStock(5);
        $livre->setDateAjout(new \DateTime());
        $livre->setAuteur($auteur);
        $livre->setCategorie($categorie);

        $entityManager->persist($livre);
        $entityManager->flush();

        // Vérifier que le livre existe en BD
        $livreRepo = $entityManager->getRepository(Livre::class);
        $foundLivre = $livreRepo->findOneBy(['titre' => 'Les Misérables']);

        $this->assertNotNull($foundLivre);
        $this->assertEquals('Les Misérables', $foundLivre->getTitre());
        $this->assertEquals(5, $foundLivre->getStock());
        $this->assertEquals('Hugo', $foundLivre->getAuteur()->getNom());
        $this->assertEquals('Roman', $foundLivre->getCategorie()->getNom());

        // Nettoyer
        $entityManager->remove($foundLivre);
        $entityManager->remove($auteur);
        $entityManager->remove($categorie);
        $entityManager->flush();

        echo "\n✅ Test ajout livre réussi !\n";
    }
}