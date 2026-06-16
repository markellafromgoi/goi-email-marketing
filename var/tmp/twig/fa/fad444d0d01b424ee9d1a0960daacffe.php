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

/* @bundles/CoreBundle/Assets/pictograms/data--storage.svg */
class __TwigTemplate_7c15a8eb5910246365f0abdb8dd3bbbb extends Template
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
        yield "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 32 32\"><path d=\"M31,31.336H1c-0.186,0-0.336-0.15-0.336-0.336v-5h0.672v4.664h29.328V26h0.672v5\tC31.336,31.186,31.186,31.336,31,31.336z M31,23.336H1c-0.186,0-0.336-0.15-0.336-0.336v-5h0.672v4.664h29.328V18h0.672v5\tC31.336,23.186,31.186,23.336,31,23.336z M31,15.336H1c-0.186,0-0.336-0.15-0.336-0.336v-5h0.672v4.664h29.328V10h0.672v5\tC31.336,15.186,31.186,15.336,31,15.336z M31,7.336H1c-0.186,0-0.336-0.15-0.336-0.336V2h0.672v4.664h29.328V2h0.672v5\tC31.336,7.186,31.186,7.336,31,7.336z\"/></svg>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/pictograms/data--storage.svg";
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
        return new Source("", "@bundles/CoreBundle/Assets/pictograms/data--storage.svg", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/pictograms/data--storage.svg");
    }
}
