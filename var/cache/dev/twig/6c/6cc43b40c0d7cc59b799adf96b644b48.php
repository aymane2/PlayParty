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

/* salle/recherche.html.twig */
class __TwigTemplate_afb081ed51caf825e9e264ad36f15b08 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "salle/recherche.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "salle/recherche.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "salle/recherche.html.twig", 1);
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
\t- Recherche
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 8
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

        // line 9
        yield "\t";
        yield from         $this->loadTemplate("header/index.html.twig", "salle/recherche.html.twig", 9)->unwrap()->yield($context);
        // line 10
        yield "
\t<section
\t\tclass=\"special-offers\">
\t\t<!-- Affichage des messages flash -->
\t\t";
        // line 14
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 14, $this->source); })()), "flashes", ["error"], "method", false, false, false, 14));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 15
            yield "\t\t\t<div class=\"alert alert-danger\">
\t\t\t\t";
            // line 16
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "
\t\t\t</div>
\t\t";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 19
        yield "
\t\t<!-- Titre de la page -->
\t\t<div class=\"page-header-container\">
\t\t\t<h2 class=\"page-header\">Salles disponibles pour votre recherche</h2>
\t\t</div>

\t\t<!-- Affichage des salles disponibles -->
\t\t<div class=\"row center-lg\">
\t\t\t";
        // line 27
        if ( !Twig\Extension\CoreExtension::testEmpty((isset($context["sallesDisponibles"]) || array_key_exists("sallesDisponibles", $context) ? $context["sallesDisponibles"] : (function () { throw new RuntimeError('Variable "sallesDisponibles" does not exist.', 27, $this->source); })()))) {
            // line 28
            yield "\t\t\t\t";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["sallesDisponibles"]) || array_key_exists("sallesDisponibles", $context) ? $context["sallesDisponibles"] : (function () { throw new RuntimeError('Variable "sallesDisponibles" does not exist.', 28, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["salle"]) {
                // line 29
                yield "\t\t\t\t\t<div class=\"col image-col right-marg\">
\t\t\t\t\t\t<div
\t\t\t\t\t\t\tclass=\"side-by-side-container\">
\t\t\t\t\t\t\t<!-- Grande image de la salle -->
\t\t\t\t\t\t\t<div class=\"large-image-container\">
\t\t\t\t\t\t\t\t<img src=\"";
                // line 34
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "photos", [], "any", false, false, false, 34), 0, [], "array", false, false, false, 34), "html", null, true);
                yield "\" alt=\"Image de la salle\" class=\"large-image\">
\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t<!-- Petites images supplémentaires (jusqu'à 2 autres photos) -->
\t\t\t\t\t\t\t<section class=\"stacked-image-container\">
\t\t\t\t\t\t\t\t";
                // line 39
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "photos", [], "any", false, false, false, 39), 1, 3));
                foreach ($context['_seq'] as $context["_key"] => $context["photo"]) {
                    // line 40
                    yield "\t\t\t\t\t\t\t\t\t<div><img src=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["photo"], "html", null, true);
                    yield "\" alt=\"Salle\" class=\"small-image\"></div>
\t\t\t\t\t\t\t\t";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['photo'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 42
                yield "\t\t\t\t\t\t\t</section>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>

\t\t\t\t\t<!-- Détails de la salle -->
\t\t\t\t\t<div class=\"col\">
\t\t\t\t\t\t<h3>";
                // line 48
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "nom", [], "any", false, false, false, 48), "html", null, true);
                yield "</h3>
\t\t\t\t\t\t<p class=\"offers-sub-title\">";
                // line 49
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "description", [], "any", false, false, false, 49), 0, 150), "html", null, true);
                yield "...</p>
\t\t\t\t\t\t<p>
\t\t\t\t\t\t\t<strong>Capacité :</strong>
\t\t\t\t\t\t\t";
                // line 52
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "capacite", [], "any", false, false, false, 52), "html", null, true);
                yield "
\t\t\t\t\t\t\tpersonnes</p>
\t\t\t\t\t\t<p>
\t\t\t\t\t\t\t<strong>Caractéristiques :</strong>
\t\t\t\t\t\t\t";
                // line 56
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "caracteristiques", [], "any", false, false, false, 56), "html", null, true);
                yield "</p>
\t\t\t\t\t\t<a href=\"";
                // line 57
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_salle", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "id", [], "any", false, false, false, 57), "date" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 57, $this->source); })()), "request", [], "any", false, false, false, 57), "get", ["date"], "method", false, false, false, 57), "heure" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 57, $this->source); })()), "request", [], "any", false, false, false, 57), "get", ["heure"], "method", false, false, false, 57), "nombrePersonnes" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 57, $this->source); })()), "request", [], "any", false, false, false, 57), "get", ["capacite"], "method", false, false, false, 57)]), "html", null, true);
                yield "\" class=\"btn btn-fill btn-large centered\">En savoir plus</a>
\t\t\t\t\t</div>
\t\t\t\t";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['salle'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 60
            yield "\t\t\t";
        } else {
            // line 61
            yield "\t\t\t\t<div class=\"col\">
\t\t\t\t\t<p>Aucune salle disponible ne correspond à vos critères de recherche.</p>
\t\t\t\t</div>
\t\t\t";
        }
        // line 65
        yield "\t\t</div>
\t</section>

\t";
        // line 68
        yield from         $this->loadTemplate("footer/index.html.twig", "salle/recherche.html.twig", 68)->unwrap()->yield($context);
        // line 69
        yield "
\t";
        // line 70
        yield $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackLinkTags("home");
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
        return "salle/recherche.html.twig";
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
        return array (  232 => 70,  229 => 69,  227 => 68,  222 => 65,  216 => 61,  213 => 60,  204 => 57,  200 => 56,  193 => 52,  187 => 49,  183 => 48,  175 => 42,  166 => 40,  162 => 39,  154 => 34,  147 => 29,  142 => 28,  140 => 27,  130 => 19,  121 => 16,  118 => 15,  114 => 14,  108 => 10,  105 => 9,  92 => 8,  77 => 4,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}
\t{{ parent() }}
\t- Recherche
{% endblock %}

{% block body %}
\t{% include 'header/index.html.twig' %}

\t<section
\t\tclass=\"special-offers\">
\t\t<!-- Affichage des messages flash -->
\t\t{% for message in app.flashes('error') %}
\t\t\t<div class=\"alert alert-danger\">
\t\t\t\t{{ message }}
\t\t\t</div>
\t\t{% endfor %}

\t\t<!-- Titre de la page -->
\t\t<div class=\"page-header-container\">
\t\t\t<h2 class=\"page-header\">Salles disponibles pour votre recherche</h2>
\t\t</div>

\t\t<!-- Affichage des salles disponibles -->
\t\t<div class=\"row center-lg\">
\t\t\t{% if sallesDisponibles is not empty %}
\t\t\t\t{% for salle in sallesDisponibles %}
\t\t\t\t\t<div class=\"col image-col right-marg\">
\t\t\t\t\t\t<div
\t\t\t\t\t\t\tclass=\"side-by-side-container\">
\t\t\t\t\t\t\t<!-- Grande image de la salle -->
\t\t\t\t\t\t\t<div class=\"large-image-container\">
\t\t\t\t\t\t\t\t<img src=\"{{ salle.photos[0] }}\" alt=\"Image de la salle\" class=\"large-image\">
\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t<!-- Petites images supplémentaires (jusqu'à 2 autres photos) -->
\t\t\t\t\t\t\t<section class=\"stacked-image-container\">
\t\t\t\t\t\t\t\t{% for photo in salle.photos[1:3] %}
\t\t\t\t\t\t\t\t\t<div><img src=\"{{ photo }}\" alt=\"Salle\" class=\"small-image\"></div>
\t\t\t\t\t\t\t\t{% endfor %}
\t\t\t\t\t\t\t</section>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>

\t\t\t\t\t<!-- Détails de la salle -->
\t\t\t\t\t<div class=\"col\">
\t\t\t\t\t\t<h3>{{ salle.nom }}</h3>
\t\t\t\t\t\t<p class=\"offers-sub-title\">{{ salle.description|slice(0, 150) }}...</p>
\t\t\t\t\t\t<p>
\t\t\t\t\t\t\t<strong>Capacité :</strong>
\t\t\t\t\t\t\t{{ salle.capacite }}
\t\t\t\t\t\t\tpersonnes</p>
\t\t\t\t\t\t<p>
\t\t\t\t\t\t\t<strong>Caractéristiques :</strong>
\t\t\t\t\t\t\t{{ salle.caracteristiques }}</p>
\t\t\t\t\t\t<a href=\"{{ path('app_salle', { id: salle.id, 'date': app.request.get('date'), 'heure': app.request.get('heure'), 'nombrePersonnes': app.request.get('capacite') }) }}\" class=\"btn btn-fill btn-large centered\">En savoir plus</a>
\t\t\t\t\t</div>
\t\t\t\t{% endfor %}
\t\t\t{% else %}
\t\t\t\t<div class=\"col\">
\t\t\t\t\t<p>Aucune salle disponible ne correspond à vos critères de recherche.</p>
\t\t\t\t</div>
\t\t\t{% endif %}
\t\t</div>
\t</section>

\t{% include 'footer/index.html.twig' %}

\t{{ encore_entry_link_tags('home') }}

{% endblock %}
", "salle/recherche.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/salle/recherche.html.twig");
    }
}
