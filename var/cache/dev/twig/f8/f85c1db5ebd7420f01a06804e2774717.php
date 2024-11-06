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

/* salle/list.html.twig */
class __TwigTemplate_7f960cb1b4bfba390c610229b9bbf5d9 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "salle/list.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "salle/list.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "salle/list.html.twig", 1);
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
\t- Salles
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
        yield from         $this->loadTemplate("header/index.html.twig", "salle/list.html.twig", 9)->unwrap()->yield($context);
        // line 10
        yield "\t<section
\t\tclass=\"special-offers\">
\t\t<!-- Titre de la page -->
\t\t<div class=\"page-header-container\">
\t\t\t<h2 class=\"page-header\">Liste des Salles Disponibles</h2>
\t\t</div>
\t\t<div class=\"row center-lg\">
\t\t\t";
        // line 17
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["salles"]) || array_key_exists("salles", $context) ? $context["salles"] : (function () { throw new RuntimeError('Variable "salles" does not exist.', 17, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["salle"]) {
            // line 18
            yield "\t\t\t\t<div class=\"col image-col right-marg\">
\t\t\t\t\t<div class=\"side-by-side-container\">
\t\t\t\t\t\t<div class=\"large-image-container\">
\t\t\t\t\t\t\t<img src=\"";
            // line 21
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/photos/" . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "photos", [], "any", false, false, false, 21), 0, [], "array", false, false, false, 21))), "html", null, true);
            yield "\" alt=\"Image de la salle\" class=\"large-image\">
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<section class=\"stacked-image-container\">
\t\t\t\t\t\t\t";
            // line 24
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "photos", [], "any", false, false, false, 24), 1, 3));
            foreach ($context['_seq'] as $context["_key"] => $context["photo"]) {
                // line 25
                yield "\t\t\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t\t\t<img src=\"";
                // line 26
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/photos/" . $context["photo"])), "html", null, true);
                yield "\" alt=\"Salle\" class=\"small-image\">
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['photo'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 29
            yield "\t\t\t\t\t\t</section>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t\t<div class=\"col\">
\t\t\t\t\t<h3>";
            // line 33
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "nom", [], "any", false, false, false, 33), "html", null, true);
            yield "</h3>
\t\t\t\t\t<p class=\"offers-sub-title\">";
            // line 34
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "description", [], "any", false, false, false, 34), 0, 150), "html", null, true);
            yield "...</p>
\t\t\t\t\t<a href=\"";
            // line 35
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_salle", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "id", [], "any", false, false, false, 35)]), "html", null, true);
            yield "\" class=\"btn btn-fill btn-large centered\">En savoir plus</a>
\t\t\t\t</div>
\t\t\t";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['salle'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 38
        yield "\t\t</div>
\t</section>
\t";
        // line 40
        yield from         $this->loadTemplate("footer/index.html.twig", "salle/list.html.twig", 40)->unwrap()->yield($context);
        // line 41
        yield "\t";
        yield $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackLinkTags("home");
        yield "
\t";
        // line 42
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
        return "salle/list.html.twig";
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
        return array (  182 => 42,  177 => 41,  175 => 40,  171 => 38,  162 => 35,  158 => 34,  154 => 33,  148 => 29,  139 => 26,  136 => 25,  132 => 24,  126 => 21,  121 => 18,  117 => 17,  108 => 10,  105 => 9,  92 => 8,  77 => 4,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}
\t{{ parent() }}
\t- Salles
{% endblock %}

{% block body %}
\t{% include 'header/index.html.twig' %}
\t<section
\t\tclass=\"special-offers\">
\t\t<!-- Titre de la page -->
\t\t<div class=\"page-header-container\">
\t\t\t<h2 class=\"page-header\">Liste des Salles Disponibles</h2>
\t\t</div>
\t\t<div class=\"row center-lg\">
\t\t\t{% for salle in salles %}
\t\t\t\t<div class=\"col image-col right-marg\">
\t\t\t\t\t<div class=\"side-by-side-container\">
\t\t\t\t\t\t<div class=\"large-image-container\">
\t\t\t\t\t\t\t<img src=\"{{ asset('uploads/photos/' ~ salle.photos[0]) }}\" alt=\"Image de la salle\" class=\"large-image\">
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<section class=\"stacked-image-container\">
\t\t\t\t\t\t\t{% for photo in salle.photos[1:3] %}
\t\t\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t\t\t<img src=\"{{ asset('uploads/photos/' ~ photo) }}\" alt=\"Salle\" class=\"small-image\">
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t{% endfor %}
\t\t\t\t\t\t</section>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t\t<div class=\"col\">
\t\t\t\t\t<h3>{{ salle.nom }}</h3>
\t\t\t\t\t<p class=\"offers-sub-title\">{{ salle.description|slice(0, 150) }}...</p>
\t\t\t\t\t<a href=\"{{ path('app_salle', { id: salle.id }) }}\" class=\"btn btn-fill btn-large centered\">En savoir plus</a>
\t\t\t\t</div>
\t\t\t{% endfor %}
\t\t</div>
\t</section>
\t{% include 'footer/index.html.twig' %}
\t{{ encore_entry_link_tags('home') }}
\t{{ encore_entry_script_tags('homejs') }}
{% endblock %}
", "salle/list.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/salle/list.html.twig");
    }
}
