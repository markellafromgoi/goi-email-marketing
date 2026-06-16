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

/* @bundles/LeadBundle/Segment/Query/Filter/ComplexRelationValueFilterQueryBuilder.php */
class __TwigTemplate_cd8303592a6d90346a4011f1a97d6c57 extends Template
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

namespace Mautic\\LeadBundle\\Segment\\Query\\Filter;

use Doctrine\\DBAL\\Query\\Expression\\CompositeExpression;
use Mautic\\LeadBundle\\Segment\\ContactSegmentFilter;
use Mautic\\LeadBundle\\Segment\\OperatorOptions;
use Mautic\\LeadBundle\\Segment\\Query\\QueryBuilder;

/**
 * Used to connect foreign tables using third table.
 *
 * Currently only company decorator uses this functionality but it may be used by plugins in the future
 *
 * filter decorator must implement methods:
 *  \$filter->getRelationJoinTable()
 *  \$filter->getRelationJoinTableField()
 *
 * @see \\Mautic\\LeadBundle\\Segment\\Decorator\\CompanyDecorator
 */
class ComplexRelationValueFilterQueryBuilder extends BaseFilterQueryBuilder
{
    public static function getServiceId(): string
    {
        return \x27mautic.lead.query.builder.complex_relation.value\x27;
    }

    /**
     * @throws \\Exception
     */
    public function applyQuery(QueryBuilder \$queryBuilder, ContactSegmentFilter \$filter): QueryBuilder
    {
        \$leadsTableAlias = \$queryBuilder->getTableAlias(MAUTIC_TABLE_PREFIX.\x27leads\x27);
        \$filterOperator  = \$filter->getOperator();

        \$filterParameters = \$filter->getParameterValue();

        if (is_array(\$filterParameters)) {
            \$parameters = [];
            foreach (\$filterParameters as \$filterParameter) {
                \$parameters[] = \$this->generateRandomParameterName();
            }
        } else {
            \$parameters = \$this->generateRandomParameterName();
        }

        \$filterParametersHolder = \$filter->getParameterHolder(\$parameters);

        \$tableAlias = \$queryBuilder->getTableAlias(\$filter->getTable());

        if (!\$tableAlias) {
            \$tableAlias = \$this->generateRandomParameterName();

            \$relTable = \$this->generateRandomParameterName();
            \$queryBuilder->leftJoin(\$leadsTableAlias, \$filter->getRelationJoinTable(), \$relTable, \$relTable.\x27.lead_id = \x27.\$leadsTableAlias.\x27.id\x27);
            \$queryBuilder->leftJoin(\$relTable, \$filter->getTable(), \$tableAlias, \$tableAlias.\x27.id = \x27.\$relTable.\x27.\x27
                .\$filter->getRelationJoinTableField());
        }

        switch (\$filterOperator) {
            case \x27empty\x27:
                \$expression = new CompositeExpression(CompositeExpression::TYPE_OR,
                    [
                        \$queryBuilder->expr()->isNull(\$tableAlias.\x27.\x27.\$filter->getField()),
                        \$queryBuilder->expr()->eq(\$tableAlias.\x27.\x27.\$filter->getField(), \$queryBuilder->expr()->literal(\x27\x27)),
                    ]
                );
                break;
            case \x27notEmpty\x27:
                \$expression = new CompositeExpression(CompositeExpression::TYPE_AND,
                    [
                        \$queryBuilder->expr()->isNotNull(\$tableAlias.\x27.\x27.\$filter->getField()),
                        \$queryBuilder->expr()->neq(\$tableAlias.\x27.\x27.\$filter->getField(), \$queryBuilder->expr()->literal(\x27\x27)),
                    ]
                );

                break;
            case \x27neq\x27:
                \$expression = \$queryBuilder->expr()->or(
                    \$queryBuilder->expr()->isNull(\$tableAlias.\x27.\x27.\$filter->getField()),
                    \$queryBuilder->expr()->\$filterOperator(
                        \$tableAlias.\x27.\x27.\$filter->getField(),
                        \$filterParametersHolder
                    )
                );
                break;
            case \x27startsWith\x27:
            case \x27endsWith\x27:
            case \x27gt\x27:
            case \x27eq\x27:
            case \x27gte\x27:
            case \x27like\x27:
            case \x27lt\x27:
            case \x27lte\x27:
            case \x27in\x27:
            case \x27between\x27:   // Used only for date with week combination (EQUAL [this week, next week, last week])
            case \x27regexp\x27:
            case \x27notRegexp\x27: // Different behaviour from \x27notLike\x27 because of BC (do not use condition for NULL). Could be changed in Mautic 3.
                \$expression = \$queryBuilder->expr()->\$filterOperator(
                    \$tableAlias.\x27.\x27.\$filter->getField(),
                    \$filterParametersHolder
                );
                break;
            case \x27notLike\x27:
            case \x27notBetween\x27: // Used only for date with week combination (NOT EQUAL [this week, next week, last week])
            case \x27notIn\x27:
                \$expression = \$queryBuilder->expr()->or(
                    \$queryBuilder->expr()->\$filterOperator(\$tableAlias.\x27.\x27.\$filter->getField(), \$filterParametersHolder),
                    \$queryBuilder->expr()->isNull(\$tableAlias.\x27.\x27.\$filter->getField())
                );
                break;
            case \x27multiselect\x27:
            case \x27!multiselect\x27:
                /**
                 * Multi-select filter behavior:
                 * - INCLUDING_ALL => AND regexp(...)
                 * - INCLUDING_ANY => OR regexp(...)
                 * - EXCLUDING_ALL => NOT(AND regexp(...)) OR field IS NULL
                 * - EXCLUDING_ANY => AND notRegexp(...) OR field IS NULL
                 */
                \$filterArray      = \$filter->contactSegmentFilterCrate->getArray();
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

                \$expressions = [];
                foreach (\$filterParametersHolder as \$parameter) {
                    \$expressions[] = \$queryBuilder->expr()->\$operator(\$tableAlias.\x27.\x27.\$filter->getField(), \$parameter);
                }

                if (empty(\$expressions)) {
                    \$expression = \$queryBuilder->expr()->and(\$applyIsNull ? \x271 = 1\x27 : \x271 = 0\x27);
                    break;
                }

                if (\$applyIsNull) {
                    if (\$applyNot) {
                        \$expression = \$queryBuilder->expr()->or(
                            \x27NOT(\x27.\$queryBuilder->expr()->\$filterGlue(...\$expressions).\x27)\x27,
                            \$queryBuilder->expr()->isNull(\$tableAlias.\x27.\x27.\$filter->getField())
                        );
                    } else {
                        \$expression = \$queryBuilder->expr()->or(
                            \$queryBuilder->expr()->\$filterGlue(...\$expressions),
                            \$queryBuilder->expr()->isNull(\$tableAlias.\x27.\x27.\$filter->getField())
                        );
                    }
                } else {
                    \$expression = \$queryBuilder->expr()->\$filterGlue(...\$expressions);
                }
                break;
            case OperatorOptions::INCLUDING_ALL:
                // Single-select field can\x27t match all values at once - always false for multiple values.
                if (is_array(\$filterParametersHolder) && count(\$filterParametersHolder) > 1) {
                    \$expression = \$queryBuilder->expr()->and(\x271 = 0\x27);
                    break;
                }
                \$parameter  = is_array(\$filterParametersHolder) ? \$filterParametersHolder[0] : \$filterParametersHolder;
                \$expression = \$queryBuilder->expr()->eq(
                    \$tableAlias.\x27.\x27.\$filter->getField(),
                    \$parameter
                );
                break;
            case OperatorOptions::EXCLUDING_ALL:
                // Single-select field can\x27t hold all values at once - always true for multiple values.
                if (is_array(\$filterParametersHolder) && count(\$filterParametersHolder) > 1) {
                    \$expression = \$queryBuilder->expr()->and(\x271 = 1\x27);
                    break;
                }
                \$parameter  = is_array(\$filterParametersHolder) ? \$filterParametersHolder[0] : \$filterParametersHolder;
                \$expression = \$queryBuilder->expr()->or(
                    \$queryBuilder->expr()->isNull(\$tableAlias.\x27.\x27.\$filter->getField()),
                    \$queryBuilder->expr()->neq(\$tableAlias.\x27.\x27.\$filter->getField(), \$parameter)
                );
                break;
            default:
                throw new \\Exception(\x27Dunno how to handle operator \"\x27.\$filterOperator.\x27\"\x27);
        }

        \$queryBuilder->addLogic(\$expression, \$filter->getGlue());

        \$queryBuilder->setParametersPairs(\$parameters, \$filterParameters);

        return \$queryBuilder;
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
        return "@bundles/LeadBundle/Segment/Query/Filter/ComplexRelationValueFilterQueryBuilder.php";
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
        return new Source("", "@bundles/LeadBundle/Segment/Query/Filter/ComplexRelationValueFilterQueryBuilder.php", "/var/www/html/mautic/app/bundles/LeadBundle/Segment/Query/Filter/ComplexRelationValueFilterQueryBuilder.php");
    }
}
