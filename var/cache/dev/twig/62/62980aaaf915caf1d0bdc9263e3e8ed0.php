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

/* content/index.html.twig */
class __TwigTemplate_68645888d355ac52493d2a3b039a1c80 extends Template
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
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "content/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "content/index.html.twig"));

        // line 1
        yield from $this->unwrap()->yieldBlock('content', $context, $blocks);
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        // line 2
        yield "
\t<!-- Trouvez la salle idéale pour vos événements -->
\t<div class=\"enjoy-container\">
\t\t<div class=\"enjoy-header\">
\t\t\t<h2 class=\"enjoy-heading\">Profitez d'un cadre unique
\t\t\t\t<br>pour vos événements</h2>
\t\t\t<hr class=\"horizontal\">
\t\t\t<p>Nous offrons un cadre parfait combinant élégance et confort,
\t\t\t\t<br>idéal pour des événements de tout type et de toute taille.</p>
\t\t</div>
\t\t<div class=\"enjoy-services\">
\t\t\t<div class=\"first-col\">
\t\t\t\t<div class=\"upper\">
\t\t\t\t\t<span>
\t\t\t\t\t\t<img src=\"#\" alt=\"icône de disponibilité\" class=\"enjoy__clock-icon\">
\t\t\t\t\t</span>
\t\t\t\t\t<h3>Disponibilité 24h/24</h3>
\t\t\t\t\t<p>Réservez en toute flexibilité avec un service disponible 24h/24 pour répondre à vos besoins.</p>
\t\t\t\t</div>
\t\t\t\t<div class=\"lower\">
\t\t\t\t\t<span>
\t\t\t\t\t\t<img src=\"#\" alt=\"icône de bien-être\" class=\"enjoy__fitness-icon\">
\t\t\t\t\t</span>
\t\t\t\t\t<h3>Espaces de Bien-être</h3>
\t\t\t\t\t<p>Accédez à des installations de bien-être pour détendre vos invités lors de vos événements.</p>
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"sec-col\">
\t\t\t\t<div class=\"upper\">
\t\t\t\t\t<span>
\t\t\t\t\t\t<img src=\"#\" alt=\"icône de restauration\" class=\"enjoy__coffee-icon\">
\t\t\t\t\t</span>
\t\t\t\t\t<h3>Service de Restauration</h3>
\t\t\t\t\t<p>Découvrez une sélection de menus et services adaptés pour vos réceptions et événements.</p>
\t\t\t\t</div>
\t\t\t\t<div class=\"lower\">
\t\t\t\t\t<span>
\t\t\t\t\t\t<img src=\"#\" alt=\"icône Wi-Fi\" class=\"enjoy__wifi-icon\">
\t\t\t\t\t</span>
\t\t\t\t\t<h3>Accès Wi-Fi Gratuit</h3>
\t\t\t\t\t<p>Profitez d'une connexion Wi-Fi gratuite et rapide pour vous et vos invités.</p>
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"third-col cont\">
\t\t\t\t<img src=\"#\" alt=\"icône vidéo\" class=\"enjoy__play-icon\">
\t\t\t\t<img src=\"#\" alt=\"femme dans une piscine\" class=\"third-col-video\">
\t\t\t</div>
\t\t</div>
\t</div>

\t<section
\t\tclass=\"special-offers\">
\t\t<!-- Texte principal -->
\t\t<div class=\"page-header-container\">
\t\t\t<h2 class=\"page-header\">L’élégance en toute simplicité</h2>
\t\t</div>
\t\t<div class=\"row center-lg\">
\t\t\t<div class=\"col image-col right-marg\">
\t\t\t\t<img src=\"#\" alt=\"image de salle\" class=\"small-image\">
\t\t\t\t<img src=\"#\" alt=\"image de salle\" class=\"small-image\">
\t\t\t\t<img src=\"#\" alt=\"image de salle\" class=\"small-image img-hide\">
\t\t\t\t<div class=\"side-by-side-container\">
\t\t\t\t\t<div class=\"large-image-container\">
\t\t\t\t\t\t<img src=\"#\" alt=\"grande image de salle\" class=\"large-image\">
\t\t\t\t\t</div>
\t\t\t\t\t<section class=\"stacked-image-container\">
\t\t\t\t\t\t<div><img src=\"#\" alt=\"image de salle\" class=\"small-image\"></div>
\t\t\t\t\t\t<div><img src=\"#\" alt=\"image de salle\" class=\"small-image\"></div>
\t\t\t\t\t</section>
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col\">
\t\t\t\t<p class=\"offers-sub-title\">
\t\t\t\t\tNos salles sont conçues par des experts en aménagement et<br>
\t\t\t\t\toffrent un cadre unique pour des événements inoubliables.
\t\t\t\t</p>
\t\t\t\t<ul class=\"offers-list\">
\t\t\t\t\t<li>
\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t<img src=\"#\" alt=\"icône de validation\" class=\"list-icon\">
\t\t\t\t\t\t\t<p class=\"list-text\">Salle Standard</p>
\t\t\t\t\t\t</div>
\t\t\t\t\t</li>
\t\t\t\t\t<li>
\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t<img src=\"#\" alt=\"icône de validation\" class=\"list-icon\">
\t\t\t\t\t\t\t<p class=\"list-text\">Salle Executive</p>
\t\t\t\t\t\t</div>
\t\t\t\t\t</li>
\t\t\t\t\t<li>
\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t<img src=\"#\" alt=\"icône de validation\" class=\"list-icon\">
\t\t\t\t\t\t\t<p class=\"list-text\">Suite Prestige</p>
\t\t\t\t\t\t</div>
\t\t\t\t\t</li>
\t\t\t\t</ul>
\t\t\t\t<a href=\"#\" class=\"btn btn-fill btn-large centered\">En savoir plus</a>
\t\t\t</div>
\t\t</div>
\t</section>

\t<!-- Avis des clients -->
\t<div class=\"review-container\">
\t\t<div class=\"review-header\">
\t\t\t<h2 class=\"review-title\">
\t\t\t\tAvis des clients
\t\t\t</h2>
\t\t\t<hr class=\"horizontal\">
\t\t\t<p>Nous sommes fiers des retours positifs de nos clients.<br>
\t\t\t\tDécouvrez leurs expériences chez nous.</p>
\t\t</div>
\t\t<div class=\"cards-container\">
\t\t\t<div class=\"card\">
\t\t\t\t<img src=\"#\" alt=\"\" class=\"card-avi\">
\t\t\t\t<h2 class=\"card-title\">Paul Dupont</h2>
\t\t\t\t<h3 class=\"card-subtitle\">Paris, France</h3>
\t\t\t\t<p class=\"card-desc\">Une équipe formidable et un cadre parfait pour notre séminaire. Un service irréprochable !</p>
\t\t\t</div>
\t\t\t<div class=\"card\">
\t\t\t\t<img src=\"#\" alt=\"\" class=\"card-avi\">
\t\t\t\t<h2 class=\"card-title\">Sophie Martin</h2>
\t\t\t\t<h3 class=\"card-subtitle\">Lyon, France</h3>
\t\t\t\t<p class=\"card-desc\">L'endroit idéal pour organiser des événements professionnels. Nos invités ont adoré !</p>
\t\t\t</div>
\t\t\t<div class=\"card\">
\t\t\t\t<img src=\"#\" alt=\"\" class=\"card-avi\">
\t\t\t\t<h2 class=\"card-title\">Alex Lefevre</h2>
\t\t\t\t<h3 class=\"card-subtitle\">Marseille, France</h3>
\t\t\t\t<p class=\"card-desc\">Cadre splendide et service haut de gamme. À recommander pour tous types d'événements !</p>
\t\t\t</div>
\t\t</div>
\t</div>

\t";
        // line 135
        yield $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackLinkTags("home");
        yield "
\t";
        // line 136
        yield $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackLinkTags("accesibility");
        yield "
\t";
        // line 137
        yield $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackScriptTags("homejs");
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
        return "content/index.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  215 => 137,  211 => 136,  207 => 135,  72 => 2,  49 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% block content %}

\t<!-- Trouvez la salle idéale pour vos événements -->
\t<div class=\"enjoy-container\">
\t\t<div class=\"enjoy-header\">
\t\t\t<h2 class=\"enjoy-heading\">Profitez d'un cadre unique
\t\t\t\t<br>pour vos événements</h2>
\t\t\t<hr class=\"horizontal\">
\t\t\t<p>Nous offrons un cadre parfait combinant élégance et confort,
\t\t\t\t<br>idéal pour des événements de tout type et de toute taille.</p>
\t\t</div>
\t\t<div class=\"enjoy-services\">
\t\t\t<div class=\"first-col\">
\t\t\t\t<div class=\"upper\">
\t\t\t\t\t<span>
\t\t\t\t\t\t<img src=\"#\" alt=\"icône de disponibilité\" class=\"enjoy__clock-icon\">
\t\t\t\t\t</span>
\t\t\t\t\t<h3>Disponibilité 24h/24</h3>
\t\t\t\t\t<p>Réservez en toute flexibilité avec un service disponible 24h/24 pour répondre à vos besoins.</p>
\t\t\t\t</div>
\t\t\t\t<div class=\"lower\">
\t\t\t\t\t<span>
\t\t\t\t\t\t<img src=\"#\" alt=\"icône de bien-être\" class=\"enjoy__fitness-icon\">
\t\t\t\t\t</span>
\t\t\t\t\t<h3>Espaces de Bien-être</h3>
\t\t\t\t\t<p>Accédez à des installations de bien-être pour détendre vos invités lors de vos événements.</p>
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"sec-col\">
\t\t\t\t<div class=\"upper\">
\t\t\t\t\t<span>
\t\t\t\t\t\t<img src=\"#\" alt=\"icône de restauration\" class=\"enjoy__coffee-icon\">
\t\t\t\t\t</span>
\t\t\t\t\t<h3>Service de Restauration</h3>
\t\t\t\t\t<p>Découvrez une sélection de menus et services adaptés pour vos réceptions et événements.</p>
\t\t\t\t</div>
\t\t\t\t<div class=\"lower\">
\t\t\t\t\t<span>
\t\t\t\t\t\t<img src=\"#\" alt=\"icône Wi-Fi\" class=\"enjoy__wifi-icon\">
\t\t\t\t\t</span>
\t\t\t\t\t<h3>Accès Wi-Fi Gratuit</h3>
\t\t\t\t\t<p>Profitez d'une connexion Wi-Fi gratuite et rapide pour vous et vos invités.</p>
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"third-col cont\">
\t\t\t\t<img src=\"#\" alt=\"icône vidéo\" class=\"enjoy__play-icon\">
\t\t\t\t<img src=\"#\" alt=\"femme dans une piscine\" class=\"third-col-video\">
\t\t\t</div>
\t\t</div>
\t</div>

\t<section
\t\tclass=\"special-offers\">
\t\t<!-- Texte principal -->
\t\t<div class=\"page-header-container\">
\t\t\t<h2 class=\"page-header\">L’élégance en toute simplicité</h2>
\t\t</div>
\t\t<div class=\"row center-lg\">
\t\t\t<div class=\"col image-col right-marg\">
\t\t\t\t<img src=\"#\" alt=\"image de salle\" class=\"small-image\">
\t\t\t\t<img src=\"#\" alt=\"image de salle\" class=\"small-image\">
\t\t\t\t<img src=\"#\" alt=\"image de salle\" class=\"small-image img-hide\">
\t\t\t\t<div class=\"side-by-side-container\">
\t\t\t\t\t<div class=\"large-image-container\">
\t\t\t\t\t\t<img src=\"#\" alt=\"grande image de salle\" class=\"large-image\">
\t\t\t\t\t</div>
\t\t\t\t\t<section class=\"stacked-image-container\">
\t\t\t\t\t\t<div><img src=\"#\" alt=\"image de salle\" class=\"small-image\"></div>
\t\t\t\t\t\t<div><img src=\"#\" alt=\"image de salle\" class=\"small-image\"></div>
\t\t\t\t\t</section>
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col\">
\t\t\t\t<p class=\"offers-sub-title\">
\t\t\t\t\tNos salles sont conçues par des experts en aménagement et<br>
\t\t\t\t\toffrent un cadre unique pour des événements inoubliables.
\t\t\t\t</p>
\t\t\t\t<ul class=\"offers-list\">
\t\t\t\t\t<li>
\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t<img src=\"#\" alt=\"icône de validation\" class=\"list-icon\">
\t\t\t\t\t\t\t<p class=\"list-text\">Salle Standard</p>
\t\t\t\t\t\t</div>
\t\t\t\t\t</li>
\t\t\t\t\t<li>
\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t<img src=\"#\" alt=\"icône de validation\" class=\"list-icon\">
\t\t\t\t\t\t\t<p class=\"list-text\">Salle Executive</p>
\t\t\t\t\t\t</div>
\t\t\t\t\t</li>
\t\t\t\t\t<li>
\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t<img src=\"#\" alt=\"icône de validation\" class=\"list-icon\">
\t\t\t\t\t\t\t<p class=\"list-text\">Suite Prestige</p>
\t\t\t\t\t\t</div>
\t\t\t\t\t</li>
\t\t\t\t</ul>
\t\t\t\t<a href=\"#\" class=\"btn btn-fill btn-large centered\">En savoir plus</a>
\t\t\t</div>
\t\t</div>
\t</section>

\t<!-- Avis des clients -->
\t<div class=\"review-container\">
\t\t<div class=\"review-header\">
\t\t\t<h2 class=\"review-title\">
\t\t\t\tAvis des clients
\t\t\t</h2>
\t\t\t<hr class=\"horizontal\">
\t\t\t<p>Nous sommes fiers des retours positifs de nos clients.<br>
\t\t\t\tDécouvrez leurs expériences chez nous.</p>
\t\t</div>
\t\t<div class=\"cards-container\">
\t\t\t<div class=\"card\">
\t\t\t\t<img src=\"#\" alt=\"\" class=\"card-avi\">
\t\t\t\t<h2 class=\"card-title\">Paul Dupont</h2>
\t\t\t\t<h3 class=\"card-subtitle\">Paris, France</h3>
\t\t\t\t<p class=\"card-desc\">Une équipe formidable et un cadre parfait pour notre séminaire. Un service irréprochable !</p>
\t\t\t</div>
\t\t\t<div class=\"card\">
\t\t\t\t<img src=\"#\" alt=\"\" class=\"card-avi\">
\t\t\t\t<h2 class=\"card-title\">Sophie Martin</h2>
\t\t\t\t<h3 class=\"card-subtitle\">Lyon, France</h3>
\t\t\t\t<p class=\"card-desc\">L'endroit idéal pour organiser des événements professionnels. Nos invités ont adoré !</p>
\t\t\t</div>
\t\t\t<div class=\"card\">
\t\t\t\t<img src=\"#\" alt=\"\" class=\"card-avi\">
\t\t\t\t<h2 class=\"card-title\">Alex Lefevre</h2>
\t\t\t\t<h3 class=\"card-subtitle\">Marseille, France</h3>
\t\t\t\t<p class=\"card-desc\">Cadre splendide et service haut de gamme. À recommander pour tous types d'événements !</p>
\t\t\t</div>
\t\t</div>
\t</div>

\t{{ encore_entry_link_tags('home')}}
\t{{ encore_entry_link_tags('accesibility')}}
\t{{ encore_entry_script_tags('homejs')}}

{% endblock %}
", "content/index.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/content/index.html.twig");
    }
}
