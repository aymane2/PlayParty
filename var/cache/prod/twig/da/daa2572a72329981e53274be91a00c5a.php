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

/* registration/register.html.twig */
class __TwigTemplate_280289e857ec25ed4e013324fbd87c03 extends Template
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
        $this->parent = $this->loadTemplate("base.html.twig", "registration/register.html.twig", 1);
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
\t- Register
";
        return; yield '';
    }

    // line 8
    public function block_body($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 9
        yield "\t";
        yield from         $this->loadTemplate("header/index.html.twig", "registration/register.html.twig", 9)->unwrap()->yield($context);
        // line 10
        yield "
\t<div class=\"form-body\">
\t\t<div class=\"row\">
\t\t\t<div class=\"form-holder\">
\t\t\t\t<div class=\"form-content\">
\t\t\t\t\t<div class=\"form-items\">
\t\t\t\t\t\t";
        // line 16
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "flashes", ["verify_email_error"], "method", false, false, false, 16));
        foreach ($context['_seq'] as $context["_key"] => $context["flash_error"]) {
            // line 17
            yield "\t\t\t\t\t\t\t<div class=\"alert alert-danger\" role=\"alert\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["flash_error"], "html", null, true);
            yield "</div>
\t\t\t\t\t\t";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['flash_error'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 19
        yield "
\t\t\t\t\t\t<h3>Inscrivez-vous aujourd'hui</h3>
\t\t\t\t\t\t<p>Remplissez les informations ci-dessous.</p>

\t\t\t\t\t\t";
        // line 23
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock(($context["registrationForm"] ?? null), 'form_start', ["attr" => ["class" => "requires-validation", "novalidate" => true]]);
        yield "
\t\t\t\t\t\t";
        // line 25
        yield "\t\t\t\t\t\t<input type=\"hidden\" name=\"_csrf_token\" value=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("register"), "html", null, true);
        yield "\">

\t\t\t\t\t\t<div class=\"col-md-12\">
\t\t\t\t\t\t\t";
        // line 28
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, ($context["registrationForm"] ?? null), "nom", [], "any", false, false, false, 28), 'row', ["attr" => ["placeholder" => "Nom de famille", "class" => "form-control"]]);
        yield "
\t\t\t\t\t\t\t<div class=\"valid-feedback\">Le champ Nom de famille est valide !</div>
\t\t\t\t\t\t\t<div class=\"invalid-feedback\">Le champ Nom de famille ne peut pas être vide !</div>
\t\t\t\t\t\t</div>

\t\t\t\t\t\t<div class=\"col-md-12 mt-3\">
\t\t\t\t\t\t\t";
        // line 34
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, ($context["registrationForm"] ?? null), "prenom", [], "any", false, false, false, 34), 'row', ["attr" => ["placeholder" => "Prénom", "class" => "form-control"]]);
        yield "
\t\t\t\t\t\t\t<div class=\"valid-feedback\">Le champ Prénom est valide !</div>
\t\t\t\t\t\t\t<div class=\"invalid-feedback\">Le champ Prénom ne peut pas être vide !</div>
\t\t\t\t\t\t</div>

\t\t\t\t\t\t<div class=\"col-md-12 mt-3\">
\t\t\t\t\t\t\t";
        // line 40
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, ($context["registrationForm"] ?? null), "email", [], "any", false, false, false, 40), 'row', ["attr" => ["placeholder" => "Adresse e-mail", "class" => "form-control"]]);
        yield "
\t\t\t\t\t\t\t<div class=\"valid-feedback\">Le champ E-mail est valide !</div>
\t\t\t\t\t\t\t<div class=\"invalid-feedback\">Le champ E-mail ne peut pas être vide !</div>
\t\t\t\t\t\t</div>

\t\t\t\t\t\t<div class=\"col-md-12 mt-3\">
\t\t\t\t\t\t\t";
        // line 46
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["registrationForm"] ?? null), "plainPassword", [], "any", false, false, false, 46), "first", [], "any", false, false, false, 46), 'row', ["attr" => ["placeholder" => "Mot de passe", "class" => "form-control"]]);
        yield "
\t\t\t\t\t\t\t<div class=\"valid-feedback\">Le champ Mot de passe est valide !</div>
\t\t\t\t\t\t\t<div class=\"invalid-feedback\">Le champ Mot de passe ne peut pas être vide !</div>
\t\t\t\t\t\t</div>

\t\t\t\t\t\t<div class=\"col-md-12 mt-3\">
\t\t\t\t\t\t\t";
        // line 52
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["registrationForm"] ?? null), "plainPassword", [], "any", false, false, false, 52), "second", [], "any", false, false, false, 52), 'row', ["attr" => ["placeholder" => "Confirmez le mot de passe", "class" => "form-control"]]);
        yield "
\t\t\t\t\t\t\t<div class=\"valid-feedback\">Le champ Confirmation du mot de passe est valide !</div>
\t\t\t\t\t\t\t<div class=\"invalid-feedback\">Le champ Confirmation du mot de passe ne peut pas être vide !</div>
\t\t\t\t\t\t</div>

\t\t\t\t\t\t<div class=\"form-check mt-3\">
\t\t\t\t\t\t\t<input class=\"form-check-input\" type=\"checkbox\" value=\"\" id=\"invalidCheck\" required>
\t\t\t\t\t\t\t<label class=\"form-check-label\" for=\"invalidCheck\">Je confirme que toutes les données sont correctes</label>
\t\t\t\t\t\t\t<div class=\"invalid-feedback\">Veuillez confirmer que toutes les données saisies sont correctes !</div>
\t\t\t\t\t\t</div>

\t\t\t\t\t\t<div class=\"form-button mt-3\">
\t\t\t\t\t\t\t<button id=\"submit\" type=\"submit\" class=\"btn btn-primary\">Register</button>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t";
        // line 66
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock(($context["registrationForm"] ?? null), 'form_end');
        yield "
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</div>

\t";
        // line 73
        yield from         $this->loadTemplate("footer/index.html.twig", "registration/register.html.twig", 73)->unwrap()->yield($context);
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "registration/register.html.twig";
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
        return array (  169 => 73,  159 => 66,  142 => 52,  133 => 46,  124 => 40,  115 => 34,  106 => 28,  99 => 25,  95 => 23,  89 => 19,  80 => 17,  76 => 16,  68 => 10,  65 => 9,  61 => 8,  52 => 4,  48 => 3,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "registration/register.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/registration/register.html.twig");
    }
}
