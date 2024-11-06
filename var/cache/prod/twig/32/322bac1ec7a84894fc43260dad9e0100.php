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

/* all_salles/index.html.twig */
class __TwigTemplate_27e75899117cc9d2b6afb514c59165fa extends Template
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
        $this->parent = $this->loadTemplate("base.html.twig", "all_salles/index.html.twig", 1);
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
\t- Salles
";
        return; yield '';
    }

    // line 8
    public function block_body($context, array $blocks = [])
    {
        $macros = $this->macros;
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
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "all_salles/index.html.twig";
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
        return array (  144 => 74,  140 => 73,  136 => 72,  133 => 71,  131 => 70,  70 => 11,  68 => 10,  65 => 9,  61 => 8,  52 => 4,  48 => 3,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "all_salles/index.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/all_salles/index.html.twig");
    }
}
