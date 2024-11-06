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

/* user/login.html.twig */
class __TwigTemplate_cae72a87956e181a01c2cebd1e51fb6b extends Template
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
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $this->parent = $this->loadTemplate("base.html.twig", "user/login.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    public function block_title($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 4
        yield "\t";
        yield from $this->yieldParentBlock("title", $context, $blocks);
        yield "
\t- Login
";
        return; yield '';
    }

    // line 8
    public function block_body($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 9
        yield "\t";
        yield from         $this->loadTemplate("header/index.html.twig", "user/login.html.twig", 9)->unwrap()->yield($context);
        // line 10
        yield "\t";
        if (($context["error"] ?? null)) {
            // line 11
            yield "\t\t<div class=\"alert alert-danger\">
\t\t\t";
            // line 12
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, ($context["error"] ?? null), "messageKey", [], "any", false, false, false, 12), CoreExtension::getAttribute($this->env, $this->source, ($context["error"] ?? null), "messageData", [], "any", false, false, false, 12), "security"), "html", null, true);
            yield "
\t\t</div>
\t";
        }
        // line 15
        yield "
\t<div class=\"form-body\">
\t\t<div class=\"row justify-content-center\">
\t\t\t<div class=\"form-holder\">
\t\t\t\t<div class=\"form-content text-center\">
\t\t\t\t\t<div class=\"form-items\">
\t\t\t\t\t\t<h3>Log In</h3>
\t\t\t\t\t\t<form
\t\t\t\t\t\t\tclass=\"requires-validation\" novalidate action=\"";
        // line 23
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("login_page");
        yield "\" method=\"POST\">
\t\t\t\t\t\t\t";
        // line 25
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
        // line 49
        yield from         $this->loadTemplate("footer/index.html.twig", "user/login.html.twig", 49)->unwrap()->yield($context);
        // line 50
        yield "
";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "user/login.html.twig";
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
        return array (  124 => 50,  122 => 49,  94 => 25,  90 => 23,  80 => 15,  74 => 12,  71 => 11,  68 => 10,  65 => 9,  61 => 8,  52 => 4,  48 => 3,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "user/login.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/user/login.html.twig");
    }
}
