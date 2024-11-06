<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* admin/README.MD */
class __TwigTemplate_e63beb2ba469bad3603a96dde0de0cb9 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/README.MD"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/README.MD"));

        // line 1
        yield "# Project Symfony - Templates

Ce projet Symfony utilise divers templates Twig pour rendre les pages de l'application. Ce document détaille brièvement les fonctionnalités de chaque template.

## Templates

### dashboard.html.twig

- Affiche le tableau de bord administrateur avec des liens pour gérer les salles, les utilisateurs, les réservations, les disponibilités et les courriels.

### disponibilites/index.html.twig

- Affiche les disponibilités des salles avec leurs détails de réservation.

### email/emails_by_user.html.twig

- Affiche les courriels envoyés à un utilisateur spécifique.

### email/emails.html.twig

- Affiche tous les courriels avec la possibilité de voir les courriels envoyés par chaque utilisateur.

### reservations/edit.html.twig

- Permet de modifier une réservation existante.

### reservations/index.html.twig

- Affiche et gère les réservations avec options pour modifier, valider, annuler et supprimer les réservations.

### salles/edit.html.twig

- Permet de modifier une salle existante.

### salles/index.html.twig

- Affiche et gère les salles avec options pour ajouter, modifier et supprimer des salles.

### salles/nouvelle.html.twig

- Permet d'ajouter une nouvelle salle.

### user/edit.html.twig

- Permet de modifier un utilisateur existant.

### user/index.html.twig

- Affiche et gère les utilisateurs avec options pour supprimer des utilisateurs.

";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/README.MD";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("# Project Symfony - Templates

Ce projet Symfony utilise divers templates Twig pour rendre les pages de l'application. Ce document détaille brièvement les fonctionnalités de chaque template.

## Templates

### dashboard.html.twig

- Affiche le tableau de bord administrateur avec des liens pour gérer les salles, les utilisateurs, les réservations, les disponibilités et les courriels.

### disponibilites/index.html.twig

- Affiche les disponibilités des salles avec leurs détails de réservation.

### email/emails_by_user.html.twig

- Affiche les courriels envoyés à un utilisateur spécifique.

### email/emails.html.twig

- Affiche tous les courriels avec la possibilité de voir les courriels envoyés par chaque utilisateur.

### reservations/edit.html.twig

- Permet de modifier une réservation existante.

### reservations/index.html.twig

- Affiche et gère les réservations avec options pour modifier, valider, annuler et supprimer les réservations.

### salles/edit.html.twig

- Permet de modifier une salle existante.

### salles/index.html.twig

- Affiche et gère les salles avec options pour ajouter, modifier et supprimer des salles.

### salles/nouvelle.html.twig

- Permet d'ajouter une nouvelle salle.

### user/edit.html.twig

- Permet de modifier un utilisateur existant.

### user/index.html.twig

- Affiche et gère les utilisateurs avec options pour supprimer des utilisateurs.

", "admin/README.MD", "/Users/aymane/Desktop/Projet_salle/templates/admin/README.MD");
    }
}
