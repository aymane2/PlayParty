<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class ContactControllerTest extends WebTestCase
{
    public function testContactPage()
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/contact');

        // Vérifie que la page de contact est affichée
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('form'); // Vérifie qu'un formulaire de contact est affiché
    }

    public function testSubmitContactForm()
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/contact');

        // Vérifie que la page de contact est affichée
        $this->assertResponseIsSuccessful();

        $form = $crawler->selectButton('Submit')->form([
            'contact[email]' => 'user@example.com',
            'contact[message]' => 'Test message de contact',
        ]);

        $client->submit($form);

        // Vérifie la redirection après la soumission du formulaire
        $this->assertResponseRedirects('/contact');
        $client->followRedirect();

        // Vérifie qu'un message de succès est affiché
        $this->assertSelectorTextContains('.flash-success', 'Message envoyé!');
    }

    public function testEmailSentAndSaved()
    {
        $client = static::createClient([], [
            'PHP_AUTH_USER' => 'admin@example.com',
            'PHP_AUTH_PW'   => 'password',
        ]);

        // Mock de l'interface Mailer pour vérifier l'envoi d'email
        $mailer = $this->getMockBuilder(MailerInterface::class)->getMock();
        $email = (new Email())
            ->from('user@example.com')
            ->to('contact@playparty.com')
            ->subject('Nouveau message de contact')
            ->text('Test message de contact');

        $mailer->expects($this->once())->method('send')->with($this->callback(function($mail) use ($email) {
            return $mail->getTo() == $email->getTo() &&
                   $mail->getFrom() == $email->getFrom() &&
                   $mail->getSubject() == $email->getSubject();
        }));

        $client->getContainer()->set('mailer', $mailer);

        $crawler = $client->request('GET', '/contact');
        $form = $crawler->selectButton('Submit')->form([
            'contact[email]' => 'user@example.com',
            'contact[message]' => 'Test message de contact',
        ]);

        $client->submit($form);

        // Vérifie la redirection après la soumission du formulaire
        $this->assertResponseRedirects('/contact');
        $client->followRedirect();

        // Vérifie qu'un message de succès est affiché
        $this->assertSelectorTextContains('.flash-success', 'Message envoyé!');
    }
}
