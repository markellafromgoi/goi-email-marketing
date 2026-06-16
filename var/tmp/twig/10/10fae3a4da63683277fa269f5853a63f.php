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

/* @bundles/LeadBundle/Segment/Query/Filter/SessionsFilterQueryBuilder.php */
class __TwigTemplate_12710f80fb3bc907704b368f90d9a826 extends Template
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
use Mautic\\LeadBundle\\Segment\\Query\\QueryBuilder;

class SessionsFilterQueryBuilder extends BaseFilterQueryBuilder
{
    public static function getServiceId(): string
    {
        return \x27mautic.lead.query.builder.special.sessions\x27;
    }

    public function applyQuery(QueryBuilder \$queryBuilder, ContactSegmentFilter \$filter): QueryBuilder
    {
        \$leadsTableAlias      = \$queryBuilder->getTableAlias(MAUTIC_TABLE_PREFIX.\x27leads\x27);
        \$pageHitsAlias        = \$this->generateRandomParameterName();
        \$exclusionAlias       = \$this->generateRandomParameterName();
        \$expressionValueAlias = \$this->generateRandomParameterName();

        \$expressionOperator = \$filter->getOperator();
        \$expression         = \$queryBuilder->expr()->\$expressionOperator(\x27count(id)\x27,
            \$filter->getParameterHolder(\$expressionValueAlias));

        \$queryBuilder->setParameter(\$expressionValueAlias, (int) \$filter->getParameterValue());

        \$exclusionQueryBuilder = \$queryBuilder->createQueryBuilder();
        \$exclusionQueryBuilder
            ->select(\$exclusionAlias.\x27.id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27page_hits\x27, \$exclusionAlias)
            ->where(
                \$queryBuilder->expr()->and(
                    \$queryBuilder->expr()->eq(\$leadsTableAlias.\x27.id\x27, \$exclusionAlias.\x27.lead_id\x27),
                    \$queryBuilder->expr()->gt(
                        \$exclusionAlias.\x27.date_hit\x27,
                        \$pageHitsAlias.\x27.date_hit - INTERVAL 30 MINUTE\x27
                    ),
                    \$queryBuilder->expr()->lt(\$exclusionAlias.\x27.date_hit\x27, \$pageHitsAlias.\x27.date_hit\x27)
                )
            );

        \$sessionQueryBuilder = \$queryBuilder->createQueryBuilder();
        \$sessionQueryBuilder
            ->select(\x27count(id)\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27page_hits\x27, \$pageHitsAlias)
            ->where(
                \$queryBuilder->expr()->and(
                    \$queryBuilder->expr()->eq(\$leadsTableAlias.\x27.id\x27, \$pageHitsAlias.\x27.lead_id\x27),
                    \$queryBuilder->expr()->isNull(\$pageHitsAlias.\x27.email_id\x27),
                    \$queryBuilder->expr()->isNull(\$pageHitsAlias.\x27.redirect_id\x27),
                    \$queryBuilder->expr()->notExists(
                        \$exclusionQueryBuilder->getSQL()
                    )
                )
            )
            ->having(\$expression);

        \$glue = \$filter->getGlue().\x27Where\x27;
        \$queryBuilder->\$glue(\$queryBuilder->expr()->exists(\$sessionQueryBuilder->getSQL()));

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
        return "@bundles/LeadBundle/Segment/Query/Filter/SessionsFilterQueryBuilder.php";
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
        return new Source("", "@bundles/LeadBundle/Segment/Query/Filter/SessionsFilterQueryBuilder.php", "/var/www/html/mautic/app/bundles/LeadBundle/Segment/Query/Filter/SessionsFilterQueryBuilder.php");
    }
}
