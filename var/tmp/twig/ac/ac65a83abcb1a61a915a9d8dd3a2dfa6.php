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

/* @bundles/LeadBundle/EventListener/SegmentOperatorQuerySubscriber.php */
class __TwigTemplate_1ce19bde3f13abc70a1f5b40d35e0888 extends Template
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

namespace Mautic\\LeadBundle\\EventListener;

use Doctrine\\DBAL\\Query\\Expression\\CompositeExpression;
use Doctrine\\ORM\\Query\\Expr;
use Mautic\\LeadBundle\\Event\\SegmentOperatorQueryBuilderEvent;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\LeadBundle\\Segment\\OperatorOptions;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

final class SegmentOperatorQuerySubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            LeadEvents::LIST_FILTERS_OPERATOR_QUERYBUILDER_ON_GENERATE => [
                [\x27onEmptyOperator\x27, 0],
                [\x27onNotEmptyOperator\x27, 0],
                [\x27onNegativeOperators\x27, 0],
                [\x27onMultiselectOperators\x27, 0],
                [\x27onDefaultOperators\x27, 0],
            ],
        ];
    }

    public function onEmptyOperator(SegmentOperatorQueryBuilderEvent \$event): void
    {
        if (!\$event->operatorIsOneOf(\x27empty\x27)) {
            return;
        }

        \$leadsTableAlias = \$event->getLeadsTableAlias();
        \$filter          = \$event->getFilter();
        \$field           = \$leadsTableAlias.\x27.\x27.\$filter->getField();
        \$expr            = \$event->getQueryBuilder()->expr();
        \$parts           = [\$expr->isNull(\$field)];

        if (\$filter->doesColumnSupportEmptyValue()) {
            \$parts[] = \$expr->eq(\$field, \$expr->literal(\x27\x27));
        }

        \$event->addExpression(new CompositeExpression(CompositeExpression::TYPE_OR, \$parts));
        \$event->stopPropagation();
    }

    public function onNotEmptyOperator(SegmentOperatorQueryBuilderEvent \$event): void
    {
        if (!\$event->operatorIsOneOf(\x27notEmpty\x27)) {
            return;
        }

        \$leadsTableAlias = \$event->getLeadsTableAlias();
        \$filter          = \$event->getFilter();
        \$field           = \$leadsTableAlias.\x27.\x27.\$filter->getField();
        \$expr            = \$event->getQueryBuilder()->expr();
        \$parts           = [\$expr->isNotNull(\$field)];

        if (\$filter->doesColumnSupportEmptyValue()) {
            \$parts[] = \$expr->neq(\$field, \$expr->literal(\x27\x27));
        }

        \$event->addExpression(new CompositeExpression(CompositeExpression::TYPE_AND, \$parts));
        \$event->stopPropagation();
    }

    public function onNegativeOperators(SegmentOperatorQueryBuilderEvent \$event): void
    {
        if (!\$event->operatorIsOneOf(
            \x27neq\x27,
            \x27notLike\x27,
            \x27notBetween\x27, // Used only for date with week combination (NOT EQUAL [this week, next week, last week])
            \x27notIn\x27,
            OperatorOptions::EXCLUDING_ALL, // For non-multiselect fields (e.g. select/country), treat as notIn
        )) {
            return;
        }

        // Handle excluding_all for non-multiselect fields (e.g. select/country)
        if (\$event->operatorIsOneOf(OperatorOptions::EXCLUDING_ALL)) {
            \$parameterHolder = \$event->getParameterHolder();

            // For single-select fields, \"excluding all of [A, B, ...]\" with multiple values is always true
            // because a single-select field cannot contain all values simultaneously.
            // If only one value is selected, fall through and treat as notIn.
            if (is_array(\$parameterHolder) && count(\$parameterHolder) > 1) {
                \$event->addExpression(\x271 = 1\x27);
                \$event->stopPropagation();

                return;
            }
        }

        \$leadsTableAlias = \$event->getLeadsTableAlias();

        // Treat EXCLUDING_ALL with a single value as notIn
        \$operator = \$event->operatorIsOneOf(OperatorOptions::EXCLUDING_ALL) ? \x27notIn\x27 : \$event->getFilter()->getOperator();

        \$event->addExpression(
            \$event->getQueryBuilder()->expr()->or(
                \$event->getQueryBuilder()->expr()->isNull(\$leadsTableAlias.\x27.\x27.\$event->getFilter()->getField()),
                \$event->getQueryBuilder()->expr()->{\$operator}(
                    \$leadsTableAlias.\x27.\x27.\$event->getFilter()->getField(),
                    \$event->getParameterHolder()
                )
            )
        );

        \$event->stopPropagation();
    }

    public function onMultiselectOperators(SegmentOperatorQueryBuilderEvent \$event): void
    {
        if (!\$event->operatorIsOneOf(\x27multiselect\x27, \x27!multiselect\x27)) {
            return;
        }

        \$leadsTableAlias = \$event->getLeadsTableAlias();

        \$expressions = [];

        \$queryBuilder = \$event->getQueryBuilder();

        /**
         * Given contact fields REX1, REX2:
         * Including all: and(regexp) function must succeed if both fields are matched: REX1 AND REX2
         * Excluding all: not(and(regexp)) function must succeed if both fields are matched, or the field is NULL: NOT (REX1 AND REX2) OR IS NULL
         * Including any: or(regexp) function must succeed: REX1 OR REX2
         * Excluding any: and(notRegexp) function must succeed, or field is null: (NOT REX1 AND NOT REX2) OR IS NULL
         */
        \$filterArray      = \$event->getFilter()->contactSegmentFilterCrate->getArray();
        \$originalOperator = \$filterArray[\x27operator\x27];
        \$applyIsNull      = in_array(\$originalOperator, [OperatorOptions::EXCLUDING_ALL, OperatorOptions::EXCLUDING_ANY], true);
        \$applyNot         = OperatorOptions::EXCLUDING_ALL === \$originalOperator;

        \$operator = \x27regexp\x27;
        if (OperatorOptions::EXCLUDING_ANY === \$originalOperator) {
            \$operator = \x27notRegexp\x27;
        }

        if (in_array(\$originalOperator, [OperatorOptions::INCLUDING_ALL, OperatorOptions::EXCLUDING_ALL, OperatorOptions::EXCLUDING_ANY], true)) {
            \$filterGlue = \x27and\x27;
        } else {
            \$filterGlue = \x27or\x27;
        }

        foreach (\$event->getParameterHolder() as \$parameter) {
            \$expressions[] = \$queryBuilder->expr()->\$operator(\$leadsTableAlias.\x27.\x27.\$event->getFilter()->getField(), \$parameter);
        }

        if (\$applyIsNull) {
            if (\$applyNot) {
                \$expressions = [\$queryBuilder->expr()->or(
                    (string) new Expr\\Func(\x27NOT\x27, (string) \$queryBuilder->expr()->\$filterGlue(...\$expressions)),
                    \$queryBuilder->expr()->isNull(\$leadsTableAlias.\x27.\x27.\$event->getFilter()->getField()),
                )];
            } else {
                \$expressions = [\$queryBuilder->expr()->or(
                    \$queryBuilder->expr()->\$filterGlue(...\$expressions),
                    \$queryBuilder->expr()->isNull(\$leadsTableAlias.\x27.\x27.\$event->getFilter()->getField()),
                )];
            }
        }

        \$event->addExpression(\$queryBuilder->expr()->\$filterGlue(...\$expressions));
        \$event->stopPropagation();
    }

    public function onDefaultOperators(SegmentOperatorQueryBuilderEvent \$event): void
    {
        if (!\$event->operatorIsOneOf(
            \x27startsWith\x27,
            \x27endsWith\x27,
            \x27gt\x27,
            \x27eq\x27,
            \x27gte\x27,
            \x27like\x27,
            \x27lt\x27,
            \x27lte\x27,
            \x27in\x27,
            \x27between\x27, // Used only for date with week combination (EQUAL [this week, next week, last week])
            \x27regexp\x27,
            \x27notRegexp\x27, // Different behaviour from \x27notLike\x27 because of BC (do not use condition for NULL). Could be changed in Mautic 3.
            OperatorOptions::INCLUDING_ALL, // For non-multiselect fields (e.g. select/country), treat as in
        )) {
            return;
        }

        // Handle including_all for non-multiselect fields (e.g. select/country)
        if (\$event->operatorIsOneOf(OperatorOptions::INCLUDING_ALL)) {
            \$parameterHolder = \$event->getParameterHolder();

            // For single-select fields, \"including all of [A, B, ...]\" with multiple values is always false
            // because a single-select field cannot contain all values simultaneously.
            // If only one value is selected, treat as in.
            if (is_array(\$parameterHolder) && count(\$parameterHolder) > 1) {
                // Always false - no contact can have all values in a single-select field
                \$event->addExpression(\x271 = 0\x27);
                \$event->stopPropagation();

                return;
            }
        }

        \$leadsTableAlias = \$event->getLeadsTableAlias();

        \$operator = \$event->operatorIsOneOf(OperatorOptions::INCLUDING_ALL) ? \x27in\x27 : \$event->getFilter()->getOperator();

        \$event->addExpression(
            \$event->getQueryBuilder()->expr()->{\$operator}(
                \$leadsTableAlias.\x27.\x27.\$event->getFilter()->getField(),
                \$event->getParameterHolder()
            )
        );

        \$event->stopPropagation();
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
        return "@bundles/LeadBundle/EventListener/SegmentOperatorQuerySubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/SegmentOperatorQuerySubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/SegmentOperatorQuerySubscriber.php");
    }
}
