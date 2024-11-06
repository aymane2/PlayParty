<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ReservationControllerTest extends WebTestCase
{
    public function testConfirmationPage()
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/confirmation/1');

        // Vérifie que la page de confirmation est affichée
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('h1'); // Vérifie qu'un titre est présent
    }

    public function testPaymentSuccess()
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/payment/success?token=testtoken');

        // Vérifie que la page de succès de paiement est affichée
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('body', 'Votre paiement a été effectué avec succès et un email de confirmation vous a été envoyé.');
    }

    public function testPaymentCancel()
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/payment/cancel');

        // Vérifie que la page d'annulation de paiement est affichée
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('body', 'Le paiement a été annulé. Vous pouvez réessayer ou contacter le support si besoin.');
    }

    public function testUserReservations()
    {
        $client = static::createClient([], [
            'PHP_AUTH_USER' => 'user@example.com',
            'PHP_AUTH_PW'   => 'password',
        ]);
        $crawler = $client->request('GET', '/profile/reservations');

        // Vérifie que la page des réservations utilisateur est affichée
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('table'); // Vérifie qu'un tableau des réservations est présent
    }

    public function testReservationDetails()
    {
        $client = static::createClient([], [
            'PHP_AUTH_USER' => 'user@example.com',
            'PHP_AUTH_PW'   => 'password',
        ]);
        $crawler = $client->request('GET', '/reservation/details/1');

        // Vérifie que la page des détails de réservation est affichée
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('h1'); // Vérifie qu'un titre de détails est présent
    }

    public function testCancelReservation()
    {
        $client = static::createClient([], [
            'PHP_AUTH_USER' => 'user@example.com',
            'PHP_AUTH_PW'   => 'password',
        ]);
        $crawler = $client->request('GET', '/reservation/cancel/1');

        // Vérifie la redirection après l'annulation
        $this->assertResponseRedirects('/profile/reservations');
    }
}
