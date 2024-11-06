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

/* contact/index.html.twig */
class __TwigTemplate_b0cdb78e26f6b7bdc150828771468e39 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "contact/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "contact/index.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "contact/index.html.twig", 1);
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
\t- Nous Contacter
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
        yield from         $this->loadTemplate("header/index.html.twig", "contact/index.html.twig", 9)->unwrap()->yield($context);
        // line 10
        yield "
\t<main>
\t\t<div
\t\t\tclass=\"container\">
\t\t\t<!-- En-tête avec le titre de la page et une description -->
\t\t\t<div class=\"header\">
\t\t\t\t<h2>Nous Contacter</h2>
\t\t\t\t<hr/>
\t\t\t\t<p>Vous souhaitez établir un partenariat, avez une question, une réclamation ou un retour ? Remplissez le formulaire ci-dessous.</p>
\t\t\t</div>
\t\t\t<!-- Fin de l'en-tête -->

\t\t\t<!-- Section principale contenant le formulaire et les informations de contact -->
\t\t\t<div class=\"main\">
\t\t\t\t<div
\t\t\t\t\tclass=\"contact\">
\t\t\t\t\t<!-- Début du formulaire -->
\t\t\t\t\t<div class=\"contact-form\">
\t\t\t\t\t\t";
        // line 28
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 28, $this->source); })()), 'form_start');
        yield "
\t\t\t\t\t\t<div class=\"contact-detail\">
\t\t\t\t\t\t\t";
        // line 30
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 30, $this->source); })()), "name", [], "any", false, false, false, 30), 'row');
        yield "
\t\t\t\t\t\t\t";
        // line 31
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 31, $this->source); })()), "email", [], "any", false, false, false, 31), 'row');
        yield "
\t\t\t\t\t\t</div>
\t\t\t\t\t\t";
        // line 33
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 33, $this->source); })()), "message", [], "any", false, false, false, 33), 'row');
        yield "
\t\t\t\t\t\t<button type=\"submit\" class=\"btn\">ENVOYER LE MESSAGE</button>
\t\t\t\t\t\t";
        // line 35
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 35, $this->source); })()), 'form_end');
        yield "
\t\t\t\t\t</div>
\t\t\t\t\t<!-- Fin du formulaire -->

\t\t\t\t\t<!-- Informations de contact -->
\t\t\t\t\t<div class=\"contact-us\">
\t\t\t\t\t\t<h3>Nos Coordonnées</h3>
\t\t\t\t\t\t<span>
\t\t\t\t\t\t\t<i style=\"font-size: 1.5rem;\" class=\"fa fa-map-marker\" aria-hidden=\"true\"></i>
\t\t\t\t\t\t\t23, rue Fola Osibo, Quartier Lekki&nbsp;Phase&nbsp;1</span>
\t\t\t\t\t\t<span>
\t\t\t\t\t\t\t<i style=\"font-size: 1.5rem;\" class=\"fa fa-phone\" aria-hidden=\"true\"></i>
\t\t\t\t\t\t\t+33 1 23 45 67 89</span>
\t\t\t\t\t\t<span>
\t\t\t\t\t\t\t<i style=\"font-size: 1.5rem;\" class=\"fa fa-envelope-o\" aria-hidden=\"true\"></i>
\t\t\t\t\t\t\tcontact@playparty.com</span>
\t\t\t\t\t</div>
\t\t\t\t\t<!-- Fin des informations de contact -->
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</main>

\t";
        // line 58
        yield from         $this->loadTemplate("footer/index.html.twig", "contact/index.html.twig", 58)->unwrap()->yield($context);
        // line 59
        yield "\t";
        yield $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackLinkTags("accesibility");
        yield "
\t";
        // line 60
        yield $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackLinkTags("contact-page");
        yield "
\t";
        // line 61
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
        return "contact/index.html.twig";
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
        return array (  184 => 61,  180 => 60,  175 => 59,  173 => 58,  147 => 35,  142 => 33,  137 => 31,  133 => 30,  128 => 28,  108 => 10,  105 => 9,  92 => 8,  77 => 4,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}
\t{{ parent() }}
\t- Nous Contacter
{% endblock %}

{% block body %}
\t{% include 'header/index.html.twig' %}

\t<main>
\t\t<div
\t\t\tclass=\"container\">
\t\t\t<!-- En-tête avec le titre de la page et une description -->
\t\t\t<div class=\"header\">
\t\t\t\t<h2>Nous Contacter</h2>
\t\t\t\t<hr/>
\t\t\t\t<p>Vous souhaitez établir un partenariat, avez une question, une réclamation ou un retour ? Remplissez le formulaire ci-dessous.</p>
\t\t\t</div>
\t\t\t<!-- Fin de l'en-tête -->

\t\t\t<!-- Section principale contenant le formulaire et les informations de contact -->
\t\t\t<div class=\"main\">
\t\t\t\t<div
\t\t\t\t\tclass=\"contact\">
\t\t\t\t\t<!-- Début du formulaire -->
\t\t\t\t\t<div class=\"contact-form\">
\t\t\t\t\t\t{{ form_start(form) }}
\t\t\t\t\t\t<div class=\"contact-detail\">
\t\t\t\t\t\t\t{{ form_row(form.name) }}
\t\t\t\t\t\t\t{{ form_row(form.email) }}
\t\t\t\t\t\t</div>
\t\t\t\t\t\t{{ form_row(form.message) }}
\t\t\t\t\t\t<button type=\"submit\" class=\"btn\">ENVOYER LE MESSAGE</button>
\t\t\t\t\t\t{{ form_end(form) }}
\t\t\t\t\t</div>
\t\t\t\t\t<!-- Fin du formulaire -->

\t\t\t\t\t<!-- Informations de contact -->
\t\t\t\t\t<div class=\"contact-us\">
\t\t\t\t\t\t<h3>Nos Coordonnées</h3>
\t\t\t\t\t\t<span>
\t\t\t\t\t\t\t<i style=\"font-size: 1.5rem;\" class=\"fa fa-map-marker\" aria-hidden=\"true\"></i>
\t\t\t\t\t\t\t23, rue Fola Osibo, Quartier Lekki&nbsp;Phase&nbsp;1</span>
\t\t\t\t\t\t<span>
\t\t\t\t\t\t\t<i style=\"font-size: 1.5rem;\" class=\"fa fa-phone\" aria-hidden=\"true\"></i>
\t\t\t\t\t\t\t+33 1 23 45 67 89</span>
\t\t\t\t\t\t<span>
\t\t\t\t\t\t\t<i style=\"font-size: 1.5rem;\" class=\"fa fa-envelope-o\" aria-hidden=\"true\"></i>
\t\t\t\t\t\t\tcontact@playparty.com</span>
\t\t\t\t\t</div>
\t\t\t\t\t<!-- Fin des informations de contact -->
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</main>

\t{% include 'footer/index.html.twig' %}
\t{{ encore_entry_link_tags('accesibility') }}
\t{{ encore_entry_link_tags('contact-page') }}
\t{{ encore_entry_script_tags('homejs') }}
{% endblock %}
", "contact/index.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/contact/index.html.twig");
    }
}
