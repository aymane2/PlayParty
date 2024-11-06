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

/* footer/index.html.twig */
class __TwigTemplate_846ed9a0adbe084269b34e572799294e extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
            'footer' => [$this, 'block_footer'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 1
        yield from $this->unwrap()->yieldBlock('footer', $context, $blocks);
        return; yield '';
    }

    public function block_footer($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 2
        yield "\t<footer class=\"footer\">
\t\t<div class=\"footer-container\">
\t\t\t<nav class=\"footer-nav\">
\t\t\t\t<div class=\"footer-description\">
\t\t\t\t\t<h3 class=\"footer-description-title\">Star Hotels</h3>
\t\t\t\t\t<p>Hospitality and Comfort are our watchwords</p>
\t\t\t\t</div>
\t\t\t\t<div class=\"footer-contact-us\">
\t\t\t\t\t<h3 class=\"footer-description-title\">Contact Us</h3>
\t\t\t\t\t<p class=\"footer-description-detail\">
\t\t\t\t\t\t<img src=\"#\" class=\"footer-description-icon\" alt=\"star hotel location\">

\t\t\t\t\t\t<span>23, Fola Osibo, Lekki Phase 1</span>
\t\t\t\t\t</p>
\t\t\t\t\t<p class=\"footer-description-detail\">
\t\t\t\t\t\t<img src=\"#\" class=\"footer-description-icon\" alt=\"star hotels phone number\">
\t\t\t\t\t\t<span>
\t\t\t\t\t\t\t08185956620</span>
\t\t\t\t\t</p>
\t\t\t\t\t<p class=\"footer-description-detail\">
\t\t\t\t\t\t<img src=\"#\" class=\"footer-description-icon\" alt=\"star hotels email\">
\t\t\t\t\t\t<span>support@starhotels.com</span>
\t\t\t\t\t</p>
\t\t\t\t</div>
\t\t\t\t<div class=\"footer-follow-us\">
\t\t\t\t\t<h3 class=\"footer-description-title\">Follow Us</h3>
\t\t\t\t\t<ul class=\"footer-follow-us-lists\">
\t\t\t\t\t\t<li class=\"follow-us-list\">
\t\t\t\t\t\t\t<a href=\"\">
\t\t\t\t\t\t\t\t<img src=\"#\" alt=\"star hotels facebook page\">
\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t</li>
\t\t\t\t\t\t<li class=\"follow-us-list\">
\t\t\t\t\t\t\t<a href=\"\">
\t\t\t\t\t\t\t\t<img src=\"#\" alt=\"star hotels twitter page\">
\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t</li>
\t\t\t\t\t\t<li class=\"follow-us-list\">
\t\t\t\t\t\t\t<a href=\"\">
\t\t\t\t\t\t\t\t<img src=\"#\" alt=\"star hotels instagram page\">
\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t</li>
\t\t\t\t\t</ul>
\t\t\t\t</div>
\t\t\t</nav>
\t\t</div>
\t</footer>
\t";
        // line 49
        yield $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackLinkTags("footer");
        yield "

";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "footer/index.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  96 => 49,  47 => 2,  39 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "footer/index.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/footer/index.html.twig");
    }
}
