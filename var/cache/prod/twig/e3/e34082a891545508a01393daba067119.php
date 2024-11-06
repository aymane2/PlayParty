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

/* reservation/confirmation.html.twig */
class __TwigTemplate_a54a96370ccfacbf904b4b3a4603ee02 extends Template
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
        $this->parent = $this->loadTemplate("base.html.twig", "reservation/confirmation.html.twig", 1);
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
\t\t\t\tConfirmation
";
        return; yield '';
    }

    // line 9
    public function block_body($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 10
        yield "\t";
        yield from         $this->loadTemplate("header/index.html.twig", "reservation/confirmation.html.twig", 10)->unwrap()->yield($context);
        // line 11
        yield "\t<h2>Confirmation de la réservation</h2>

\t<h3>Informations de la salle</h3>
\t<p>
\t\t<strong>Nom de la salle :</strong>
\t\t";
        // line 16
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["salle"] ?? null), "nom", [], "any", false, false, false, 16), "html", null, true);
        yield "</p>
\t<p>
\t\t<strong>Capacité :</strong>
\t\t";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["salle"] ?? null), "capacite", [], "any", false, false, false, 19), "html", null, true);
        yield "
\t\tpersonnes</p>

\t<h3>Informations de la recherche</h3>
\t<p>
\t\t<strong>Date :</strong>
\t\t";
        // line 25
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, ($context["rechercheData"] ?? null), "date", [], "any", false, false, false, 25), "d/m/Y"), "html", null, true);
        yield "</p>
\t<p>
\t\t<strong>Heure de début :</strong>
\t\t";
        // line 28
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, ($context["rechercheData"] ?? null), "startTime", [], "any", false, false, false, 28), "H:i"), "html", null, true);
        yield "</p>
\t<p>
\t\t<strong>Heure de fin :</strong>
\t\t";
        // line 31
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, ($context["rechercheData"] ?? null), "endTime", [], "any", false, false, false, 31), "H:i"), "html", null, true);
        yield "</p>

\t<h3>Prix</h3>
\t<p>
\t\t<strong>Montant à payer :</strong>
\t\t";
        // line 36
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["prix"] ?? null), "html", null, true);
        yield "
\t\t€ (50% du prix total)</p>

\t<a href=\"";
        // line 39
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("process_payment", ["id" => CoreExtension::getAttribute($this->env, $this->source, ($context["salle"] ?? null), "id", [], "any", false, false, false, 39), "reservation_id" => CoreExtension::getAttribute($this->env, $this->source, ($context["reservation"] ?? null), "id", [], "any", false, false, false, 39)]), "html", null, true);
        yield "\" class=\"btn btn-primary\">Confirmer et payer</a>
\t";
        // line 40
        yield from         $this->loadTemplate("footer/index.html.twig", "reservation/confirmation.html.twig", 40)->unwrap()->yield($context);
        // line 41
        yield "
\t";
        // line 42
        yield $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackLinkTags("home");
        yield "
\t";
        // line 43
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
        return "reservation/confirmation.html.twig";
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
        return array (  130 => 43,  126 => 42,  123 => 41,  121 => 40,  117 => 39,  111 => 36,  103 => 31,  97 => 28,  91 => 25,  82 => 19,  76 => 16,  69 => 11,  66 => 10,  62 => 9,  52 => 4,  48 => 3,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "reservation/confirmation.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/reservation/confirmation.html.twig");
    }
}
