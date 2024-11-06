# Project Symfony - Detailed README

Ce projet Symfony utilise divers tests fonctionnels pour vérifier les fonctionnalités principales de l'application. Ce document détaille les fonctionnalités de chaque test dans le dossier `tests/controller`.

## Tests

### tests/controller/AccountauthControllerTest.php

- **testLoginPage**: Vérifie que la page de connexion s'affiche correctement avec un formulaire de connexion.
- **testRequestResetPassword**: Vérifie que la page de demande de réinitialisation de mot de passe s'affiche, soumet le formulaire et vérifie la redirection vers la page de connexion avec un message flash de succès.
- **testResetPassword**: Vérifie que la page de réinitialisation de mot de passe s'affiche, soumet le formulaire et vérifie la redirection vers la page de connexion.
- **testLogout**: Vérifie que la déconnexion redirige correctement vers la page d'accueil.

### tests/controller/Admin/AdminDashboardControllerTest.php

- **testDashboardAccessForUnauthenticatedUser**: Vérifie que l'accès au tableau de bord redirige les utilisateurs non authentifiés vers la page de connexion avec un message d'erreur.
- **testDashboardAccessForNonAdminUser**: Vérifie que l'accès au tableau de bord redirige les utilisateurs non administrateurs vers la page d'accueil avec un message d'erreur.
- **testDashboardAccessForAdminUser**: Vérifie que l'accès au tableau de bord est autorisé pour les utilisateurs administrateurs et que la page s'affiche correctement.

### tests/controller/Admin/AdminDisponibiliteControllerTest.php

- **testIndexAccessForUnauthenticatedUser**: Vérifie que l'accès à la page des disponibilités redirige les utilisateurs non authentifiés vers la page de connexion avec un message d'erreur.
- **testIndexAccessForNonAdminUser**: Vérifie que l'accès à la page des disponibilités redirige les utilisateurs non administrateurs vers la page d'accueil avec un message d'erreur.
- **testIndexAccessForAdminUser**: Vérifie que l'accès à la page des disponibilités est autorisé pour les utilisateurs administrateurs et que la page s'affiche correctement avec un tableau des disponibilités.

### tests/controller/Admin/AdminEmailControllerTest.php

- **testListEmailsAccessForUnauthenticatedUser**: Vérifie que l'accès à la liste des emails redirige les utilisateurs non authentifiés vers la page de connexion avec un message d'erreur.
- **testListEmailsAccessForNonAdminUser**: Vérifie que l'accès à la liste des emails redirige les utilisateurs non administrateurs vers la page d'accueil avec un message d'erreur.
- **testListEmailsAccessForAdminUser**: Vérifie que l'accès à la liste des emails est autorisé pour les utilisateurs administrateurs et que la page s'affiche correctement avec un tableau des emails.
- **testListEmailsByUser**: Vérifie que l'affichage des emails par utilisateur est autorisé pour les utilisateurs administrateurs et que la page s'affiche correctement avec un tableau des emails par utilisateur.
- **testMongoDB**: Vérifie que la réponse de test MongoDB est affichée correctement.

### tests/controller/Admin/AdminReservationControllerTest.php

- **testIndexAccessForUnauthenticatedUser**: Vérifie que l'accès à la page des réservations redirige les utilisateurs non authentifiés vers la page de connexion avec un message d'erreur.
- **testIndexAccessForNonAdminUser**: Vérifie que l'accès à la page des réservations redirige les utilisateurs non administrateurs vers la page d'accueil avec un message d'erreur.
- **testIndexAccessForAdminUser**: Vérifie que l'accès à la page des réservations est autorisé pour les utilisateurs administrateurs et que la page s'affiche correctement avec un tableau des réservations.
- **testEditReservation**: Vérifie que la modification d'une réservation s'affiche correctement, soumet le formulaire de modification et vérifie la redirection vers la page des réservations.
- **testDeleteReservation**: Vérifie que la suppression d'une réservation redirige correctement vers la page des réservations.
- **testValiderReservation**: Vérifie que la validation d'une réservation redirige correctement vers la page des réservations.
- **testAnnulerReservation**: Vérifie que l'annulation d'une réservation redirige correctement vers la page des réservations.

### tests/controller/Admin/AdminSalleControllerTest.php

- **testIndexAccessForUnauthenticatedUser**: Vérifie que l'accès à la page des salles redirige les utilisateurs non authentifiés vers la page de connexion avec un message d'erreur.
- **testIndexAccessForNonAdminUser**: Vérifie que l'accès à la page des salles redirige les utilisateurs non administrateurs vers la page d'accueil avec un message d'erreur.
- **testIndexAccessForAdminUser**: Vérifie que l'accès à la page des salles est autorisé pour les utilisateurs administrateurs et que la page s'affiche correctement avec un tableau des salles.
- **testCreateNewSalle**: Vérifie que la création d'une nouvelle salle s'affiche correctement, soumet le formulaire de création et vérifie la redirection vers la page des salles.
- **testEditSalle**: Vérifie que la modification d'une salle s'affiche correctement, soumet le formulaire de modification et vérifie la redirection vers la page des salles.
- **testDeleteSalle**: Vérifie que la suppression d'une salle redirige correctement vers la page des salles.

### tests/controller/Admin/AdminUserControllerTest.php

- **testIndexAccessForUnauthenticatedUser**: Vérifie que l'accès à la page des utilisateurs redirige les utilisateurs non authentifiés vers la page de connexion avec un message d'erreur.
- **testIndexAccessForNonAdminUser**: Vérifie que l'accès à la page des utilisateurs redirige les utilisateurs non administrateurs vers la page d'accueil avec un message d'erreur.
- **testIndexAccessForAdminUser**: Vérifie que l'accès à la page des utilisateurs est autorisé pour les utilisateurs administrateurs et que la page s'affiche correctement avec un tableau des utilisateurs.
- **testDeleteUtilisateur**: Vérifie que la suppression d'un utilisateur redirige correctement vers la page des utilisateurs.

### tests/controller/ContactControllerTest.php

- **testContactPage**: Vérifie que la page de contact s'affiche correctement avec un formulaire de contact.
- **testSubmitContactForm**: Vérifie que la soumission du formulaire de contact fonctionne, redirige correctement et affiche un message de succès.
- **testEmailSentAndSaved**: Vérifie que l'email de contact est envoyé et sauvegardé correctement.

### tests/controller/HomeControllerTest.php

- **testIndexPage**: Vérifie que la page d'accueil s'affiche correctement avec un formulaire de recherche.
- **testRechercheSallePage**: Vérifie que la page de recherche de salles s'affiche correctement avec un formulaire de recherche.
- **testRechercheSalleSubmit**: Vérifie que la soumission du formulaire de recherche de salles fonctionne et affiche les résultats.
- **testRechercheSalleSubmitWithInvalidTime**: Vérifie que la soumission du formulaire de recherche de salles avec des heures invalides affiche un message d'erreur.

### tests/controller/ProfileControllerTest.php

- **testEditProfileAccessForUnauthenticatedUser**: Vérifie que l'accès à la page de profil redirige les utilisateurs non authentifiés vers la page de connexion avec un message d'erreur.
- **testEditProfileAccessForAuthenticatedUser**: Vérifie que l'accès à la page de profil est autorisé pour les utilisateurs authentifiés et que la page s'affiche correctement avec un formulaire de profil.
- **testEditProfileSubmit**: Vérifie que la soumission du formulaire de modification de profil fonctionne, redirige correctement et affiche un message de succès.
- **testEditAdminProfileAccess**: Vérifie que l'accès à la page de profil admin est autorisé pour les administrateurs et que la page s'affiche correctement avec un formulaire de profil.

### tests/controller/RegistrationControllerTest.php

- **testRegistrationPage**: Vérifie que la page d'inscription s'affiche correctement avec un formulaire d'inscription.
- **testRegisterNewUser**: Vérifie que la soumission du formulaire d'inscription fonctionne et redirige correctement vers la page de connexion.
- **testVerifyUserEmail**: Vérifie que la vérification de l'email de l'utilisateur fonctionne et affiche un message de succès.

### tests/controller/ReservationControllerTest.php

- **testConfirmationPage**: Vérifie que la page de confirmation de réservation s'affiche correctement avec un titre.
- **testPaymentSuccess**: Vérifie que la page de succès de paiement s'affiche correctement avec un message de succès.
- **testPaymentCancel**: Vérifie que la page d'annulation de paiement s'affiche correctement avec un message d'annulation.
- **testUserReservations**: Vérifie que la page des réservations utilisateur s'affiche correctement avec un tableau des réservations.
- **testReservationDetails**: Vérifie que la page des détails de réservation s'affiche correctement avec un titre.
- **testCancelReservation**: Vérifie que l'annulation d'une réservation redirige correctement vers la page des réservations utilisateur.

### tests/controller/SalleControllerTest.php

- **testListSalles**: Vérifie que la page de liste des salles s'affiche correctement, en s'assurant que le tableau des salles est présent et que la réponse est réussie.
- **testViewSalle**: Vérifie que la page de détail d'une salle s'affiche correctement, en s'assurant que le titre de la salle est présent et que la réponse est réussie.
- **testReserverSalle**: Vérifie que la page de réservation d'une salle s'affiche correctement, que le formulaire de réservation est présent et fonctionnel, et que la redirection après soumission du formulaire est correcte.
- **testProcessPayment**: Vérifie que la redirection vers PayPal pour le paiement fonctionne correctement en s'assurant que l'URL de redirection est correcte.
