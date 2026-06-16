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

/* @bundles/CoreBundle/Assets/pictograms/intercom.svg */
class __TwigTemplate_cd34bf7df31a556520842fd05fbf432a extends Template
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
        // line 1
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M16.5,25.5c0,0.276-0.224,0.5-0.5,0.5s-0.5-0.224-0.5-0.5S15.724,25,16,25\tC16.276,25,16.5,25.224,16.5,25.5z M16,23c-0.276,0-0.5,0.224-0.5,0.5S15.724,24,16,24c0.276,0,0.5-0.224,0.5-0.5S16.276,23,16,23z M16,27c-0.276,0-0.5,0.224-0.5,0.5S15.724,28,16,28c0.276,0,0.5-0.224,0.5-0.5S16.276,27,16,27z M18,25c-0.276,0-0.5,0.224-0.5,0.5\tS17.724,26,18,26s0.5-0.224,0.5-0.5S18.276,25,18,25z M14,25c-0.276,0-0.5,0.224-0.5,0.5S13.724,26,14,26s0.5-0.224,0.5-0.5\tS14.276,25,14,25z M29,31.36H3c-0.199,0-0.36-0.161-0.36-0.36V1c0-0.199,0.161-0.36,0.36-0.36h26c0.199,0,0.36,0.161,0.36,0.36v30\tC29.36,31.199,29.199,31.36,29,31.36z M3.36,30.64h25.28V1.36H3.36V30.64z M24.5,20.36c-1.025,0-1.86-0.835-1.86-1.86\ts0.835-1.86,1.86-1.86s1.86,0.834,1.86,1.86S25.525,20.36,24.5,20.36z M24.5,17.36c-0.629,0-1.14,0.511-1.14,1.14\ts0.511,1.14,1.14,1.14s1.14-0.511,1.14-1.14S25.129,17.36,24.5,17.36z M12,20.36H6c-0.199,0-0.36-0.161-0.36-0.36v-3\tc0-0.199,0.161-0.36,0.36-0.36h6c0.199,0,0.36,0.161,0.36,0.36v3C12.36,20.199,12.199,20.36,12,20.36z M6.36,19.64h5.28v-2.28H6.36\tV19.64z M26,14.36H6c-0.199,0-0.36-0.161-0.36-0.36V4c0-0.199,0.161-0.36,0.36-0.36h20c0.199,0,0.36,0.161,0.36,0.36v10\tC26.36,14.199,26.199,14.36,26,14.36z M6.36,13.64h19.28V4.36H6.36V13.64z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/intercom.svg";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/intercom.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/intercom.svg");
    }
}
