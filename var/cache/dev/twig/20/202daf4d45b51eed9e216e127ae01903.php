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

/* admin/disponibilites/index.html.twig */
class __TwigTemplate_5e2d5f98c9a9dae24854dc603e7e76bb extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/disponibilites/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/disponibilites/index.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "admin/disponibilites/index.html.twig", 3);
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
\t- Gestion des Disponibilités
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
        yield from         $this->loadTemplate("header/index.html.twig", "admin/disponibilites/index.html.twig", 11)->unwrap()->yield($context);
        // line 12
        yield "
\t<div class=\"container mt-4\">
\t\t<h1>Gestion des Disponibilités des Salles</h1>

\t\t";
        // line 16
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["salles"]) || array_key_exists("salles", $context) ? $context["salles"] : (function () { throw new RuntimeError('Variable "salles" does not exist.', 16, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["salle"]) {
            // line 17
            yield "\t\t\t<div class=\"card mb-4\">
\t\t\t\t<div class=\"card-header\">
\t\t\t\t\t<h5>";
            // line 19
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "nom", [], "any", false, false, false, 19), "html", null, true);
            yield "
\t\t\t\t\t\t- Capacité :
\t\t\t\t\t\t";
            // line 21
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "capacite", [], "any", false, false, false, 21), "html", null, true);
            yield "</h5>
\t\t\t\t</div>
\t\t\t\t<div class=\"card-body\">
\t\t\t\t\t";
            // line 24
            if ( !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["disponibilites"]) || array_key_exists("disponibilites", $context) ? $context["disponibilites"] : (function () { throw new RuntimeError('Variable "disponibilites" does not exist.', 24, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "id", [], "any", false, false, false, 24), [], "array", false, false, false, 24))) {
                // line 25
                yield "\t\t\t\t\t\t<table class=\"table table-bordered\">
\t\t\t\t\t\t\t<thead>
\t\t\t\t\t\t\t\t<tr>
\t\t\t\t\t\t\t\t\t<th>Date</th>
\t\t\t\t\t\t\t\t\t<th>Heure de début</th>
\t\t\t\t\t\t\t\t\t<th>Heure de fin</th>
\t\t\t\t\t\t\t\t\t<th>Statut</th>
\t\t\t\t\t\t\t\t\t<th>Utilisateur</th>
\t\t\t\t\t\t\t\t</tr>
\t\t\t\t\t\t\t</thead>
\t\t\t\t\t\t\t<tbody>
\t\t\t\t\t\t\t\t";
                // line 36
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["disponibilites"]) || array_key_exists("disponibilites", $context) ? $context["disponibilites"] : (function () { throw new RuntimeError('Variable "disponibilites" does not exist.', 36, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "id", [], "any", false, false, false, 36), [], "array", false, false, false, 36));
                foreach ($context['_seq'] as $context["_key"] => $context["reservation"]) {
                    // line 37
                    yield "\t\t\t\t\t\t\t\t\t<tr>
\t\t\t\t\t\t\t\t\t\t<td>";
                    // line 38
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["reservation"], "date", [], "any", false, false, false, 38), "Y-m-d"), "html", null, true);
                    yield "</td>
\t\t\t\t\t\t\t\t\t\t<td>";
                    // line 39
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["reservation"], "startTime", [], "any", false, false, false, 39), "H:i"), "html", null, true);
                    yield "</td>
\t\t\t\t\t\t\t\t\t\t<td>";
                    // line 40
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["reservation"], "endTime", [], "any", false, false, false, 40), "H:i"), "html", null, true);
                    yield "</td>
\t\t\t\t\t\t\t\t\t\t<td>";
                    // line 41
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["reservation"], "status", [], "any", false, false, false, 41), "html", null, true);
                    yield "</td>
\t\t\t\t\t\t\t\t\t\t<td>";
                    // line 42
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["reservation"], "user", [], "any", false, false, false, 42), "email", [], "any", false, false, false, 42), "html", null, true);
                    yield "</td>
\t\t\t\t\t\t\t\t\t</tr>
\t\t\t\t\t\t\t\t";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['reservation'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 45
                yield "\t\t\t\t\t\t\t</tbody>
\t\t\t\t\t\t</table>
\t\t\t\t\t";
            } else {
                // line 48
                yield "\t\t\t\t\t\t<p>Aucune réservation pour cette salle.</p>
\t\t\t\t\t";
            }
            // line 50
            yield "\t\t\t\t</div>
\t\t\t</div>
\t\t";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['salle'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 53
        yield "\t</div>

\t";
        // line 55
        yield from         $this->loadTemplate("footer/index.html.twig", "admin/disponibilites/index.html.twig", 55)->unwrap()->yield($context);
        // line 56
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
        return "admin/disponibilites/index.html.twig";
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
        return array (  203 => 56,  201 => 55,  197 => 53,  189 => 50,  185 => 48,  180 => 45,  171 => 42,  167 => 41,  163 => 40,  159 => 39,  155 => 38,  152 => 37,  148 => 36,  135 => 25,  133 => 24,  127 => 21,  122 => 19,  118 => 17,  114 => 16,  108 => 12,  105 => 11,  92 => 10,  77 => 6,  64 => 5,  41 => 3,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# templates/admin/disponibilites/index.html.twig #}

{% extends 'base.html.twig' %}

{% block title %}
\t{{ parent() }}
\t- Gestion des Disponibilités
{% endblock %}

{% block body %}
\t{% include 'header/index.html.twig'%}

\t<div class=\"container mt-4\">
\t\t<h1>Gestion des Disponibilités des Salles</h1>

\t\t{% for salle in salles %}
\t\t\t<div class=\"card mb-4\">
\t\t\t\t<div class=\"card-header\">
\t\t\t\t\t<h5>{{ salle.nom }}
\t\t\t\t\t\t- Capacité :
\t\t\t\t\t\t{{ salle.capacite }}</h5>
\t\t\t\t</div>
\t\t\t\t<div class=\"card-body\">
\t\t\t\t\t{% if disponibilites[salle.id] is not empty %}
\t\t\t\t\t\t<table class=\"table table-bordered\">
\t\t\t\t\t\t\t<thead>
\t\t\t\t\t\t\t\t<tr>
\t\t\t\t\t\t\t\t\t<th>Date</th>
\t\t\t\t\t\t\t\t\t<th>Heure de début</th>
\t\t\t\t\t\t\t\t\t<th>Heure de fin</th>
\t\t\t\t\t\t\t\t\t<th>Statut</th>
\t\t\t\t\t\t\t\t\t<th>Utilisateur</th>
\t\t\t\t\t\t\t\t</tr>
\t\t\t\t\t\t\t</thead>
\t\t\t\t\t\t\t<tbody>
\t\t\t\t\t\t\t\t{% for reservation in disponibilites[salle.id] %}
\t\t\t\t\t\t\t\t\t<tr>
\t\t\t\t\t\t\t\t\t\t<td>{{ reservation.date|date('Y-m-d') }}</td>
\t\t\t\t\t\t\t\t\t\t<td>{{ reservation.startTime|date('H:i') }}</td>
\t\t\t\t\t\t\t\t\t\t<td>{{ reservation.endTime|date('H:i') }}</td>
\t\t\t\t\t\t\t\t\t\t<td>{{ reservation.status }}</td>
\t\t\t\t\t\t\t\t\t\t<td>{{ reservation.user.email }}</td>
\t\t\t\t\t\t\t\t\t</tr>
\t\t\t\t\t\t\t\t{% endfor %}
\t\t\t\t\t\t\t</tbody>
\t\t\t\t\t\t</table>
\t\t\t\t\t{% else %}
\t\t\t\t\t\t<p>Aucune réservation pour cette salle.</p>
\t\t\t\t\t{% endif %}
\t\t\t\t</div>
\t\t\t</div>
\t\t{% endfor %}
\t</div>

\t{% include 'footer/index.html.twig'%}

{% endblock %}
", "admin/disponibilites/index.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/admin/disponibilites/index.html.twig");
    }
}
