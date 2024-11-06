<?php

namespace App\Controller;

use App\Entity\Contact;
use App\Form\ContactFormType;
use App\Service\EmailHistoryService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Annotation\Route;

class ContactController extends AbstractController
{
    private $emailHistoryService;

    public function __construct(EmailHistoryService $emailHistoryService)
    {
        $this->emailHistoryService = $emailHistoryService;
    }

    #[Route('/contact', name: 'app_contact')]
    public function contact(Request $request, MailerInterface $mailer)
    {
        $contact = new Contact();
        $form = $this->createForm(ContactFormType::class, $contact);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $email = (new Email())
                ->from($contact->getEmail())
                ->to('contact@playparty.com')
                ->subject('Nouveau message de contact')
                ->text($contact->getMessage());

            $mailer->send($email);

            // Enregistrer l'email dans MongoDB
            $this->emailHistoryService->saveEmail($contact->getEmail(), $contact->getMessage());

            $this->addFlash('success', 'Message envoyé!');
            return $this->redirectToRoute('app_contact');
        }

        return $this->render('contact/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }

}


