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

/* admin/dashboard/index.html.twig */
class __TwigTemplate_8257cbf4c373147ab4ab69c3cd852d72 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context)
    {
        // line 3
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $this->parent = $this->loadTemplate("base.html.twig", "admin/dashboard/index.html.twig", 3);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 5
    public function block_title($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 6
        yield "\t";
        yield from $this->yieldParentBlock("title", $context, $blocks);
        yield "
\t- Tableau de bord Admin
";
        return; yield '';
    }

    // line 10
    public function block_body($context, array $blocks = [])
    {
        $macros = $this->macros;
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
\t\t</div>
\t</div>

\t";
        // line 64
        yield from         $this->loadTemplate("footer/index.html.twig", "admin/dashboard/index.html.twig", 64)->unwrap()->yield($context);
        // line 65
        yield "
";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "admin/dashboard/index.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable()
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  136 => 65,  134 => 64,  124 => 57,  110 => 46,  96 => 35,  82 => 24,  68 => 12,  65 => 11,  61 => 10,  52 => 6,  48 => 5,  37 => 3,);
    }

    public function getSourceContext()
    {
        return new Source("", "admin/dashboard/index.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/admin/dashboard/index.html.twig");
    }
}
