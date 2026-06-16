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

/* @bundles/LeadBundle/Entity/StagesChangeLogRepository.php */
class __TwigTemplate_2041eda7eea530c7586cf618de696c9d extends Template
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

namespace Mautic\\LeadBundle\\Entity;

use Mautic\\CoreBundle\\Entity\\CommonRepository;

/**
 * @extends CommonRepository<StagesChangeLog>
 */
class StagesChangeLogRepository extends CommonRepository
{
    use TimelineTrait;

    /**
     * Get a lead\x27s stage log.
     *
     * @param int|null \$leadId
     *
     * @return array
     */
    public function getLeadTimelineEvents(\$leadId = null, array \$options = [])
    {
        \$query = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_stages_change_log\x27, \x27ls\x27)
            ->select(\x27ls.id, ls.stage_id as reference, ls.event_name as eventName, ls.action_name as actionName, ls.date_added as dateAdded, ls.lead_id\x27);

        if (\$leadId) {
            \$query->where(\x27ls.lead_id = \x27.(int) \$leadId);
        }

        if (isset(\$options[\x27search\x27]) && \$options[\x27search\x27]) {
            \$query->andWhere(
                \$query->expr()->or(
                    \$query->expr()->like(\x27ls.event_name\x27, \x27:search\x27),
                    \$query->expr()->like(\x27ls.action_name\x27, \x27:search\x27)
                )
            )->setParameter(\x27search\x27, \x27%\x27.\$options[\x27search\x27].\x27%\x27);
        }

        return \$this->getTimelineResults(\$query, \$options, \x27ls.event_name\x27, \x27ls.date_added\x27, [], [\x27dateAdded\x27], null, \x27ls.id\x27);
    }

    /**
     * Updates lead ID (e.g. after a lead merge).
     *
     * @param int \$fromLeadId
     * @param int \$toLeadId
     */
    public function updateLead(\$fromLeadId, \$toLeadId): void
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->update(MAUTIC_TABLE_PREFIX.\x27lead_stages_change_log\x27)
            ->set(\x27lead_id\x27, (int) \$toLeadId)
            ->where(\x27lead_id = \x27.(int) \$fromLeadId)
            ->executeStatement();
    }

    /**
     * Get the current stage assigned to a lead.
     *
     * @param int \$leadId
     */
    public function getCurrentLeadStage(\$leadId): ?int
    {
        \$query = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$query->select(\x27stage_id as stage\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_stages_change_log\x27, \x27ls\x27)
            ->where(\$query->expr()->eq(\x27lead_id\x27, \x27:value\x27))
            ->setParameter(\x27value\x27, \$leadId)
            ->orderBy(\x27date_added\x27, \x27DESC\x27);

        \$result = \$query->executeQuery()->fetchAssociative();

        return (isset(\$result[\x27stage\x27])) ? (int) \$result[\x27stage\x27] : null;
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
        return "@bundles/LeadBundle/Entity/StagesChangeLogRepository.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/StagesChangeLogRepository.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/StagesChangeLogRepository.php");
    }
}
