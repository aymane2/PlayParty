<?php


namespace App\Controller\Admin;

use App\Repository\SalleRepository;
use App\Repository\ReservationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/disponibilites')]
#[IsGranted('ROLE_ADMIN')]

class AdminDisponibiliteController extends AbstractController
{
    #[Route('/', name: 'admin_disponibilites')]
    public function index(SalleRepository $salleRepository, ReservationRepository $reservationRepository): Response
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

        $salles = $salleRepository->findAll();
        $disponibilites = [];

        foreach ($salles as $salle) {
            $reservations = $reservationRepository->findBy(['salle' => $salle], ['date' => 'ASC', 'startTime' => 'ASC']);
            $disponibilites[$salle->getId()] = $reservations;
        }

        return $this->render('admin/disponibilites/index.html.twig', [
            'salles' => $salles,
            'disponibilites' => $disponibilites,
        ]);
    }
}
