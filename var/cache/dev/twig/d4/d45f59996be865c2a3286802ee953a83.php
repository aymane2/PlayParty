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

/* registration/register.html.twig */
class __TwigTemplate_9d5b6e352c611e42174a8fab0483f9b4 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "registration/register.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "registration/register.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "registration/register.html.twig", 1);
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
\t- Register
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
        yield from         $this->loadTemplate("header/index.html.twig", "registration/register.html.twig", 9)->unwrap()->yield($context);
        // line 10
        yield "
\t<div class=\"form-body\">
\t\t<div class=\"row\">
\t\t\t<div class=\"form-holder\">
\t\t\t\t<div class=\"form-content\">
\t\t\t\t\t<div class=\"form-items\">
\t\t\t\t\t\t";
        // line 16
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 16, $this->source); })()), "flashes", ["verify_email_error"], "method", false, false, false, 16));
        foreach ($context['_seq'] as $context["_key"] => $context["flash_error"]) {
            // line 17
            yield "\t\t\t\t\t\t\t<div class=\"alert alert-danger\" role=\"alert\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["flash_error"], "html", null, true);
            yield "</div>
\t\t\t\t\t\t";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['flash_error'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 19
        yield "
\t\t\t\t\t\t<h3>Inscrivez-vous aujourd'hui</h3>
\t\t\t\t\t\t<p>Remplissez les informations ci-dessous.</p>

\t\t\t\t\t\t";
        // line 23
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 23, $this->source); })()), 'form_start', ["attr" => ["class" => "requires-validation", "novalidate" => true]]);
        yield "
\t\t\t\t\t\t";
        // line 25
        yield "\t\t\t\t\t\t<input type=\"hidden\" name=\"_csrf_token\" value=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("register"), "html", null, true);
        yield "\">

\t\t\t\t\t\t<div class=\"col-md-12\">
\t\t\t\t\t\t\t";
        // line 28
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 28, $this->source); })()), "nom", [], "any", false, false, false, 28), 'row', ["attr" => ["placeholder" => "Nom de famille", "class" => "form-control"]]);
        yield "
\t\t\t\t\t\t\t<div class=\"valid-feedback\">Le champ Nom de famille est valide !</div>
\t\t\t\t\t\t\t<div class=\"invalid-feedback\">Le champ Nom de famille ne peut pas être vide !</div>
\t\t\t\t\t\t</div>

\t\t\t\t\t\t<div class=\"col-md-12 mt-3\">
\t\t\t\t\t\t\t";
        // line 34
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 34, $this->source); })()), "prenom", [], "any", false, false, false, 34), 'row', ["attr" => ["placeholder" => "Prénom", "class" => "form-control"]]);
        yield "
\t\t\t\t\t\t\t<div class=\"valid-feedback\">Le champ Prénom est valide !</div>
\t\t\t\t\t\t\t<div class=\"invalid-feedback\">Le champ Prénom ne peut pas être vide !</div>
\t\t\t\t\t\t</div>

\t\t\t\t\t\t<div class=\"col-md-12 mt-3\">
\t\t\t\t\t\t\t";
        // line 40
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 40, $this->source); })()), "email", [], "any", false, false, false, 40), 'row', ["attr" => ["placeholder" => "Adresse e-mail", "class" => "form-control"]]);
        yield "
\t\t\t\t\t\t\t<div class=\"valid-feedback\">Le champ E-mail est valide !</div>
\t\t\t\t\t\t\t<div class=\"invalid-feedback\">Le champ E-mail ne peut pas être vide !</div>
\t\t\t\t\t\t</div>

\t\t\t\t\t\t<div class=\"col-md-12 mt-3\">
\t\t\t\t\t\t\t";
        // line 46
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 46, $this->source); })()), "plainPassword", [], "any", false, false, false, 46), "first", [], "any", false, false, false, 46), 'row', ["attr" => ["placeholder" => "Mot de passe", "class" => "form-control"]]);
        yield "
\t\t\t\t\t\t\t<div class=\"valid-feedback\">Le champ Mot de passe est valide !</div>
\t\t\t\t\t\t\t<div class=\"invalid-feedback\">Le champ Mot de passe ne peut pas être vide !</div>
\t\t\t\t\t\t</div>

\t\t\t\t\t\t<div class=\"col-md-12 mt-3\">
\t\t\t\t\t\t\t";
        // line 52
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 52, $this->source); })()), "plainPassword", [], "any", false, false, false, 52), "second", [], "any", false, false, false, 52), 'row', ["attr" => ["placeholder" => "Confirmez le mot de passe", "class" => "form-control"]]);
        yield "
\t\t\t\t\t\t\t<div class=\"valid-feedback\">Le champ Confirmation du mot de passe est valide !</div>
\t\t\t\t\t\t\t<div class=\"invalid-feedback\">Le champ Confirmation du mot de passe ne peut pas être vide !</div>
\t\t\t\t\t\t</div>

\t\t\t\t\t\t<div class=\"form-check mt-3\">
\t\t\t\t\t\t\t<input class=\"form-check-input\" type=\"checkbox\" value=\"\" id=\"invalidCheck\" required>
\t\t\t\t\t\t\t<label class=\"form-check-label\" for=\"invalidCheck\">Je confirme que toutes les données sont correctes</label>
\t\t\t\t\t\t\t<div class=\"invalid-feedback\">Veuillez confirmer que toutes les données saisies sont correctes !</div>
\t\t\t\t\t\t</div>

\t\t\t\t\t\t<div class=\"form-button mt-3\">
\t\t\t\t\t\t\t<button id=\"submit\" type=\"submit\" class=\"btn btn-primary\">Register</button>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t";
        // line 66
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 66, $this->source); })()), 'form_end');
        yield "
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</div>

\t";
        // line 73
        yield from         $this->loadTemplate("footer/index.html.twig", "registration/register.html.twig", 73)->unwrap()->yield($context);
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "registration/register.html.twig";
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
        return array (  209 => 73,  199 => 66,  182 => 52,  173 => 46,  164 => 40,  155 => 34,  146 => 28,  139 => 25,  135 => 23,  129 => 19,  120 => 17,  116 => 16,  108 => 10,  105 => 9,  92 => 8,  77 => 4,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}
\t{{ parent() }}
\t- Register
{% endblock %}

{% block body %}
\t{% include 'header/index.html.twig' %}

\t<div class=\"form-body\">
\t\t<div class=\"row\">
\t\t\t<div class=\"form-holder\">
\t\t\t\t<div class=\"form-content\">
\t\t\t\t\t<div class=\"form-items\">
\t\t\t\t\t\t{% for flash_error in app.flashes('verify_email_error') %}
\t\t\t\t\t\t\t<div class=\"alert alert-danger\" role=\"alert\">{{ flash_error }}</div>
\t\t\t\t\t\t{% endfor %}

\t\t\t\t\t\t<h3>Inscrivez-vous aujourd'hui</h3>
\t\t\t\t\t\t<p>Remplissez les informations ci-dessous.</p>

\t\t\t\t\t\t{{ form_start(registrationForm, {'attr': {'class': 'requires-validation', 'novalidate': true}}) }}
\t\t\t\t\t\t{# Token CSRF pour la sécurité #}
\t\t\t\t\t\t<input type=\"hidden\" name=\"_csrf_token\" value=\"{{ csrf_token('register') }}\">

\t\t\t\t\t\t<div class=\"col-md-12\">
\t\t\t\t\t\t\t{{ form_row(registrationForm.nom, {'attr': {'placeholder': 'Nom de famille', 'class': 'form-control'}}) }}
\t\t\t\t\t\t\t<div class=\"valid-feedback\">Le champ Nom de famille est valide !</div>
\t\t\t\t\t\t\t<div class=\"invalid-feedback\">Le champ Nom de famille ne peut pas être vide !</div>
\t\t\t\t\t\t</div>

\t\t\t\t\t\t<div class=\"col-md-12 mt-3\">
\t\t\t\t\t\t\t{{ form_row(registrationForm.prenom, {'attr': {'placeholder': 'Prénom', 'class': 'form-control'}}) }}
\t\t\t\t\t\t\t<div class=\"valid-feedback\">Le champ Prénom est valide !</div>
\t\t\t\t\t\t\t<div class=\"invalid-feedback\">Le champ Prénom ne peut pas être vide !</div>
\t\t\t\t\t\t</div>

\t\t\t\t\t\t<div class=\"col-md-12 mt-3\">
\t\t\t\t\t\t\t{{ form_row(registrationForm.email, {'attr': {'placeholder': 'Adresse e-mail', 'class': 'form-control'}}) }}
\t\t\t\t\t\t\t<div class=\"valid-feedback\">Le champ E-mail est valide !</div>
\t\t\t\t\t\t\t<div class=\"invalid-feedback\">Le champ E-mail ne peut pas être vide !</div>
\t\t\t\t\t\t</div>

\t\t\t\t\t\t<div class=\"col-md-12 mt-3\">
\t\t\t\t\t\t\t{{ form_row(registrationForm.plainPassword.first, {'attr': {'placeholder': 'Mot de passe', 'class': 'form-control'}}) }}
\t\t\t\t\t\t\t<div class=\"valid-feedback\">Le champ Mot de passe est valide !</div>
\t\t\t\t\t\t\t<div class=\"invalid-feedback\">Le champ Mot de passe ne peut pas être vide !</div>
\t\t\t\t\t\t</div>

\t\t\t\t\t\t<div class=\"col-md-12 mt-3\">
\t\t\t\t\t\t\t{{ form_row(registrationForm.plainPassword.second, {'attr': {'placeholder': 'Confirmez le mot de passe', 'class': 'form-control'}}) }}
\t\t\t\t\t\t\t<div class=\"valid-feedback\">Le champ Confirmation du mot de passe est valide !</div>
\t\t\t\t\t\t\t<div class=\"invalid-feedback\">Le champ Confirmation du mot de passe ne peut pas être vide !</div>
\t\t\t\t\t\t</div>

\t\t\t\t\t\t<div class=\"form-check mt-3\">
\t\t\t\t\t\t\t<input class=\"form-check-input\" type=\"checkbox\" value=\"\" id=\"invalidCheck\" required>
\t\t\t\t\t\t\t<label class=\"form-check-label\" for=\"invalidCheck\">Je confirme que toutes les données sont correctes</label>
\t\t\t\t\t\t\t<div class=\"invalid-feedback\">Veuillez confirmer que toutes les données saisies sont correctes !</div>
\t\t\t\t\t\t</div>

\t\t\t\t\t\t<div class=\"form-button mt-3\">
\t\t\t\t\t\t\t<button id=\"submit\" type=\"submit\" class=\"btn btn-primary\">Register</button>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t{{ form_end(registrationForm) }}
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</div>

\t{% include 'footer/index.html.twig' %}
{% endblock %}
", "registration/register.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/registration/register.html.twig");
    }
}
