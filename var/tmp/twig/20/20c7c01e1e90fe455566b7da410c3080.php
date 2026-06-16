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

/* @bundles/LeadBundle/Segment/OperatorOptions.php */
class __TwigTemplate_da9cc4e8bed884df1b2fcc5a3fdda948 extends Template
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

namespace Mautic\\LeadBundle\\Segment;

class OperatorOptions
{
    public const EQUAL_TO              = \x27=\x27;

    public const NOT_EQUAL_TO          = \x27!=\x27;

    public const GREATER_THAN          = \x27gt\x27;

    public const GREATER_THAN_OR_EQUAL = \x27gte\x27;

    public const LESS_THAN             = \x27lt\x27;

    public const LESS_THAN_OR_EQUAL    = \x27lte\x27;

    public const EMPTY                 = \x27empty\x27;

    public const NOT_EMPTY             = \x27!empty\x27;

    public const LIKE                  = \x27like\x27;

    public const NOT_LIKE              = \x27!like\x27;

    public const BETWEEN               = \x27between\x27;

    public const NOT_BETWEEN           = \x27!between\x27;

    /**
     * @deprecated Use OperatorOptions::INCLUDING_ANY
     */
    public const IN                    = \x27in\x27;

    /**
     * @deprecated Use OperatorOptions::EXCLUDING_ANY
     */
    public const NOT_IN                = \x27!in\x27;

    public const INCLUDING_ANY         = \x27in\x27;

    public const EXCLUDING_ANY         = \x27!in\x27;

    public const INCLUDING_ALL         = \x27in_all\x27;

    public const EXCLUDING_ALL         = \x27!in_all\x27;

    public const REGEXP                = \x27regexp\x27;

    public const NOT_REGEXP            = \x27!regexp\x27;

    public const DATE                  = \x27date\x27;

    public const STARTS_WITH           = \x27startsWith\x27;

    public const ENDS_WITH             = \x27endsWith\x27;

    public const CONTAINS              = \x27contains\x27;

    /**
     * @var array<string,array<string,string|bool>>
     */
    private static array \$operatorOptions = [
        self::EQUAL_TO => [
            \x27label\x27       => \x27mautic.lead.list.form.operator.equals\x27,
            \x27expr\x27        => \x27eq\x27,
            \x27negate_expr\x27 => \x27neq\x27,
        ],
        self::NOT_EQUAL_TO => [
            \x27label\x27       => \x27mautic.lead.list.form.operator.notequals\x27,
            \x27expr\x27        => \x27neq\x27,
            \x27negate_expr\x27 => \x27eq\x27,
        ],
        self::GREATER_THAN => [
            \x27label\x27       => \x27mautic.lead.list.form.operator.greaterthan\x27,
            \x27expr\x27        => \x27gt\x27,
            \x27negate_expr\x27 => \x27lt\x27,
        ],
        self::GREATER_THAN_OR_EQUAL => [
            \x27label\x27       => \x27mautic.lead.list.form.operator.greaterthanequals\x27,
            \x27expr\x27        => \x27gte\x27,
            \x27negate_expr\x27 => \x27lt\x27,
        ],
        self::LESS_THAN => [
            \x27label\x27       => \x27mautic.lead.list.form.operator.lessthan\x27,
            \x27expr\x27        => \x27lt\x27,
            \x27negate_expr\x27 => \x27gt\x27,
        ],
        self::LESS_THAN_OR_EQUAL => [
            \x27label\x27       => \x27mautic.lead.list.form.operator.lessthanequals\x27,
            \x27expr\x27        => \x27lte\x27,
            \x27negate_expr\x27 => \x27gt\x27,
        ],
        self::EMPTY => [
            \x27label\x27       => \x27mautic.lead.list.form.operator.isempty\x27,
            \x27expr\x27        => \x27empty\x27, // special case
            \x27negate_expr\x27 => \x27notEmpty\x27,
        ],
        self::NOT_EMPTY => [
            \x27label\x27       => \x27mautic.lead.list.form.operator.isnotempty\x27,
            \x27expr\x27        => \x27notEmpty\x27, // special case
            \x27negate_expr\x27 => \x27empty\x27,
        ],
        self::LIKE => [
            \x27label\x27       => \x27mautic.lead.list.form.operator.islike\x27,
            \x27expr\x27        => \x27like\x27,
            \x27negate_expr\x27 => \x27notLike\x27,
        ],
        self::NOT_LIKE => [
            \x27label\x27       => \x27mautic.lead.list.form.operator.isnotlike\x27,
            \x27expr\x27        => \x27notLike\x27,
            \x27negate_expr\x27 => \x27like\x27,
        ],
        self::BETWEEN => [
            \x27label\x27       => \x27mautic.lead.list.form.operator.between\x27,
            \x27expr\x27        => \x27between\x27, // special case
            \x27negate_expr\x27 => \x27notBetween\x27,
            \x27hide\x27        => true,
        ],
        self::NOT_BETWEEN => [
            \x27label\x27       => \x27mautic.lead.list.form.operator.notbetween\x27,
            \x27expr\x27        => \x27notBetween\x27, // special case
            \x27negate_expr\x27 => \x27between\x27,
            \x27hide\x27        => true,
        ],
        self::INCLUDING_ANY => [
            \x27label\x27       => \x27mautic.lead.list.form.operator.in\x27,
            \x27expr\x27        => \x27in\x27,
            \x27negate_expr\x27 => \x27notIn\x27,
        ],
        self::EXCLUDING_ANY => [
            \x27label\x27       => \x27mautic.lead.list.form.operator.notin\x27,
            \x27expr\x27        => \x27notIn\x27,
            \x27negate_expr\x27 => \x27in\x27,
        ],
        self::INCLUDING_ALL => [
            \x27label\x27       => \x27mautic.lead.list.form.operator.in_all\x27,
            \x27expr\x27        => self::INCLUDING_ALL,
            \x27negate_expr\x27 => self::EXCLUDING_ALL,
        ],
        self::EXCLUDING_ALL => [
            \x27label\x27       => \x27mautic.lead.list.form.operator.notin_all\x27,
            \x27expr\x27        => self::EXCLUDING_ALL,
            \x27negate_expr\x27 => self::INCLUDING_ALL,
        ],
        self::REGEXP => [
            \x27label\x27       => \x27mautic.lead.list.form.operator.regexp\x27,
            \x27expr\x27        => \x27regexp\x27, // special case
            \x27negate_expr\x27 => \x27notRegexp\x27,
        ],
        self::NOT_REGEXP => [
            \x27label\x27       => \x27mautic.lead.list.form.operator.notregexp\x27,
            \x27expr\x27        => \x27notRegexp\x27, // special case
            \x27negate_expr\x27 => \x27regexp\x27,
        ],
        self::DATE => [
            \x27label\x27       => \x27mautic.lead.list.form.operator.date\x27,
            \x27expr\x27        => \x27date\x27, // special case
            \x27negate_expr\x27 => \x27date\x27,
            \x27hide\x27        => true,
        ],
        self::STARTS_WITH => [
            \x27label\x27       => \x27mautic.core.operator.starts.with\x27,
            \x27expr\x27        => \x27startsWith\x27,
            \x27negate_expr\x27 => \x27startsWith\x27,
        ],
        self::ENDS_WITH => [
            \x27label\x27       => \x27mautic.core.operator.ends.with\x27,
            \x27expr\x27        => \x27endsWith\x27,
            \x27negate_expr\x27 => \x27endsWith\x27,
        ],
        self::CONTAINS => [
            \x27label\x27       => \x27mautic.core.operator.contains\x27,
            \x27expr\x27        => \x27contains\x27,
            \x27negate_expr\x27 => \x27contains\x27,
        ],
    ];

    /**
     * @return array<string,array<string,string>>
     */
    public static function getFilterExpressionFunctions()
    {
        return self::\$operatorOptions;
    }

    /**
     * @return array<string,array<string,string>>
     */
    public function getFilterExpressionFunctionsNonStatic()
    {
        return self::\$operatorOptions;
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
        return "@bundles/LeadBundle/Segment/OperatorOptions.php";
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
        return new Source("", "@bundles/LeadBundle/Segment/OperatorOptions.php", "/var/www/html/mautic/app/bundles/LeadBundle/Segment/OperatorOptions.php");
    }
}
