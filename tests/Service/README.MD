# Tests de Services

Ce dossier contient des tests pour les services de l'application Symfony. Voici les détails de chaque test inclus dans ce dossier.

## EmailHistoryServiceTest

Ce test vérifie les fonctionnalités du service `EmailHistoryService`.

### testSaveEmail

- **Description** : Vérifie que l'email est correctement enregistré dans la base de données.
- **Étapes** :
  - Crée un objet Email avec les informations de test.
  - Utilise le service pour enregistrer l'email.
  - Vérifie que l'email est persisté et sauvegardé dans la base de données.

### testGetEmailsByUser

- **Description** : Vérifie que les emails pour un utilisateur spécifique sont correctement récupérés.
- **Étapes** :
  - Crée un objet Email avec les informations de test.
  - Utilise le service pour récupérer les emails par utilisateur.
  - Vérifie que les emails récupérés correspondent aux emails attendus.

### testGetAllEmails

- **Description** : Vérifie que tous les emails sont correctement récupérés.
- **Étapes** :
  - Crée plusieurs objets Email avec des informations de test.
  - Utilise le service pour récupérer tous les emails.
  - Vérifie que les emails récupérés correspondent aux emails attendus.

## PayPalServiceTest

Ce test vérifie les fonctionnalités du service `PayPalService`.

### testCreateOrder

- **Description** : Vérifie que la création d'une commande PayPal fonctionne correctement.
- **Étapes** :
  - Utilise le service pour créer une commande avec un montant spécifique.
  - Vérifie que la commande est créée avec le montant correct.

### testExecutePayment

- **Description** : Vérifie que l'exécution d'un paiement PayPal fonctionne correctement.
- **Étapes** :
  - Utilise le service pour exécuter un paiement avec un ID de commande de test.
  - Vérifie que le paiement est complété avec succès.
