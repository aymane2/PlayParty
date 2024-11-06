<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class AccountauthControllerTest extends WebTestCase
{
    // Test de la page de connexion
    public function testLoginPage()
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/login');

        // Vérifie que la page de login se charge avec succès
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h3', 'Log In');

        // Vérifie que le formulaire contient bien les champs email et password
        $this->assertSelectorExists('input[name="email"]');
        $this->assertSelectorExists('input[name="password"]');
    }

    // Test de la page de demande de réinitialisation du mot de passe
    public function testForgetPasswordPage()
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/forget_password');

        // Vérifie que la page de demande de réinitialisation s'affiche
        $this->assertResponseIsSuccessful();

        // Vérifie que l'élément <h3> contient le texte attendu
        $this->assertStringContainsString(
            'Provide the email address associated with your account to recover your password.',
            $crawler->filter('h3')->text()
        );

        // Vérifie que le formulaire de demande de réinitialisation est présent
        $this->assertSelectorExists('input[name="reset_password_request_form[email]"]');

        // Test avec un email valide
        $form = $crawler->selectButton('Reset Password')->form();
        $form['reset_password_request_form[email]'] = 'test@example.com';
        $client->submit($form);

        // Vérifie si la redirection après l'envoi de l'email se fait bien
        $this->assertResponseRedirects('/login');
        $client->followRedirect();
        $this->assertSelectorTextContains('.alert-success', 'Check your email for the password reset link.');

        // Test avec un email invalide
        $form['reset_password_request_form[email]'] = 'invalid@example.com';
        $client->submit($form);

        // Vérifie qu'un message d'erreur s'affiche
        $this->assertSelectorTextContains('.alert-danger', 'Email address not found.');
    }

    // Test de la page de réinitialisation du mot de passe avec token
    public function testResetPasswordPage()
    {
        // Simuler un utilisateur avec un token de réinitialisation
        $client = static::createClient();

        // On crée un token de réinitialisation valide pour l'utilisateur (simulé ici)
        $validToken = 'validToken12345';

        // Test avec un token valide
        $crawler = $client->request('GET', "/reset-password/$validToken");
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h4', 'Reset Password');
        $this->assertSelectorExists('input[name="plainPassword"]');

        // Test soumission du formulaire de réinitialisation du mot de passe
        $form = $crawler->selectButton('Save')->form();
        $form['reset_password_form[plainPassword]'] = 'newpassword123';
        $client->submit($form);

        // Vérifie la redirection vers la page de login après la réinitialisation réussie
        $this->assertResponseRedirects('/login');
        $client->followRedirect();
        $this->assertSelectorTextContains('.alert-success', 'Password updated successfully!');

        // Test avec un token invalide
        $crawler = $client->request('GET', "/reset-password/invalidToken");
        $this->assertResponseStatusCodeSame(404); // Page non trouvée
    }
}
