<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class SalleControllerTest extends WebTestCase
{
    public function testListSalles()
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/salles');

        // Vérifie que la page de liste des salles est affichée
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('table'); // Vérifie qu'un tableau des salles est présent
    }

    public function testViewSalle()
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/salle/1');

        // Vérifie que la page de détail de la salle est affichée
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('h1'); // Vérifie qu'un titre est présent
    }

    public function testReserverSalle()
    {
        $client = static::createClient([], [
            'PHP_AUTH_USER' => 'user@example.com',
            'PHP_AUTH_PW'   => 'password',
        ]);
        $crawler = $client->request('GET', '/salle/1/reserver');

        // Vérifie que la page de réservation est affichée
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('form'); // Vérifie qu'un formulaire de réservation est présent

        $form = $crawler->selectButton('Submit')->form([
            'reservation_form[capacite]' => 10,
            'reservation_form[date]' => '2024-12-01',
            'reservation_form[startTime]' => '10:00',
            'reservation_form[endTime]' => '12:00',
        ]);

        $client->submit($form);

        // Vérifie la redirection après la soumission du formulaire
        $this->assertResponseRedirects('/reservation_confirmation/1');
    }

    public function testProcessPayment()
    {
        $client = static::createClient([], [
            'PHP_AUTH_USER' => 'user@example.com',
            'PHP_AUTH_PW'   => 'password',
        ]);
        $crawler = $client->request('GET', '/salle/1/process_payment');

        // Vérifie la redirection vers PayPal pour le paiement
        $this->assertResponseRedirects('/paypal/approval/url'); // Assurez-vous de définir l'URL correcte pour le test
    }
}
