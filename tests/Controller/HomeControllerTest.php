<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class HomeControllerTest extends WebTestCase
{
    public function testIndexPage()
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/home');

        // Vérifie que la page d'accueil est affichée
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('form'); // Vérifie qu'un formulaire de recherche est affiché
    }

    public function testRechercheSallePage()
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/salles/recherche');

        // Vérifie que la page de recherche de salles est affichée
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('form'); // Vérifie qu'un formulaire de recherche est affiché
    }

    public function testRechercheSalleSubmit()
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/salles/recherche');

        // Vérifie que la page de recherche de salles est affichée
        $this->assertResponseIsSuccessful();

        $form = $crawler->selectButton('Rechercher')->form([
            'recherche_form[capacite]' => 10,
            'recherche_form[date]' => '2024-12-01',
            'recherche_form[startTime]' => '10:00',
            'recherche_form[endTime]' => '12:00',
        ]);

        $client->submit($form);

        // Vérifie que la soumission du formulaire a été effectuée
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('.salle-disponible'); // Vérifie qu'une salle disponible est affichée
    }

    public function testRechercheSalleSubmitWithInvalidTime()
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/salles/recherche');

        // Vérifie que la page de recherche de salles est affichée
        $this->assertResponseIsSuccessful();

        $form = $crawler->selectButton('Rechercher')->form([
            'recherche_form[capacite]' => 10,
            'recherche_form[date]' => '2024-12-01',
            'recherche_form[startTime]' => '14:00',
            'recherche_form[endTime]' => '12:00',
        ]);

        $client->submit($form);

        // Vérifie que la soumission du formulaire a échoué
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('.flash-error', 'L\'heure de début doit être avant l\'heure de fin.');
    }
}
