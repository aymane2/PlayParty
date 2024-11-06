<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\PasswordHasherInterface;

class AdminDashboardControllerTest extends WebTestCase
{
    private function createAdminUser($client)
    {
        // Récupérer l'EntityManager pour accéder aux données
        $em = $client->getContainer()->get('doctrine')->getManager();

        // Vérifie si l'utilisateur existe déjà
        $existingUser = $em->getRepository(User::class)->findOneBy(['email' => 'admin@test.com']);
        if (!$existingUser) {
            // Crée un utilisateur admin
            $user = new User();
            $user->setEmail('admin@test.com');
            $user->setRoles(['ROLE_ADMIN']);

            // Encoder le mot de passe
            $passwordHasher = $client->getContainer()->get('security.password_hasher');
            $password = $passwordHasher->hash('adminPassword'); // Mot de passe d'exemple
            $user->setPassword($password);

            // Enregistrer l'utilisateur dans la base de données
            $em->persist($user);
            $em->flush();
        }

        return $user;
    }

    public function testRedirectForNonAuthenticatedUser()
    {
        $client = static::createClient();

        // L'utilisateur n'est pas authentifié
        $client->request('GET', '/admin/');

        // Vérifie la redirection vers la page de connexion
        $this->assertResponseRedirects('/login'); // La route 'login' ou celle que tu utilises pour la connexion
    }

    public function testRedirectForNonAdminUser()
    {
        // Crée un client avec un utilisateur non admin
        $client = static::createClient([], [
            'PHP_AUTH_USER' => 'aymane@test.com', // Utilisateur non admin
            'PHP_AUTH_PW'   => 'Aymane2001',
        ]);

        // L'utilisateur est authentifié mais n'a pas le rôle 'ROLE_ADMIN'
        $client->request('GET', '/admin/');

        // Vérifie que l'utilisateur est redirigé vers la page de connexion
        $this->assertResponseRedirects('/login');
    }

    public function testAccessForAdminUser()
    {
        // Créez un client Symfony
        $client = static::createClient();

        // Crée un utilisateur admin (ou récupère-le s'il existe déjà)
        $user = $this->createAdminUser($client);

        // Connectez l'utilisateur admin à la session de test
        $client->loginUser($user);

        // L'utilisateur admin doit avoir accès à la page d'administration
        $client->request('GET', '/admin/');

        // Vérifie que la réponse est un succès (code 200)
        $this->assertResponseIsSuccessful();

        // Vérifie que la page admin s'affiche
        $this->assertSelectorTextContains('h1', 'Tableau de bord Administrateur');
    }

    public function testDashboardViewForAdminUser()
    {
        // Créez un client Symfony
        $client = static::createClient();

        // Crée un utilisateur admin (ou récupère-le s'il existe déjà)
        $user = $this->createAdminUser($client);

        // Connectez l'utilisateur admin à la session de test
        $client->loginUser($user);

        // L'utilisateur admin doit avoir accès à la page d'administration
        $client->request('GET', '/admin/');

        // Vérifie que la réponse est un succès (code 200)
        $this->assertResponseIsSuccessful();

        // Vérifie que la page contient un certain contenu
        $this->assertSelectorTextContains('h1', 'Tableau de bord Administrateur');
    }
}
