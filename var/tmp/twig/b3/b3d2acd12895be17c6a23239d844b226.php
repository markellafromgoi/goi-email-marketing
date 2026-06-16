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

/* @bundles/LeadBundle/Event/FieldOperatorsEvent.php */
class __TwigTemplate_d90432944c91f39ef891d23b70957366 extends Template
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

namespace Mautic\\LeadBundle\\Event;

use Symfony\\Contracts\\EventDispatcher\\Event;

/**
 * Event that collects operators for a specific field.
 */
final class FieldOperatorsEvent extends Event
{
    /**
     * \$allOperators example:
     * [
     *      \x27=\x27 => [
     *          \x27label\x27 => \x27equals\x27,
     *          \x27expr\x27 => \x27eq\x27,
     *          \x27negate_expr\x27 => \x27neq\x27,
     *      ],
     *      \x27!=\x27 => [
     *          \x27label\x27 => \x27not equal\x27,
     *          \x27expr\x27 => \x27neq\x27,
     *          \x27negate_expr\x27 => \x27eq\x27,
     *      ],
     *  ];.
     *
     * \$defaultOperators example:
     * [
     *      \x27equals\x27 => \x27=\x27,
     *      \x27not equal\x27 => \x27!=\x27
     * ]
     *
     * @param array<string, string>              \$operators
     * @param array<string,array<string,string>> \$allOperators
     */
    public function __construct(
        private string \$type,
        private string \$field,
        private array \$allOperators,
        private array \$operators,
    ) {
    }

    /**
     * @return array<string,string>
     */
    public function getOperators(): array
    {
        return \$this->operators;
    }

    public function getField(): string
    {
        return \$this->field;
    }

    public function getType(): string
    {
        return \$this->type;
    }

    public function addOperator(string \$operator): void
    {
        if (isset(\$this->allOperators[\$operator])) {
            \$this->operators[\$this->allOperators[\$operator][\x27label\x27]] = \$operator;
        }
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
        return "@bundles/LeadBundle/Event/FieldOperatorsEvent.php";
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
        return new Source("", "@bundles/LeadBundle/Event/FieldOperatorsEvent.php", "/var/www/html/mautic/app/bundles/LeadBundle/Event/FieldOperatorsEvent.php");
    }
}
