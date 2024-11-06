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

/* reservation/README.MD */
class __TwigTemplate_13ddd86797aaead2394c315e0f1690aa extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "reservation/README.MD"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "reservation/README.MD"));

        // line 1
        yield "# Project Symfony - Templates Reservation

Ce projet Symfony utilise divers templates Twig pour rendre les pages de l'application. Ce document détaille brièvement les fonctionnalités de chaque template.

## Templates Reservation

### reservation/cancel.html.twig

- Affiche un message indiquant que le paiement a été annulé et propose de réessayer ou de contacter le support.

### reservation/confirmation.html.twig

- Affiche les informations de confirmation de la réservation, y compris les détails de la salle, les informations de la recherche et le montant à payer.

### reservation/details.html.twig

- Affiche les détails complets d'une réservation spécifique, y compris la salle, la date, les heures, le nombre de personnes, le montant et l'utilisateur.

### reservation/new.html.twig

- Affiche le formulaire de réservation pour une salle spécifique, permettant à l'utilisateur de saisir les critères de recherche et de vérifier la disponibilité.

### reservation/success.html.twig

- Affiche un message de succès indiquant que le paiement a été réussi et que la réservation a été confirmée, avec un lien pour voir les réservations.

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
        return "reservation/README.MD";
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
        return new Source("# Project Symfony - Templates Reservation

Ce projet Symfony utilise divers templates Twig pour rendre les pages de l'application. Ce document détaille brièvement les fonctionnalités de chaque template.

## Templates Reservation

### reservation/cancel.html.twig

- Affiche un message indiquant que le paiement a été annulé et propose de réessayer ou de contacter le support.

### reservation/confirmation.html.twig

- Affiche les informations de confirmation de la réservation, y compris les détails de la salle, les informations de la recherche et le montant à payer.

### reservation/details.html.twig

- Affiche les détails complets d'une réservation spécifique, y compris la salle, la date, les heures, le nombre de personnes, le montant et l'utilisateur.

### reservation/new.html.twig

- Affiche le formulaire de réservation pour une salle spécifique, permettant à l'utilisateur de saisir les critères de recherche et de vérifier la disponibilité.

### reservation/success.html.twig

- Affiche un message de succès indiquant que le paiement a été réussi et que la réservation a été confirmée, avec un lien pour voir les réservations.

", "reservation/README.MD", "/Users/aymane/Desktop/Projet_salle/templates/reservation/README.MD");
    }
}
