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

/* components/_header.html.twig */
class __TwigTemplate_31a0bf7d1c4ce85306d4a85af55678bc extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "components/_header.html.twig"));

        // line 1
        yield "
    <header  class=\"bg_mag_cont\">
        <div id=\"menu\"> 
 <!-- <bc> --><div id=\"uMenuDiv1\" class=\"uMenuV\" style=\"position:relative;\"><ul class=\"uMenuRoot\">
<li><div class=\"umn-tl\"><div class=\"umn-tr\"><div class=\"umn-tc\"></div></div></div><div class=\"umn-ml\"><div class=\"umn-mr\"><div class=\"umn-mc\"><div class=\"uMenuItem\"><a href=\"/\" class=\"uMenuItemA\"><span>Главная страница</span></a></div></div></div></div><div class=\"umn-bl\"><div class=\"umn-br\"><div class=\"umn-bc\"><div class=\"umn-footer\"></div></div></div></div></li>
<li><div class=\"umn-tl\"><div class=\"umn-tr\"><div class=\"umn-tc\"></div></div></div><div class=\"umn-ml\"><div class=\"umn-mr\"><div class=\"umn-mc\"><div class=\"uMenuItem\"><a href=\"/forum/30-1494\"><span>Персонал</span></a></div></div></div></div><div class=\"umn-bl\"><div class=\"umn-br\"><div class=\"umn-bc\"><div class=\"umn-footer\"></div></div></div></div></li>
<li><div class=\"umn-tl\"><div class=\"umn-tr\"><div class=\"umn-tc\"></div></div></div><div class=\"umn-ml\"><div class=\"umn-mr\"><div class=\"umn-mc\"><div class=\"uMenuItem\"><a href=\"/forum\"><span>Форум</span></a></div></div></div></div><div class=\"umn-bl\"><div class=\"umn-br\"><div class=\"umn-bc\"><div class=\"umn-footer\"></div></div></div></div></li>
<li><div class=\"umn-tl\"><div class=\"umn-tr\"><div class=\"umn-tc\"></div></div></div><div class=\"umn-ml\"><div class=\"umn-mr\"><div class=\"umn-mc\"><div class=\"uMenuItem\"><a href=\"/index/translation/0-11\"><span>Переводы сайта</span></a></div></div></div></div><div class=\"umn-bl\"><div class=\"umn-br\"><div class=\"umn-bc\"><div class=\"umn-footer\"></div></div></div></div></li>
<li><div class=\"umn-tl\"><div class=\"umn-tr\"><div class=\"umn-tc\"></div></div></div><div class=\"umn-ml\"><div class=\"umn-mr\"><div class=\"umn-mc\"><div class=\"uMenuItem\"><a href=\"/index/scancom/0-19\"><span>Сканы</span></a></div></div></div></div><div class=\"umn-bl\"><div class=\"umn-br\"><div class=\"umn-bc\"><div class=\"umn-footer\"></div></div></div></div></li>
<li><div class=\"umn-tl\"><div class=\"umn-tr\"><div class=\"umn-tc\"></div></div></div><div class=\"umn-ml\"><div class=\"umn-mr\"><div class=\"umn-mc\"><div class=\"uMenuItem\"><a href=\"http://newilluminati.ucoz.ru/forum/\" target=\"_blank\"><span>Сообщество</span></a></div></div></div></div><div class=\"umn-bl\"><div class=\"umn-br\"><div class=\"umn-bc\"><div class=\"umn-footer\"></div></div></div></div></li></ul></div><script>\$(function(){_uBuildMenu('#uMenuDiv1',0,document.location.href+'/','uMenuItemA','uMenuArrow',2500);})</script><!-- </bc> --></div>
<div id=\"logo\">  
    <img src=\"http://web-of-comics.3dn.ru/heads/logo.jpg\" width=\"926\" height=\"280\" alt=\"Web-of-Comics: комиксы на русском\">
</div>
    </header>";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "components/_header.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("
    <header  class=\"bg_mag_cont\">
        <div id=\"menu\"> 
 <!-- <bc> --><div id=\"uMenuDiv1\" class=\"uMenuV\" style=\"position:relative;\"><ul class=\"uMenuRoot\">
<li><div class=\"umn-tl\"><div class=\"umn-tr\"><div class=\"umn-tc\"></div></div></div><div class=\"umn-ml\"><div class=\"umn-mr\"><div class=\"umn-mc\"><div class=\"uMenuItem\"><a href=\"/\" class=\"uMenuItemA\"><span>Главная страница</span></a></div></div></div></div><div class=\"umn-bl\"><div class=\"umn-br\"><div class=\"umn-bc\"><div class=\"umn-footer\"></div></div></div></div></li>
<li><div class=\"umn-tl\"><div class=\"umn-tr\"><div class=\"umn-tc\"></div></div></div><div class=\"umn-ml\"><div class=\"umn-mr\"><div class=\"umn-mc\"><div class=\"uMenuItem\"><a href=\"/forum/30-1494\"><span>Персонал</span></a></div></div></div></div><div class=\"umn-bl\"><div class=\"umn-br\"><div class=\"umn-bc\"><div class=\"umn-footer\"></div></div></div></div></li>
<li><div class=\"umn-tl\"><div class=\"umn-tr\"><div class=\"umn-tc\"></div></div></div><div class=\"umn-ml\"><div class=\"umn-mr\"><div class=\"umn-mc\"><div class=\"uMenuItem\"><a href=\"/forum\"><span>Форум</span></a></div></div></div></div><div class=\"umn-bl\"><div class=\"umn-br\"><div class=\"umn-bc\"><div class=\"umn-footer\"></div></div></div></div></li>
<li><div class=\"umn-tl\"><div class=\"umn-tr\"><div class=\"umn-tc\"></div></div></div><div class=\"umn-ml\"><div class=\"umn-mr\"><div class=\"umn-mc\"><div class=\"uMenuItem\"><a href=\"/index/translation/0-11\"><span>Переводы сайта</span></a></div></div></div></div><div class=\"umn-bl\"><div class=\"umn-br\"><div class=\"umn-bc\"><div class=\"umn-footer\"></div></div></div></div></li>
<li><div class=\"umn-tl\"><div class=\"umn-tr\"><div class=\"umn-tc\"></div></div></div><div class=\"umn-ml\"><div class=\"umn-mr\"><div class=\"umn-mc\"><div class=\"uMenuItem\"><a href=\"/index/scancom/0-19\"><span>Сканы</span></a></div></div></div></div><div class=\"umn-bl\"><div class=\"umn-br\"><div class=\"umn-bc\"><div class=\"umn-footer\"></div></div></div></div></li>
<li><div class=\"umn-tl\"><div class=\"umn-tr\"><div class=\"umn-tc\"></div></div></div><div class=\"umn-ml\"><div class=\"umn-mr\"><div class=\"umn-mc\"><div class=\"uMenuItem\"><a href=\"http://newilluminati.ucoz.ru/forum/\" target=\"_blank\"><span>Сообщество</span></a></div></div></div></div><div class=\"umn-bl\"><div class=\"umn-br\"><div class=\"umn-bc\"><div class=\"umn-footer\"></div></div></div></div></li></ul></div><script>\$(function(){_uBuildMenu('#uMenuDiv1',0,document.location.href+'/','uMenuItemA','uMenuArrow',2500);})</script><!-- </bc> --></div>
<div id=\"logo\">  
    <img src=\"http://web-of-comics.3dn.ru/heads/logo.jpg\" width=\"926\" height=\"280\" alt=\"Web-of-Comics: комиксы на русском\">
</div>
    </header>", "components/_header.html.twig", "/var/www/html/templates/components/_header.html.twig");
    }
}
