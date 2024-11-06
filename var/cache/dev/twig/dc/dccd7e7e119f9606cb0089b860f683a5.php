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

/* all_salles/index.html.twig */
class __TwigTemplate_1d045b11bb01b81942bd42e5471ea56b extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "all_salles/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "all_salles/index.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "all_salles/index.html.twig", 1);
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
        yield "
\t";
        // line 10
        yield from         $this->loadTemplate("header/index.html.twig", "all_salles/index.html.twig", 10)->unwrap()->yield($context);
        // line 11
        yield "
\t<section
\t\tclass=\"special-offers\">
\t\t<!-- Top Text -->
\t\t<div class=\"page-header-container\">

\t\t\t<h2 class=\"page-header\">Simplicity is the ultimate
\t\t\t\t<br>Watchword</h2>


\t\t</div>
\t\t<div class=\"row center-lg\">
\t\t\t<div class=\"col image-col right-marg\">
\t\t\t\t<img src=\"#\" alt=\"room-image\" class=\"small-image\">
\t\t\t\t<img src=\"#\" alt=\"room-image\" class=\"small-image\">
\t\t\t\t<img src=\"#\" alt=\"room-image\" class=\"small-image img-hide\">
\t\t\t\t<div class=\"side-by-side-container\">
\t\t\t\t\t<div class=\"large-image-container\">
\t\t\t\t\t\t<img src=\"#\" alt=\"room-image-large\" class=\"large-image\">
\t\t\t\t\t</div>
\t\t\t\t\t<section class=\"stacked-image-container\">
\t\t\t\t\t\t<div><img src=\"#\" alt=\"room-image\" class=\"small-image\"></div>
\t\t\t\t\t\t<div><img src=\"#\" alt=\"room-image\" class=\"small-image\"></div>
\t\t\t\t\t</section>
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col\">
\t\t\t\t<p class=\"offers-sub-title\">
\t\t\t\t\tThe fact that we are run by hospitality professionals<br>and equipped with the world best interior designers
\t\t\t\t\t<br>
\t\t\t\t\tis why our rooms and suites are second to none in
\t\t\t\t\t<br>the universe
\t\t\t\t</p>
\t\t\t\t<ul class=\"offers-list\">
\t\t\t\t\t<li>
\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t<img src=\"#\" alt=\"tick\" class=\"list-icon\">
\t\t\t\t\t\t\t<p class=\"list-text\">Standard Room</p>
\t\t\t\t\t\t</div>
\t\t\t\t\t</li>
\t\t\t\t\t<li>
\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t<img src=\"#\" alt=\"tick\" class=\"list-icon\">
\t\t\t\t\t\t\t<p class=\"list-text\">Executive Room</p>
\t\t\t\t\t\t</div>
\t\t\t\t\t</li>
\t\t\t\t\t<li>
\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t<img src=\"#\" alt=\"tick\" class=\"list-icon\">
\t\t\t\t\t\t\t<p class=\"list-text\">King Suite</p>
\t\t\t\t\t\t</div>
\t\t\t\t\t</li>
\t\t\t\t</ul>
\t\t\t\t<a href=\"#\" class=\"btn btn-fill btn-large centered\">Read More</a>
\t\t\t</div>
\t\t</div>
\t</section>


\t";
        // line 70
        yield from         $this->loadTemplate("footer/index.html.twig", "all_salles/index.html.twig", 70)->unwrap()->yield($context);
        // line 71
        yield "
\t";
        // line 72
        yield $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackLinkTags("home");
        yield "
\t";
        // line 73
        yield $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackLinkTags("accesibility");
        yield "
\t";
        // line 74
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
        return "all_salles/index.html.twig";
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
        return array (  184 => 74,  180 => 73,  176 => 72,  173 => 71,  171 => 70,  110 => 11,  108 => 10,  105 => 9,  92 => 8,  77 => 4,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}
\t{{ parent() }}
\t- Salles
{% endblock %}

{% block body %}

\t{% include 'header/index.html.twig'%}

\t<section
\t\tclass=\"special-offers\">
\t\t<!-- Top Text -->
\t\t<div class=\"page-header-container\">

\t\t\t<h2 class=\"page-header\">Simplicity is the ultimate
\t\t\t\t<br>Watchword</h2>


\t\t</div>
\t\t<div class=\"row center-lg\">
\t\t\t<div class=\"col image-col right-marg\">
\t\t\t\t<img src=\"#\" alt=\"room-image\" class=\"small-image\">
\t\t\t\t<img src=\"#\" alt=\"room-image\" class=\"small-image\">
\t\t\t\t<img src=\"#\" alt=\"room-image\" class=\"small-image img-hide\">
\t\t\t\t<div class=\"side-by-side-container\">
\t\t\t\t\t<div class=\"large-image-container\">
\t\t\t\t\t\t<img src=\"#\" alt=\"room-image-large\" class=\"large-image\">
\t\t\t\t\t</div>
\t\t\t\t\t<section class=\"stacked-image-container\">
\t\t\t\t\t\t<div><img src=\"#\" alt=\"room-image\" class=\"small-image\"></div>
\t\t\t\t\t\t<div><img src=\"#\" alt=\"room-image\" class=\"small-image\"></div>
\t\t\t\t\t</section>
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col\">
\t\t\t\t<p class=\"offers-sub-title\">
\t\t\t\t\tThe fact that we are run by hospitality professionals<br>and equipped with the world best interior designers
\t\t\t\t\t<br>
\t\t\t\t\tis why our rooms and suites are second to none in
\t\t\t\t\t<br>the universe
\t\t\t\t</p>
\t\t\t\t<ul class=\"offers-list\">
\t\t\t\t\t<li>
\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t<img src=\"#\" alt=\"tick\" class=\"list-icon\">
\t\t\t\t\t\t\t<p class=\"list-text\">Standard Room</p>
\t\t\t\t\t\t</div>
\t\t\t\t\t</li>
\t\t\t\t\t<li>
\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t<img src=\"#\" alt=\"tick\" class=\"list-icon\">
\t\t\t\t\t\t\t<p class=\"list-text\">Executive Room</p>
\t\t\t\t\t\t</div>
\t\t\t\t\t</li>
\t\t\t\t\t<li>
\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t<img src=\"#\" alt=\"tick\" class=\"list-icon\">
\t\t\t\t\t\t\t<p class=\"list-text\">King Suite</p>
\t\t\t\t\t\t</div>
\t\t\t\t\t</li>
\t\t\t\t</ul>
\t\t\t\t<a href=\"#\" class=\"btn btn-fill btn-large centered\">Read More</a>
\t\t\t</div>
\t\t</div>
\t</section>


\t{% include 'footer/index.html.twig'%}

\t{{ encore_entry_link_tags('home')}}
\t{{ encore_entry_link_tags('accesibility')}}
\t{{ encore_entry_script_tags('homejs')}}

{% endblock %}
", "all_salles/index.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/all_salles/index.html.twig");
    }
}
