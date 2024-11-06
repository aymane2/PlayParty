<?php

namespace App\Controller\Admin;

use App\Entity\Salle;
use App\Form\SalleFormType;
use App\Repository\SalleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\String\Slugger\SluggerInterface;


#[Route('/admin/salles')]
#[IsGranted('ROLE_ADMIN')]
class AdminSalleController extends AbstractController
{

    private $slugger;

    // Inject SluggerInterface
    public function __construct(SluggerInterface $slugger)
    {
        $this->slugger = $slugger;
    }

    #[Route('/', name: 'admin_salles')]
    public function index(SalleRepository $salleRepository): Response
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
        return $this->render('admin/salles/index.html.twig', [
            'salles' => $salles,
        ]);
    }

    #[Route('/nouvelle', name: 'admin_salle_nouvelle')]
    public function nouvelleSalle(Request $request, EntityManagerInterface $entityManager): Response
    {
        $salle = new Salle();
        $form = $this->createForm(SalleFormType::class, $salle);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

        // Traitement des fichiers (photos)
        $photos = $form->get('photos')->getData(); // Récupération des fichiers
        $photosPaths = [];

        if ($photos) {
            foreach ($photos as $photo) {
                $originalFilename = pathinfo($photo->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $this->slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$photo->guessExtension();

                try {
                    // Déplacer le fichier dans le répertoire configuré
                    $photo->move(
                        $this->getParameter('photos_directory'), // Le répertoire de stockage
                        $newFilename
                    );
                    $photosPaths[] = $newFilename; // Stocke le nom du fichier dans le tableau
                } catch (FileException $e) {
                    $this->addFlash('error', 'Erreur lors du téléchargement de l\'image.');
                }
            }
            $salle->setPhotos($photosPaths); // Enregistre les chemins des photos dans l'entité
        }
            // Enregistrer le prix dans l'entité
            $salle->setPrix($form->get('prix')->getData());

            $entityManager->persist($salle);
            $entityManager->flush();

            $this->addFlash('success', 'La salle a été créée avec succès !');
            return $this->redirectToRoute('admin_salles');
        }

        return $this->render('admin/salles/nouvelle.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_salle_edit')]
    public function editSalle(int $id, SalleRepository $salleRepository, Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $salle = $salleRepository->find($id);

        if (!$salle) {
            throw $this->createNotFoundException('La salle demandée n\'existe pas.');
        }

        $form = $this->createForm(SalleFormType::class, $salle);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Traitement des fichiers (photos)
            $photos = $form->get('photos')->getData();
            $photosPaths = $salle->getPhotos(); // Récupération des photos existantes

            if ($photos) {
                foreach ($photos as $photo) {
                    $originalFilename = pathinfo($photo->getClientOriginalName(), PATHINFO_FILENAME);
                    $safeFilename = $slugger->slug($originalFilename);
                    $newFilename = $safeFilename.'-'.uniqid().'.'.$photo->guessExtension();

                    try {
                        $photo->move(
                            $this->getParameter('photos_directory'),
                            $newFilename
                        );
                        $photosPaths[] = $newFilename; // Ajouter les nouvelles photos
                    } catch (FileException $e) {
                        $this->addFlash('error', 'Erreur lors du téléchargement de l\'image.');
                    }
                }
                $salle->setPhotos($photosPaths); // Met à jour les chemins des photos
            }
            // Enregistrer le prix modifié
            $salle->setPrix($form->get('prix')->getData());

            $entityManager->flush();
            $this->addFlash('success', 'La salle a été modifiée avec succès !');
            return $this->redirectToRoute('admin_salles');
        }

        return $this->render('admin/salles/edit.html.twig', [
            'form' => $form->createView(),
            'salle' => $salle,
        ]);
    }

    #[Route('/{id}/delete', name: 'admin_salle_delete', methods: ['POST'])]
    public function deleteSalle(int $id, SalleRepository $salleRepository, EntityManagerInterface $entityManager, Request $request): Response
    {
        $salle = $salleRepository->find($id);

        if (!$salle) {
            throw $this->createNotFoundException('La salle demandée n\'existe pas.');
        }

        // Vérifier s'il y a des réservations liées à la salle
        if ($salle->getReservations()->count() > 0) {
            $this->addFlash('error', 'Impossible de supprimer cette salle, car elle a des réservations associées.');
            return $this->redirectToRoute('admin_salles');
        }

        if ($this->isCsrfTokenValid('delete' . $salle->getId(), $request->request->get('_token'))) {
            $entityManager->remove($salle);
            $entityManager->flush();

            $this->addFlash('success', 'La salle a été supprimée avec succès !');
        }

        return $this->redirectToRoute('admin_salles');
    }
}
