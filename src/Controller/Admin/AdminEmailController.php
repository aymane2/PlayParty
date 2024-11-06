<?php

namespace App\Controller\Admin;

use App\Document\Email;
use App\Service\EmailHistoryService;
use App\Form\ContactFormType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


#[Route('/admin/emails')]
#[IsGranted('ROLE_ADMIN')]

class AdminEmailController extends AbstractController
{
    private $emailHistoryService;

    public function __construct(EmailHistoryService $emailHistoryService)
    {
        $this->emailHistoryService = $emailHistoryService;
    }

    #[Route('/', name: 'admin_emails')]
    public function listEmails(): Response
    {
        $emails = $this->emailHistoryService->getAllEmails();
        $user = $this->getUser();

        if (!$user) {
            // Si l'utilisateur n'est pas connecté
            $this->addFlash('error', 'Vous devez être connecté pour accéder à cette page.');
            return $this->redirectToRoute('login_page');
        }

        // Vérifier si l'utilisateur a le rôle ROLE_ADMIN
        if (!$this->isGranted('ROLE_ADMIN')) {
            // Si l'utilisateur n'a pas le rôle ADMIN
            $this->addFlash('error', 'Accès refusé : vous n\'avez pas les autorisations nécessaires.');
            return $this->redirectToRoute('home_page'); // Rediriger vers une page d'accueil ou une autre page
        }


        return $this->render('admin/email/emails.html.twig', [
            'emails' => $emails,
        ]);
    }

    #[Route('/{userEmail}', name: 'admin_emails_by_user')]
    public function listEmailsByUser(string $userEmail): Response
    {
        $emails = $this->emailHistoryService->getEmailsByUser($userEmail);

        return $this->render('admin/email/emails_by_user.html.twig', [
            'userEmail' => $userEmail,
            'emails' => $emails,
        ]);
    }

    #[Route('/admin/test-mongodb', name: 'admin_test_mongodb')]
    public function testMongoDB(): Response
    {
        $testEmail = 'test@example.com';
        $testContent = 'This is a test email content';

        $emailDocument = new Email();
        $emailDocument->setUserEmail($testEmail);
        $emailDocument->setContent($testContent);
        $emailDocument->setSentAt(new \DateTime());

        $this->emailHistoryService->saveEmail($testEmail, $testContent);

        $savedEmail = $this->emailHistoryService->getEmailsByUser($testEmail)[0];

        if ($savedEmail) {
            return new Response('Email saved and retrieved successfully: ' . $savedEmail->getContent());
        } else {
            return new Response('Failed to save or retrieve email.');
        }
    }
}
