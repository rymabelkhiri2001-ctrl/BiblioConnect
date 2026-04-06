<?php

namespace App\Tests;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Doctrine\ORM\EntityManagerInterface;

class UserLoginTest extends KernelTestCase
{
    public function testUserCreationAndLogin(): void
    {
        self::bootKernel();
        $container = static::getContainer();

        $entityManager = $container->get(EntityManagerInterface::class);
        $passwordHasher = $container->get(UserPasswordHasherInterface::class);

        // Créer un utilisateur de test
        $user = new User();
        $user->setNom('Test');
        $user->setPrenom('Login');
        $user->setEmail('testlogin@test.com');
        $user->setRoles(['ROLE_USER']);
        $user->setDateInscription(new \DateTime());
        $user->setIsVerified(false);

        $hashedPassword = $passwordHasher->hashPassword($user, 'Test1234');
        $user->setPassword($hashedPassword);

        $entityManager->persist($user);
        $entityManager->flush();

        // Vérifier que l'utilisateur existe en BD
        $userRepo = $entityManager->getRepository(User::class);
        $foundUser = $userRepo->findOneBy(['email' => 'testlogin@test.com']);

        $this->assertNotNull($foundUser);
        $this->assertEquals('Test', $foundUser->getNom());
        $this->assertEquals('Login', $foundUser->getPrenom());
        $this->assertContains('ROLE_USER', $foundUser->getRoles());

        // Vérifier que le mot de passe est correct
        $this->assertTrue(
            $passwordHasher->isPasswordValid($foundUser, 'Test1234')
        );

        // Nettoyer
        $entityManager->remove($foundUser);
        $entityManager->flush();

        echo "\n✅ Test login réussi !\n";
    }
}