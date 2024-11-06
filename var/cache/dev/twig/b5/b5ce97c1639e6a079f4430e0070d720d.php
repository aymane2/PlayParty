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

/* salle/README.MD */
class __TwigTemplate_0c6d5d334092e89f8dbf619ddf776905 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "salle/README.MD"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "salle/README.MD"));

        // line 1
        yield "# Project Symfony - Templates Salle

Ce projet Symfony utilise divers templates Twig pour rendre les pages de l'application. Ce document détaille brièvement les fonctionnalités de chaque template.

## Templates Salle

### salle/detail.html.twig

- Affiche les détails d'une salle spécifique, y compris les images, la description, la capacité, les caractéristiques et le prix, avec un bouton pour réserver.

### salle/index.html.twig

- Page d'accueil des salles, présentant un aperçu des services et des types de salles disponibles.

### salle/list.html.twig

- Affiche une liste de toutes les salles disponibles, avec leurs images et descriptions, et des liens pour en savoir plus.

### salle/recherche.html.twig

- Affiche les résultats de recherche pour les salles disponibles, y compris les images, la description, la capacité et les caractéristiques de chaque salle.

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
        return "salle/README.MD";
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
        return new Source("# Project Symfony - Templates Salle

Ce projet Symfony utilise divers templates Twig pour rendre les pages de l'application. Ce document détaille brièvement les fonctionnalités de chaque template.

## Templates Salle

### salle/detail.html.twig

- Affiche les détails d'une salle spécifique, y compris les images, la description, la capacité, les caractéristiques et le prix, avec un bouton pour réserver.

### salle/index.html.twig

- Page d'accueil des salles, présentant un aperçu des services et des types de salles disponibles.

### salle/list.html.twig

- Affiche une liste de toutes les salles disponibles, avec leurs images et descriptions, et des liens pour en savoir plus.

### salle/recherche.html.twig

- Affiche les résultats de recherche pour les salles disponibles, y compris les images, la description, la capacité et les caractéristiques de chaque salle.

", "salle/README.MD", "/Users/aymane/Desktop/Projet_salle/templates/salle/README.MD");
    }
}
