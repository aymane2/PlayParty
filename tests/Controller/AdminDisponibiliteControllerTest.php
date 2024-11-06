<?php

namespace App\Tests\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class AdminDisponibiliteControllerTest extends WebTestCase
{
    public function testIndexAccessForUnauthenticatedUser()
    {
        $client = static::createClient();
        $client->request('GET', '/admin/disponibilites');

        // Vérifie la redirection vers la page de connexion
        $this->assertResponseRedirects('/login_page');
        $client->followRedirect();
        $this->assertSelectorTextContains('.flash-error', 'Vous devez être connecté pour accéder à cette page.');
    }

    public function testIndexAccessForNonAdminUser()
    {
        $client = static::createClient([], [
            'PHP_AUTH_USER' => 'user@example.com', // Utilisateur non admin
            'PHP_AUTH_PW'   => 'password',
        ]);
        $client->request('GET', '/admin/disponibilites');

        // Vérifie la redirection vers la page d'accueil
        $this->assertResponseRedirects('/home_page');
        $client->followRedirect();
        $this->assertSelectorTextContains('.flash-error', 'Accès refusé : vous n\'avez pas les autorisations nécessaires.');
    }

    public function testIndexAccessForAdminUser()
    {
        $client = static::createClient([], [
            'PHP_AUTH_USER' => 'admin@example.com', // Utilisateur admin
            'PHP_AUTH_PW'   => 'password',
        ]);
        $crawler = $client->request('GET', '/admin/disponibilites');

        // Vérifie que la page admin est affichée
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('table'); // Vérifie qu'un tableau de disponibilités est affiché
    }
}
