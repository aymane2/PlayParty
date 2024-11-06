# Project Symfony - Gestion des Dépôts

Ce projet Symfony utilise Doctrine ORM pour gérer les dépôts des entités `Reservation`, `Salle` et `User`. Ce document détaille la structure et l'utilisation de chaque dépôt.

## Prérequis

- PHP 7.4 ou supérieur
- Symfony 5.3 ou supérieur
- Composer
- Base de données compatible avec Doctrine ORM (ex : MySQL, PostgreSQL, SQLite)

# Configurez votre base de données dans le fichier .env :

# .env
DATABASE_URL="mysql://user:password@127.0.0.1:3306/db_name?serverVersion=5.7"

# Dépôts
# ReservationRepository
Ce dépôt gère les opérations sur les entités de type Reservation.

# Méthodes
find($id, $lockMode = null, $lockVersion = null) : Trouve une réservation par son identifiant.

findOneBy(array $criteria, array $orderBy = null) : Trouve une réservation par des critères spécifiques.

findAll() : Trouve toutes les réservations.

findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null) : Trouve des réservations par des critères spécifiques.

save(Reservation $reservation) : Enregistre une réservation.

findReservationsForDateTime(Salle $salle, \DateTimeInterface $date, \DateTimeInterface $startTime, \DateTimeInterface $endTime) : Trouve les réservations pour une salle spécifique à une date et une heure données.

# SalleRepository
Ce dépôt gère les opérations sur les entités de type Salle.

# Méthodes
find($id, $lockMode = null, $lockVersion = null) : Trouve une salle par son identifiant.

findOneBy(array $criteria, array $orderBy = null) : Trouve une salle par des critères spécifiques.

findAll() : Trouve toutes les salles.

findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null) : Trouve des salles par des critères spécifiques.

findSallesDisponibles(int $capacite, \DateTimeInterface $date, \DateTimeInterface $startTime, \DateTimeInterface $endTime) : Trouve les salles disponibles en fonction de la capacité, de la date et de l'heure.

# UserRepository
Ce dépôt gère les opérations sur les entités de type User.

# Méthodes
find($id, $lockMode = null, $lockVersion = null) : Trouve un utilisateur par son identifiant.

findOneBy(array $criteria, array $orderBy = null) : Trouve un utilisateur par des critères spécifiques.

findAll() : Trouve tous les utilisateurs.

findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null) : Trouve des utilisateurs par des critères spécifiques.

# Utilisation
Pour utiliser ces dépôts dans vos services ou contrôleurs, vous pouvez les injecter et les utiliser comme suit :

# Exemple d'utilisation pour ReservationRepository
php
use App\Repository\ReservationRepository;
use App\Entity\Salle;
use Doctrine\ORM\EntityManagerInterface;

public function checkAvailability(Salle $salle, \DateTimeInterface $date, \DateTimeInterface $startTime, \DateTimeInterface $endTime, ReservationRepository $reservationRepository)
{
    $reservations = $reservationRepository->findReservationsForDateTime($salle, $date, $startTime, $endTime);
    return count($reservations) === 0;
}

# Exemple d'utilisation pour SalleRepository
php
use App\Repository\SalleRepository;
use Doctrine\ORM\EntityManagerInterface;

public function getAvailableSalles(int $capacite, \DateTimeInterface $date, \DateTimeInterface $startTime, \DateTimeInterface $endTime, SalleRepository $salleRepository)
{
    $sallesDisponibles = $salleRepository->findSallesDisponibles($capacite, $date, $startTime, $endTime);
    return $sallesDisponibles;
}

# Exemple d'utilisation pour UserRepository
php
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;

public function findUserByEmail(string $email, UserRepository $userRepository)
{
    $user = $userRepository->findOneBy(['email' => $email]);
    return $user;
}