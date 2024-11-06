<?php

namespace App\Tests\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class AdminSalleControllerTest extends WebTestCase
{
    public function testIndexAccessForUnauthenticatedUser()
    {
        $client = static::createClient();
        $client->request('GET', '/admin/salles');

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
        $client->request('GET', '/admin/salles');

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
        $crawler = $client->request('GET', '/admin/salles');

        // Vérifie que la page admin est affichée
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('table'); // Vérifie qu'un tableau des salles est affiché
    }

    public function testCreateNewSalle()
    {
        $client = static::createClient([], [
            'PHP_AUTH_USER' => 'admin@example.com', // Utilisateur admin
            'PHP_AUTH_PW'   => 'password',
        ]);
        $crawler = $client->request('GET', '/admin/salles/nouvelle');

        // Vérifie que la page de création est affichée
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('form'); // Vérifie qu'un formulaire de création est affiché

        $form = $crawler->selectButton('Submit')->form([
            'salle[nom]' => 'Nouvelle Salle',
            'salle[prix]' => 100,
            'salle[photos]' => [], // Ajoute des fichiers photo de test si nécessaire
        ]);

        $client->submit($form);

        // Vérifie la redirection après la soumission du formulaire
        $this->assertResponseRedirects('/admin/salles');
    }

    public function testEditSalle()
    {
        $client = static::createClient([], [
            'PHP_AUTH_USER' => 'admin@example.com', // Utilisateur admin
            'PHP_AUTH_PW'   => 'password',
        ]);
        $crawler = $client->request('GET', '/admin/salles/1/edit');

        // Vérifie que la page de modification est affichée
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('form'); // Vérifie qu'un formulaire de modification est affiché

        $form = $crawler->selectButton('Submit')->form([
            'salle[nom]' => 'Salle Modifiée',
            'salle[prix]' => 120,
            'salle[photos]' => [], // Ajoute des fichiers photo de test si nécessaire
        ]);

        $client->submit($form);

        // Vérifie la redirection après la soumission du formulaire
        $this->assertResponseRedirects('/admin/salles');
    }

    public function testDeleteSalle()
    {
        $client = static::createClient([], [
            'PHP_AUTH_USER' => 'admin@example.com', // Utilisateur admin
            'PHP_AUTH_PW'   => 'password',
        ]);

        $crawler = $client->request('POST', '/admin/salles/1/delete', [
            '_token' => $client->getContainer()->get('security.csrf.token_manager')->getToken('delete1'),
        ]);

        // Vérifie la redirection après la suppression
        $this->assertResponseRedirects('/admin/salles');
    }
}
