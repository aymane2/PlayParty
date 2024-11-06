<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use App\Entity\User;
use App\Form\ResetPasswordRequestFormType;
use App\Form\ResetPasswordFormType;
use App\Repository\UserRepository;

class AccountauthController extends AbstractController
{
    #[Route('/login', name: 'login_page')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('user/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route('/forget_password', name: 'forget_password_page')]
    public function requestResetPassword(Request $request, UserRepository $userRepository, MailerInterface $mailer, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ResetPasswordRequestFormType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $email = $form->get('email')->getData();
            $user = $userRepository->findOneBy(['email' => $email]);

            if ($user) {
                $resetToken = bin2hex(random_bytes(32));
                $user->setResetToken($resetToken);
                $entityManager->persist($user);
                $entityManager->flush();

                // Génération de l'URL absolue de réinitialisation
                $resetUrl = $this->generateUrl('reset_password_page', [
                    'token' => $resetToken,
                ], UrlGeneratorInterface::ABSOLUTE_URL);

                // Configuration de l'email
                $emailMessage = (new TemplatedEmail())
                    ->from('no-reply@playparty.com')
                    ->to($user->getEmail())
                    ->subject('Password Reset Request')
                    ->htmlTemplate('user/mail.html.twig')
                    ->context([
                        'resetUrl' => $resetUrl,
                    ]);

                try {
                    $mailer->send($emailMessage);
                    $this->addFlash('success', 'Check your email for the password reset link.');
                    $this->addFlash('info', 'Email sent to ' . $user->getEmail());
                } catch (\Exception $e) {
                    $this->addFlash('error', 'Failed to send email. Please try again later.');
                    $this->addFlash('error', 'Error details: ' . $e->getMessage());
                }

                return $this->redirectToRoute('login_page');
            }

            $this->addFlash('error', 'Email address not found.');
        }

        return $this->render('user/forget_password.html.twig', [
            'requestForm' => $form->createView(),
        ]);
    }

    #[Route('/reset-password/{token}', name: 'reset_password_page')]
    public function resetPassword(Request $request, UserRepository $userRepository, UserPasswordHasherInterface $passwordHasher, EntityManagerInterface $entityManager, string $token): Response
    {
        $user = $userRepository->findOneBy(['resetToken' => $token]);

        if (!$user) {
            throw $this->createNotFoundException('No user found for this reset token.');
        }

        $form = $this->createForm(ResetPasswordFormType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setPassword(
                $passwordHasher->hashPassword(
                    $user,
                    $form->get('plainPassword')->getData()
                )
            );
            $user->setResetToken(null);
            $entityManager->flush();

            $this->addFlash('success', 'Password updated successfully!');
            return $this->redirectToRoute('login_page');
        }

        return $this->render('user/reset_password.html.twig', [
            'resetForm' => $form->createView(),
        ]);
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
    }
}
