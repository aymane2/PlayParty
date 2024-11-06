# Project Symfony - Administration

Ce projet Symfony est une application d'administration avec plusieurs fonctionnalités pour gérer des utilisateurs, des réservations, des salles, des emails, etc.

## Prérequis

- PHP 7.4 ou supérieur
- Symfony 5.3 ou supérieur
- Composer

# Démarrer le serveur de développement

symfony server:start
Accédez à l'application via http://localhost:8000.

# Routes et Contrôleurs
# AccountauthController
# Routes :

/login (name: login_page): Affiche la page de connexion.

/forget_password (name: forget_password_page): Gère les demandes de réinitialisation de mot de passe.

/reset-password/{token} (name: reset_password_page): Gère la réinitialisation du mot de passe à l'aide d'un token.

/logout (name: app_logout): Gère la déconnexion.

# ContactController
# Route : /contact (name: app_contact)

# Méthode :

contact(Request $request, MailerInterface $mailer): Gère l'affichage et l'envoi du formulaire de contact. Enregistre les emails envoyés dans MongoDB.

# HomeController
# Routes :

/home (name: home_page): Affiche la page d'accueil avec le formulaire de recherche de salles.

/salles/recherche (name: salle_recherche): Gère la recherche de salles disponibles en fonction des critères saisis.

# ProfileController
# Routes :

/profile (name: profile_page): Permet à un utilisateur de modifier son profil. Vérifie le mot de passe actuel avant de le mettre à jour.

/admin/profile (name: admin_profile): Permet à un administrateur de modifier son profil.

# RegistrationController
# Routes :

/register (name: register_page): Gère l'inscription des nouveaux utilisateurs. Envoie un email de confirmation pour vérifier l'adresse email.

/verify/email (name: app_verify_email): Gère la vérification de l'adresse email des utilisateurs.

# ReservationController
# Routes :

/confirmation/{id} (name: reservation_confirmation): Affiche la page de confirmation de réservation pour une salle spécifique.

/payment/success (name: payment_success): Gère la réussite d'un paiement via PayPal et enregistre la réservation.

/payment/cancel (name: payment_cancel): Affiche un message d'annulation de paiement.

/profile/reservations (name: app_profile_reservations): Affiche les réservations de l'utilisateur connecté.

/reservation/details/{id} (name: app_reservation_details): Affiche les détails d'une réservation spécifique.

/reservation/cancel/{id} (name: app_reservation_cancel): Annule une réservation spécifique.

# SalleController
# Routes :

/salles (name: app_salles): Affiche la liste des salles disponibles.

/salle/{id} (name: app_salle): Affiche les détails d'une salle spécifique.

/salle/{id}/reserver (name: salle_reserver): Gère la réservation d'une salle spécifique.

/salle/{id}/process_payment (name: process_payment): Gère le processus de paiement via PayPal pour la réservation d'une salle.

# Sécurité
Les contrôleurs sont protégés par les rôles ROLE_USER et ROLE_ADMIN. Assurez-vous que les utilisateurs aient le rôle approprié pour accéder aux différentes sections de l'application.