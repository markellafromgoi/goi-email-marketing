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

/* @bundles/FormBundle/Enum/ConditionalFieldEnum.php */
class __TwigTemplate_a5b1d7c93d4d5060571e6ce93944a447 extends Template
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
        yield "<?php

declare(strict_types=1);

namespace Mautic\\FormBundle\\Enum;

class ConditionalFieldEnum
{
    /**
     * @var string[]
     */
    private static array \$conditionalFieldTypes = [\x27select\x27, \x27country\x27, \x27checkboxgrp\x27, \x27radiogrp\x27];

    /**
     * @return string[]
     */
    public static function getConditionalFieldTypes(): array
    {
        return self::\$conditionalFieldTypes;
    }
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/FormBundle/Enum/ConditionalFieldEnum.php";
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
        return new Source("", "@bundles/FormBundle/Enum/ConditionalFieldEnum.php", "/var/www/html/mautic/app/bundles/FormBundle/Enum/ConditionalFieldEnum.php");
    }
}
