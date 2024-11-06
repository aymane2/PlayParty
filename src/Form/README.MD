# Project Symfony - Gestion des Formulaires

Ce projet Symfony utilise le composant Form de Symfony pour gérer différents formulaires utilisés dans l'application. Ce document détaille la structure et l'utilisation de chaque formulaire.

## Prérequis

- PHP 7.4 ou supérieur
- Symfony 5.3 ou supérieur
- Composer

# Formulaires
# ContactFormType
Ce formulaire est utilisé pour gérer les informations de contact.

# Champs
name : Nom du contact (type : TextType)

email : Adresse email du contact (type : EmailType)

message : Message du contact (type : TextareaType)

# LoginFormType
Ce formulaire est utilisé pour gérer la connexion des utilisateurs.

# Champs
email : Adresse email de l'utilisateur (type : EmailType)

password : Mot de passe de l'utilisateur (type : PasswordType)

# ProfileFormType
Ce formulaire est utilisé pour gérer la modification des informations de profil des utilisateurs.

# Champs
nom : Nom de l'utilisateur (type : TextType)

prenom : Prénom de l'utilisateur (type : TextType)

email : Adresse email de l'utilisateur (type : EmailType)

currentPassword : Mot de passe actuel de l'utilisateur (type : PasswordType)

plainPassword : Nouveau mot de passe de l'utilisateur (type : PasswordType)

# RechercheFormType
Ce formulaire est utilisé pour rechercher des salles disponibles.

# Champs
capacite : Nombre de personnes (type : IntegerType)

date : Date de réservation (type : DateType)

startTime : Heure de début (type : TimeType)

endTime : Heure de fin (type : TimeType)

# RegistrationFormType
Ce formulaire est utilisé pour gérer l'inscription des utilisateurs.

# Champs
nom : Nom de l'utilisateur (type : TextType)

prenom : Prénom de l'utilisateur (type : TextType)

email : Adresse email de l'utilisateur (type : EmailType)

plainPassword : Mot de passe de l'utilisateur (type : RepeatedType avec PasswordType)

# ReservationFormType
Ce formulaire est utilisé pour gérer les réservations de salles.

# Champs
date : Date de réservation (type : DateType)

startTime : Heure de début (type : TimeType)

endTime : Heure de fin (type : TimeType)

capacite : Nombre de personnes (type : IntegerType)

# ResetPasswordFormType
Ce formulaire est utilisé pour gérer la réinitialisation des mots de passe.

# Champs
plainPassword : Nouveau mot de passe (type : RepeatedType avec PasswordType)

# ResetPasswordRequestFormType
Ce formulaire est utilisé pour demander la réinitialisation des mots de passe.

# Champs
email : Adresse email de l'utilisateur (type : EmailType)

# SalleFormType
Ce formulaire est utilisé pour gérer les informations des salles.

# Champs
nom : Nom de la salle (type : TextType)

photos : Photos de la salle (type : FileType)

description : Description de la salle (type : TextareaType)

capacite : Capacité de la salle (type : IntegerType)

caracteristiques : Caractéristiques de la salle (type : TextareaType)

prix : Prix de la salle (type : NumberType)

status : Statut de la salle (type : ChoiceType)

# Utilisation
Pour utiliser ces formulaires dans vos contrôleurs, vous pouvez les instancier et les traiter comme suit :

php
use App\Form\ContactFormType;
use Symfony\Component\HttpFoundation\Request;

public function contact(Request $request)
{
    $form = $this->createForm(ContactFormType::class);

    $form->handleRequest($request);
    if ($form->isSubmitted() && $form->isValid()) {
        $data = $form->getData();
        // Traitez les données du formulaire
    }

    return $this->render('contact.html.twig', [
        'form' => $form->createView(),
    ]);
}