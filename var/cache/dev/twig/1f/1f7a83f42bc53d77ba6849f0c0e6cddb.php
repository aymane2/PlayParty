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

/* user/login.html.twig */
class __TwigTemplate_5fe12953aef3de2c7334cd83549ad9b9 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "user/login.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "user/login.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "user/login.html.twig", 1);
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
\t- Login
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
        yield from         $this->loadTemplate("header/index.html.twig", "user/login.html.twig", 9)->unwrap()->yield($context);
        // line 10
        yield "\t";
        if ((isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 10, $this->source); })())) {
            // line 11
            yield "\t\t<div class=\"alert alert-danger\">
\t\t\t";
            // line 12
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 12, $this->source); })()), "messageKey", [], "any", false, false, false, 12), CoreExtension::getAttribute($this->env, $this->source, (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 12, $this->source); })()), "messageData", [], "any", false, false, false, 12), "security"), "html", null, true);
            yield "
\t\t</div>

\t\t";
            // line 15
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 15, $this->source); })()), "flashes", ["error"], "method", false, false, false, 15));
            foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
                // line 16
                yield "\t\t\t<div class=\"flash-error\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
                yield "</div>
\t\t";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 18
            yield "
\t";
        }
        // line 20
        yield "
\t<div class=\"form-body\">
\t\t<div class=\"row justify-content-center\">
\t\t\t<div class=\"form-holder\">
\t\t\t\t<div class=\"form-content text-center\">
\t\t\t\t\t<div class=\"form-items\">
\t\t\t\t\t\t<h3>Log In</h3>
\t\t\t\t\t\t<form
\t\t\t\t\t\t\tclass=\"requires-validation\" novalidate action=\"";
        // line 28
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("login_page");
        yield "\" method=\"POST\">
\t\t\t\t\t\t\t";
        // line 30
        yield "\t\t\t\t\t\t\t<input type=\"hidden\" name=\"_csrf_token\" value=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("authenticate"), "html", null, true);
        yield "\">

\t\t\t\t\t\t\t<div class=\"col-md-12\">
\t\t\t\t\t\t\t\t<input class=\"form-control\" type=\"email\" name=\"email\" placeholder=\"E-mail Address\" required>
\t\t\t\t\t\t\t\t<div class=\"valid-feedback\">Email field is valid!</div>
\t\t\t\t\t\t\t\t<div class=\"invalid-feedback\">Email field cannot be blank!</div>
\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t<div class=\"col-md-12\">
\t\t\t\t\t\t\t\t<input class=\"form-control\" type=\"password\" name=\"password\" placeholder=\"Password\" required>
\t\t\t\t\t\t\t\t<div class=\"valid-feedback\">Password field is valid!</div>
\t\t\t\t\t\t\t\t<div class=\"invalid-feedback\">Password field cannot be blank!</div>
\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t<div class=\"form-button mt-3\">
\t\t\t\t\t\t\t\t<button id=\"submit\" type=\"submit\" class=\"btn btn-primary\">Log In</button>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</form>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</div>

\t";
        // line 54
        yield from         $this->loadTemplate("footer/index.html.twig", "user/login.html.twig", 54)->unwrap()->yield($context);
        // line 55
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
        return "user/login.html.twig";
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
        return array (  181 => 55,  179 => 54,  151 => 30,  147 => 28,  137 => 20,  133 => 18,  124 => 16,  120 => 15,  114 => 12,  111 => 11,  108 => 10,  105 => 9,  92 => 8,  77 => 4,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"base.html.twig\" %}

{% block title %}
\t{{ parent() }}
\t- Login
{% endblock %}

{% block body %}
\t{% include 'header/index.html.twig'%}
\t{% if error %}
\t\t<div class=\"alert alert-danger\">
\t\t\t{{ error.messageKey|trans(error.messageData, 'security') }}
\t\t</div>

\t\t{% for message in app.flashes('error') %}
\t\t\t<div class=\"flash-error\">{{ message }}</div>
\t\t{% endfor %}

\t{% endif %}

\t<div class=\"form-body\">
\t\t<div class=\"row justify-content-center\">
\t\t\t<div class=\"form-holder\">
\t\t\t\t<div class=\"form-content text-center\">
\t\t\t\t\t<div class=\"form-items\">
\t\t\t\t\t\t<h3>Log In</h3>
\t\t\t\t\t\t<form
\t\t\t\t\t\t\tclass=\"requires-validation\" novalidate action=\"{{ path('login_page') }}\" method=\"POST\">
\t\t\t\t\t\t\t{# Token CSRF pour la sécurité #}
\t\t\t\t\t\t\t<input type=\"hidden\" name=\"_csrf_token\" value=\"{{ csrf_token('authenticate') }}\">

\t\t\t\t\t\t\t<div class=\"col-md-12\">
\t\t\t\t\t\t\t\t<input class=\"form-control\" type=\"email\" name=\"email\" placeholder=\"E-mail Address\" required>
\t\t\t\t\t\t\t\t<div class=\"valid-feedback\">Email field is valid!</div>
\t\t\t\t\t\t\t\t<div class=\"invalid-feedback\">Email field cannot be blank!</div>
\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t<div class=\"col-md-12\">
\t\t\t\t\t\t\t\t<input class=\"form-control\" type=\"password\" name=\"password\" placeholder=\"Password\" required>
\t\t\t\t\t\t\t\t<div class=\"valid-feedback\">Password field is valid!</div>
\t\t\t\t\t\t\t\t<div class=\"invalid-feedback\">Password field cannot be blank!</div>
\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t<div class=\"form-button mt-3\">
\t\t\t\t\t\t\t\t<button id=\"submit\" type=\"submit\" class=\"btn btn-primary\">Log In</button>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</form>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</div>

\t{% include 'footer/index.html.twig'%}

{% endblock %}
", "user/login.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/user/login.html.twig");
    }
}
