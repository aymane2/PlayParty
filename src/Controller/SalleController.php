<?php

namespace App\Controller;

use App\Entity\Salle;
use App\Form\SalleType;
use App\Entity\Reservation;
use App\Repository\SalleRepository;
use App\Service\PayPalService;
use App\Repository\ReservationRepository;
use App\Form\RechercheFormType;
use App\Form\ReservationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class SalleController extends AbstractController
{
    public function __construct(
        private SalleRepository $salleRepository,
        private ReservationRepository $reservationRepository,
        private PayPalService $paypalService
    ) {}

    #[Route('/salles', name: 'app_salles')]
    public function listSalles(): Response
    {
        $salles = $this->salleRepository->findAll();
        return $this->render('salle/list.html.twig', [
            'salles' => $salles,
        ]);
    }

    #[Route('/salle/{id}', name: 'app_salle')]
    public function viewSalle(int $id, SessionInterface $session): Response
    {
        $salle = $this->salleRepository->find($id);
        if (!$salle) {
            throw $this->createNotFoundException('Salle non trouvée');
        }

        $rechercheData = $session->get('recherche_salle');
        return $this->render('salle/detail.html.twig', [
            'salle' => $salle,
            'form' => $this->createForm(RechercheFormType::class)->createView(),
            'rechercheData' => $rechercheData,
        ]);
    }

    #[Route('/salle/{id}/reserver', name: 'salle_reserver')]
    public function reserver(int $id, Request $request, SessionInterface $session): Response
    {
        // Trouver la salle spécifique
        $salle = $this->salleRepository->find($id);
        if (!$salle) {
            throw $this->createNotFoundException('Salle non trouvée');
        }

        // Vérifier si les données de recherche sont dans la session
        $rechercheData = $session->get('recherche_salle');
        if ($rechercheData) {
            // Si les données existent, vérifier la capacité avant de rediriger vers la confirmation
            if ($rechercheData['capacite'] > $salle->getCapacite()) {
                $this->addFlash('error', 'La salle ne peut pas accueillir cette capacité.');
                return $this->render('reservation/new.html.twig', [
                    'salle' => $salle,
                    'form' => $this->createForm(ReservationFormType::class)->createView(),
                ]);
            }
            // Si la capacité est correcte, rediriger vers la page de confirmation
            return $this->redirectToRoute('reservation_confirmation', ['id' => $id]);
        }

        // Si les données ne sont pas dans la session, afficher le formulaire
        $form = $this->createForm(ReservationFormType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $capacite = $data->getCapacite();
            $date = $data->getDate();
            $startTime = $data->getStartTime();
            $endTime = $data->getEndTime();

            // Vérifier la capacité avant de vérifier les réservations existantes
            if ($capacite > $salle->getCapacite()) {
                $this->addFlash('error', 'La salle ne peut pas accueillir cette capacité.');
            } else {
                // Utilisation de ReservationRepository pour vérifier les réservations existantes
                $existingReservations = $this->reservationRepository->findReservationsForDateTime($salle, $date, $startTime, $endTime);
                if (!empty($existingReservations)) {
                    $this->addFlash('error', 'La salle est déjà réservée pour les créneaux choisis.');
                } else {
                    // Stocker les données de recherche dans la session
                    $session->set('recherche_salle', [
                        'capacite' => $capacite,
                        'date' => $date->format('Y-m-d'),
                        'startTime' => $startTime->format('H:i'),
                        'endTime' => $endTime->format('H:i'),
                    ]);

                    // Ajouter un message flash pour la redirection réussie
                    $this->addFlash('notice', 'Données de recherche enregistrées. Redirection vers la confirmation.');

                    return $this->redirectToRoute('reservation_confirmation', ['id' => $id]);
                }
            }
        }

        // Afficher le formulaire
        return $this->render('reservation/new.html.twig', [
            'salle' => $salle,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/salle/{id}/process_payment', name: 'process_payment')]
    public function processPayment($id, Request $request, SessionInterface $session): Response
    {
        $salle = $this->salleRepository->find($id);

        if (!$salle) {
            throw $this->createNotFoundException('Salle non trouvée');
        }

        $montant = $salle->getPrix() * 0.5;

        try {
            $payment = $this->paypalService->createOrder($montant);
            $approvalUrl = null;

            foreach ($payment->links as $link) {
                if ($link->rel === 'approve') {
                    $approvalUrl = $link->href;
                    break;
                }
            }

            if ($approvalUrl) {
                // Récupérer les détails de la recherche de la session
                $rechercheData = $session->get('recherche_salle');

                // Assurer que startTime et endTime sont définis et corrects
                if (!isset($rechercheData['startTime']) || !isset($rechercheData['endTime'])) {
                    throw new \Exception('Les heures de début et de fin ne sont pas définies.');
                }

                // Convertir startTime et endTime en objets DateTime si nécessaire
                $startTime = new \DateTime($rechercheData['startTime']);
                $endTime = new \DateTime($rechercheData['endTime']);

                // Enregistrer les détails de la salle et des données de recherche dans la session
                $session->set('salle_id', $salle->getId());
                $session->set('recherche_salle', [
                    'capacite' => $rechercheData['capacite'],
                    'date' => $rechercheData['date'],
                    'startTime' => $startTime->format('H:i'),
                    'endTime' => $endTime->format('H:i'),
                ]);

                return $this->redirect($approvalUrl);
            }

            throw new \Exception('Approval URL non trouvée.');
        } catch (\Exception $e) {
            $this->addFlash('error', 'Erreur lors de la création du paiement PayPal.');
            return $this->redirectToRoute('reservation_error');
        }
    }
        }
