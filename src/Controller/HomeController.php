<?php

namespace App\Controller;

use App\Form\RechercheFormType;
use App\Repository\SalleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class HomeController extends AbstractController
{
    #[Route('/home', name: 'home_page')]
    public function index(Request $request): Response
    {
        // Créer le formulaire de recherche des salles
        $form = $this->createForm(RechercheFormType::class);
        $form->handleRequest($request);

        return $this->render('home/index.html.twig', [
            'controller_name' => 'HomeController',
            'form' => $form->createView(),
        ]);
    }

    #[Route('/salles/recherche', name: 'salle_recherche')]
    public function rechercheSalle(Request $request, SalleRepository $salleRepository, SessionInterface $session): Response
    {
        $form = $this->createForm(RechercheFormType::class);
        $form->handleRequest($request);
        $sallesDisponibles = [];

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $capacite = $data['capacite'];
            $date = $data['date'];
            $startTime = $data['startTime'];
            $endTime = $data['endTime'];

            // Stocker les informations de recherche dans la session
            $session->set('recherche_salle', [
                'capacite' => $capacite,
                'date' => $date,
                'startTime' => $startTime,
                'endTime' => $endTime,
            ]);

            if ($startTime >= $endTime) {
                $this->addFlash('error', 'L\'heure de début doit être avant l\'heure de fin.');
            } else {
                $sallesDisponibles = $salleRepository->findSallesDisponibles($capacite, $date, $startTime, $endTime);
                if (empty($sallesDisponibles)) {
                    $this->addFlash('error', 'Aucune salle disponible ne correspond à vos critères de recherche.');
                }
            }
        }

        return $this->render('salle/recherche.html.twig', [
            'form' => $form->createView(),
            'sallesDisponibles' => $sallesDisponibles,
        ]);
    }
}
