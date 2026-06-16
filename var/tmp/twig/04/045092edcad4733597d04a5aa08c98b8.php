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

/* @bundles/LeadBundle/Segment/Decorator/BaseDecorator.php */
class __TwigTemplate_6a7a8ee0ea49b1545da9e7c070fb0ed1 extends Template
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

namespace Mautic\\LeadBundle\\Segment\\Decorator;

use Doctrine\\DBAL\\Query\\Expression\\CompositeExpression;
use Mautic\\LeadBundle\\Entity\\RegexTrait;
use Mautic\\LeadBundle\\Segment\\ContactSegmentFilterCrate;
use Mautic\\LeadBundle\\Segment\\ContactSegmentFilterOperator;
use Mautic\\LeadBundle\\Segment\\Query\\Filter\\BaseFilterQueryBuilder;

class BaseDecorator implements FilterDecoratorInterface
{
    use RegexTrait;

    public function __construct(
        protected ContactSegmentFilterOperator \$contactSegmentFilterOperator,
    ) {
    }

    /**
     * @return string|null
     */
    public function getField(ContactSegmentFilterCrate \$contactSegmentFilterCrate)
    {
        return \$contactSegmentFilterCrate->getField();
    }

    public function getTable(ContactSegmentFilterCrate \$contactSegmentFilterCrate): string
    {
        if (\$contactSegmentFilterCrate->isContactType()) {
            return MAUTIC_TABLE_PREFIX.\x27leads\x27;
        }

        if (\$contactSegmentFilterCrate->isCompanyType()) {
            return MAUTIC_TABLE_PREFIX.\x27companies\x27;
        }

        return \x27\x27;
    }

    /**
     * @return string
     */
    public function getOperator(ContactSegmentFilterCrate \$contactSegmentFilterCrate)
    {
        \$operator = \$this->contactSegmentFilterOperator->fixOperator(\$contactSegmentFilterCrate->getOperator());

        return match (\$operator) {
            \x27startsWith\x27, \x27endsWith\x27, \x27contains\x27 => \x27like\x27,
            default => \$operator,
        };
    }

    public function getQueryType(ContactSegmentFilterCrate \$contactSegmentFilterCrate): string
    {
        return BaseFilterQueryBuilder::getServiceId();
    }

    /**
     * @param array|string \$argument
     *
     * @return array|string
     */
    public function getParameterHolder(ContactSegmentFilterCrate \$contactSegmentFilterCrate, \$argument)
    {
        if (is_array(\$argument)) {
            \$result = [];
            foreach (\$argument as \$arg) {
                \$result[] = \$this->getParameterHolder(\$contactSegmentFilterCrate, \$arg);
            }

            return \$result;
        }

        return \x27:\x27.\$argument;
    }

    /**
     * @return array|bool|float|string|null
     */
    public function getParameterValue(ContactSegmentFilterCrate \$contactSegmentFilterCrate): mixed
    {
        \$filter = \$contactSegmentFilterCrate->getFilter();

        if (\$contactSegmentFilterCrate->filterValueDoNotNeedAdjustment()) {
            return \$filter;
        }

        switch (\$contactSegmentFilterCrate->getOperator()) {
            case \x27in\x27:
            case \x27!in\x27:
                return !is_array(\$filter) ? explode(\x27|\x27, \$filter) : \$filter;
            case \x27like\x27:
            case \x27!like\x27:
                return !str_contains(\$filter, \x27%\x27) ? \x27%\x27.\$filter.\x27%\x27 : \$filter;
            case \x27contains\x27:
                return \x27%\x27.\$filter.\x27%\x27;
            case \x27startsWith\x27:
                return \$filter.\x27%\x27;
            case \x27endsWith\x27:
                return \x27%\x27.\$filter;
            case \x27regexp\x27:
            case \x27!regexp\x27:
                return \$this->prepareRegex(\$filter);
            case \x27multiselect\x27:
            case \x27!multiselect\x27:
                \$filter = (array) \$filter;

                foreach (\$filter as \$key => \$value) {
                    \$filter[\$key] = sprintf(\x27(([|]|^)%s([|]|\$))\x27, preg_quote(\$value, \x27/\x27));
                }

                return \$filter;
        }

        return \$filter;
    }

    public function getAggregateFunc(ContactSegmentFilterCrate \$contactSegmentFilterCrate): bool|string
    {
        return false;
    }

    public function getWhere(ContactSegmentFilterCrate \$contactSegmentFilterCrate): CompositeExpression|string|null
    {
        return null;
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
        return "@bundles/LeadBundle/Segment/Decorator/BaseDecorator.php";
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
        return new Source("", "@bundles/LeadBundle/Segment/Decorator/BaseDecorator.php", "/var/www/html/mautic/app/bundles/LeadBundle/Segment/Decorator/BaseDecorator.php");
    }
}
