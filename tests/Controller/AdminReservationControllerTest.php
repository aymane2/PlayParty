<?php

namespace App\Tests\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class AdminReservationControllerTest extends WebTestCase
{
    public function testIndexAccessForUnauthenticatedUser()
    {
        $client = static::createClient();
        $client->request('GET', '/admin/reservations');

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
        $client->request('GET', '/admin/reservations');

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
        $crawler = $client->request('GET', '/admin/reservations');

        // Vérifie que la page admin est affichée
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('table'); // Vérifie qu'un tableau des réservations est affiché
    }

    public function testEditReservation()
    {
        $client = static::createClient([], [
            'PHP_AUTH_USER' => 'admin@example.com', // Utilisateur admin
            'PHP_AUTH_PW'   => 'password',
        ]);
        $crawler = $client->request('GET', '/admin/reservations/1/edit');

        // Vérifie que la page de modification est affichée
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('form'); // Vérifie qu'un formulaire de modification est affiché

        $form = $crawler->selectButton('Submit')->form([
            'reservation[date]' => '2024-12-01',
            'reservation[startTime]' => '10:00',
            'reservation[endTime]' => '12:00',
        ]);

        $client->submit($form);

        // Vérifie la redirection après la soumission du formulaire
        $this->assertResponseRedirects('/admin/reservations');
    }

    public function testDeleteReservation()
    {
        $client = static::createClient([], [
            'PHP_AUTH_USER' => 'admin@example.com', // Utilisateur admin
            'PHP_AUTH_PW'   => 'password',
        ]);

        $crawler = $client->request('POST', '/admin/reservations/1/delete', [
            '_token' => $client->getContainer()->get('security.csrf.token_manager')->getToken('delete1'),
        ]);

        // Vérifie la redirection après la suppression
        $this->assertResponseRedirects('/admin/reservations');
    }

    public function testValiderReservation()
    {
        $client = static::createClient([], [
            'PHP_AUTH_USER' => 'admin@example.com', // Utilisateur admin
            'PHP_AUTH_PW'   => 'password',
        ]);
        $client->request('GET', '/admin/reservations/1/valider');

        // Vérifie la redirection après la validation
        $this->assertResponseRedirects('/admin/reservations');
    }

    public function testAnnulerReservation()
    {
        $client = static::createClient([], [
            'PHP_AUTH_USER' => 'admin@example.com', // Utilisateur admin
            'PHP_AUTH_PW'   => 'password',
        ]);
        $client->request('GET', '/admin/reservations/1/annuler');

        // Vérifie la redirection après l'annulation
        $this->assertResponseRedirects('/admin/reservations');
    }
}
