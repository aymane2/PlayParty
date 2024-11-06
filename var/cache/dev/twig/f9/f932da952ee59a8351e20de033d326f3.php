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

/* salle/detail.html.twig */
class __TwigTemplate_703b16e75dfc126fd036e6ff2d2f76f8 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "salle/detail.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "salle/detail.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "salle/detail.html.twig", 1);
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
\t";
        // line 6
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["salle"]) || array_key_exists("salle", $context) ? $context["salle"] : (function () { throw new RuntimeError('Variable "salle" does not exist.', 6, $this->source); })()), "nom", [], "any", false, false, false, 6), "html", null, true);
        yield "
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
        yield from         $this->loadTemplate("header/index.html.twig", "salle/detail.html.twig", 10)->unwrap()->yield($context);
        // line 11
        yield "\t<section
\t\tclass=\"special-offers\">
\t\t<!-- Titre de la page -->
\t\t<div class=\"page-header-container\">
\t\t\t<h2 class=\"page-header\">";
        // line 15
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["salle"]) || array_key_exists("salle", $context) ? $context["salle"] : (function () { throw new RuntimeError('Variable "salle" does not exist.', 15, $this->source); })()), "nom", [], "any", false, false, false, 15), "html", null, true);
        yield "</h2>
\t\t</div>
\t\t<div class=\"row center-lg\">
\t\t\t<div class=\"col image-col right-marg\">
\t\t\t\t<div class=\"side-by-side-container\">
\t\t\t\t\t<div class=\"large-image-container\">
\t\t\t\t\t\t<img src=\"";
        // line 21
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/photos/" . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["salle"]) || array_key_exists("salle", $context) ? $context["salle"] : (function () { throw new RuntimeError('Variable "salle" does not exist.', 21, $this->source); })()), "photos", [], "any", false, false, false, 21), 0, [], "array", false, false, false, 21))), "html", null, true);
        yield "\" alt=\"Image de la salle\" class=\"large-image\">
\t\t\t\t\t</div>
\t\t\t\t\t<section class=\"stacked-image-container\">
\t\t\t\t\t\t";
        // line 24
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["salle"]) || array_key_exists("salle", $context) ? $context["salle"] : (function () { throw new RuntimeError('Variable "salle" does not exist.', 24, $this->source); })()), "photos", [], "any", false, false, false, 24), 1, 3));
        foreach ($context['_seq'] as $context["_key"] => $context["photo"]) {
            // line 25
            yield "\t\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t\t<img src=\"";
            // line 26
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/photos/" . $context["photo"])), "html", null, true);
            yield "\" alt=\"Salle\" class=\"small-image\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['photo'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 29
        yield "\t\t\t\t\t</section>
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col\">
\t\t\t\t<p class=\"offers-sub-title\">";
        // line 33
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["salle"]) || array_key_exists("salle", $context) ? $context["salle"] : (function () { throw new RuntimeError('Variable "salle" does not exist.', 33, $this->source); })()), "description", [], "any", false, false, false, 33), "html", null, true);
        yield "</p>
\t\t\t\t<ul class=\"offers-list\">
\t\t\t\t\t<li>
\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t<img src=\"#\" alt=\"tick\" class=\"list-icon\">
\t\t\t\t\t\t\t<p class=\"list-text\">Capacité :
\t\t\t\t\t\t\t\t";
        // line 39
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["salle"]) || array_key_exists("salle", $context) ? $context["salle"] : (function () { throw new RuntimeError('Variable "salle" does not exist.', 39, $this->source); })()), "capacite", [], "any", false, false, false, 39), "html", null, true);
        yield "
\t\t\t\t\t\t\t\tpersonnes</p>
\t\t\t\t\t\t</div>
\t\t\t\t\t</li>
\t\t\t\t\t<li>
\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t<img src=\"#\" alt=\"tick\" class=\"list-icon\">
\t\t\t\t\t\t\t<p class=\"list-text\">Caractéristiques :
\t\t\t\t\t\t\t\t";
        // line 47
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["salle"]) || array_key_exists("salle", $context) ? $context["salle"] : (function () { throw new RuntimeError('Variable "salle" does not exist.', 47, $this->source); })()), "caracteristiques", [], "any", false, false, false, 47), "html", null, true);
        yield "</p>
\t\t\t\t\t\t</div>
\t\t\t\t\t</li>
\t\t\t\t\t<li>
\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t<img src=\"#\" alt=\"tick\" class=\"list-icon\">
\t\t\t\t\t\t\t<p class=\"list-text\">Prix :
\t\t\t\t\t\t\t\t";
        // line 54
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["salle"]) || array_key_exists("salle", $context) ? $context["salle"] : (function () { throw new RuntimeError('Variable "salle" does not exist.', 54, $this->source); })()), "prix", [], "any", false, false, false, 54), "html", null, true);
        yield "</p>
\t\t\t\t\t\t</div>
\t\t\t\t\t</li>
\t\t\t\t</ul>
\t\t\t\t";
        // line 59
        yield "\t\t\t\t<a href=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("salle_reserver", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["salle"]) || array_key_exists("salle", $context) ? $context["salle"] : (function () { throw new RuntimeError('Variable "salle" does not exist.', 59, $this->source); })()), "id", [], "any", false, false, false, 59)]), "html", null, true);
        yield "\" class=\"btn btn-success\">Réserver</a>
\t\t\t</div>
\t\t</div>
\t</section>
\t";
        // line 63
        yield from         $this->loadTemplate("footer/index.html.twig", "salle/detail.html.twig", 63)->unwrap()->yield($context);
        // line 64
        yield "\t";
        yield $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackLinkTags("home");
        yield "
\t";
        // line 65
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
        return "salle/detail.html.twig";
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
        return array (  207 => 65,  202 => 64,  200 => 63,  192 => 59,  185 => 54,  175 => 47,  164 => 39,  155 => 33,  149 => 29,  140 => 26,  137 => 25,  133 => 24,  127 => 21,  118 => 15,  112 => 11,  109 => 10,  96 => 9,  83 => 6,  77 => 4,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}
\t{{ parent() }}
\t-
\t{{ salle.nom }}
{% endblock %}

{% block body %}
\t{% include 'header/index.html.twig' %}
\t<section
\t\tclass=\"special-offers\">
\t\t<!-- Titre de la page -->
\t\t<div class=\"page-header-container\">
\t\t\t<h2 class=\"page-header\">{{ salle.nom }}</h2>
\t\t</div>
\t\t<div class=\"row center-lg\">
\t\t\t<div class=\"col image-col right-marg\">
\t\t\t\t<div class=\"side-by-side-container\">
\t\t\t\t\t<div class=\"large-image-container\">
\t\t\t\t\t\t<img src=\"{{ asset('uploads/photos/' ~ salle.photos[0]) }}\" alt=\"Image de la salle\" class=\"large-image\">
\t\t\t\t\t</div>
\t\t\t\t\t<section class=\"stacked-image-container\">
\t\t\t\t\t\t{% for photo in salle.photos[1:3] %}
\t\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t\t<img src=\"{{ asset('uploads/photos/' ~ photo) }}\" alt=\"Salle\" class=\"small-image\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t{% endfor %}
\t\t\t\t\t</section>
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col\">
\t\t\t\t<p class=\"offers-sub-title\">{{ salle.description }}</p>
\t\t\t\t<ul class=\"offers-list\">
\t\t\t\t\t<li>
\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t<img src=\"#\" alt=\"tick\" class=\"list-icon\">
\t\t\t\t\t\t\t<p class=\"list-text\">Capacité :
\t\t\t\t\t\t\t\t{{ salle.capacite }}
\t\t\t\t\t\t\t\tpersonnes</p>
\t\t\t\t\t\t</div>
\t\t\t\t\t</li>
\t\t\t\t\t<li>
\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t<img src=\"#\" alt=\"tick\" class=\"list-icon\">
\t\t\t\t\t\t\t<p class=\"list-text\">Caractéristiques :
\t\t\t\t\t\t\t\t{{ salle.caracteristiques }}</p>
\t\t\t\t\t\t</div>
\t\t\t\t\t</li>
\t\t\t\t\t<li>
\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t<img src=\"#\" alt=\"tick\" class=\"list-icon\">
\t\t\t\t\t\t\t<p class=\"list-text\">Prix :
\t\t\t\t\t\t\t\t{{ salle.prix }}</p>
\t\t\t\t\t\t</div>
\t\t\t\t\t</li>
\t\t\t\t</ul>
\t\t\t\t{# Bouton de réservation redirigeant vers la page de réservation #}
\t\t\t\t<a href=\"{{ path('salle_reserver', { 'id': salle.id }) }}\" class=\"btn btn-success\">Réserver</a>
\t\t\t</div>
\t\t</div>
\t</section>
\t{% include 'footer/index.html.twig' %}
\t{{ encore_entry_link_tags('home') }}
\t{{ encore_entry_script_tags('homejs') }}
{% endblock %}
", "salle/detail.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/salle/detail.html.twig");
    }
}
