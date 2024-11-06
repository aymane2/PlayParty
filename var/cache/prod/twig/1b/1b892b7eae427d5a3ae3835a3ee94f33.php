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

/* salle/recherche.html.twig */
class __TwigTemplate_b6b3ecf677d6bb6ff129688568de69dd extends Template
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
        $this->parent = $this->loadTemplate("base.html.twig", "salle/recherche.html.twig", 1);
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
\t- Recherche
";
        return; yield '';
    }

    // line 8
    public function block_body($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 9
        yield "\t";
        yield from         $this->loadTemplate("header/index.html.twig", "salle/recherche.html.twig", 9)->unwrap()->yield($context);
        // line 10
        yield "
\t<section
\t\tclass=\"special-offers\">
\t\t<!-- Affichage des messages flash -->
\t\t";
        // line 14
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "flashes", ["error"], "method", false, false, false, 14));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 15
            yield "\t\t\t<div class=\"alert alert-danger\">
\t\t\t\t";
            // line 16
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "
\t\t\t</div>
\t\t";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['message'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 19
        yield "
\t\t<!-- Titre de la page -->
\t\t<div class=\"page-header-container\">
\t\t\t<h2 class=\"page-header\">Salles disponibles pour votre recherche</h2>
\t\t</div>

\t\t<!-- Affichage des salles disponibles -->
\t\t<div class=\"row center-lg\">
\t\t\t";
        // line 27
        if ( !Twig\Extension\CoreExtension::testEmpty(($context["sallesDisponibles"] ?? null))) {
            // line 28
            yield "\t\t\t\t";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["sallesDisponibles"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["salle"]) {
                // line 29
                yield "\t\t\t\t\t<div class=\"col image-col right-marg\">
\t\t\t\t\t\t<div
\t\t\t\t\t\t\tclass=\"side-by-side-container\">
\t\t\t\t\t\t\t<!-- Grande image de la salle -->
\t\t\t\t\t\t\t<div class=\"large-image-container\">
\t\t\t\t\t\t\t\t<img src=\"";
                // line 34
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($__internal_compile_0 = CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "photos", [], "any", false, false, false, 34)) && is_array($__internal_compile_0) || $__internal_compile_0 instanceof ArrayAccess ? ($__internal_compile_0[0] ?? null) : null), "html", null, true);
                yield "\" alt=\"Image de la salle\" class=\"large-image\">
\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t<!-- Petites images supplémentaires (jusqu'à 2 autres photos) -->
\t\t\t\t\t\t\t<section class=\"stacked-image-container\">
\t\t\t\t\t\t\t\t";
                // line 39
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "photos", [], "any", false, false, false, 39), 1, 3));
                foreach ($context['_seq'] as $context["_key"] => $context["photo"]) {
                    // line 40
                    yield "\t\t\t\t\t\t\t\t\t<div><img src=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["photo"], "html", null, true);
                    yield "\" alt=\"Salle\" class=\"small-image\"></div>
\t\t\t\t\t\t\t\t";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['photo'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 42
                yield "\t\t\t\t\t\t\t</section>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>

\t\t\t\t\t<!-- Détails de la salle -->
\t\t\t\t\t<div class=\"col\">
\t\t\t\t\t\t<h3>";
                // line 48
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "nom", [], "any", false, false, false, 48), "html", null, true);
                yield "</h3>
\t\t\t\t\t\t<p class=\"offers-sub-title\">";
                // line 49
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "description", [], "any", false, false, false, 49), 0, 150), "html", null, true);
                yield "...</p>
\t\t\t\t\t\t<p>
\t\t\t\t\t\t\t<strong>Capacité :</strong>
\t\t\t\t\t\t\t";
                // line 52
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "capacite", [], "any", false, false, false, 52), "html", null, true);
                yield "
\t\t\t\t\t\t\tpersonnes</p>
\t\t\t\t\t\t<p>
\t\t\t\t\t\t\t<strong>Caractéristiques :</strong>
\t\t\t\t\t\t\t";
                // line 56
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "caracteristiques", [], "any", false, false, false, 56), "html", null, true);
                yield "</p>
\t\t\t\t\t\t<a href=\"";
                // line 57
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_salle", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["salle"], "id", [], "any", false, false, false, 57), "date" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "request", [], "any", false, false, false, 57), "get", ["date"], "method", false, false, false, 57), "heure" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "request", [], "any", false, false, false, 57), "get", ["heure"], "method", false, false, false, 57), "nombrePersonnes" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "request", [], "any", false, false, false, 57), "get", ["capacite"], "method", false, false, false, 57)]), "html", null, true);
                yield "\" class=\"btn btn-fill btn-large centered\">En savoir plus</a>
\t\t\t\t\t</div>
\t\t\t\t";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['salle'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 60
            yield "\t\t\t";
        } else {
            // line 61
            yield "\t\t\t\t<div class=\"col\">
\t\t\t\t\t<p>Aucune salle disponible ne correspond à vos critères de recherche.</p>
\t\t\t\t</div>
\t\t\t";
        }
        // line 65
        yield "\t\t</div>
\t</section>

\t";
        // line 68
        yield from         $this->loadTemplate("footer/index.html.twig", "salle/recherche.html.twig", 68)->unwrap()->yield($context);
        // line 69
        yield "
\t";
        // line 70
        yield $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackLinkTags("home");
        yield "

";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "salle/recherche.html.twig";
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
        return array (  192 => 70,  189 => 69,  187 => 68,  182 => 65,  176 => 61,  173 => 60,  164 => 57,  160 => 56,  153 => 52,  147 => 49,  143 => 48,  135 => 42,  126 => 40,  122 => 39,  114 => 34,  107 => 29,  102 => 28,  100 => 27,  90 => 19,  81 => 16,  78 => 15,  74 => 14,  68 => 10,  65 => 9,  61 => 8,  52 => 4,  48 => 3,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "salle/recherche.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/salle/recherche.html.twig");
    }
}
