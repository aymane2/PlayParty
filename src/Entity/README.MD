# Project Symfony - Gestion des Entités

Ce projet Symfony utilise Doctrine ORM pour gérer les entités de type `Contact`, `Reservation`, `Salle` et `User`. Ce document détaille la structure et l'utilisation de chacune de ces classes.

## Prérequis

- PHP 7.4 ou supérieur
- Symfony 5.3 ou supérieur
- Composer
- Base de données compatible avec Doctrine ORM (ex : MySQL, PostgreSQL, SQLite)

# Configurez votre base de données dans le fichier .env :

# .env
DATABASE_URL="mysql://user:password@127.0.0.1:3306/db_name?serverVersion=5.7"

# Entités
# Entité Contact
La classe Contact représente une entité de la base de données pour stocker les informations de contact.

# Attributs
id : Identifiant unique de l'entité (type : integer).

name : Nom du contact (type : string).

email : Adresse email du contact (type : string).

message : Message du contact (type : text).

Contraintes de validation
name : Ne doit pas être vide (Assert\NotBlank).

email : Ne doit pas être vide et doit être une adresse email valide (Assert\NotBlank, Assert\Email).

message : Ne doit pas être vide (Assert\NotBlank).

# Entité Reservation
La classe Reservation représente une entité de la base de données pour gérer les réservations de salles.

# Attributs
id : Identifiant unique de l'entité (type : integer).

date : Date de la réservation (type : \DateTimeInterface).

status : Statut de la réservation (type : string).

user : Utilisateur ayant fait la réservation (type : User).

salle : Salle réservée (type : Salle).

montant : Montant de la réservation (type : float).

capacite : Capacité de la réservation (type : integer).

startTime : Heure de début de la réservation (type : \DateTimeInterface).

endTime : Heure de fin de la réservation (type : \DateTimeInterface).

Constantes de statut
STATUS_PENDING : "pending"

STATUS_CONFIRMED : "confirmée"

STATUS_CANCELLED : "annulée"

# Entité Salle
La classe Salle représente une entité de la base de données pour gérer les salles.

# Attributs
id : Identifiant unique de l'entité (type : integer).

nom : Nom de la salle (type : string).

description : Description de la salle (type : text).

capacite : Capacité de la salle (type : integer).

status : Statut de la salle (type : boolean).

photos : Photos de la salle (type : array).

caracteristiques : Caractéristiques de la salle (type : text).

prix : Prix de la salle (type : float).

reservations : Collection des réservations de la salle (type : Collection).

# Entité User
La classe User représente une entité de la base de données pour gérer les utilisateurs.

# Attributs
id : Identifiant unique de l'entité (type : integer).

nom : Nom de l'utilisateur (type : string).

prenom : Prénom de l'utilisateur (type : string).

email : Adresse email de l'utilisateur (type : string).

password : Mot de passe de l'utilisateur (type : string).

roles : Rôles de l'utilisateur (type : array).

reservations : Collection des réservations de l'utilisateur (type : Collection).

isVerified : Statut de vérification de l'utilisateur (type : boolean).

resetToken : Token de réinitialisation de mot de passe (type : string, nullable).

# Contraintes de validation
email : Doit être unique (UniqueEntity).

# Utilisation
Vous pouvez utiliser ces classes pour créer et manipuler des enregistrements dans la base de données. Par exemple :

// Exemple d'utilisation pour l'entité Contact
php
use App\Entity\Contact;
use Doctrine\ORM\EntityManagerInterface;

// Créer un nouveau contact
$contact = new Contact();
$contact->setName('John Doe');
$contact->setEmail('john.doe@example.com');
$contact->setMessage('Hello, this is a test message.');

// Enregistrer le contact dans la base de données
$entityManager = $this->getDoctrine()->getManager();
$entityManager->persist($contact);
$entityManager->flush();
Exemple d'utilisation pour l'entité Reservation
php
use App\Entity\Reservation;
use Doctrine\ORM\EntityManagerInterface;

// Créer une nouvelle réservation
$reservation = new Reservation();
$reservation->setDate(new \DateTime());
$reservation->setStatus(Reservation::STATUS_PENDING);
$reservation->setUser($user);
$reservation->setSalle($salle);
$reservation->setMontant(100.00);
$reservation->setCapacite(50);
$reservation->setStartTime(new \DateTime('09:00'));
$reservation->setEndTime(new \DateTime('11:00'));

// Enregistrer la réservation dans la base de données
$entityManager = $this->getDoctrine()->getManager();
$entityManager->persist($reservation);
$entityManager->flush();
Exemple d'utilisation pour l'entité Salle
php
use App\Entity\Salle;
use Doctrine\ORM\EntityManagerInterface;

// Créer une nouvelle salle
$salle = new Salle();
$salle->setNom('Salle de conférence');
$salle->setDescription('Une grande salle pour des conférences.');
$salle->setCapacite(200);
$salle->setStatus(true);
$salle->setPhotos(['photo1.jpg', 'photo2.jpg']);
$salle->setCaracteristiques('WiFi, Projecteur');
$salle->setPrix(500.00);

// Enregistrer la salle dans la base de données
$entityManager = $this->getDoctrine()->getManager();
$entityManager->persist($salle);
$entityManager->flush();
Exemple d'utilisation pour l'entité User
php
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

// Créer un nouvel utilisateur
$user = new User();
$user->setNom('Doe');
$user->setPrenom('John');
$user->setEmail('john.doe@example.com');
$user->setPassword('password123');
$user->setRoles(['ROLE_USER']);
$user->setIsVerified(true);

// Enregistrer l'utilisateur dans la base de données
$entityManager = $this->getDoctrine()->getManager();
$entityManager->persist($user);
$entityManager->flush();