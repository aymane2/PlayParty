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
use Twig\TemplateWrapper;

/* mail/confirmation_reserv.html.twig */
class __TwigTemplate_fb6cf66d7f1df2f75959e66597894bcb extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "mail/confirmation_reserv.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "mail/confirmation_reserv.html.twig"));

        // line 1
        yield "<p>Bonjour";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 1, $this->source); })()), "nom", [], "any", false, false, false, 1), "html", null, true);
        yield ",</p>

<p>Merci pour votre réservation. Voici les détails :</p>

<ul>
\t<li>
\t\t<strong>Salle :</strong>
\t\t";
        // line 8
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["reservation"]) || array_key_exists("reservation", $context) ? $context["reservation"] : (function () { throw new RuntimeError('Variable "reservation" does not exist.', 8, $this->source); })()), "salle", [], "any", false, false, false, 8), "nom", [], "any", false, false, false, 8), "html", null, true);
        yield "</li>
\t<li>
\t\t<strong>Date :</strong>
\t\t";
        // line 11
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["reservation"]) || array_key_exists("reservation", $context) ? $context["reservation"] : (function () { throw new RuntimeError('Variable "reservation" does not exist.', 11, $this->source); })()), "date", [], "any", false, false, false, 11), "d/m/Y"), "html", null, true);
        yield "</li>
\t<li>
\t\t<strong>Heure :</strong>
\t\t";
        // line 14
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["reservation"]) || array_key_exists("reservation", $context) ? $context["reservation"] : (function () { throw new RuntimeError('Variable "reservation" does not exist.', 14, $this->source); })()), "startTime", [], "any", false, false, false, 14), "H:i"), "html", null, true);
        yield "
\t\t-
\t\t";
        // line 16
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["reservation"]) || array_key_exists("reservation", $context) ? $context["reservation"] : (function () { throw new RuntimeError('Variable "reservation" does not exist.', 16, $this->source); })()), "endTime", [], "any", false, false, false, 16), "H:i"), "html", null, true);
        yield "</li>
\t<li>
\t\t<strong>Montant :</strong>
\t\t";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["reservation"]) || array_key_exists("reservation", $context) ? $context["reservation"] : (function () { throw new RuntimeError('Variable "reservation" does not exist.', 19, $this->source); })()), "montant", [], "any", false, false, false, 19), "html", null, true);
        yield "
\t\t€</li>
</ul>

<p>Nous vous remercions pour votre confiance.</p>
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "mail/confirmation_reserv.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  82 => 19,  76 => 16,  71 => 14,  65 => 11,  59 => 8,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<p>Bonjour{{ user.nom }},</p>

<p>Merci pour votre réservation. Voici les détails :</p>

<ul>
\t<li>
\t\t<strong>Salle :</strong>
\t\t{{ reservation.salle.nom }}</li>
\t<li>
\t\t<strong>Date :</strong>
\t\t{{ reservation.date|date('d/m/Y') }}</li>
\t<li>
\t\t<strong>Heure :</strong>
\t\t{{ reservation.startTime|date('H:i') }}
\t\t-
\t\t{{ reservation.endTime|date('H:i') }}</li>
\t<li>
\t\t<strong>Montant :</strong>
\t\t{{ reservation.montant }}
\t\t€</li>
</ul>

<p>Nous vous remercions pour votre confiance.</p>
", "mail/confirmation_reserv.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/mail/confirmation_reserv.html.twig");
    }
}
