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

/* @bundles/DynamicContentBundle/Translations/en_US/validators.ini */
class __TwigTemplate_dc84c823553f3938f9ad1c1c95c2bd15 extends Template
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
        yield "mautic.dynamicContent.name.notblank=\"Please enter a name.\"
mautic.dynamicContent.slot_name.notblank=\"Please enter a slot name.\"
mautic.dynamicContent.filter.options.empty=\"At least one filter is required.\"
mautic.dynamicContent.no_nesting=\"DWC tokens cannot be used within another DWC. Please remove any DWC tokens from the content to proceed.\"
mautic.dynamicContent.slot_name_type=\"All Dynamic Contents with the same slot name must be of the same type.\"
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/DynamicContentBundle/Translations/en_US/validators.ini";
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
        return new Source("", "@bundles/DynamicContentBundle/Translations/en_US/validators.ini", "/var/www/html/mautic/app/bundles/DynamicContentBundle/Translations/en_US/validators.ini");
    }
}
