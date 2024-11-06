<?php


namespace App\Controller\Admin;

use App\Entity\Reservation;
use App\Form\ReservationFormType;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/reservations')]
#[IsGranted('ROLE_ADMIN')]
class AdminReservationController extends AbstractController
{
    #[Route('/', name: 'admin_reservations')]
    public function index(ReservationRepository $reservationRepository): Response
    {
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
        $reservations = $reservationRepository->findAll();
        return $this->render('admin/reservations/index.html.twig', [
            'reservations' => $reservations,
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_reservation_edit')]
    public function editReservation(int $id, ReservationRepository $reservationRepository, Request $request, EntityManagerInterface $entityManager): Response
    {
        $reservation = $reservationRepository->find($id);

        if (!$reservation) {
            throw $this->createNotFoundException('Réservation non trouvée.');
        }

        $form = $this->createForm(ReservationFormType::class, $reservation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Optionnel : vérifier la disponibilité si les dates/heures ont été modifiées
            $entityManager->flush();
            $this->addFlash('success', 'Réservation modifiée avec succès.');
            return $this->redirectToRoute('admin_reservations');
        }

        return $this->render('admin/reservations/edit.html.twig', [
            'form' => $form->createView(),
            'reservation' => $reservation,
        ]);
    }

    #[Route('/{id}/delete', name: 'admin_reservation_delete', methods: ['POST'])]
    public function deleteReservation(int $id, ReservationRepository $reservationRepository, EntityManagerInterface $entityManager, Request $request): Response
    {
        $reservation = $reservationRepository->find($id);

        if (!$reservation) {
            throw $this->createNotFoundException('Réservation non trouvée.');
        }

        if ($this->isCsrfTokenValid('delete' . $reservation->getId(), $request->request->get('_token'))) {
            $entityManager->remove($reservation);
            $entityManager->flush();

            $this->addFlash('success', 'Réservation supprimée avec succès !');
        }

        return $this->redirectToRoute('admin_reservations');
    }

    #[Route('/{id}/valider', name: 'admin_reservation_valider')]
    public function validerReservation(int $id, ReservationRepository $reservationRepository, EntityManagerInterface $entityManager): Response
    {
        $reservation = $reservationRepository->find($id);

        if (!$reservation) {
            throw $this->createNotFoundException('Réservation non trouvée.');
        }

        $reservation->setStatus('confirmée');
        $entityManager->flush();

        $this->addFlash('success', 'Réservation validée avec succès.');
        return $this->redirectToRoute('admin_reservations');
    }

    #[Route('/{id}/annuler', name: 'admin_reservation_annuler')]
    public function annulerReservation(int $id, ReservationRepository $reservationRepository, EntityManagerInterface $entityManager): Response
    {
        $reservation = $reservationRepository->find($id);

        if (!$reservation) {
            throw $this->createNotFoundException('Réservation non trouvée.');
        }

        $reservation->setStatus('annulée');
        $entityManager->flush();

        $this->addFlash('success', 'Réservation annulée avec succès.');
        return $this->redirectToRoute('admin_reservations');
    }
}
