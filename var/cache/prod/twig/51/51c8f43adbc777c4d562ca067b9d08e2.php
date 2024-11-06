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

/* salle/detail.html.twig */
class __TwigTemplate_b857266fdcdfeef751fa12dcec1c18c1 extends Template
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
        $this->parent = $this->loadTemplate("base.html.twig", "salle/detail.html.twig", 1);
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
\t-
\t";
        // line 6
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["salle"] ?? null), "nom", [], "any", false, false, false, 6), "html", null, true);
        yield "
";
        return; yield '';
    }

    // line 9
    public function block_body($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 10
        yield "\t";
        yield from         $this->loadTemplate("header/index.html.twig", "salle/detail.html.twig", 10)->unwrap()->yield($context);
        // line 11
        yield "
\t<section
\t\tclass=\"special-offers\">
\t\t<!-- Titre de la page -->
\t\t<div class=\"page-header-container\">
\t\t\t<h2 class=\"page-header\">";
        // line 16
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["salle"] ?? null), "nom", [], "any", false, false, false, 16), "html", null, true);
        yield "</h2>
\t\t</div>

\t\t<div class=\"row center-lg\">
\t\t\t<div class=\"col image-col right-marg\">
\t\t\t\t<div class=\"side-by-side-container\">
\t\t\t\t\t<div class=\"large-image-container\">
\t\t\t\t\t\t<img src=\"";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($__internal_compile_0 = CoreExtension::getAttribute($this->env, $this->source, ($context["salle"] ?? null), "photos", [], "any", false, false, false, 23)) && is_array($__internal_compile_0) || $__internal_compile_0 instanceof ArrayAccess ? ($__internal_compile_0[0] ?? null) : null), "html", null, true);
        yield "\" alt=\"Image de la salle\" class=\"large-image\">
\t\t\t\t\t</div>
\t\t\t\t\t<section class=\"stacked-image-container\">
\t\t\t\t\t\t";
        // line 26
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["salle"] ?? null), "photos", [], "any", false, false, false, 26), 1, 3));
        foreach ($context['_seq'] as $context["_key"] => $context["photo"]) {
            // line 27
            yield "\t\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t\t<img src=\"";
            // line 28
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["photo"], "html", null, true);
            yield "\" alt=\"Salle\" class=\"small-image\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['photo'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 31
        yield "\t\t\t\t\t</section>
\t\t\t\t</div>
\t\t\t</div>

\t\t\t<div class=\"col\">
\t\t\t\t<p class=\"offers-sub-title\">";
        // line 36
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["salle"] ?? null), "description", [], "any", false, false, false, 36), "html", null, true);
        yield "</p>
\t\t\t\t<ul class=\"offers-list\">
\t\t\t\t\t<li>
\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t<img src=\"#\" alt=\"tick\" class=\"list-icon\">
\t\t\t\t\t\t\t<p class=\"list-text\">Capacité :
\t\t\t\t\t\t\t\t";
        // line 42
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["salle"] ?? null), "capacite", [], "any", false, false, false, 42), "html", null, true);
        yield "
\t\t\t\t\t\t\t\tpersonnes</p>
\t\t\t\t\t\t</div>
\t\t\t\t\t</li>
\t\t\t\t\t<li>
\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t<img src=\"#\" alt=\"tick\" class=\"list-icon\">
\t\t\t\t\t\t\t<p class=\"list-text\">Caractéristiques :
\t\t\t\t\t\t\t\t";
        // line 50
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["salle"] ?? null), "caracteristiques", [], "any", false, false, false, 50), "html", null, true);
        yield "</p>
\t\t\t\t\t\t</div>
\t\t\t\t\t</li>
\t\t\t\t\t<li>
\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t<img src=\"#\" alt=\"tick\" class=\"list-icon\">
\t\t\t\t\t\t\t<p class=\"list-text\">Prix :
\t\t\t\t\t\t\t\t";
        // line 57
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["salle"] ?? null), "prix", [], "any", false, false, false, 57), "html", null, true);
        yield "</p>
\t\t\t\t\t\t</div>
\t\t\t\t\t</li>
\t\t\t\t</ul>
\t\t\t\t";
        // line 62
        yield "\t\t\t\t<a href=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("salle_reserver", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["salle"] ?? null), "id", [], "any", false, false, false, 62)]), "html", null, true);
        yield "\" class=\"btn btn-success\">Réserver</a>
\t\t\t</div>
\t\t</div>
\t</section>

\t";
        // line 67
        yield from         $this->loadTemplate("footer/index.html.twig", "salle/detail.html.twig", 67)->unwrap()->yield($context);
        // line 68
        yield "\t";
        yield $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackLinkTags("home");
        yield "
\t";
        // line 69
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
        return "salle/detail.html.twig";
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
        return array (  171 => 69,  166 => 68,  164 => 67,  155 => 62,  148 => 57,  138 => 50,  127 => 42,  118 => 36,  111 => 31,  102 => 28,  99 => 27,  95 => 26,  89 => 23,  79 => 16,  72 => 11,  69 => 10,  65 => 9,  58 => 6,  52 => 4,  48 => 3,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "salle/detail.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/salle/detail.html.twig");
    }
}
