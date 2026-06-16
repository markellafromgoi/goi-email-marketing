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

/* @bundles/PluginBundle/Assets/css/plugin.css */
class __TwigTemplate_48c1ef73f39656b4e87952db8cc49870 extends Template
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
        yield "/* Social Media */
.symbol-hashtag:before {
    content: \x27#\x27;
}

.shuffle-item.integration {
\twidth: 100px;
}

.integration-disabled img {
    filter: url(\"data:image/svg+xml;utf8,<svg xmlns=\\\x27http://www.w3.org/2000/svg\\\x27><filter id=\\\x27grayscale\\\x27><feColorMatrix type=\\\x27matrix\\\x27 values=\\\x270.3333 0.3333 0.3333 0 0 0.3333 0.3333 0.3333 0 0 0.3333 0.3333 0.3333 0 0 0 0 0 1 0\\\x27/></filter></svg>#grayscale\"); /* Firefox 10+ */
    filter: gray; /* IE6-9 */
    -webkit-filter: grayscale(100%); /* Chrome 19+ & Safari 6+ */
    -webkit-transition: all .6s ease; /* Fade to color for Chrome and Safari */
    -webkit-backface-visibility: hidden; /* Fix for transition flickering */
}

.integration-disabled img:hover {
    filter: url(\"data:image/svg+xml;utf8,<svg xmlns=\\\x27http://www.w3.org/2000/svg\\\x27><filter id=\\\x27grayscale\\\x27><feColorMatrix type=\\\x27matrix\\\x27 values=\\\x271 0 0 0 0, 0 1 0 0 0, 0 0 1 0 0, 0 0 0 1 0\\\x27/></filter></svg>#grayscale\");
    -webkit-filter: grayscale(0%);
}
.field-selector {
    width: 500px;
}
.col-centered{
    margin: 0 auto;
    float: none;
}

.placeholder
{
    position: relative;
}

.placeholder::after
{
    position: absolute;
    right: 3px;
    top: 19px;
    content: attr(data-placeholder);
    pointer-events: none;
    opacity: 0.3;
    font-size: 9px
}

.integration-fields{
    font-size: 12px;
    padding-left: 7px;
}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/PluginBundle/Assets/css/plugin.css";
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
        return new Source("", "@bundles/PluginBundle/Assets/css/plugin.css", "/var/www/html/mautic/app/bundles/PluginBundle/Assets/css/plugin.css");
    }
}
