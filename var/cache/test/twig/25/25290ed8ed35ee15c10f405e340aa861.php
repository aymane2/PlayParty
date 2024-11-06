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

/* slider/index.html.twig */
class __TwigTemplate_0f623e32a53d8b40b36b8249f6144dbd extends Template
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
            'slider' => [$this, 'block_slider'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "slider/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "slider/index.html.twig"));

        // line 1
        yield from $this->unwrap()->yieldBlock('slider', $context, $blocks);
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_slider(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "slider"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "slider"));

        // line 2
        yield "<div class=\"jumbotron-container\">
\t<div class=\"jumbotron-left\">
\t\t<h2 class=\"jumbotron-header\">Trouvez le cadre parfait
\t\t\t<br>pour vos événements, alliant
\t\t\t<br>confort et élégance.</h2>
\t\t<p>Nous nous engageons à vous offrir un espace idéal avec un service de qualité,
\t\t\t<br>à des tarifs attractifs et accessibles.</p>
\t\t<a href=\"";
        // line 9
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_salles");
        yield "\" class=\"btn btn-fill btn-large\">Réserver maintenant</a>
\t</div>
\t<div class=\"jumbotron-right\">
\t\t<div class=\"form-container\">
\t\t\t<h3>Recherchez la salle idéale pour votre événement</h3>
\t\t\t<p>Renseignez vos critères pour affiner votre recherche :</p>

\t\t\t";
        // line 16
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 16, $this->source); })()), 'form_start', ["action" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("salle_recherche"), "method" => "POST", "class" => "jumbotron-form"]);
        yield "

\t\t\t<div class=\"form-group\">
\t\t\t\t<label for=\"";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 19, $this->source); })()), "date", [], "any", false, false, false, 19), "vars", [], "any", false, false, false, 19), "id", [], "any", false, false, false, 19), "html", null, true);
        yield "\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 19, $this->source); })()), "date", [], "any", false, false, false, 19), "vars", [], "any", false, false, false, 19), "label", [], "any", false, false, false, 19), "html", null, true);
        yield "</label>
\t\t\t\t";
        // line 20
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 20, $this->source); })()), "date", [], "any", false, false, false, 20), 'widget', ["attr" => ["placeholder" => "Date de l'événement", "class" => "form-control"]]);
        yield "
\t\t\t\t</div>

\t\t\t\t<div class=\"form-group\">
\t\t\t\t\t<label for=\"";
        // line 24
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 24, $this->source); })()), "startTime", [], "any", false, false, false, 24), "vars", [], "any", false, false, false, 24), "id", [], "any", false, false, false, 24), "html", null, true);
        yield "\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 24, $this->source); })()), "startTime", [], "any", false, false, false, 24), "vars", [], "any", false, false, false, 24), "label", [], "any", false, false, false, 24), "html", null, true);
        yield "</label>
\t\t\t\t\t";
        // line 25
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 25, $this->source); })()), "startTime", [], "any", false, false, false, 25), 'widget', ["attr" => ["placeholder" => "Heure de début", "class" => "form-control"]]);
        yield "
\t\t\t\t</div>

\t\t\t\t<div class=\"form-group\">
\t\t\t\t\t<label for=\"";
        // line 29
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 29, $this->source); })()), "endTime", [], "any", false, false, false, 29), "vars", [], "any", false, false, false, 29), "id", [], "any", false, false, false, 29), "html", null, true);
        yield "\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 29, $this->source); })()), "endTime", [], "any", false, false, false, 29), "vars", [], "any", false, false, false, 29), "label", [], "any", false, false, false, 29), "html", null, true);
        yield "</label>
\t\t\t\t\t";
        // line 30
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 30, $this->source); })()), "endTime", [], "any", false, false, false, 30), 'widget', ["attr" => ["placeholder" => "Heure de fin", "class" => "form-control"]]);
        yield "
\t\t\t\t</div>

\t\t\t\t<div class=\"form-group\">
\t\t\t\t\t<label for=\"";
        // line 34
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 34, $this->source); })()), "capacite", [], "any", false, false, false, 34), "vars", [], "any", false, false, false, 34), "id", [], "any", false, false, false, 34), "html", null, true);
        yield "\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 34, $this->source); })()), "capacite", [], "any", false, false, false, 34), "vars", [], "any", false, false, false, 34), "label", [], "any", false, false, false, 34), "html", null, true);
        yield "</label>
\t\t\t\t\t";
        // line 35
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 35, $this->source); })()), "capacite", [], "any", false, false, false, 35), 'widget', ["attr" => ["placeholder" => "Capacité (nombre de personnes)", "class" => "form-control", "min" => 1]]);
        yield "
\t\t\t\t</div>
\t\t\t\t<br>
\t\t\t\t<div class=\"form-group\">
\t\t\t\t\t<button type=\"submit\" class=\"btn btn-fill btn-mediu\">Vérifier la disponibilité</button>
\t\t\t\t</div>

\t\t\t\t";
        // line 42
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 42, $this->source); })()), 'form_end');
        yield "
\t\t\t</div>
\t\t</div>
\t</div>
\t";
        // line 46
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
        return "slider/index.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  159 => 46,  152 => 42,  142 => 35,  136 => 34,  129 => 30,  123 => 29,  116 => 25,  110 => 24,  103 => 20,  97 => 19,  91 => 16,  81 => 9,  72 => 2,  49 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% block slider %}
<div class=\"jumbotron-container\">
\t<div class=\"jumbotron-left\">
\t\t<h2 class=\"jumbotron-header\">Trouvez le cadre parfait
\t\t\t<br>pour vos événements, alliant
\t\t\t<br>confort et élégance.</h2>
\t\t<p>Nous nous engageons à vous offrir un espace idéal avec un service de qualité,
\t\t\t<br>à des tarifs attractifs et accessibles.</p>
\t\t<a href=\"{{ path('app_salles') }}\" class=\"btn btn-fill btn-large\">Réserver maintenant</a>
\t</div>
\t<div class=\"jumbotron-right\">
\t\t<div class=\"form-container\">
\t\t\t<h3>Recherchez la salle idéale pour votre événement</h3>
\t\t\t<p>Renseignez vos critères pour affiner votre recherche :</p>

\t\t\t{{ form_start(form, { 'action': path('salle_recherche'), 'method': 'POST', 'class': 'jumbotron-form' }) }}

\t\t\t<div class=\"form-group\">
\t\t\t\t<label for=\"{{ form.date.vars.id }}\">{{ form.date.vars.label }}</label>
\t\t\t\t{{ form_widget(form.date, { 'attr': { 'placeholder': 'Date de l\\'événement', 'class': 'form-control' } }) }}
\t\t\t\t</div>

\t\t\t\t<div class=\"form-group\">
\t\t\t\t\t<label for=\"{{ form.startTime.vars.id }}\">{{ form.startTime.vars.label }}</label>
\t\t\t\t\t{{ form_widget(form.startTime, { 'attr': { 'placeholder': 'Heure de début', 'class': 'form-control' } }) }}
\t\t\t\t</div>

\t\t\t\t<div class=\"form-group\">
\t\t\t\t\t<label for=\"{{ form.endTime.vars.id }}\">{{ form.endTime.vars.label }}</label>
\t\t\t\t\t{{ form_widget(form.endTime, { 'attr': { 'placeholder': 'Heure de fin', 'class': 'form-control' } }) }}
\t\t\t\t</div>

\t\t\t\t<div class=\"form-group\">
\t\t\t\t\t<label for=\"{{ form.capacite.vars.id }}\">{{ form.capacite.vars.label }}</label>
\t\t\t\t\t{{ form_widget(form.capacite, { 'attr': { 'placeholder': 'Capacité (nombre de personnes)', 'class': 'form-control', 'min': 1 } }) }}
\t\t\t\t</div>
\t\t\t\t<br>
\t\t\t\t<div class=\"form-group\">
\t\t\t\t\t<button type=\"submit\" class=\"btn btn-fill btn-mediu\">Vérifier la disponibilité</button>
\t\t\t\t</div>

\t\t\t\t{{ form_end(form) }}
\t\t\t</div>
\t\t</div>
\t</div>
\t{{ encore_entry_link_tags('home') }}

{% endblock %}
", "slider/index.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/slider/index.html.twig");
    }
}
