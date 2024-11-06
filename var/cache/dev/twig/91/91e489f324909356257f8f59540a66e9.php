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

/* user/README.MD */
class __TwigTemplate_8d980c78ae0a3a59392d3e86defc6e49 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "user/README.MD"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "user/README.MD"));

        // line 1
        yield "# Project Symfony - Templates User

Ce projet Symfony utilise divers templates Twig pour rendre les pages de l'application. Ce document détaille brièvement les fonctionnalités de chaque template.

## Templates User

### user/forget_password.html.twig

- Affiche le formulaire de demande de réinitialisation du mot de passe.

### user/login.html.twig

- Affiche le formulaire de connexion pour les utilisateurs.

### user/mail.html.twig

- Modèle d'email pour la réinitialisation du mot de passe.

### user/profile.html.twig

- Affiche les informations du profil utilisateur et permet la mise à jour des informations.

### user/reservations.html.twig

- Affiche la liste des réservations de l'utilisateur avec des options pour voir les détails et annuler.

### user/reset_password.html.twig

- Affiche le formulaire de réinitialisation du mot de passe pour choisir un nouveau mot de passe.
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
        return "user/README.MD";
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
        return new Source("# Project Symfony - Templates User

Ce projet Symfony utilise divers templates Twig pour rendre les pages de l'application. Ce document détaille brièvement les fonctionnalités de chaque template.

## Templates User

### user/forget_password.html.twig

- Affiche le formulaire de demande de réinitialisation du mot de passe.

### user/login.html.twig

- Affiche le formulaire de connexion pour les utilisateurs.

### user/mail.html.twig

- Modèle d'email pour la réinitialisation du mot de passe.

### user/profile.html.twig

- Affiche les informations du profil utilisateur et permet la mise à jour des informations.

### user/reservations.html.twig

- Affiche la liste des réservations de l'utilisateur avec des options pour voir les détails et annuler.

### user/reset_password.html.twig

- Affiche le formulaire de réinitialisation du mot de passe pour choisir un nouveau mot de passe.
", "user/README.MD", "/Users/aymane/Desktop/Projet_salle/templates/user/README.MD");
    }
}
