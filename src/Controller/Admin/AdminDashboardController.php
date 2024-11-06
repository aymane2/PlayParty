<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;

#[Route('/admin')]
class AdminDashboardController extends AbstractController
{
    #[Route('/', name: 'admin_dashboard')]
    #[IsGranted('ROLE_ADMIN')]
    public function dashboard(): Response
    {
        $user = $this->getUser();

        if (!$user) {
            // Si l'utilisateur n'est pas connecté
            $this->addFlash('flash-error', 'Vous devez être connecté pour accéder à cette page.');
            return $this->redirectToRoute('login_page');
        }

        // Vérifier si l'utilisateur a le rôle ROLE_ADMIN
        if (!$this->isGranted('ROLE_ADMIN')) {
            // Si l'utilisateur n'a pas le rôle ADMIN
            $this->addFlash('error', 'Accès refusé : vous n\'avez pas les autorisations nécessaires.');
            return $this->redirectToRoute('home_page'); // Assure-toi que cette route existe bien dans ton projet
        }

        // Si l'utilisateur est connecté et a le rôle ROLE_ADMIN, il peut continuer
        return $this->render('admin/dashboard/index.html.twig');
    }
}
