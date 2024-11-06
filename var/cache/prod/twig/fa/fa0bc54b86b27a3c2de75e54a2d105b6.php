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

/* salle/list.html.twig */
class __TwigTemplate_a9be5bc516816b49db1cad44856b56a1 extends Template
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
        $this->parent = $this->loadTemplate("base.html.twig", "salle/list.html.twig", 1);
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
        yield "\t";
        yield from         $this->loadTemplate("header/index.html.twig", "salle/list.html.twig", 9)->unwrap()->yield($context);
        // line 10
        yield "
\t<section
\t\tclass=\"special-offers\">
\t\t<!-- Titre de la page -->
\t\t<div class=\"page-header-container\">
\t\t\t<h2 class=\"page-header\">Liste des Salles Disponibles</h2>
\t\t</div>

\t\t<div class=\"row center-lg\">
\t\t\t";
        // line 19
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["salles"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["salle"]) {
            // line 20
            yield "\t\t\t\t<div class=\"col image-col right-marg\">
\t\t\t\t\t<div class=\"side-by-side-container\">
\t\t\t\t\t\t<div class=\"large-image-container\">
\t\t\t\t\t\t\t<img src=\"";
            // line 23
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($__internal_compile_0 = CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "photos", [], "any", false, false, false, 23)) && is_array($__internal_compile_0) || $__internal_compile_0 instanceof ArrayAccess ? ($__internal_compile_0[0] ?? null) : null), "html", null, true);
            yield "\" alt=\"Image de la salle\" class=\"large-image\">
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<section class=\"stacked-image-container\">
\t\t\t\t\t\t\t";
            // line 26
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "photos", [], "any", false, false, false, 26), 1, 3));
            foreach ($context['_seq'] as $context["_key"] => $context["photo"]) {
                // line 27
                yield "\t\t\t\t\t\t\t\t<div><img src=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["photo"], "html", null, true);
                yield "\" alt=\"Salle\" class=\"small-image\"></div>
\t\t\t\t\t\t\t";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['photo'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 29
            yield "\t\t\t\t\t\t</section>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t\t<div class=\"col\">
\t\t\t\t\t<h3>";
            // line 33
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "nom", [], "any", false, false, false, 33), "html", null, true);
            yield "</h3>
\t\t\t\t\t<p class=\"offers-sub-title\">";
            // line 34
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "description", [], "any", false, false, false, 34), 0, 150), "html", null, true);
            yield "...</p>
\t\t\t\t\t<a href=\"";
            // line 35
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_salle", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "id", [], "any", false, false, false, 35)]), "html", null, true);
            yield "\" class=\"btn btn-fill btn-large centered\">En savoir plus</a>
\t\t\t\t</div>
\t\t\t";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['salle'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 38
        yield "\t\t</div>
\t</section>

\t";
        // line 41
        yield from         $this->loadTemplate("footer/index.html.twig", "salle/list.html.twig", 41)->unwrap()->yield($context);
        // line 42
        yield "
\t";
        // line 43
        yield $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackLinkTags("home");
        yield "
\t";
        // line 44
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
        return "salle/list.html.twig";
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
        return array (  144 => 44,  140 => 43,  137 => 42,  135 => 41,  130 => 38,  121 => 35,  117 => 34,  113 => 33,  107 => 29,  98 => 27,  94 => 26,  88 => 23,  83 => 20,  79 => 19,  68 => 10,  65 => 9,  61 => 8,  52 => 4,  48 => 3,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "salle/list.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/salle/list.html.twig");
    }
}
