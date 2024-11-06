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

/* admin/dashboard/index.html.twig */
class __TwigTemplate_ca9f5f4b8328243c3cefe6d08c55c874 extends Template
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

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 3
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/dashboard/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/dashboard/index.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "admin/dashboard/index.html.twig", 3);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        // line 6
        yield "\t";
        yield from $this->yieldParentBlock("title", $context, $blocks);
        yield "
\t- Tableau de bord Admin
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 10
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 11
        yield "\t";
        yield from         $this->loadTemplate("header/index.html.twig", "admin/dashboard/index.html.twig", 11)->unwrap()->yield($context);
        // line 12
        yield "
\t<div class=\"container\">
\t\t<h1 class=\"mt-4\">Tableau de bord Administrateur</h1>

\t\t<div
\t\t\tclass=\"row mt-5\">
\t\t\t<!-- Gestion des Salles -->
\t\t\t<div class=\"col-md-3\">
\t\t\t\t<div class=\"card mb-4\">
\t\t\t\t\t<div class=\"card-body\">
\t\t\t\t\t\t<h5 class=\"card-title\">Gestion des Salles</h5>
\t\t\t\t\t\t<p class=\"card-text\">Créer, modifier ou supprimer des salles.</p>
\t\t\t\t\t\t<a href=\"";
        // line 24
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_salles");
        yield "\" class=\"btn btn-primary\">Gérer les salles</a>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>

\t\t\t<!-- Gestion des Utilisateurs -->
\t\t\t<div class=\"col-md-3\">
\t\t\t\t<div class=\"card mb-4\">
\t\t\t\t\t<div class=\"card-body\">
\t\t\t\t\t\t<h5 class=\"card-title\">Gestion des Utilisateurs</h5>
\t\t\t\t\t\t<p class=\"card-text\">Modifier ou supprimer les utilisateurs.</p>
\t\t\t\t\t\t<a href=\"";
        // line 35
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_utilisateurs");
        yield "\" class=\"btn btn-primary\">Gérer les utilisateurs</a>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>

\t\t\t<!-- Gestion des Réservations -->
\t\t\t<div class=\"col-md-3\">
\t\t\t\t<div class=\"card mb-4\">
\t\t\t\t\t<div class=\"card-body\">
\t\t\t\t\t\t<h5 class=\"card-title\">Gestion des Réservations</h5>
\t\t\t\t\t\t<p class=\"card-text\">Voir et gérer les réservations.</p>
\t\t\t\t\t\t<a href=\"";
        // line 46
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_reservations");
        yield "\" class=\"btn btn-primary\">Gérer les réservations</a>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>

\t\t\t<!-- Gestion des Disponibilités -->
\t\t\t<div class=\"col-md-3\">
\t\t\t\t<div class=\"card mb-4\">
\t\t\t\t\t<div class=\"card-body\">
\t\t\t\t\t\t<h5 class=\"card-title\">Gestion des Disponibilités</h5>
\t\t\t\t\t\t<p class=\"card-text\">Vérifier les disponibilités des salles.</p>
\t\t\t\t\t\t<a href=\"";
        // line 57
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_disponibilites");
        yield "\" class=\"btn btn-primary\">Vérifier les disponibilités</a>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>

\t\t\t<!-- Gestion des Emails -->
\t\t\t<div class=\"col-md-3\">
\t\t\t\t<div class=\"card mb-4\">
\t\t\t\t\t<div class=\"card-body\">
\t\t\t\t\t\t<h5 class=\"card-title\">Gestion des Courriels</h5>
\t\t\t\t\t\t<p class=\"card-text\">Consultez les courriels envoyés ou reçus par chaque utilisateur.</p>
\t\t\t\t\t\t<a href=\"";
        // line 68
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_emails");
        yield "\" class=\"btn btn-primary\">Accéder aux Courriels</a>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>

\t\t</div>
\t</div>

\t";
        // line 76
        yield from         $this->loadTemplate("footer/index.html.twig", "admin/dashboard/index.html.twig", 76)->unwrap()->yield($context);
        // line 77
        yield "
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/dashboard/index.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  191 => 77,  189 => 76,  178 => 68,  164 => 57,  150 => 46,  136 => 35,  122 => 24,  108 => 12,  105 => 11,  92 => 10,  77 => 6,  64 => 5,  41 => 3,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# templates/admin/dashboard.html.twig #}

{% extends 'base.html.twig' %}

{% block title %}
\t{{ parent() }}
\t- Tableau de bord Admin
{% endblock %}

{% block body %}
\t{% include 'header/index.html.twig'%}

\t<div class=\"container\">
\t\t<h1 class=\"mt-4\">Tableau de bord Administrateur</h1>

\t\t<div
\t\t\tclass=\"row mt-5\">
\t\t\t<!-- Gestion des Salles -->
\t\t\t<div class=\"col-md-3\">
\t\t\t\t<div class=\"card mb-4\">
\t\t\t\t\t<div class=\"card-body\">
\t\t\t\t\t\t<h5 class=\"card-title\">Gestion des Salles</h5>
\t\t\t\t\t\t<p class=\"card-text\">Créer, modifier ou supprimer des salles.</p>
\t\t\t\t\t\t<a href=\"{{ path('admin_salles') }}\" class=\"btn btn-primary\">Gérer les salles</a>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>

\t\t\t<!-- Gestion des Utilisateurs -->
\t\t\t<div class=\"col-md-3\">
\t\t\t\t<div class=\"card mb-4\">
\t\t\t\t\t<div class=\"card-body\">
\t\t\t\t\t\t<h5 class=\"card-title\">Gestion des Utilisateurs</h5>
\t\t\t\t\t\t<p class=\"card-text\">Modifier ou supprimer les utilisateurs.</p>
\t\t\t\t\t\t<a href=\"{{ path('admin_utilisateurs') }}\" class=\"btn btn-primary\">Gérer les utilisateurs</a>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>

\t\t\t<!-- Gestion des Réservations -->
\t\t\t<div class=\"col-md-3\">
\t\t\t\t<div class=\"card mb-4\">
\t\t\t\t\t<div class=\"card-body\">
\t\t\t\t\t\t<h5 class=\"card-title\">Gestion des Réservations</h5>
\t\t\t\t\t\t<p class=\"card-text\">Voir et gérer les réservations.</p>
\t\t\t\t\t\t<a href=\"{{ path('admin_reservations') }}\" class=\"btn btn-primary\">Gérer les réservations</a>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>

\t\t\t<!-- Gestion des Disponibilités -->
\t\t\t<div class=\"col-md-3\">
\t\t\t\t<div class=\"card mb-4\">
\t\t\t\t\t<div class=\"card-body\">
\t\t\t\t\t\t<h5 class=\"card-title\">Gestion des Disponibilités</h5>
\t\t\t\t\t\t<p class=\"card-text\">Vérifier les disponibilités des salles.</p>
\t\t\t\t\t\t<a href=\"{{ path('admin_disponibilites') }}\" class=\"btn btn-primary\">Vérifier les disponibilités</a>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>

\t\t\t<!-- Gestion des Emails -->
\t\t\t<div class=\"col-md-3\">
\t\t\t\t<div class=\"card mb-4\">
\t\t\t\t\t<div class=\"card-body\">
\t\t\t\t\t\t<h5 class=\"card-title\">Gestion des Courriels</h5>
\t\t\t\t\t\t<p class=\"card-text\">Consultez les courriels envoyés ou reçus par chaque utilisateur.</p>
\t\t\t\t\t\t<a href=\"{{ path('admin_emails') }}\" class=\"btn btn-primary\">Accéder aux Courriels</a>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>

\t\t</div>
\t</div>

\t{% include 'footer/index.html.twig'%}

{% endblock %}
", "admin/dashboard/index.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/admin/dashboard/index.html.twig");
    }
}
