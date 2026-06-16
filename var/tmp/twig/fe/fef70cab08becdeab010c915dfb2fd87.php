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

/* @bundles/LeadBundle/Segment/Query/Filter/ForeignValueFilterQueryBuilder.php */
class __TwigTemplate_fed418e5faf5394d0172724b52019680 extends Template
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

use Mautic\\LeadBundle\\Segment\\ContactSegmentFilter;
use Mautic\\LeadBundle\\Segment\\OperatorOptions;
use Mautic\\LeadBundle\\Segment\\Query\\LeadBatchLimiterTrait;
use Mautic\\LeadBundle\\Segment\\Query\\QueryBuilder;

class ForeignValueFilterQueryBuilder extends BaseFilterQueryBuilder
{
    use LeadBatchLimiterTrait;

    public static function getServiceId(): string
    {
        return \x27mautic.lead.query.builder.foreign.value\x27;
    }

    public function applyQuery(QueryBuilder \$queryBuilder, ContactSegmentFilter \$filter): QueryBuilder
    {
        \$leadsTableAlias  = \$queryBuilder->getTableAlias(MAUTIC_TABLE_PREFIX.\x27leads\x27);
        \$filterOperator   = \$filter->getOperator();
        \$batchLimiters    = \$filter->getBatchLimiters();
        \$filterParameters = \$filter->getParameterValue();

        // allow use of `contact_id` column instead of deprecated `lead_id`
        \$foreignContactColumn = \$filter->getForeignContactColumn();

        if (is_array(\$filterParameters)) {
            \$parameters = [];
            foreach (\$filterParameters as \$filterParameter) {
                \$parameters[] = \$this->generateRandomParameterName();
            }
        } else {
            \$parameters = \$this->generateRandomParameterName();
        }

        \$filterParametersHolder = \$filter->getParameterHolder(\$parameters);

        \$tableAlias = \$this->generateRandomParameterName();

        \$subQueryBuilder = \$queryBuilder->createQueryBuilder();

        if (!is_null(\$filter->getWhere())) {
            \$subQueryBuilder->andWhere(str_replace(str_replace(MAUTIC_TABLE_PREFIX, \x27\x27, \$filter->getTable()).\x27.\x27, \$tableAlias.\x27.\x27, \$filter->getWhere()));
        }

        switch (\$filterOperator) {
            case \x27empty\x27:
                \$subQueryBuilder->select(\$tableAlias.\x27.\x27.\$foreignContactColumn)->from(\$filter->getTable(), \$tableAlias);
                \$queryBuilder->addLogic(\$queryBuilder->expr()->notIn(\$leadsTableAlias.\x27.id\x27, \$subQueryBuilder->getSQL()), \$filter->getGlue());
                break;
            case \x27notEmpty\x27:
                \$subQueryBuilder->select(\$tableAlias.\x27.\x27.\$foreignContactColumn)->from(\$filter->getTable(), \$tableAlias);

                \$this->addLeadAndMinMaxLimiters(\$subQueryBuilder, \$batchLimiters, str_replace(MAUTIC_TABLE_PREFIX, \x27\x27, \$filter->getTable()), \$foreignContactColumn);

                \$queryBuilder->addLogic(
                    \$queryBuilder->expr()->in(\$leadsTableAlias.\x27.id\x27, \$subQueryBuilder->getSQL()),
                    \$filter->getGlue()
                );
                break;
            case \x27notIn\x27:
                \$subQueryBuilder
                    ->select(\x27NULL\x27)->from(\$filter->getTable(), \$tableAlias)
                    ->andWhere(\$tableAlias.\x27.\x27.\$foreignContactColumn.\x27 = \x27.\$leadsTableAlias.\x27.id\x27);

                // The use of NOT EXISTS here requires the use of IN instead of NOT IN to prevent a \"double negative.\"
                // We are not using EXISTS...NOT IN because it results in including everyone who has at least one entry that doesn\x27t
                // match the criteria. For example, with tags, if the contact has the tag in the filter but also another tag, they\x27ll
                // be included in the results which is not what we want.
                \$expression = \$subQueryBuilder->expr()->in(
                    \$tableAlias.\x27.\x27.\$filter->getField(),
                    \$filterParametersHolder
                );

                \$subQueryBuilder->andWhere(\$expression);
                \$queryBuilder->addLogic(\$queryBuilder->expr()->notExists(\$subQueryBuilder->getSQL()), \$filter->getGlue());
                break;
            case \x27neq\x27:
                \$subQueryBuilder
                    ->select(\x27NULL\x27)->from(\$filter->getTable(), \$tableAlias)
                    ->andWhere(\$tableAlias.\x27.\x27.\$foreignContactColumn.\x27 = \x27.\$leadsTableAlias.\x27.id\x27);

                \$expression = \$subQueryBuilder->expr()->or(
                    \$subQueryBuilder->expr()->eq(\$tableAlias.\x27.\x27.\$filter->getField(), \$filterParametersHolder),
                    \$subQueryBuilder->expr()->isNull(\$tableAlias.\x27.\x27.\$filter->getField())
                );

                \$subQueryBuilder->andWhere(\$expression);

                \$queryBuilder->addLogic(\$queryBuilder->expr()->notExists(\$subQueryBuilder->getSQL()), \$filter->getGlue());
                break;
            case \x27notLike\x27:
                \$subQueryBuilder
                    ->select(\x27NULL\x27)->from(\$filter->getTable(), \$tableAlias)
                    ->andWhere(\$tableAlias.\x27.\x27.\$foreignContactColumn.\x27 = \x27.\$leadsTableAlias.\x27.id\x27);

                \$expression = \$subQueryBuilder->expr()->or(
                    \$subQueryBuilder->expr()->isNull(\$tableAlias.\x27.\x27.\$filter->getField()),
                    \$subQueryBuilder->expr()->like(\$tableAlias.\x27.\x27.\$filter->getField(), \$filterParametersHolder)
                );

                \$subQueryBuilder->andWhere(\$expression);

                \$queryBuilder->addLogic(\$queryBuilder->expr()->notExists(\$subQueryBuilder->getSQL()), \$filter->getGlue());
                break;
            case \x27regexp\x27:
            case \x27notRegexp\x27:
                \$subQueryBuilder->select(\$tableAlias.\x27.\x27.\$foreignContactColumn)
                    ->from(\$filter->getTable(), \$tableAlias);

                \$this->addLeadAndMinMaxLimiters(\$subQueryBuilder, \$batchLimiters, str_replace(MAUTIC_TABLE_PREFIX, \x27\x27, \$filter->getTable()), \$foreignContactColumn);

                \$not        = (\x27notRegexp\x27 === \$filterOperator) ? \x27 NOT\x27 : \x27\x27;
                \$expression = \$tableAlias.\x27.\x27.\$filter->getField().\$not.\x27 REGEXP \x27.\$filterParametersHolder;

                \$subQueryBuilder->andWhere(\$expression);

                \$queryBuilder->addLogic(
                    \$queryBuilder->expr()->in(\$leadsTableAlias.\x27.id\x27, \$subQueryBuilder->getSQL()),
                    \$filter->getGlue()
                );
                break;
            case OperatorOptions::INCLUDING_ALL:
                \$subQueryBuilder->select(\$tableAlias.\x27.\x27.\$foreignContactColumn)
                    ->from(\$filter->getTable(), \$tableAlias);

                \$this->addLeadAndMinMaxLimiters(\$subQueryBuilder, \$batchLimiters, str_replace(MAUTIC_TABLE_PREFIX, \x27\x27, \$filter->getTable()), \$foreignContactColumn);

                \$expression = \$subQueryBuilder->expr()->in(
                    \$tableAlias.\x27.\x27.\$filter->getField(),
                    \$filterParametersHolder
                );
                \$subQueryBuilder->andWhere(\$expression);

                \$subQueryBuilder->groupBy(\$tableAlias.\x27.\x27.\$foreignContactColumn);
                \$subQueryBuilder->having(\x27COUNT(DISTINCT \x27.\$tableAlias.\x27.\x27.\$filter->getField().\x27) = \x27.count(\$filterParametersHolder));

                \$queryBuilder->addLogic(\$queryBuilder->expr()->in(\$leadsTableAlias.\x27.id\x27, \$subQueryBuilder->getSQL()), \$filter->getGlue());
                break;
            case OperatorOptions::EXCLUDING_ALL:
                \$subQueryBuilder
                    ->select(\x27NULL\x27)->from(\$filter->getTable(), \$tableAlias)
                    ->andWhere(\$tableAlias.\x27.\x27.\$foreignContactColumn.\x27 = \x27.\$leadsTableAlias.\x27.id\x27);

                // The use of NOT EXISTS here requires the use of IN instead of NOT IN to prevent a \"double negative.\"
                // We are not using EXISTS...NOT IN because it results in including everyone who has at least one entry that doesn\x27t
                // match the criteria. For example, with tags, if the contact has the tag in the filter but also another tag, they\x27ll
                // be included in the results which is not what we want.
                \$expression = \$subQueryBuilder->expr()->in(
                    \$tableAlias.\x27.\x27.\$filter->getField(),
                    \$filterParametersHolder
                );

                \$subQueryBuilder->andWhere(\$expression);

                \$subQueryBuilder->groupBy(\$tableAlias.\x27.\x27.\$foreignContactColumn);
                \$subQueryBuilder->having(\x27COUNT(DISTINCT \x27.\$tableAlias.\x27.\x27.\$filter->getField().\x27) = \x27.count(\$filterParametersHolder));

                \$queryBuilder->addLogic(\$queryBuilder->expr()->notExists(\$subQueryBuilder->getSQL()), \$filter->getGlue());
                break;
            default:
                \$subQueryBuilder->select(\$tableAlias.\x27.\x27.\$foreignContactColumn)
                    ->from(\$filter->getTable(), \$tableAlias);

                \$this->addLeadAndMinMaxLimiters(\$subQueryBuilder, \$batchLimiters, str_replace(MAUTIC_TABLE_PREFIX, \x27\x27, \$filter->getTable()), \$foreignContactColumn);

                \$expression = \$subQueryBuilder->expr()->\$filterOperator(
                    \$tableAlias.\x27.\x27.\$filter->getField(),
                    \$filterParametersHolder
                );
                \$subQueryBuilder->andWhere(\$expression);

                \$queryBuilder->addLogic(\$queryBuilder->expr()->in(\$leadsTableAlias.\x27.id\x27, \$subQueryBuilder->getSQL()), \$filter->getGlue());
        }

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
        return "@bundles/LeadBundle/Segment/Query/Filter/ForeignValueFilterQueryBuilder.php";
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
        return new Source("", "@bundles/LeadBundle/Segment/Query/Filter/ForeignValueFilterQueryBuilder.php", "/var/www/html/mautic/app/bundles/LeadBundle/Segment/Query/Filter/ForeignValueFilterQueryBuilder.php");
    }
}
