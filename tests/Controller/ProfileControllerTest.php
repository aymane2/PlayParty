<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ProfileControllerTest extends WebTestCase
{
    public function testEditProfileAccessForUnauthenticatedUser()
    {
        $client = static::createClient();
        $client->request('GET', '/profile');

        // Vérifie la redirection vers la page de connexion
        $this->assertResponseRedirects('/login_page');
        $client->followRedirect();
        $this->assertSelectorTextContains('.flash-error', 'Vous devez être connecté pour accéder à cette page.');
    }

    public function testEditProfileAccessForAuthenticatedUser()
    {
        $client = static::createClient([], [
            'PHP_AUTH_USER' => 'user@example.com',
            'PHP_AUTH_PW'   => 'password',
        ]);
        $crawler = $client->request('GET', '/profile');

        // Vérifie que la page de profil est affichée
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('form'); // Vérifie qu'un formulaire de profil est affiché
    }

    public function testEditProfileSubmit()
    {
        $client = static::createClient([], [
            'PHP_AUTH_USER' => 'user@example.com',
            'PHP_AUTH_PW'   => 'password',
        ]);
        $crawler = $client->request('GET', '/profile');

        // Vérifie que la page de profil est affichée
        $this->assertResponseIsSuccessful();

        $form = $crawler->selectButton('Submit')->form([
            'profile_form[currentPassword]' => 'currentpassword',
            'profile_form[plainPassword]' => 'newpassword',
        ]);

        $client->submit($form);

        // Vérifie la redirection après la soumission du formulaire
        $this->assertResponseRedirects('/profile');
        $client->followRedirect();

        // Vérifie qu'un message de succès est affiché
        $this->assertSelectorTextContains('.flash-success', 'Profil mis à jour avec succès !');
    }

    public function testEditAdminProfileAccess()
    {
        $client = static::createClient([], [
            'PHP_AUTH_USER' => 'admin@example.com',
            'PHP_AUTH_PW'   => 'password',
        ]);
        $crawler = $client->request('GET', '/admin/profile');

        // Vérifie que la page de profil admin est affichée
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('form'); // Vérifie qu'un formulaire de profil est affiché
    }
}
