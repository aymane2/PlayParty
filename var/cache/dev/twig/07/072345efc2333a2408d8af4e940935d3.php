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

/* footer/index.html.twig */
class __TwigTemplate_42f6bd37652d4285606b5346d229c93f extends Template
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
            'footer' => [$this, 'block_footer'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "footer/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "footer/index.html.twig"));

        // line 1
        yield from $this->unwrap()->yieldBlock('footer', $context, $blocks);
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_footer(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "footer"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "footer"));

        // line 2
        yield "\t<footer class=\"footer\">
\t\t<div class=\"footer-container\">
\t\t\t<nav class=\"footer-nav\">
\t\t\t\t<div class=\"footer-description\">
\t\t\t\t\t<h3 class=\"footer-description-title\">Play Party</h3>
\t\t\t\t\t<p>Confort et hospitalité sont nos maîtres-mots</p>
\t\t\t\t</div>
\t\t\t\t<div class=\"footer-contact-us\">
\t\t\t\t\t<h3 class=\"footer-description-title\">Nous Contacter</h3>
\t\t\t\t\t<p class=\"footer-description-detail\">
\t\t\t\t\t\t<img src=\"#\" class=\"footer-description-icon\">
\t\t\t\t\t\t<span>23, rue Fola Osibo, Quartier Lekki&nbsp;Phase&nbsp;1</span>
\t\t\t\t\t</p>
\t\t\t\t\t<p class=\"footer-description-detail\">
\t\t\t\t\t\t<img src=\"#\" class=\"footer-description-icon\">
\t\t\t\t\t\t<span>+33 1 23 45 67 89</span>
\t\t\t\t\t</p>
\t\t\t\t\t<p class=\"footer-description-detail\">
\t\t\t\t\t\t<img src=\"#\" class=\"footer-description-icon\">
\t\t\t\t\t\t<span>contact@playparty.com</span>
\t\t\t\t\t</p>
\t\t\t\t</div>
\t\t\t</nav>
\t\t</div>
\t</footer>
\t";
        // line 27
        yield $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackLinkTags("footer");
        yield "
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "footer/index.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  99 => 27,  72 => 2,  49 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% block footer %}
\t<footer class=\"footer\">
\t\t<div class=\"footer-container\">
\t\t\t<nav class=\"footer-nav\">
\t\t\t\t<div class=\"footer-description\">
\t\t\t\t\t<h3 class=\"footer-description-title\">Play Party</h3>
\t\t\t\t\t<p>Confort et hospitalité sont nos maîtres-mots</p>
\t\t\t\t</div>
\t\t\t\t<div class=\"footer-contact-us\">
\t\t\t\t\t<h3 class=\"footer-description-title\">Nous Contacter</h3>
\t\t\t\t\t<p class=\"footer-description-detail\">
\t\t\t\t\t\t<img src=\"#\" class=\"footer-description-icon\">
\t\t\t\t\t\t<span>23, rue Fola Osibo, Quartier Lekki&nbsp;Phase&nbsp;1</span>
\t\t\t\t\t</p>
\t\t\t\t\t<p class=\"footer-description-detail\">
\t\t\t\t\t\t<img src=\"#\" class=\"footer-description-icon\">
\t\t\t\t\t\t<span>+33 1 23 45 67 89</span>
\t\t\t\t\t</p>
\t\t\t\t\t<p class=\"footer-description-detail\">
\t\t\t\t\t\t<img src=\"#\" class=\"footer-description-icon\">
\t\t\t\t\t\t<span>contact@playparty.com</span>
\t\t\t\t\t</p>
\t\t\t\t</div>
\t\t\t</nav>
\t\t</div>
\t</footer>
\t{{ encore_entry_link_tags('footer')}}
{% endblock %}
", "footer/index.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/footer/index.html.twig");
    }
}
