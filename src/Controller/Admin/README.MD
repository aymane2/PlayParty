# Project Symfony - Administration

Ce projet Symfony est une application d'administration avec plusieurs fonctionnalités pour gérer des réservations, des utilisateurs, des salles, et plus encore.

## Prérequis

- PHP 7.4 ou supérieur
- Symfony 5.3 ou supérieur
- Composer

# Démarrer le serveur de développement
bash
symfony server:start
Accédez à l'application via http://localhost:8000.

# Routes et Contrôleurs
# AdminDashboardController
# Route : /admin

# Méthodes :

dashboard() : Response : Affiche le tableau de bord d'administration. Vérifie si l'utilisateur est connecté et a le rôle ROLE_ADMIN. Redirige vers la page de connexion sinon.

# AdminDisponibiliteController
# Route : /admin/disponibilites

# Méthodes :

index(SalleRepository $salleRepository, ReservationRepository $reservationRepository) : Response : Affiche les disponibilités des salles. Vérifie si l'utilisateur est connecté et a le rôle ROLE_ADMIN. Récupère les salles et leurs disponibilités à partir des dépôts.

# AdminEmailController
# Route : /admin/emails

# Méthodes :

listEmails() : Response : Affiche la liste de tous les emails. Vérifie si l'utilisateur est connecté et a le rôle ROLE_ADMIN.

listEmailsByUser(string $userEmail) : Response : Affiche la liste des emails pour un utilisateur spécifique.

testMongoDB() : Response : Méthode de test pour MongoDB, sauvegarde et récupère un email de test.

# AdminReservationController
# Route : /admin/reservations

# Méthodes :

index(ReservationRepository $reservationRepository) : Response : Affiche la liste de toutes les réservations. Vérifie si l'utilisateur est connecté et a le rôle ROLE_ADMIN.

editReservation(int $id, ReservationRepository $reservationRepository, Request $request, EntityManagerInterface $entityManager) : Response : Modifie une réservation existante.

deleteReservation(int $id, ReservationRepository $reservationRepository, EntityManagerInterface $entityManager, Request $request) : Response : Supprime une réservation.

validerReservation(int $id, ReservationRepository $reservationRepository, EntityManagerInterface $entityManager) : Response : Valide une réservation.

annulerReservation(int $id, ReservationRepository $reservationRepository, EntityManagerInterface $entityManager) : Response : Annule une réservation.

# AdminSalleController
# Route : /admin/salles

# Méthodes :

index(SalleRepository $salleRepository) : Response : Affiche la liste de toutes les salles. Vérifie si l'utilisateur est connecté et a le rôle ROLE_ADMIN.

nouvelleSalle(Request $request, EntityManagerInterface $entityManager) : Response : Crée une nouvelle salle.

editSalle(int $id, SalleRepository $salleRepository, Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger) : Response : Modifie une salle existante.

deleteSalle(int $id, SalleRepository $salleRepository, EntityManagerInterface $entityManager, Request $request) : Response : Supprime une salle.

# AdminUserController
# Route : /admin/utilisateurs

# Méthodes :

index(UserRepository $userRepository) : Response : Affiche la liste de tous les utilisateurs. Vérifie si l'utilisateur est connecté et a le rôle ROLE_ADMIN.

deleteUtilisateur(int $id, UserRepository $userRepository, EntityManagerInterface $entityManager, Request $request) : Response : Supprime un utilisateur.

# Sécurité
Les contrôleurs sont protégés par le rôle ROLE_ADMIN. Assurez-vous que les utilisateurs aient le rôle approprié pour accéder aux différentes sections de l'administration.