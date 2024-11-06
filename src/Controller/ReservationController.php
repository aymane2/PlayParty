<?php

namespace App\Controller;

use App\Entity\Reservation;
use App\Entity\User;
use App\Repository\ReservationRepository;
use App\Form\ReservationFormType;
use App\Form\RechercheFormType;
use App\Repository\SalleRepository;
use App\Service\PayPalService;
use App\Service\EmailHistoryService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use \DateTime;


class ReservationController extends AbstractController
{
    public function __construct(
        private SalleRepository $salleRepository,
        private ReservationRepository $reservationRepository,
        private PayPalService $paypalService,
        private EmailHistoryService $emailHistoryService,
        private EntityManagerInterface $entityManager
    ) {}

    #[Route('/confirmation/{id}', name: 'reservation_confirmation')]
    public function confirmation(int $id, SessionInterface $session): Response
    {
        $salle = $this->salleRepository->find($id);
        $rechercheData = $session->get('recherche_salle');
        $prix = $salle->getPrix() * 0.5;

        return $this->render('reservation/confirmation.html.twig', [
            'salle' => $salle,
            'rechercheData' => $rechercheData,
            'prix' => $prix,
        ]);
    }

    #[Route('/payment/success', name: 'payment_success')]
    public function paymentSuccess(Request $request, SessionInterface $session, MailerInterface $mailer): Response
    {
        $orderId = $request->query->get('token');
        if (!$orderId) {
            return $this->redirectToRoute('payment_cancel');
        }

        $paymentResult = $this->paypalService->executePayment($orderId);
        if ($paymentResult->status === 'COMPLETED') {
            $salleId = $session->get('salle_id');
            $salle = $this->salleRepository->find($salleId);
            $rechercheData = $session->get('recherche_salle');
            if ($salle && $rechercheData) {
                $date = new DateTime($rechercheData['date']);
                $startTime = \DateTime::createFromFormat('H:i', $rechercheData['startTime']);
                $endTime = \DateTime::createFromFormat('H:i', $rechercheData['endTime']);

                $reservation = new Reservation();
                $reservation->setSalle($salle);
                $reservation->setDate($date);
                $reservation->setStartTime($startTime);
                $reservation->setEndTime($endTime);
                $reservation->setMontant($salle->getPrix() * 0.5);
                $reservation->setCapacite($salle->getCapacite());
                $reservation->setUser($this->getUser());
                $reservation->setStatus(Reservation::STATUS_CONFIRMED);

                $this->reservationRepository->save($reservation);

                // Envoyer l'email de confirmation
                $email = (new TemplatedEmail())
                ->from('noreply@votre-site.com')
                ->to($this->getUser()->getEmail())
                ->subject('Confirmation de réservation')
                ->htmlTemplate('mail/confirmation_reserv.html.twig')
                ->context([
                    'user' => $this->getUser(),
                    'reservation' => $reservation,
                ]);
                $mailer->send($email);

                // Enregistrer l'email dans MongoDB
                $this->emailHistoryService->saveEmail($this->getUser()->getEmail(), 'Confirmation de réservation');

                return $this->render('reservation/success.html.twig', [
                    'reservation' => $reservation,
                    'message' => 'Votre paiement a été effectué avec succès et un email de confirmation vous a été envoyé.'
                ]);
            } else {
                return $this->redirectToRoute('payment_cancel');
            }
        } else {
            return $this->redirectToRoute('payment_cancel');
        }
    }

    #[Route('/payment/cancel', name: 'payment_cancel')]
    public function paymentCancel(): Response
    {
        return $this->render('reservation/cancel.html.twig', [
            'message' => 'Le paiement a été annulé. Vous pouvez réessayer ou contacter le support si besoin.'
        ]);
    }

    #[Route('/profile/reservations', name: 'app_profile_reservations')]
    public function userReservations(): Response
    {
        if (!$this->getUser()) {
            return $this->redirectToRoute('login_page');
        }

        $user = $this->getUser();
        $reservations = $this->reservationRepository->findBy(['user' => $user]);

        return $this->render('user/reservations.html.twig', [
            'reservations' => $reservations,
        ]);
    }

    #[Route('/reservation/details/{id}', name: 'app_reservation_details')]
    public function details(int $id): Response
    {
        $reservation = $this->reservationRepository->find($id);
        if (!$reservation) {
            throw $this->createNotFoundException('Réservation non trouvée');
        }

        return $this->render('reservation/details.html.twig', [
            'reservation' => $reservation,
        ]);
    }

    #[Route('/reservation/cancel/{id}', name: 'app_reservation_cancel')]
    public function cancel(int $id, EntityManagerInterface $entityManager): Response
    {
        if (!$this->getUser()) {
            return $this->redirectToRoute('login_page');
        }

        $reservation = $this->reservationRepository->find($id);
        if (!$reservation) {
            throw $this->createNotFoundException('Réservation non trouvée');
        }

        if ($reservation->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous n\'êtes pas autorisé à annuler cette réservation.');
        }

        $entityManager->remove($reservation);
        $entityManager->flush();

        $this->addFlash('success', 'Réservation annulée avec succès.');

        return $this->redirectToRoute('app_profile_reservations');
    }
}
