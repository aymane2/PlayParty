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

/* user/forget_password.html.twig */
class __TwigTemplate_04b801c6af391dc0462b41c8ccaf582f extends Template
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
        $this->parent = $this->loadTemplate("base.html.twig", "user/forget_password.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 2
    public function block_title($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 3
        yield "\t";
        yield from $this->yieldParentBlock("title", $context, $blocks);
        yield "
\t- Forget Password
";
        return; yield '';
    }

    // line 7
    public function block_body($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 8
        yield "
\t";
        // line 9
        yield from         $this->loadTemplate("header/index.html.twig", "user/forget_password.html.twig", 9)->unwrap()->yield($context);
        // line 10
        yield "
\t<section class=\"bg-light p-3 p-md-4 p-xl-5\">
\t\t<div class=\"container\">
\t\t\t<div class=\"row justify-content-center\">
\t\t\t\t<div class=\"col-12 col-xxl-11\">
\t\t\t\t\t<div class=\"card border-light-subtle shadow-sm\">
\t\t\t\t\t\t<div class=\"row g-0\">
\t\t\t\t\t\t\t<div class=\"col-12 col-md-6\">
\t\t\t\t\t\t\t\t<img class=\"img-fluid rounded-start w-100 h-100 object-fit-cover\" loading=\"lazy\" src=\"./assets/img/logo-img-1.webp\" alt=\"Welcome back you've been missed!\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t<div class=\"col-12 col-md-6 d-flex align-items-center justify-content-center\">
\t\t\t\t\t\t\t\t<div class=\"col-12 col-lg-11 col-xl-10\">
\t\t\t\t\t\t\t\t\t<div class=\"card-body p-3 p-md-4 p-xl-5\">
\t\t\t\t\t\t\t\t\t\t<div class=\"row\">
\t\t\t\t\t\t\t\t\t\t\t<div class=\"col-12\">
\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mb-5\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"text-center mb-4\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<a href=\"#!\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<img src=\"./assets/img/bsb-logo.svg\" alt=\"BootstrapBrain Logo\" width=\"175\" height=\"57\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t<h2 class=\"h4 text-center\">Password Reset</h2>
\t\t\t\t\t\t\t\t\t\t\t\t\t<h3 class=\"fs-6 fw-normal text-secondary text-center m-0\">Provide the email address associated with your account to recover your password.</h3>
\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t<form action=\"#!\">
\t\t\t\t\t\t\t\t\t\t\t<div class=\"row gy-3 overflow-hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"col-12\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"form-floating mb-3\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<input type=\"email\" class=\"form-control\" name=\"email\" id=\"email\" placeholder=\"name@example.com\" required>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<label for=\"email\" class=\"form-label\">Email</label>
\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"col-12\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"d-grid\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<button class=\"btn btn-dark btn-lg\" type=\"submit\">Reset Password</button>
\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t</form>
\t\t\t\t\t\t\t\t\t\t<div class=\"row\">
\t\t\t\t\t\t\t\t\t\t\t<div class=\"col-12\">
\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"d-flex gap-2 gap-md-4 flex-column flex-md-row justify-content-md-center mt-5\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<a href=\"";
        // line 54
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("login_page");
        yield "\" class=\"link-secondary text-decoration-none\">Login</a>
\t\t\t\t\t\t\t\t\t\t\t\t\t<a href=\"";
        // line 55
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("register_page");
        yield "\" class=\"link-secondary text-decoration-none\">Register</a>
\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</section>
\t";
        // line 68
        yield from         $this->loadTemplate("footer/index.html.twig", "user/forget_password.html.twig", 68)->unwrap()->yield($context);
        // line 69
        yield "
";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "user/forget_password.html.twig";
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
        return array (  138 => 69,  136 => 68,  120 => 55,  116 => 54,  70 => 10,  68 => 9,  65 => 8,  61 => 7,  52 => 3,  48 => 2,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "user/forget_password.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/user/forget_password.html.twig");
    }
}
