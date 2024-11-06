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

/* header/index.html.twig */
class __TwigTemplate_a07b787fe334f58ffc2029f5236daf2c extends Template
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
            'header' => [$this, 'block_header'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "header/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "header/index.html.twig"));

        // line 1
        yield from $this->unwrap()->yieldBlock('header', $context, $blocks);
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_header(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "header"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "header"));

        // line 2
        yield "\t<header>
\t\t<div class=\"header-container\">
\t\t\t<nav class=\"header-nav-bar\">
\t\t\t\t<div class=\"header-nav-logo\">
\t\t\t\t\t<a href=\"";
        // line 6
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("home_page");
        yield "\">
\t\t\t\t\t\t<img src=\"";
        // line 7
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("uploads/photos/play.png"), "html", null, true);
        yield "\" alt=\"Play Party logo\" class=\"header-nav-logo\">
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
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_contact");
        yield "\">Contact Us</a>
\t\t\t\t\t</li>

\t\t\t\t\t";
        // line 21
        if (CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 21, $this->source); })()), "user", [], "any", false, false, false, 21)) {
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
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "header/index.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  175 => 56,  163 => 46,  157 => 43,  151 => 40,  148 => 39,  146 => 38,  143 => 37,  137 => 34,  134 => 33,  132 => 32,  126 => 29,  120 => 26,  117 => 25,  115 => 24,  112 => 23,  110 => 22,  108 => 21,  102 => 18,  96 => 15,  90 => 12,  82 => 7,  78 => 6,  72 => 2,  49 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% block header %}
\t<header>
\t\t<div class=\"header-container\">
\t\t\t<nav class=\"header-nav-bar\">
\t\t\t\t<div class=\"header-nav-logo\">
\t\t\t\t\t<a href=\"{{ path('home_page')}}\">
\t\t\t\t\t\t<img src=\"{{ asset('uploads/photos/play.png' ) }}\" alt=\"Play Party logo\" class=\"header-nav-logo\">
\t\t\t\t\t</a>
\t\t\t\t</div>
\t\t\t\t<ul class=\"header-nav-lists\">
\t\t\t\t\t<li class=\"header-nav-list\">
\t\t\t\t\t\t<a class=\"header-nav-link header-active\" href=\"{{ path('home_page')}}\">Home</a>
\t\t\t\t\t</li>
\t\t\t\t\t<li class=\"header-nav-list\">
\t\t\t\t\t\t<a class=\"header-nav-link\" href=\"{{ path('app_salles')}}\">Salles</a>
\t\t\t\t\t</li>
\t\t\t\t\t<li class=\"header-nav-list\">
\t\t\t\t\t\t<a class=\"header-nav-link\" href=\"{{ path('app_contact')}}\">Contact Us</a>
\t\t\t\t\t</li>

\t\t\t\t\t{% if app.user %}
\t\t\t\t\t\t{# Si l'admin est connecté #}
\t\t\t\t\t\t{% if is_granted('ROLE_ADMIN') %}
\t\t\t\t\t\t\t{# Si l'utilisateur est un administrateur #}
\t\t\t\t\t\t\t<li class=\"header-nav-list\">
\t\t\t\t\t\t\t\t<a class=\"header-btn header-btn-custom\" href=\"{{ path('admin_dashboard')}}\">Admin Dashboard</a>
\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t<li class=\"header-nav-list\">
\t\t\t\t\t\t\t\t<a class=\"header-btn header-btn-custom\" href=\"{{ path('admin_profile')}}\">Profil</a>
\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t{% else %}
\t\t\t\t\t\t\t{# Si l'utilisateur est un utilisateur standard #}
\t\t\t\t\t\t\t<li class=\"header-nav-list\">
\t\t\t\t\t\t\t\t<a class=\"header-btn header-btn-custom\" href=\"{{ path('profile_page')}}\">Profil</a>
\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t{% endif %}
\t\t\t\t\t{% else %}
\t\t\t\t\t\t{# Si l'utilisateur n'est pas connecté, afficher Inscription et S'identifier #}
\t\t\t\t\t\t<li class=\"header-nav-list\">
\t\t\t\t\t\t\t<a class=\"header-btn header-btn-custom\" href=\"{{ path('register_page')}}\">Inscription</a>
\t\t\t\t\t\t</li>
\t\t\t\t\t\t<li class=\"header-nav-list\">
\t\t\t\t\t\t\t<a class=\"header-btn header-btn-custom\" href=\"{{ path('login_page')}}\">S'identifier</a>
\t\t\t\t\t\t</li>
\t\t\t\t\t{% endif %}
\t\t\t\t</ul>

\t\t\t\t<div class=\"header-hamburger-icon\">
\t\t\t\t\t<div class=\"header-hamburger-line-1\"></div>
\t\t\t\t\t<div class=\"header-hamburger-line-2\"></div>
\t\t\t\t\t<div class=\"header-hamburger-line-3\"></div>
\t\t\t\t</div>
\t\t\t</nav>
\t\t</div>
\t</header>
\t{{ encore_entry_link_tags('header') }}
{% endblock %}
", "header/index.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/header/index.html.twig");
    }
}
