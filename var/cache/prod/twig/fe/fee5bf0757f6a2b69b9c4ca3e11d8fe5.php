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

/* header/index.html.twig */
class __TwigTemplate_7a09f4bb0c20dd77ba98259837780d5c extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
            'header' => [$this, 'block_header'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 1
        yield from $this->unwrap()->yieldBlock('header', $context, $blocks);
        return; yield '';
    }

    public function block_header($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 2
        yield "\t<header>
\t\t<div class=\"header-container\">
\t\t\t<nav class=\"header-nav-bar\">
\t\t\t\t<div class=\"header-nav-logo\">
\t\t\t\t\t<a href=\"#\">
\t\t\t\t\t\t<img src=\"#\" alt=\"star hotels logo\">
\t\t\t\t\t</a>
\t\t\t\t</div>
\t\t\t\t<ul class=\"header-nav-lists\">
\t\t\t\t\t<li class=\"header-nav-list\">
\t\t\t\t\t\t<a class=\"header-nav-link header-active\" href=\"";
        // line 12
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("home_page");
        yield "\">Home</a>
\t\t\t\t\t</li>
\t\t\t\t\t<li class=\"header-nav-list\">
\t\t\t\t\t\t<a class=\"header-nav-link\" href=\"";
        // line 15
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_salles");
        yield "\">Salles</a>
\t\t\t\t\t</li>
\t\t\t\t\t<li class=\"header-nav-list\">
\t\t\t\t\t\t<a class=\"header-nav-link\" href=\"";
        // line 18
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("contact_page");
        yield "\">Contact Us</a>
\t\t\t\t\t</li>

\t\t\t\t\t";
        // line 21
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, false, false, 21)) {
            // line 22
            yield "\t\t\t\t\t\t";
            // line 23
            yield "\t\t\t\t\t\t";
            if ($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN")) {
                // line 24
                yield "\t\t\t\t\t\t\t";
                // line 25
                yield "\t\t\t\t\t\t\t<li class=\"header-nav-list\">
\t\t\t\t\t\t\t\t<a class=\"header-btn header-btn-custom\" href=\"";
                // line 26
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_dashboard");
                yield "\">Admin Dashboard</a>
\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t<li class=\"header-nav-list\">
\t\t\t\t\t\t\t\t<a class=\"header-btn header-btn-custom\" href=\"";
                // line 29
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_profile");
                yield "\">Profil</a>
\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t";
            } else {
                // line 32
                yield "\t\t\t\t\t\t\t";
                // line 33
                yield "\t\t\t\t\t\t\t<li class=\"header-nav-list\">
\t\t\t\t\t\t\t\t<a class=\"header-btn header-btn-custom\" href=\"";
                // line 34
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("profile_page");
                yield "\">Profil</a>
\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t";
            }
            // line 37
            yield "\t\t\t\t\t";
        } else {
            // line 38
            yield "\t\t\t\t\t\t";
            // line 39
            yield "\t\t\t\t\t\t<li class=\"header-nav-list\">
\t\t\t\t\t\t\t<a class=\"header-btn header-btn-custom\" href=\"";
            // line 40
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("register_page");
            yield "\">Inscription</a>
\t\t\t\t\t\t</li>
\t\t\t\t\t\t<li class=\"header-nav-list\">
\t\t\t\t\t\t\t<a class=\"header-btn header-btn-custom\" href=\"";
            // line 43
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("login_page");
            yield "\">S'identifier</a>
\t\t\t\t\t\t</li>
\t\t\t\t\t";
        }
        // line 46
        yield "\t\t\t\t</ul>

\t\t\t\t<div class=\"header-hamburger-icon\">
\t\t\t\t\t<div class=\"header-hamburger-line-1\"></div>
\t\t\t\t\t<div class=\"header-hamburger-line-2\"></div>
\t\t\t\t\t<div class=\"header-hamburger-line-3\"></div>
\t\t\t\t</div>
\t\t\t</nav>
\t\t</div>
\t</header>
\t";
        // line 56
        yield $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackLinkTags("header");
        yield "
";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "header/index.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  144 => 56,  132 => 46,  126 => 43,  120 => 40,  117 => 39,  115 => 38,  112 => 37,  106 => 34,  103 => 33,  101 => 32,  95 => 29,  89 => 26,  86 => 25,  84 => 24,  81 => 23,  79 => 22,  77 => 21,  71 => 18,  65 => 15,  59 => 12,  47 => 2,  39 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "header/index.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/header/index.html.twig");
    }
}
