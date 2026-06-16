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

/* @bundles/EmailBundle/Stats/Helper/FilterTrait.php */
class __TwigTemplate_513ed4dacf0ec53f9b4b22def4aed051 extends Template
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

namespace Mautic\\EmailBundle\\Stats\\Helper;

use Doctrine\\DBAL\\Connection;
use Doctrine\\DBAL\\Query\\QueryBuilder;

trait FilterTrait
{
    /**
     * @var Connection
     */
    protected \$connection;

    /**
     * @param int|null \$companyId
     * @param string   \$fromAlias
     */
    protected function addCompanyFilter(QueryBuilder \$q, \$companyId = null, \$fromAlias = \x27t\x27)
    {
        if (null !== \$companyId && intval(\$companyId)) {
            \$sb = \$this->connection->createQueryBuilder();

            \$sb->select(\x27null\x27)
                ->from(MAUTIC_TABLE_PREFIX.\x27companies_leads\x27, \x27cl\x27)
                ->where(
                    \$sb->expr()->and(
                        \$sb->expr()->eq(\x27cl.company_id\x27, \x27:companyId\x27),
                        \$sb->expr()->eq(\x27cl.lead_id\x27, \$fromAlias.\x27.lead_id\x27)
                    )
                );

            \$q->andWhere(
                sprintf(\x27EXISTS (%s)\x27, \$sb->getSql())
            )->setParameter(\x27companyId\x27, \$companyId);
        }
    }

    /**
     * @param int|null \$campaignId
     * @param string   \$fromAlias
     */
    protected function addCampaignFilter(QueryBuilder \$q, \$campaignId = null, \$fromAlias = \x27t\x27)
    {
        if (null !== \$campaignId && intval(\$campaignId)) {
            \$q->innerJoin(\$fromAlias, \x27(SELECT DISTINCT event_id, lead_id FROM \x27.MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log WHERE campaign_id = :campaignId)\x27, \x27clel\x27, \$fromAlias.\x27.source_id = clel.event_id AND \x27.\$fromAlias.\x27.source = \"campaign.event\" AND \x27.\$fromAlias.\x27.lead_id = clel.lead_id\x27)
                ->setParameter(\x27campaignId\x27, \$campaignId);
        }
    }

    /**
     * @param int|null \$campaignId
     * @param string   \$fromAlias
     */
    protected function addCampaignFilterForEmailSource(QueryBuilder \$q, \$campaignId = null, \$fromAlias = \x27t\x27)
    {
        if (null !== \$campaignId && intval(\$campaignId)) {
            \$q->innerJoin(\$fromAlias, \x27(SELECT DISTINCT channel_id, lead_id FROM \x27.MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_log WHERE campaign_id = :campaignId AND channel = \"email\")\x27, \x27clel\x27, \$fromAlias.\x27.source_id = clel.channel_id AND \x27.\$fromAlias.\x27.source = \"email\" AND \x27.\$fromAlias.\x27.lead_id = clel.lead_id\x27)
                ->setParameter(\x27campaignId\x27, \$campaignId);
        }
    }

    /**
     * @param int|null \$segmentId
     * @param string   \$fromAlias
     */
    protected function addSegmentFilter(QueryBuilder \$q, \$segmentId = null, \$fromAlias = \x27t\x27)
    {
        if (null !== \$segmentId && intval(\$segmentId)) {
            \$sb = \$this->connection->createQueryBuilder();

            \$sb->select(\x27null\x27)
                ->from(MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27lll\x27)
                ->where(
                    \$sb->expr()->and(
                        \$sb->expr()->eq(\x27lll.leadlist_id\x27, \x27:segmentId\x27),
                        \$sb->expr()->eq(\x27lll.lead_id\x27, \$fromAlias.\x27.lead_id\x27),
                        \$sb->expr()->eq(\x27lll.manually_removed\x27, 0)
                    )
                );

            \$q->andWhere(
                sprintf(\x27EXISTS (%s)\x27, \$sb->getSql())
            )->setParameter(\x27segmentId\x27, \$segmentId);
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
        return "@bundles/EmailBundle/Stats/Helper/FilterTrait.php";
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
        return new Source("", "@bundles/EmailBundle/Stats/Helper/FilterTrait.php", "/var/www/html/mautic/app/bundles/EmailBundle/Stats/Helper/FilterTrait.php");
    }
}
