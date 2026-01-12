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

/* components/_footer.html.twig */
class __TwigTemplate_7cd90a743eba15df1f3ae367defb9f31 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "components/_footer.html.twig"));

        // line 1
        yield "
<footer>
    <div id=\"bg_mag_foot\">
 <!-- <copy> -->© 2009-2026 Web-of-Comics: комиксы на русском<!-- </copy> -->
 <!-- \"' --><span class=\"pb9qN9j1\"><a href=\"https://www.ucoz.ru/\"><img style=\"width:80px; height:15px;\" src=\"/.s/img/cp/svg/27.svg\" alt=\"\"></a></span> 
</div>
</footer>";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "components/_footer.html.twig";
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
<footer>
    <div id=\"bg_mag_foot\">
 <!-- <copy> -->© 2009-2026 Web-of-Comics: комиксы на русском<!-- </copy> -->
 <!-- \"' --><span class=\"pb9qN9j1\"><a href=\"https://www.ucoz.ru/\"><img style=\"width:80px; height:15px;\" src=\"/.s/img/cp/svg/27.svg\" alt=\"\"></a></span> 
</div>
</footer>", "components/_footer.html.twig", "/var/www/html/templates/components/_footer.html.twig");
    }
}
