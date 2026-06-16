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

/* @bundles/LeadBundle/Entity/LeadEventLogRepository.php */
class __TwigTemplate_a9a5caf915d7510035de11551fc67630 extends Template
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

use Doctrine\\DBAL\\ArrayParameterType;
use Doctrine\\ORM\\Tools\\Pagination\\Paginator;
use Mautic\\CoreBundle\\Entity\\CommonRepository;

/**
 * @extends CommonRepository<LeadEventLog>
 */
class LeadEventLogRepository extends CommonRepository
{
    use TimelineTrait;

    /**
     * Returns paginator with failed rows.
     *
     * @param string \$bundle
     * @param string \$object
     *
     * @return Paginator
     */
    public function getFailedRows(\$importId, array \$args = [], \$bundle = \x27lead\x27, \$object = \x27import\x27)
    {
        return \$this->getSpecificRows(\$importId, \x27failed\x27, \$args, \$bundle, \$object);
    }

    public function getEntities(array \$args = [])
    {
        \$entities = parent::getEntities(\$args);
        \$entities = iterator_to_array(\$entities);

        foreach (\$entities as \$key => \$row) {
            if (
                isset(\$row[\x27properties\x27][\x27error\x27])
                && preg_match(\x27/SQLSTATE\\[\\w+\\]: (.*)/\x27, \$row[\x27properties\x27][\x27error\x27], \$matches)
            ) {
                \$entities[\$key][\x27properties\x27][\x27error\x27] = \$matches[1];
            }
        }

        return \$entities;
    }

    /**
     * Returns paginator with specific type of rows.
     *
     * @param string \$bundle
     * @param string \$object
     *
     * @return Paginator
     */
    public function getSpecificRows(\$objectId, \$action, array \$args = [], \$bundle = \x27lead\x27, \$object = \x27import\x27)
    {
        return \$this->getEntities(
            array_merge(
                [
                    \x27start\x27          => 0,
                    \x27limit\x27          => 100,
                    \x27orderBy\x27        => \$this->getTableAlias().\x27.dateAdded\x27,
                    \x27orderByDir\x27     => \x27ASC\x27,
                    \x27filter\x27         => [
                        \x27force\x27 => [
                            [
                                \x27column\x27 => \$this->getTableAlias().\x27.bundle\x27,
                                \x27expr\x27   => \x27eq\x27,
                                \x27value\x27  => \$bundle,
                            ],
                            [
                                \x27column\x27 => \$this->getTableAlias().\x27.object\x27,
                                \x27expr\x27   => \x27eq\x27,
                                \x27value\x27  => \$object,
                            ],
                            [
                                \x27column\x27 => \$this->getTableAlias().\x27.action\x27,
                                \x27expr\x27   => \x27eq\x27,
                                \x27value\x27  => \$action,
                            ],
                            [
                                \x27column\x27 => \$this->getTableAlias().\x27.objectId\x27,
                                \x27expr\x27   => \x27eq\x27,
                                \x27value\x27  => \$objectId,
                            ],
                        ],
                    ],
                    \x27hydration_mode\x27 => \x27HYDRATE_ARRAY\x27,
                ],
                \$args
            )
        );
    }

    /**
     * @param ?string           \$bundle
     * @param ?string           \$object
     * @param array|string|null \$actions
     *
     * @return array
     */
    public function getEvents(?Lead \$contact = null, \$bundle = null, \$object = null, \$actions = null, array \$options = [])
    {
        \$alias = \$this->getTableAlias();
        \$qb    = \$this->getEntityManager()->getConnection()->createQueryBuilder()
            ->select(\x27*\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_event_log\x27, \$alias);

        if (\$contact) {
            \$qb->andWhere(\$alias.\x27.lead_id = :lead\x27)
                ->setParameter(\x27lead\x27, \$contact->getId());
        }

        if (\$bundle) {
            \$qb->andWhere(\$alias.\x27.bundle = :bundle\x27)
                ->setParameter(\x27bundle\x27, \$bundle);
        }

        if (\$object) {
            \$qb->andWhere(\$alias.\x27.object = :object\x27)
                ->setParameter(\x27object\x27, \$object);
        }

        if (\$actions) {
            if (is_array(\$actions)) {
                \$qb->andWhere(
                    \$qb->expr()->in(\$alias.\x27.action\x27, \x27:actions\x27)
                )
                    ->setParameter(\x27actions\x27, \$actions, ArrayParameterType::STRING);
            } else {
                \$qb->andWhere(\$alias.\x27.action = :action\x27)
                    ->setParameter(\x27action\x27, \$actions);
            }
        }

        if (!empty(\$options[\x27search\x27])) {
            \$qb->andWhere(\$qb->expr()->like(\x27LOWER(\x27.\$alias.\x27.properties)\x27, \$qb->expr()->literal(\x27%\x27.strtolower(\$options[\x27search\x27]).\x27%\x27)));
        }

        return \$this->getTimelineResults(\$qb, \$options, \$alias.\x27.action\x27, \$alias.\x27.date_added\x27, [], [\x27date_added\x27], null, \$alias.\x27.id\x27);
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
        \$q->update(MAUTIC_TABLE_PREFIX.\x27lead_event_log\x27)
            ->set(\x27lead_id\x27, (int) \$toLeadId)
            ->where(\x27lead_id = \x27.(int) \$fromLeadId)
            ->executeStatement();
    }

    /**
     * Defines default table alias for lead_event_log table.
     */
    public function getTableAlias(): string
    {
        return \x27lel\x27;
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
        return "@bundles/LeadBundle/Entity/LeadEventLogRepository.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/LeadEventLogRepository.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/LeadEventLogRepository.php");
    }
}
