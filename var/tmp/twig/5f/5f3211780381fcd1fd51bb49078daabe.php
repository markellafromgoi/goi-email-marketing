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

/* @bundles/LeadBundle/Entity/LeadDeviceRepository.php */
class __TwigTemplate_f0f3c0423a9ea3ccd5b9334e015dbb36 extends Template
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

use Doctrine\\ORM\\Tools\\Pagination\\Paginator;
use Mautic\\CoreBundle\\Entity\\CommonRepository;

/**
 * @extends CommonRepository<LeadDevice>
 */
class LeadDeviceRepository extends CommonRepository
{
    /**
     * {@inhertidoc}.
     *
     * @return Paginator
     */
    public function getEntities(array \$args = [])
    {
        \$q = \$this
            ->createQueryBuilder(\$this->getTableAlias())
            ->select(\$this->getTableAlias());
        \$args[\x27qb\x27] = \$q;

        return parent::getEntities(\$args);
    }

    public function getTableAlias(): string
    {
        return \x27d\x27;
    }

    /**
     * @return array
     */
    public function getDevice(\$lead, \$deviceNames = null, \$deviceBrands = null, \$deviceModels = null, \$deviceOss = null, \$deviceId = null)
    {
        \$selectQuery = \$this->_em->getConnection()->createQueryBuilder();
        \$selectQuery->select(\x27es.id as id, es.device as device\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_devices\x27, \x27es\x27);

        if (null !== \$deviceNames) {
            if (!is_array(\$deviceNames)) {
                \$deviceNames = [\$deviceNames];
            }

            \$or = \$selectQuery->expr()->or(
                ...array_map(fn (\$key, \$deviceName) => \$selectQuery->expr()->eq(\x27es.device\x27, \x27:device\x27.\$key), array_keys(\$deviceNames), \$deviceNames)
            );
            \$selectQuery->andWhere(\$or);
            foreach (\$deviceNames as \$key => \$deviceName) {
                \$selectQuery->setParameter(\x27device\x27.\$key, \$deviceName);
            }
        }

        if (null !== \$deviceBrands) {
            if (!is_array(\$deviceBrands)) {
                \$deviceBrands = [\$deviceBrands];
            }

            \$or = \$selectQuery->expr()->or(
                ...array_map(fn (\$key, \$deviceBrand) => \$selectQuery->expr()->eq(\x27es.device_brand\x27, \x27:deviceBrand\x27.\$key), array_keys(\$deviceBrands), \$deviceBrands)
            );
            \$selectQuery->andWhere(\$or);
            foreach (\$deviceBrands as \$key => \$deviceBrand) {
                \$selectQuery->setParameter(\x27deviceBrand\x27.\$key, \$deviceBrand);
            }
        }

        if (null !== \$deviceModels) {
            if (!is_array(\$deviceModels)) {
                \$deviceModels = [\$deviceModels];
            }

            \$or = \$selectQuery->expr()->or(
                ...array_map(fn (\$key, \$deviceModel) => \$selectQuery->expr()->eq(\x27es.device_model\x27, \x27:deviceModel\x27.\$key), array_keys(\$deviceModels), \$deviceModels)
            );
            \$selectQuery->andWhere(\$or);
            foreach (\$deviceModels as \$key => \$deviceModel) {
                \$selectQuery->setParameter(\x27deviceModel\x27.\$key, \$deviceModel);
            }
        }

        if (null !== \$deviceOss) {
            if (!is_array(\$deviceOss)) {
                \$deviceOss = [\$deviceOss];
            }

            \$or = \$selectQuery->expr()->or(
                ...array_map(fn (\$key, \$deviceOs) => \$selectQuery->expr()->eq(\x27es.device_os_name\x27, \x27:deviceOs\x27.\$key), array_keys(\$deviceOss), \$deviceOss)
            );
            \$selectQuery->andWhere(\$or);
            foreach (\$deviceOss as \$key => \$deviceOs) {
                \$selectQuery->setParameter(\x27deviceOs\x27.\$key, \$deviceOs);
            }
        }

        if (null !== \$deviceId) {
            \$selectQuery->andWhere(
                \$selectQuery->expr()->eq(\x27es.id\x27, \$deviceId)
            );
        } elseif (null !== \$lead) {
            \$selectQuery->andWhere(
                \$selectQuery->expr()->eq(\x27es.lead_id\x27, \$lead->getId())
            );
        }

        // get totals
        \$device = \$selectQuery->executeQuery()->fetchAllAssociative();

        return (!empty(\$device)) ? \$device[0] : [];
    }

    /**
     * @param string \$trackingId
     *
     * @return LeadDevice|null
     */
    public function getByTrackingId(\$trackingId)
    {
        /** @var LeadDevice \$leadDevice */
        \$leadDevice = \$this->findOneBy([
            \x27trackingId\x27 => \$trackingId,
        ]);

        return \$leadDevice;
    }

    /**
     * Check if there is at least one device with filled tracking code assigned to Lead.
     */
    public function isAnyLeadDeviceTracked(Lead \$lead): bool
    {
        \$alias = \$this->getTableAlias();
        \$qb    = \$this->createQueryBuilder(\$alias);
        \$qb->where(
            \$qb->expr()->andX(
                \$qb->expr()->eq(\$alias.\x27.lead\x27, \x27:lead\x27),
                \$qb->expr()->isNotNull(\$alias.\x27.trackingId\x27)
            )
        )
            ->setParameter(\x27lead\x27, \$lead);

        \$devices = \$qb->getQuery()->getResult();

        return !empty(\$devices);
    }

    public function getLeadDevices(Lead \$lead): array
    {
        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        return \$qb->select(\x27*\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27lead_devices\x27, \x27es\x27)
            ->where(\x27lead_id = :leadId\x27)
            ->setParameter(\x27leadId\x27, (int) \$lead->getId())
            ->orderBy(\x27date_added\x27, \x27desc\x27)
            ->executeQuery()
            ->fetchAllAssociative();
    }

    /**
     * Updates lead ID (e.g. after a lead merge).
     */
    public function updateLead(\$fromLeadId, \$toLeadId): void
    {
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$q->update(MAUTIC_TABLE_PREFIX.\x27lead_devices\x27)
            ->set(\x27lead_id\x27, (int) \$toLeadId)
            ->where(\x27lead_id = \x27.(int) \$fromLeadId)
            ->executeStatement();
    }

    public function findExistingDevice(LeadDevice \$device): ?LeadDevice
    {
        return \$this->findOneBy(
            [
                \x27lead\x27         => \$device->getLead(),
                \x27device\x27       => \$device->getDevice(),
                \x27deviceBrand\x27  => \$device->getDeviceBrand(),
                \x27deviceModel\x27  => \$device->getDeviceModel(),
                \x27deviceOsName\x27 => \$device->getDeviceOsName(),
            ]
        );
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
        return "@bundles/LeadBundle/Entity/LeadDeviceRepository.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/LeadDeviceRepository.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/LeadDeviceRepository.php");
    }
}
