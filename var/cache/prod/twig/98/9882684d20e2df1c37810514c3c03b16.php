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

/* content/index.html.twig */
class __TwigTemplate_41e8b7b8da853e42a1a50a456e7a5e04 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 1
        yield from $this->unwrap()->yieldBlock('content', $context, $blocks);
        return; yield '';
    }

    public function block_content($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 2
        yield "
\t<!-- Enjoy your stay in our hotel -->
\t<div class=\"enjoy-container\">
\t\t<div class=\"enjoy-header\">
\t\t\t<h2 class=\"enjoy-heading\">Enjoy your stay
\t\t\t\t<br>at our hotel</h2>
\t\t\t<hr class=\"horizontal\">
\t\t\t<p>We are more than being a hotel because we are able<br>
\t\t\t\tto combine the quality standard of a hotel with the<br>
\t\t\t\tadvantages of an apartment.</p>
\t\t</div>
\t\t<div class=\"enjoy-services\">
\t\t\t<div class=\"first-col\">
\t\t\t\t<div class=\"upper\">
\t\t\t\t\t<span>
\t\t\t\t\t\t<img src=\"#\" alt=\"clock icon\" class=\"enjoy__clock-icon\">
\t\t\t\t\t</span>
\t\t\t\t\t<h3>24 hours Room Service</h3>
\t\t\t\t\t<p>You have access to 24-hours a day room service at our hotel.</p>
\t\t\t\t</div>
\t\t\t\t<div class=\"lower\">
\t\t\t\t\t<span>
\t\t\t\t\t\t<img src=\"#\" alt=\"fitness icon\" class=\"enjoy__fitness-icon\">
\t\t\t\t\t</span>
\t\t\t\t\t<h3>Fitness and Spa</h3>
\t\t\t\t\t<p>Access to fitness and Spa is part of our hotel package when you make a booking.</p>
\t\t\t\t</div>

\t\t\t</div>
\t\t\t<div class=\"sec-col\">
\t\t\t\t<div class=\"upper\">
\t\t\t\t\t<span>
\t\t\t\t\t\t<img src=\"#\" alt=\"coffee icon\" class=\"enjoy__coffee-icon\">
\t\t\t\t\t</span>
\t\t\t\t\t<h3>Restaurant and Bars</h3>
\t\t\t\t\t<p>You have access to the world state of art restaurants and bars at our hotel</p>
\t\t\t\t</div>
\t\t\t\t<div class=\"lower\">
\t\t\t\t\t<span>
\t\t\t\t\t\t<img src=\"#\" alt=\"wifi icon\" class=\"enjoy__wifi-icon\">
\t\t\t\t\t</span>
\t\t\t\t\t<h3>Free Wi-Fi Access</h3>
\t\t\t\t\t<p>You have access to 24-hours free Wi-Fi services irrespective of any room.</p>
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"third-col cont\">
\t\t\t\t<img src=\"#\" alt=\"video play icon\" class=\"enjoy__play-icon\">
\t\t\t\t<img src=\"#\" alt=\"women in swimming pool\" class=\"third-col-video\">
\t\t\t</div>
\t\t</div>

\t</div>
\t<section
\t\tclass=\"special-offers\">
\t\t<!-- Top Text -->
\t\t<div class=\"page-header-container\">

\t\t\t<h2 class=\"page-header\">Simplicity is the ultimate
\t\t\t\t<br>Watchword</h2>


\t\t</div>
\t\t<div class=\"row center-lg\">
\t\t\t<div class=\"col image-col right-marg\">
\t\t\t\t<img src=\"#\" alt=\"room-image\" class=\"small-image\">
\t\t\t\t<img src=\"#\" alt=\"room-image\" class=\"small-image\">
\t\t\t\t<img src=\"#\" alt=\"room-image\" class=\"small-image img-hide\">
\t\t\t\t<div class=\"side-by-side-container\">
\t\t\t\t\t<div class=\"large-image-container\">
\t\t\t\t\t\t<img src=\"#\" alt=\"room-image-large\" class=\"large-image\">
\t\t\t\t\t</div>
\t\t\t\t\t<section class=\"stacked-image-container\">
\t\t\t\t\t\t<div><img src=\"#\" alt=\"room-image\" class=\"small-image\"></div>
\t\t\t\t\t\t<div><img src=\"#\" alt=\"room-image\" class=\"small-image\"></div>
\t\t\t\t\t</section>
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col\">
\t\t\t\t<p class=\"offers-sub-title\">
\t\t\t\t\tThe fact that we are run by hospitality professionals<br>and equipped with the world best interior designers
\t\t\t\t\t<br>
\t\t\t\t\tis why our rooms and suites are second to none in
\t\t\t\t\t<br>the universe
\t\t\t\t</p>
\t\t\t\t<ul class=\"offers-list\">
\t\t\t\t\t<li>
\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t<img src=\"#\" alt=\"tick\" class=\"list-icon\">
\t\t\t\t\t\t\t<p class=\"list-text\">Standard Room</p>
\t\t\t\t\t\t</div>
\t\t\t\t\t</li>
\t\t\t\t\t<li>
\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t<img src=\"#\" alt=\"tick\" class=\"list-icon\">
\t\t\t\t\t\t\t<p class=\"list-text\">Executive Room</p>
\t\t\t\t\t\t</div>
\t\t\t\t\t</li>
\t\t\t\t\t<li>
\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t<img src=\"#\" alt=\"tick\" class=\"list-icon\">
\t\t\t\t\t\t\t<p class=\"list-text\">King Suite</p>
\t\t\t\t\t\t</div>
\t\t\t\t\t</li>
\t\t\t\t</ul>
\t\t\t\t<a href=\"#\" class=\"btn btn-fill btn-large centered\">Read More</a>
\t\t\t</div>
\t\t</div>
\t</section>

\t<!-- Client Reviews -->
\t<div class=\"review-container\">
\t\t<div class=\"review-header\">
\t\t\t<h2 class=\"review-title\">
\t\t\t\tClient Reviews
\t\t\t</h2>
\t\t\t<hr class=\"horizontal\">
\t\t\t<p class=\"\">We are very proud of the services we offer to our customers.<br>Read every word from our happy customers.</p>
\t\t</div>
\t\t<div class=\"cards-container\">
\t\t\t<div class=\"card\">
\t\t\t\t<img src=\"#\" alt=\"\" class=\"card-avi\">
\t\t\t\t<h2 class=\"card-title\">
\t\t\t\t\tMark Essien
\t\t\t\t</h2>
\t\t\t\t<h3 class=\"card-subtitle\">
\t\t\t\t\tLagos, Nigeria.
\t\t\t\t</h3>
\t\t\t\t<p class=\"card-desc\">Words can't explain the kind of treatment I received from the management of star hotels. They are the best in the country.</p>
\t\t\t</div>
\t\t\t<div class=\"card\">
\t\t\t\t<img src=\"#\" alt=\"\" class=\"card-avi\">
\t\t\t\t<h2 class=\"card-title\">
\t\t\t\t\tSeyi Onifade
\t\t\t\t</h2>
\t\t\t\t<h3 class=\"card-subtitle\">
\t\t\t\t\tLagos, Nigeria.
\t\t\t\t</h3>
\t\t\t\t<p class=\"card-desc\">Star hotels makes you feel the best room quality that makes you feel the comfort of a home.</p>
\t\t\t</div>
\t\t\t<div class=\"card\">
\t\t\t\t<img src=\"#\" alt=\"\" class=\"card-avi\">
\t\t\t\t<h2 class=\"card-title\">
\t\t\t\t\tFayemi David
\t\t\t\t</h2>
\t\t\t\t<h3 class=\"card-subtitle\">
\t\t\t\t\tLagos, Nigeria.
\t\t\t\t</h3>
\t\t\t\t<p class=\"card-desc\">My Family and I are very happy when we lodge into star hotels. They are by far the best in the universe.</p>
\t\t\t</div>


\t\t</div>
\t</div>


\t";
        // line 157
        yield $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackLinkTags("home");
        yield "
\t";
        // line 158
        yield $this->extensions['Symfony\WebpackEncoreBundle\Twig\EntryFilesTwigExtension']->renderWebpackLinkTags("accesibility");
        yield "
\t";
        // line 159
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
        return "content/index.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  212 => 159,  208 => 158,  204 => 157,  47 => 2,  39 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "content/index.html.twig", "/Users/aymane/Desktop/Projet_salle/templates/content/index.html.twig");
    }
}
