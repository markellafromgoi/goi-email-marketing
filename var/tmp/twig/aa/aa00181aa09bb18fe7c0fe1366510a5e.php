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

/* @bundles/CoreBundle/Assets/pictograms/punching-bag--03.svg */
class __TwigTemplate_890c7194b24c8b5baf85e1688e6b4255 extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M19.75,31.181h-7.5\tc-0.888,0-1.61-0.653-1.61-1.456V8.915c0-0.438,0.215-0.832,0.556-1.099l4.444-4.152V0.82h0.72v2.844l4.442,4.151\tc0.342,0.267,0.559,0.661,0.559,1.101v20.81C21.36,30.527,20.638,31.181,19.75,31.181z M11.36,13.18v16.545\tc0,0.398,0.408,0.735,0.89,0.735h7.5c0.482,0,0.89-0.337,0.89-0.735V13.18H11.36z M11.36,12.46h9.28V8.915\tc0-0.167-0.071-0.324-0.191-0.45l-0.002,0.002l-0.096-0.09C20.19,8.255,19.979,8.18,19.75,8.18h-7.5c-0.23,0-0.442,0.077-0.603,0.2\tl-0.088,0.083l-0.002-0.002c-0.123,0.126-0.197,0.285-0.197,0.456C11.36,8.917,11.36,12.46,11.36,12.46z M16.36,7.46h3.008\tL16.36,4.649V7.46z M12.632,7.46h3.008V4.649L12.632,7.46z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/punching-bag--03.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/punching-bag--03.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/punching-bag--03.svg");
    }
}
