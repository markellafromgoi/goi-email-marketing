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

/* @bundles/CoreBundle/Assets/pictograms/user--research-tools.svg */
class __TwigTemplate_af0aad0dccb5b3ff5ae076b067c63635 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M27.5,5c0,0.276-0.224,0.5-0.5,0.5\tc-0.275,0-0.5-0.224-0.5-0.5s0.225-0.5,0.5-0.5C27.276,4.5,27.5,4.724,27.5,5z M29,2.5c-0.275,0-0.5,0.224-0.5,0.5\ts0.225,0.5,0.5,0.5c0.276,0,0.5-0.224,0.5-0.5S29.276,2.5,29,2.5z M25,6.5c-0.275,0-0.5,0.224-0.5,0.5s0.225,0.5,0.5,0.5\tc0.276,0,0.5-0.224,0.5-0.5S25.276,6.5,25,6.5z M7,24.5c-0.275,0-0.5,0.224-0.5,0.5s0.225,0.5,0.5,0.5c0.276,0,0.5-0.224,0.5-0.5\tS7.276,24.5,7,24.5z M5,26.5c-0.275,0-0.5,0.224-0.5,0.5s0.225,0.5,0.5,0.5c0.276,0,0.5-0.224,0.5-0.5S5.276,26.5,5,26.5z M3,28.5\tc-0.275,0-0.5,0.224-0.5,0.5s0.225,0.5,0.5,0.5c0.276,0,0.5-0.224,0.5-0.5S3.276,28.5,3,28.5z M28.745,29.255l-5.679-5.68\tc-1.925,1.799-4.42,2.785-7.066,2.785c-5.712,0-10.36-4.647-10.36-10.36c0-5.712,4.647-10.36,10.36-10.36S26.36,10.287,26.36,16\tc0,2.646-0.986,5.142-2.785,7.066l5.68,5.679L28.745,29.255z M16,6.36c-5.315,0-9.64,4.325-9.64,9.64s4.325,9.64,9.64,9.64\tc2.574,0,4.994-1.003,6.815-2.824S25.64,18.574,25.64,16C25.64,10.685,21.315,6.36,16,6.36z M13,21.36h-2\tc-0.199,0-0.36-0.161-0.36-0.36v-2c0-0.199,0.161-0.36,0.36-0.36h2c0.199,0,0.36,0.161,0.36,0.36v2\tC13.36,21.199,13.199,21.36,13,21.36z M11.36,20.64h1.28v-1.28h-1.28V20.64z M17,17.36h-2c-0.199,0-0.36-0.161-0.36-0.36v-2\tc0-0.199,0.161-0.36,0.36-0.36h2c0.199,0,0.36,0.161,0.36,0.36v2C17.36,17.199,17.199,17.36,17,17.36z M15.36,16.64h1.28v-1.28\th-1.28V16.64z M21,13.36h-2c-0.199,0-0.36-0.161-0.36-0.36v-2c0-0.199,0.161-0.36,0.36-0.36h2c0.199,0,0.36,0.161,0.36,0.36v2\tC21.36,13.199,21.199,13.36,21,13.36z M19.36,12.64h1.279v-1.28H19.36V12.64z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/user--research-tools.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/user--research-tools.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/user--research-tools.svg");
    }
}
