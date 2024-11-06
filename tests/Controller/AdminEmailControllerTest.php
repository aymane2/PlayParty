<?php

namespace App\Tests\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class AdminEmailControllerTest extends WebTestCase
{
    public function testListEmailsAccessForUnauthenticatedUser()
    {
        $client = static::createClient();
        $client->request('GET', '/admin/emails');

        // Vérifie la redirection vers la page de connexion
        $this->assertResponseRedirects('/login_page');
        $client->followRedirect();
        $this->assertSelectorTextContains('.flash-error', 'Vous devez être connecté pour accéder à cette page.');
    }

    public function testListEmailsAccessForNonAdminUser()
    {
        $client = static::createClient([], [
            'PHP_AUTH_USER' => 'user@example.com', // Utilisateur non admin
            'PHP_AUTH_PW'   => 'password',
        ]);
        $client->request('GET', '/admin/emails');

        // Vérifie la redirection vers la page d'accueil
        $this->assertResponseRedirects('/home_page');
        $client->followRedirect();
        $this->assertSelectorTextContains('.flash-error', 'Accès refusé : vous n\'avez pas les autorisations nécessaires.');
    }

    public function testListEmailsAccessForAdminUser()
    {
        $client = static::createClient([], [
            'PHP_AUTH_USER' => 'admin@example.com', // Utilisateur admin
            'PHP_AUTH_PW'   => 'password',
        ]);
        $crawler = $client->request('GET', '/admin/emails');

        // Vérifie que la page admin est affichée
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('table'); // Vérifie qu'un tableau des emails est affiché
    }

    public function testListEmailsByUser()
    {
        $client = static::createClient([], [
            'PHP_AUTH_USER' => 'admin@example.com', // Utilisateur admin
            'PHP_AUTH_PW'   => 'password',
        ]);
        $crawler = $client->request('GET', '/admin/emails/user@example.com');

        // Vérifie que la page des emails par utilisateur est affichée
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('table'); // Vérifie qu'un tableau des emails par utilisateur est affiché
    }

    public function testMongoDB()
    {
        $client = static::createClient([], [
            'PHP_AUTH_USER' => 'admin@example.com', // Utilisateur admin
            'PHP_AUTH_PW'   => 'password',
        ]);
        $crawler = $client->request('GET', '/admin/test-mongodb');

        // Vérifie que la réponse de test MongoDB est affichée
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('body', 'Email saved and retrieved successfully');
    }
}
