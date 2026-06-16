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

/* @bundles/EmailBundle/Entity/StatDeviceRepository.php */
class __TwigTemplate_4a94881b342b2504c6b8e0919222b13c extends Template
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

namespace Mautic\\EmailBundle\\Entity;

use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;

/**
 * @extends CommonRepository<StatDevice>
 */
class StatDeviceRepository extends CommonRepository
{
    public function getDeviceStats(\$emailIds, ?\\DateTime \$fromDate = null, ?\\DateTime \$toDate = null): array
    {
        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$qb->select(\x27count(es.id) as count, d.device as device, es.list_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27email_stats_devices\x27, \x27ed\x27)
            ->join(\x27ed\x27, MAUTIC_TABLE_PREFIX.\x27lead_devices\x27, \x27d\x27, \x27d.id = ed.device_id\x27)
            ->join(\x27ed\x27, MAUTIC_TABLE_PREFIX.\x27email_stats\x27, \x27es\x27, \x27es.id = ed.stat_id\x27);
        if (null != \$emailIds) {
            if (!is_array(\$emailIds)) {
                \$emailIds = [(int) \$emailIds];
            }
            \$qb->where(
                \$qb->expr()->in(\x27es.email_id\x27, \$emailIds)
            );
        }

        \$qb->groupBy(\x27es.list_id, d.device\x27);

        if (null !== \$fromDate) {
            // make sure the date is UTC
            \$dt = new DateTimeHelper(\$fromDate);
            \$qb->andWhere(
                \$qb->expr()->gte(\x27es.date_read\x27, \$qb->expr()->literal(\$dt->toUtcString()))
            );
        }
        if (null !== \$toDate) {
            // make sure the date is UTC
            \$dt = new DateTimeHelper(\$toDate);
            \$qb->andWhere(
                \$qb->expr()->lte(\x27es.date_read\x27, \$qb->expr()->literal(\$dt->toUtcString()))
            );
        }

        return \$qb->executeQuery()->fetchAllAssociative();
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
        return "@bundles/EmailBundle/Entity/StatDeviceRepository.php";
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
        return new Source("", "@bundles/EmailBundle/Entity/StatDeviceRepository.php", "/var/www/html/mautic/app/bundles/EmailBundle/Entity/StatDeviceRepository.php");
    }
}
