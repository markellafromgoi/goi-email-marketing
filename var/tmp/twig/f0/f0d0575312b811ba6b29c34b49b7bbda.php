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

/* @bundles/LeadBundle/Segment/Query/Expression/ExpressionBuilder.php */
class __TwigTemplate_e9ed2fb60a18a4d3587f2b6fc9d0bc12 extends Template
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

namespace Mautic\\LeadBundle\\Segment\\Query\\Expression;

use Doctrine\\DBAL\\Query\\Expression\\ExpressionBuilder as BaseExpressionBuilder;
use Mautic\\LeadBundle\\Segment\\Exception\\SegmentQueryException;

class ExpressionBuilder extends BaseExpressionBuilder
{
    public const REGEXP  = \x27REGEXP\x27;

    public const BETWEEN = \x27BETWEEN\x27;

    /**
     * Creates a between comparison expression.
     *
     * @throws SegmentQueryException
     */
    public function between(\$x, \$arr): string
    {
        if (!is_array(\$arr) || 2 != count(\$arr)) {
            throw new SegmentQueryException(\x27Between expression expects second argument to be an array with exactly two elements\x27);
        }

        return \$x.\x27 \x27.self::BETWEEN.\x27 \x27.\$this->comparison(\$arr[0], \x27AND\x27, \$arr[1]);
    }

    /**
     * Creates a not between comparison expression.
     *
     * First argument is considered the left expression and the second is the right expression.
     * When converted to string, it will generated a <left expr> = <right expr>. Example:
     *
     *     [php]
     *     // u.id = ?
     *     \$expr->eq(\x27u.id\x27, \x27?\x27);
     *
     * @throws SegmentQueryException
     */
    public function notBetween(\$x, \$arr): string
    {
        return \x27NOT \x27.\$this->between(\$x, \$arr);
    }

    /**
     * Creates an equality comparison expression with the given arguments.
     *
     * First argument is considered the left expression and the second is the right expression.
     * When converted to string, it will generated a <left expr> = <right expr>. Example:
     *
     *     [php]
     *     // u.id = ?
     *     \$expr->eq(\x27u.id\x27, \x27?\x27);
     *
     * @param mixed \$x the left expression
     * @param mixed \$y the right expression
     *
     * @return string
     */
    public function regexp(\$x, \$y)
    {
        return \$this->comparison(\$x, self::REGEXP, \$y);
    }

    /**
     * Creates an equality comparison expression with the given arguments.
     *
     * First argument is considered the left expression and the second is the right expression.
     * When converted to string, it will generated a <left expr> = <right expr>. Example:
     *
     *     [php]
     *     // u.id = ?
     *     \$expr->eq(\x27u.id\x27, \x27?\x27);
     *
     * @param mixed \$x the left expression
     * @param mixed \$y the right expression
     */
    public function notRegexp(\$x, \$y): string
    {
        return \x27NOT \x27.\$this->comparison(\$x, self::REGEXP, \$y);
    }

    /**
     * Puts argument into EXISTS mysql function.
     */
    public function exists(\$input): string
    {
        return \$this->func(\x27EXISTS\x27, \$input);
    }

    /**
     * Puts argument into NOT EXISTS mysql function.
     */
    public function notExists(\$input): string
    {
        return \$this->func(\x27NOT EXISTS\x27, \$input);
    }

    /**
     * Creates a functional expression.
     *
     * @param string       \$func any function to be applied on \$x
     * @param mixed        \$x    the left expression
     * @param string|array \$y    the placeholder or the array of values to be used by IN() comparison
     */
    public function func(\$func, \$x, \$y = null): string
    {
        \$functionArguments = func_get_args();
        \$additionArguments = array_splice(\$functionArguments, 2);

        foreach (\$additionArguments as \$k=> \$v) {
            \$additionArguments[\$k] = is_numeric(\$v) && intval(\$v) === \$v ? \$v : \$this->literal(\$v);
        }

        return \$func.\x27(\x27.\$x.(count(\$additionArguments) ? \x27, \x27 : \x27\x27).join(\x27,\x27, \$additionArguments).\x27)\x27;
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
        return "@bundles/LeadBundle/Segment/Query/Expression/ExpressionBuilder.php";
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
        return new Source("", "@bundles/LeadBundle/Segment/Query/Expression/ExpressionBuilder.php", "/var/www/html/mautic/app/bundles/LeadBundle/Segment/Query/Expression/ExpressionBuilder.php");
    }
}
