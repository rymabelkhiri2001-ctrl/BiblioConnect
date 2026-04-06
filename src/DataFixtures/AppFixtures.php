<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Auteur;
use App\Entity\Categorie;
use App\Entity\Langue;
use App\Entity\Livre;
use App\Entity\Reservation;
use App\Entity\Favori;
use App\Entity\Commentaire;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher) {}

    public function load(ObjectManager $manager): void
    {
        // Langues
        $langues = [];
        foreach (['Français', 'Anglais', 'Arabe', 'Espagnol'] as $nom) {
            $langue = new Langue();
            $langue->setNom($nom);
            $manager->persist($langue);
            $langues[] = $langue;
        }

        // Catégories
        $categories = [];
        foreach (['Roman', 'Science', 'Histoire', 'Informatique', 'Philosophie'] as $nom) {
            $categorie = new Categorie();
            $categorie->setNom($nom);
            $categorie->setDescription('Catégorie ' . $nom);
            $manager->persist($categorie);
            $categories[] = $categorie;
        }

        // Auteurs
        $auteurs = [];
        $auteursData = [
            ['Hugo', 'Victor', 'Grand écrivain français'],
            ['Camus', 'Albert', 'Écrivain et philosophe français'],
            ['Zola', 'Émile', 'Romancier naturaliste français'],
            ['Orwell', 'George', 'Écrivain britannique'],
        ];
        foreach ($auteursData as [$nom, $prenom, $bio]) {
            $auteur = new Auteur();
            $auteur->setNom($nom);
            $auteur->setPrenom($prenom);
            $auteur->setBiographie($bio);
            $manager->persist($auteur);
            $auteurs[] = $auteur;
        }

        // Livres
        $livres = [];
        $livresData = [
            ['Les Misérables', 'Un grand roman français', 5, $auteurs[0], $categories[0], $langues[0]],
            ['L\'Étranger', 'Roman philosophique', 3, $auteurs[1], $categories[4], $langues[0]],
            ['Germinal', 'Roman naturaliste', 4, $auteurs[2], $categories[0], $langues[0]],
            ['1984', 'Roman dystopique', 6, $auteurs[3], $categories[0], $langues[1]],
            ['La Peste', 'Roman philosophique', 2, $auteurs[1], $categories[4], $langues[0]],
        ];
        foreach ($livresData as [$titre, $desc, $stock, $auteur, $categorie, $langue]) {
            $livre = new Livre();
            $livre->setTitre($titre);
            $livre->setDescription($desc);
            $livre->setStock($stock);
            $livre->setDateAjout(new \DateTime());
            $livre->setAuteur($auteur);
            $livre->setCategorie($categorie);
            $livre->setLangue($langue);
            $manager->persist($livre);
            $livres[] = $livre;
        }

        // Users
        $admin = new User();
        $admin->setNom('Admin');
        $admin->setPrenom('Super');
        $admin->setEmail('admin@biblio.com');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setDateInscription(new \DateTime());
        $admin->setIsVerified(true);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'Admin1234'));
        $manager->persist($admin);

        $librarian = new User();
        $librarian->setNom('Biblio');
        $librarian->setPrenom('Jean');
        $librarian->setEmail('librarian@biblio.com');
        $librarian->setRoles(['ROLE_LIBRARIAN']);
        $librarian->setDateInscription(new \DateTime());
        $librarian->setIsVerified(true);
        $librarian->setPassword($this->passwordHasher->hashPassword($librarian, 'Biblio1234'));
        $manager->persist($librarian);

        $user = new User();
        $user->setNom('Dupont');
        $user->setPrenom('Marie');
        $user->setEmail('user@biblio.com');
        $user->setRoles(['ROLE_USER']);
        $user->setDateInscription(new \DateTime());
        $user->setIsVerified(true);
        $user->setPassword($this->passwordHasher->hashPassword($user, 'User1234'));
        $manager->persist($user);

        // Réservation
        $reservation = new Reservation();
        $reservation->setUtilisateur($user);
        $reservation->setLivre($livres[0]);
        $reservation->setDateReservation(new \DateTime());
        $reservation->setStatut('en_attente');
        $manager->persist($reservation);

        // Favori
        $favori = new Favori();
        $favori->setUtilisateur($user);
        $favori->setLivre($livres[1]);
        $favori->setDateAjout(new \DateTime());
        $manager->persist($favori);

        // Commentaire
        $commentaire = new Commentaire();
        $commentaire->setUtilisateur($user);
        $commentaire->setLivre($livres[0]);
        $commentaire->setContenu('Excellent livre, je le recommande !');
        $commentaire->setNote(5);
        $commentaire->setDateCommentaire(new \DateTime());
        $commentaire->setIsModere(false);
        $manager->persist($commentaire);

        $manager->flush();

        echo "✅ Fixtures chargées avec succès !\n";
    }
}