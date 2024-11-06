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

/* admin/salles/nouvelle.html.twig */
class __TwigTemplate_f4ac51bc94ae0d235a9b7c92283b900a extends Template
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
        // line 3
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $this->parent = $this->loadTemplate("base.html.twig", "admin/salles/nouvelle.html.twig", 3);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 5
    public function block_title($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 6
        yield "\t";
        yield from $this->yieldParentBlock("title", $context, $blocks);
        yield "
\t- Ajouter une Salle
";
        return; yield '';
    }

    // line 10
    public function block_body($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 11
        yield "\t";
        yield from         $this->loadTemplate("header/index.html.twig", "admin/salles/nouvelle.html.twig", 11)->unwrap()->yield($context);
        // line 12
        yield "
\t<div class=\"container mt-4\">
\t\t<h1>Ajouter une Nouvelle Salle</h1>

\t\t";
        // line 16
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock(($context["form"] ?? null), 'form_start');
        yield "
\t\t";
        // line 17
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(($context["form"] ?? null), 'widget');
        yield "
\t\t<button class=\"btn btn-primary mt-3\">Créer</button>
\t\t";
        // line 19
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock(($context["form"] ?? null), 'form_end');
        yield "

\t\t<a href=\"";
        // line 21
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_salles");
        yield "\" class=\"btn btn-secondary mt-3\">Retour à la liste</a>
\t</div>
\t";
        // line 23
        yield from         $this->loadTemplate("footer/index.html.twig", "admin/salles/nouvelle.html.twig", 23)->unwrap()->yield($context);
        // line 24
        yield "
";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "admin/salles/nouvelle.html.twig";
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
        return array (  95 => 24,  93 => 23,  88 => 21,  83 => 19,  78 => 17,  74 => 16,  68 => 12,  65 => 11,  61 => 10,  52 => 6,  48 => 5,  37 => 3,);
    }

    public function getSourceContext()
    {
        return new Source("", "admin/salles/nouvelle.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/admin/salles/nouvelle.html.twig");
    }
}
