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

/* @bundles/DynamicContentBundle/Assets/css/dwc-generator.css */
class __TwigTemplate_42201552f6205f747de10b8216d63c48 extends Template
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
        yield ".dwc--generator-content-input {
    border: none;
    width: 100%;
}

.dwc--generator-toolbar {
    background-color: var(--layer);
    border-radius: var(--border-radius-sm);
}

.dwc--generator-content-editable {
    background-color: var(--layer);
    padding: 3px 14px;
    border-radius: 28px;
}

.dwc--generator-wrapper {
    border-bottom-right-radius: 0;
    border-bottom-left-radius: 0;
}

.dwc--generator-copy {
    border-top-left-radius: 0;
    border-top-right-radius: 0;
}

.dwc--generator-content-code {
    white-space: pre-wrap;
}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/DynamicContentBundle/Assets/css/dwc-generator.css";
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
        return new Source("", "@bundles/DynamicContentBundle/Assets/css/dwc-generator.css", "/var/www/html/mautic/app/bundles/DynamicContentBundle/Assets/css/dwc-generator.css");
    }
}
