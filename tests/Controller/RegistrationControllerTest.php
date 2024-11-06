<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class RegistrationControllerTest extends WebTestCase
{
    public function testRegistrationPage()
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/register');

        // Vérifie que la page d'inscription est affichée
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('form'); // Vérifie qu'un formulaire d'inscription est affiché
    }

    public function testRegisterNewUser()
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/register');

        // Vérifie que la page d'inscription est affichée
        $this->assertResponseIsSuccessful();

        $form = $crawler->selectButton('Submit')->form([
            'registration_form[email]' => 'user@example.com',
            'registration_form[plainPassword]' => 'password',
        ]);

        $client->submit($form);

        // Vérifie la redirection après la soumission du formulaire
        $this->assertResponseRedirects('/login_page');
    }

    public function testVerifyUserEmail()
    {
        $client = static::createClient([], [
            'PHP_AUTH_USER' => 'user@example.com',
            'PHP_AUTH_PW'   => 'password',
        ]);
        $crawler = $client->request('GET', '/verify/email?token=testtoken');

        // Vérifie que la vérification de l'email a bien lieu
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('.flash-success', 'Your email address has been verified.');
    }
}
