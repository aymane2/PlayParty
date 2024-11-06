# Project Symfony - Gestion des Emails

Ce projet Symfony utilise Doctrine MongoDB ODM pour gérer les entités de type `Email`. Ce document détaille la structure et l'utilisation de la classe `Email`.

## Prérequis

- PHP 7.4 ou supérieur
- Symfony 5.3 ou supérieur
- Composer
- MongoDB

# Execution
sudo mongod --dbpath=/Users/aymane/data/db

mongosh --host localhost:27017


# Configuration
Ajoutez la configuration de connexion à MongoDB dans le fichier .env :

# .env
MONGODB_URL=mongodb://localhost:27017

# Entité Email
La classe Email représente une entité de document MongoDB pour stocker des informations sur les emails envoyés.

# Attributs
id : Identifiant unique du document (type : string).

userEmail : Adresse email de l'utilisateur (type : string).

content : Contenu de l'email (type : string).

sentAt : Date et heure d'envoi de l'email (type : \DateTime).

# Méthodes
getId() : ?string
Retourne l'identifiant du document.

getUserEmail() : ?string
Retourne l'adresse email de l'utilisateur.

setUserEmail(string $userEmail) : self
Définit l'adresse email de l'utilisateur.

getContent() : ?string
Retourne le contenu de l'email.

setContent(string $content) : self
Définit le contenu de l'email.

getSentAt() : ?\DateTime
Retourne la date et l'heure d'envoi de l'email.

setSentAt(\DateTime $sentAt) : self
Définit la date et l'heure d'envoi de l'email.

# Utilisation
Vous pouvez utiliser la classe Email pour créer et manipuler des documents d'email dans MongoDB. Par exemple :

php
use App\Document\Email;
use Doctrine\ODM\MongoDB\DocumentManager;

// Créer un nouvel email
$email = new Email();
$email->setUserEmail('user@example.com');
$email->setContent('Hello, this is a test email.');
$email->setSentAt(new \DateTime());

// Enregistrer l'email dans MongoDB
$documentManager = $this->getDocumentManager();
$documentManager->persist($email);
$documentManager->flush();