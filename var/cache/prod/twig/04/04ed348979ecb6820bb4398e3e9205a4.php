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

/* contact/index.html.twig */
class __TwigTemplate_1f1830844a057f14faf261f620bc4888 extends Template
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
        $this->parent = $this->loadTemplate("base.html.twig", "contact/index.html.twig", 1);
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
\t- Contact Us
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
        yield from         $this->loadTemplate("header/index.html.twig", "contact/index.html.twig", 10)->unwrap()->yield($context);
        // line 11
        yield "\t<main>
\t\t<div
\t\t\tclass=\"container\">
\t\t\t<!-- Header part contain Title page and descriptoion -->
\t\t\t<div class=\"header\">
\t\t\t\t<h2>Contact Us</h2>
\t\t\t\t<hr/>
\t\t\t\t<p>
\t\t\t\t\tIntersted in striking a partnership or do you have any complaint or
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tfeedback? Fill the form below
\t\t\t\t</p>
\t\t\t</div>

\t\t\t<!-- End of header Part -->

\t\t\t<!-- Main part contain form and informatoion contactus -->
\t\t\t<div class=\"main\">
\t\t\t\t<div
\t\t\t\t\tclass=\"contact\">
\t\t\t\t\t<!-- Form start here -->
\t\t\t\t\t<div class=\"contact-form\">
\t\t\t\t\t\t<form action=\"#\">
\t\t\t\t\t\t\t<div class=\"contact-detail\">
\t\t\t\t\t\t\t\t<label class=\"hide\" for=\"name\">Enter your name</label>
\t\t\t\t\t\t\t\t<input type=\"text\" class=\"form-control\" placeholder=\"Name\" id=\"name\"/>
\t\t\t\t\t\t\t\t<label class=\"hide\" for=\"email\">Enter your email address</label>
\t\t\t\t\t\t\t\t<input type=\"email\" class=\"form-control\" placeholder=\"Email\" id=\"email\" name=\"email\"/>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t<label class=\"hide\" for=\"message\">message</label>
\t\t\t\t\t\t\t<textarea class=\"form-control\" rows=\"5\" id=\"comment\" placeholder=\"Message\" style=\"resize: none; width: 100%;\" name=\"message\"></textarea>

\t\t\t\t\t\t\t<button type=\"submit\" class=\"btn\">SEND MESSAGE</button>
\t\t\t\t\t\t</form>
\t\t\t\t\t</div>
\t\t\t\t\t<!-- Form finish here -->

\t\t\t\t\t<!-- Contact Us start here -->
\t\t\t\t\t<div class=\"contact-us\">
\t\t\t\t\t\t<h3>Contact Us</h3>

\t\t\t\t\t\t<span>
\t\t\t\t\t\t\t<i style=\"font-size: 1.5rem;\" class=\"fa fa-map-marker\" aria-hidden=\"true\"></i>23, Fola osibo, Lekki&nbsp;phase&nbsp;1</span>
\t\t\t\t\t\t<span>
\t\t\t\t\t\t\t<i style=\"font-size: 1.5rem;\" class=\"fa fa-phone\" aria-hidden=\"true\"></i>08185956620</span>
\t\t\t\t\t\t<span>
\t\t\t\t\t\t\t<i style=\"font-size: 1.5rem;\" class=\"fa fa-envelope-o\" aria-hidden=\"true\"></i>Support@starhotels.com</span>
\t\t\t\t\t</div>
\t\t\t\t\t<!-- Contact Us Finish here -->
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</main>
\t";
        // line 63
        yield from         $this->loadTemplate("footer/index.html.twig", "contact/index.html.twig", 63)->unwrap()->yield($context);
        // line 64
        yield "
\t";
        // line 65
        yield $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackLinkTags("accesibility");
        yield "
\t";
        // line 66
        yield $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackLinkTags("contact-page");
        yield "
\t";
        // line 67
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
        return "contact/index.html.twig";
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
        return array (  137 => 67,  133 => 66,  129 => 65,  126 => 64,  124 => 63,  70 => 11,  68 => 10,  65 => 9,  61 => 8,  52 => 4,  48 => 3,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "contact/index.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/contact/index.html.twig");
    }
}
