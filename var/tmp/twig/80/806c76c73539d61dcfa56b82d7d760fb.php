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

/* @bundles/CoreBundle/Assets/pictograms/ibm--z17--single-frame.svg */
class __TwigTemplate_6ea4682e44364fc89e1f6ca8a30b277c extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M15,28.36c-0.001,0-0.002,0-0.003,0H12.75c-0.591,0-1.11-0.519-1.11-1.11v-4.5\tc0-0.283,0.119-0.549,0.307-0.75c-0.188-0.201-0.307-0.467-0.307-0.75v-2.249c0-0.001,0-0.001,0-0.002V16.75\tc0-0.283,0.119-0.549,0.307-0.75c-0.188-0.201-0.307-0.467-0.307-0.75v-4.5c0-0.283,0.119-0.549,0.307-0.75\tc-0.188-0.201-0.307-0.467-0.307-0.75V7.001c0-0.001,0-0.002,0-0.003V4.75c0-0.591,0.519-1.11,1.11-1.11h2.247\tc0.002,0,0.004,0,0.006,0H20c0.199,0,0.36,0.161,0.36,0.36v24c0,0.199-0.161,0.36-0.36,0.36h-4.997\tC15.002,28.36,15.001,28.36,15,28.36z M18.283,27.64h1.356V4.36h-1.356c0.05,0.123,0.077,0.254,0.077,0.39v4.5\tc0,0.283-0.119,0.549-0.308,0.75c0.188,0.201,0.308,0.467,0.308,0.75v2.249c0,0.001,0,0.002,0,0.003v2.249\tc0,0.283-0.119,0.549-0.308,0.75c0.188,0.201,0.308,0.467,0.308,0.75v4.5c0,0.283-0.119,0.549-0.308,0.75\tc0.188,0.201,0.308,0.467,0.308,0.75V25c0,0.001,0,0.001,0,0.002v2.249C18.36,27.386,18.333,27.518,18.283,27.64z M15.869,27.64\th1.381c0.197,0,0.39-0.192,0.39-0.39v-1.381L15.869,27.64z M12.75,22.36c-0.197,0-0.39,0.192-0.39,0.39v4.5\tc0,0.197,0.193,0.39,0.39,0.39h1.89v-5.28C14.64,22.36,12.75,22.36,12.75,22.36z M15.36,22.869v4.262L17.491,25L15.36,22.869z M15.869,22.36l1.771,1.771V22.75c0-0.197-0.192-0.39-0.39-0.39H15.869z M15.36,21.64h1.89c0.197,0,0.39-0.192,0.39-0.39v-4.5\tc0-0.197-0.192-0.39-0.39-0.39h-1.89V21.64z M12.75,21.64h1.381l-1.771-1.771v1.381C12.36,21.447,12.553,21.64,12.75,21.64z M12.509,19l2.131,2.131v-4.262L12.509,19z M12.75,16.36c-0.197,0-0.39,0.193-0.39,0.39v1.381l1.771-1.771H12.75z M15.869,15.64\th1.381c0.197,0,0.39-0.193,0.39-0.39v-1.381L15.869,15.64z M12.75,15.64h1.89v-5.28h-1.89c-0.197,0-0.39,0.193-0.39,0.39v4.5\tC12.36,15.447,12.553,15.64,12.75,15.64z M15.36,10.869v4.262L17.491,13L15.36,10.869z M15.869,10.36l1.771,1.771V10.75\tc0-0.197-0.192-0.39-0.39-0.39H15.869z M15.36,9.64h1.89c0.197,0,0.39-0.193,0.39-0.39v-4.5c0-0.197-0.192-0.39-0.39-0.39h-1.89\tV9.64z M12.75,9.64h1.381L12.36,7.869V9.25C12.36,9.447,12.553,9.64,12.75,9.64z M12.509,7l2.131,2.131V4.869L12.509,7z M12.75,4.36\tc-0.197,0-0.39,0.193-0.39,0.39v1.381l1.771-1.771H12.75z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/ibm--z17--single-frame.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/ibm--z17--single-frame.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/ibm--z17--single-frame.svg");
    }
}
