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

/* reservation/confirmation.html.twig */
class __TwigTemplate_66f3f6909e25cecde8c51bcb48fdc812 extends Template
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
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "reservation/confirmation.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "reservation/confirmation.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "reservation/confirmation.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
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

        // line 4
        yield "\t";
        yield from $this->yieldParentBlock("title", $context, $blocks);
        yield "
\t-
\t\t\t\t\tConfirmation
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 9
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

        // line 10
        yield "\t";
        yield from         $this->loadTemplate("header/index.html.twig", "reservation/confirmation.html.twig", 10)->unwrap()->yield($context);
        // line 11
        yield "\t<h2>Confirmation de la réservation</h2>

\t<h3>Informations de la salle</h3>
\t<p>
\t\t<strong>Nom de la salle :</strong>
\t\t";
        // line 16
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["salle"]) || array_key_exists("salle", $context) ? $context["salle"] : (function () { throw new RuntimeError('Variable "salle" does not exist.', 16, $this->source); })()), "nom", [], "any", false, false, false, 16), "html", null, true);
        yield "</p>
\t<p>
\t\t<strong>Capacité :</strong>
\t\t";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["salle"]) || array_key_exists("salle", $context) ? $context["salle"] : (function () { throw new RuntimeError('Variable "salle" does not exist.', 19, $this->source); })()), "capacite", [], "any", false, false, false, 19), "html", null, true);
        yield "
\t\tpersonnes</p>

\t<h3>Informations de la recherche</h3>
\t<p>
\t\t<strong>Date :</strong>
\t\t";
        // line 25
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["rechercheData"]) || array_key_exists("rechercheData", $context) ? $context["rechercheData"] : (function () { throw new RuntimeError('Variable "rechercheData" does not exist.', 25, $this->source); })()), "date", [], "any", false, false, false, 25), "d/m/Y"), "html", null, true);
        yield "</p>
\t<p>
\t\t<strong>Heure de début :</strong>
\t\t";
        // line 28
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["rechercheData"]) || array_key_exists("rechercheData", $context) ? $context["rechercheData"] : (function () { throw new RuntimeError('Variable "rechercheData" does not exist.', 28, $this->source); })()), "startTime", [], "any", false, false, false, 28), "H:i"), "html", null, true);
        yield "</p>
\t<p>
\t\t<strong>Heure de fin :</strong>
\t\t";
        // line 31
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["rechercheData"]) || array_key_exists("rechercheData", $context) ? $context["rechercheData"] : (function () { throw new RuntimeError('Variable "rechercheData" does not exist.', 31, $this->source); })()), "endTime", [], "any", false, false, false, 31), "H:i"), "html", null, true);
        yield "</p>

\t<h3>Prix</h3>
\t<p>
\t\t<strong>Montant à payer :</strong>
\t\t";
        // line 36
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["prix"]) || array_key_exists("prix", $context) ? $context["prix"] : (function () { throw new RuntimeError('Variable "prix" does not exist.', 36, $this->source); })()), "html", null, true);
        yield "
\t\t€ (50% du prix total)</p>

\t<a href=\"";
        // line 39
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("process_payment", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["salle"]) || array_key_exists("salle", $context) ? $context["salle"] : (function () { throw new RuntimeError('Variable "salle" does not exist.', 39, $this->source); })()), "id", [], "any", false, false, false, 39)]), "html", null, true);
        yield "\" class=\"btn btn-primary\">Confirmer et payer</a>
\t";
        // line 40
        yield from         $this->loadTemplate("footer/index.html.twig", "reservation/confirmation.html.twig", 40)->unwrap()->yield($context);
        // line 41
        yield "
\t";
        // line 42
        yield $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackLinkTags("home");
        yield "
\t";
        // line 43
        yield $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackScriptTags("homejs");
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
        return "reservation/confirmation.html.twig";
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
        return array (  170 => 43,  166 => 42,  163 => 41,  161 => 40,  157 => 39,  151 => 36,  143 => 31,  137 => 28,  131 => 25,  122 => 19,  116 => 16,  109 => 11,  106 => 10,  93 => 9,  77 => 4,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}
\t{{ parent() }}
\t-
\t\t\t\t\tConfirmation
{% endblock %}

{% block body %}
\t{% include 'header/index.html.twig'%}
\t<h2>Confirmation de la réservation</h2>

\t<h3>Informations de la salle</h3>
\t<p>
\t\t<strong>Nom de la salle :</strong>
\t\t{{ salle.nom }}</p>
\t<p>
\t\t<strong>Capacité :</strong>
\t\t{{ salle.capacite }}
\t\tpersonnes</p>

\t<h3>Informations de la recherche</h3>
\t<p>
\t\t<strong>Date :</strong>
\t\t{{ rechercheData.date|date('d/m/Y') }}</p>
\t<p>
\t\t<strong>Heure de début :</strong>
\t\t{{ rechercheData.startTime|date('H:i') }}</p>
\t<p>
\t\t<strong>Heure de fin :</strong>
\t\t{{ rechercheData.endTime|date('H:i') }}</p>

\t<h3>Prix</h3>
\t<p>
\t\t<strong>Montant à payer :</strong>
\t\t{{ prix }}
\t\t€ (50% du prix total)</p>

\t<a href=\"{{ path('process_payment', { 'id': salle.id }) }}\" class=\"btn btn-primary\">Confirmer et payer</a>
\t{% include 'footer/index.html.twig'%}

\t{{ encore_entry_link_tags('home') }}
\t{{ encore_entry_script_tags('homejs') }}
{% endblock %}
", "reservation/confirmation.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/reservation/confirmation.html.twig");
    }
}
