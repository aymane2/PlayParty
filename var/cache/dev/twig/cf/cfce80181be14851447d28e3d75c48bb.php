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

/* README.MD */
class __TwigTemplate_3f94cf4f0e5ba1e9ba54ce14323dd710 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "README.MD"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "README.MD"));

        // line 1
        yield "# Project Symfony - Templates

Ce projet Symfony utilise divers templates Twig pour rendre les pages de l'application. Ce document détaille brièvement les fonctionnalités de chaque template.

## Templates

### contact/index.html.twig

- Affiche le formulaire de contact et les informations de contact.

### ccontent/index.html.twig

- Présente les différentes fonctionnalités et services offerts, ainsi que les avis des clients.

### footer/index.html.twig

- Affiche le pied de page du site avec les informations de contact et la navigation.

### header/index.html.twig

- Affiche l'en-tête du site avec la navigation et les liens appropriés selon que l'utilisateur est connecté ou non.

### home/index.html.twig

- Page d'accueil du site, incluant l'en-tête, le carrousel, le contenu principal et le pied de page.

### mail/confirmation_reserv.html.twig

- Modèle d'email pour la confirmation de réservation.

### registration/confirmation_email.html.twig

- Modèle d'email pour la confirmation de l'adresse email lors de l'inscription.

### registration/register.html.twig

- Formulaire d'inscription pour les nouveaux utilisateurs.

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
        return "README.MD";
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

### contact/index.html.twig

- Affiche le formulaire de contact et les informations de contact.

### ccontent/index.html.twig

- Présente les différentes fonctionnalités et services offerts, ainsi que les avis des clients.

### footer/index.html.twig

- Affiche le pied de page du site avec les informations de contact et la navigation.

### header/index.html.twig

- Affiche l'en-tête du site avec la navigation et les liens appropriés selon que l'utilisateur est connecté ou non.

### home/index.html.twig

- Page d'accueil du site, incluant l'en-tête, le carrousel, le contenu principal et le pied de page.

### mail/confirmation_reserv.html.twig

- Modèle d'email pour la confirmation de réservation.

### registration/confirmation_email.html.twig

- Modèle d'email pour la confirmation de l'adresse email lors de l'inscription.

### registration/register.html.twig

- Formulaire d'inscription pour les nouveaux utilisateurs.

", "README.MD", "/Users/aymane/Desktop/Projet_salle/templates/README.MD");
    }
}
