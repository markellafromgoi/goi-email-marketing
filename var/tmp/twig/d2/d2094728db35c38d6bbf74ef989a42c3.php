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

/* @bundles/LeadBundle/Segment/Query/Filter/IntegrationCampaignFilterQueryBuilder.php */
class __TwigTemplate_f9280d7881fc8743b546411a3f317afc extends Template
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
use Mautic\\LeadBundle\\Segment\\Query\\QueryException;

class IntegrationCampaignFilterQueryBuilder extends BaseFilterQueryBuilder
{
    public static function getServiceId(): string
    {
        return \x27mautic.lead.query.builder.special.integration\x27;
    }

    /**
     * @throws QueryException
     */
    public function applyQuery(QueryBuilder \$queryBuilder, ContactSegmentFilter \$filter): QueryBuilder
    {
        \$leadsTableAlias          = \$queryBuilder->getTableAlias(MAUTIC_TABLE_PREFIX.\x27leads\x27);
        \$integrationCampaignParts = \$filter->getIntegrationCampaignParts();

        \$integrationNameParameter    = \$this->generateRandomParameterName();
        \$campaignIdParameter         = \$this->generateRandomParameterName();

        \$tableAlias = \$this->generateRandomParameterName();

        \$queryBuilder->leftJoin(
            \$leadsTableAlias,
            MAUTIC_TABLE_PREFIX.\x27integration_entity\x27,
            \$tableAlias,
            \$tableAlias.\x27.integration_entity = \"CampaignMember\" AND \x27.
            \$tableAlias.\".internal_entity = \x27lead\x27 AND \".
            \$tableAlias.\x27.internal_entity_id = \x27.\$leadsTableAlias.\x27.id\x27
        );

        \$expression = \$queryBuilder->expr()->and(
            \$queryBuilder->expr()->eq(\$tableAlias.\x27.integration\x27, \":\$integrationNameParameter\"),
            \$queryBuilder->expr()->eq(\$tableAlias.\x27.integration_entity_id\x27, \":\$campaignIdParameter\")
        );

        \$queryBuilder->addJoinCondition(\$tableAlias, \$expression);

        if (\x27eq\x27 === \$filter->getOperator()) {
            \$queryType = \$filter->getParameterValue() ? \x27isNotNull\x27 : \x27isNull\x27;
        } else {
            \$queryType = \$filter->getParameterValue() ? \x27isNull\x27 : \x27isNotNull\x27;
        }

        \$queryBuilder->addLogic(\$queryBuilder->expr()->\$queryType(\$tableAlias.\x27.id\x27), \$filter->getGlue());

        \$queryBuilder->setParameter(\$integrationNameParameter, \$integrationCampaignParts->getIntegrationName());
        \$queryBuilder->setParameter(\$campaignIdParameter, \$integrationCampaignParts->getCampaignId());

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
        return "@bundles/LeadBundle/Segment/Query/Filter/IntegrationCampaignFilterQueryBuilder.php";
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
        return new Source("", "@bundles/LeadBundle/Segment/Query/Filter/IntegrationCampaignFilterQueryBuilder.php", "/var/www/html/mautic/app/bundles/LeadBundle/Segment/Query/Filter/IntegrationCampaignFilterQueryBuilder.php");
    }
}
