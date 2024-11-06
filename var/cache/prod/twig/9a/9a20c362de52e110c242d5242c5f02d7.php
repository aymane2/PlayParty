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

/* slider/index.html.twig */
class __TwigTemplate_f0e207000c9a6437e99b6e2f67a4da02 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
            'slider' => [$this, 'block_slider'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 1
        yield from $this->unwrap()->yieldBlock('slider', $context, $blocks);
        return; yield '';
    }

    public function block_slider($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 2
        yield "\t<div class=\"jumbotron-container\">
\t\t<div class=\"jumbotron-left\">
\t\t\t<h2 class=\"jumbotron-header\">Discover the perfect balance
\t\t\t\t<br>of hospitality, luxury and
\t\t\t\t<br>comfort.</h2>
\t\t\t<p>We are focused on providing clients with the highest level<br>
\t\t\t\tof comfort and excellent affordable rates</p>
\t\t\t<a href=\"";
        // line 9
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_salles");
        yield "\" class=\"btn btn-fill btn-large\">Réserver maintenant</a>
\t\t</div>
\t\t<div class=\"jumbotron-right\">
\t\t\t<div class=\"form-container\">
\t\t\t\t<h3>Trouvez la salle idéale pour votre événement</h3>
\t\t\t\t<p>Indiquez vos critères de recherche ci-dessous :</p>

\t\t\t\t";
        // line 16
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock(($context["form"] ?? null), 'form_start', ["action" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("salle_recherche"), "method" => "POST", "class" => "jumbotron-form"]);
        yield "

\t\t\t\t<div class=\"form-group\">
\t\t\t\t\t<label for=\"";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "date", [], "any", false, false, false, 19), "vars", [], "any", false, false, false, 19), "id", [], "any", false, false, false, 19), "html", null, true);
        yield "\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "date", [], "any", false, false, false, 19), "vars", [], "any", false, false, false, 19), "label", [], "any", false, false, false, 19), "html", null, true);
        yield "</label>
\t\t\t\t\t";
        // line 20
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "date", [], "any", false, false, false, 20), 'widget', ["attr" => ["placeholder" => "Date de réservation", "class" => "form-control"]]);
        yield "
\t\t\t\t</div>

\t\t\t\t<div class=\"form-group\">
\t\t\t\t\t<label for=\"";
        // line 24
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "startTime", [], "any", false, false, false, 24), "vars", [], "any", false, false, false, 24), "id", [], "any", false, false, false, 24), "html", null, true);
        yield "\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "startTime", [], "any", false, false, false, 24), "vars", [], "any", false, false, false, 24), "label", [], "any", false, false, false, 24), "html", null, true);
        yield "</label>
\t\t\t\t\t";
        // line 25
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "startTime", [], "any", false, false, false, 25), 'widget', ["attr" => ["placeholder" => "Heure de début", "class" => "form-control"]]);
        yield "
\t\t\t\t</div>

\t\t\t\t<div class=\"form-group\">
\t\t\t\t\t<label for=\"";
        // line 29
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "endTime", [], "any", false, false, false, 29), "vars", [], "any", false, false, false, 29), "id", [], "any", false, false, false, 29), "html", null, true);
        yield "\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "endTime", [], "any", false, false, false, 29), "vars", [], "any", false, false, false, 29), "label", [], "any", false, false, false, 29), "html", null, true);
        yield "</label>
\t\t\t\t\t";
        // line 30
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "endTime", [], "any", false, false, false, 30), 'widget', ["attr" => ["placeholder" => "Heure de fin", "class" => "form-control"]]);
        yield "
\t\t\t\t</div>

\t\t\t\t<div class=\"form-group\">
\t\t\t\t\t<label for=\"";
        // line 34
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "capacite", [], "any", false, false, false, 34), "vars", [], "any", false, false, false, 34), "id", [], "any", false, false, false, 34), "html", null, true);
        yield "\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "capacite", [], "any", false, false, false, 34), "vars", [], "any", false, false, false, 34), "label", [], "any", false, false, false, 34), "html", null, true);
        yield "</label>
\t\t\t\t\t";
        // line 35
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "capacite", [], "any", false, false, false, 35), 'widget', ["attr" => ["placeholder" => "Capacité", "class" => "form-control", "min" => 1]]);
        yield "
\t\t\t\t</div>
\t\t\t\t<br>
\t\t\t\t<div class=\"form-group\">
\t\t\t\t\t<button type=\"submit\" class=\"btn btn-fill btn-mediu\">Vérifier la disponibilité</button>
\t\t\t\t</div>

\t\t\t\t";
        // line 42
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock(($context["form"] ?? null), 'form_end');
        yield "
\t\t\t</div>
\t\t</div>
\t</div>
\t";
        // line 46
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
        return "slider/index.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  134 => 46,  127 => 42,  117 => 35,  111 => 34,  104 => 30,  98 => 29,  91 => 25,  85 => 24,  78 => 20,  72 => 19,  66 => 16,  56 => 9,  47 => 2,  39 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "slider/index.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/slider/index.html.twig");
    }
}
