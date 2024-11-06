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

/* home/index.html.twig */
class __TwigTemplate_a3eda1fe3598c9c03175d775d53b8d06 extends Template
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
        $this->parent = $this->loadTemplate("base.html.twig", "home/index.html.twig", 1);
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
\t- Home
";
        return; yield '';
    }

    // line 9
    public function block_body($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 10
        yield "
\t<body>
\t\t<dive class=\"text-center page\">
\t\t\t";
        // line 13
        yield from         $this->loadTemplate("header/index.html.twig", "home/index.html.twig", 13)->unwrap()->yield($context);
        // line 14
        yield "\t\t\t";
        yield from         $this->loadTemplate("slider/index.html.twig", "home/index.html.twig", 14)->unwrap()->yield($context);
        // line 15
        yield "\t\t\t";
        yield from         $this->loadTemplate("content/index.html.twig", "home/index.html.twig", 15)->unwrap()->yield($context);
        // line 16
        yield "\t\t\t";
        yield from         $this->loadTemplate("footer/index.html.twig", "home/index.html.twig", 16)->unwrap()->yield($context);
        // line 17
        yield "\t\t</dive>
\t</body>

";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "home/index.html.twig";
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
        return array (  81 => 17,  78 => 16,  75 => 15,  72 => 14,  70 => 13,  65 => 10,  61 => 9,  52 => 4,  48 => 3,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "home/index.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/home/index.html.twig");
    }
}
