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

/* @bundles/IntegrationsBundle/Sync/Helper/SyncDateHelper.php */
class __TwigTemplate_de3a0cb1e1a1e81dae1f230a140f03f5 extends Template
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

namespace Mautic\\IntegrationsBundle\\Sync\\Helper;

use Doctrine\\DBAL\\Connection;
use Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\MauticSyncDataExchange;

class SyncDateHelper
{
    private ?\\DateTimeInterface \$syncFromDateTime = null;

    private ?\\DateTimeInterface \$syncToDateTime = null;

    private ?\\DateTimeImmutable \$syncDateTime = null;

    /**
     * @var \\DateTimeInterface[]
     */
    private array \$lastObjectSyncDates = [];

    private ?\\DateTimeInterface \$internalSyncStartDateTime = null;

    public function __construct(
        private Connection \$connection,
    ) {
    }

    public function setSyncDateTimes(?\\DateTimeInterface \$fromDateTime = null, ?\\DateTimeInterface \$toDateTime = null): void
    {
        \$this->syncFromDateTime    = \$fromDateTime;
        \$this->syncToDateTime      = \$toDateTime;
        \$this->syncDateTime        = new \\DateTimeImmutable(\x27now\x27, new \\DateTimeZone(\x27UTC\x27));
        \$this->lastObjectSyncDates = [];
    }

    public function getSyncFromDateTime(string \$integration, string \$object): \\DateTimeInterface
    {
        if (\$this->syncFromDateTime) {
            // The command requested a specific start date so use it

            return \$this->syncFromDateTime;
        }

        \$key = \$integration.\$object;
        if (isset(\$this->lastObjectSyncDates[\$key])) {
            // Use the same sync date for integrations to paginate properly

            return \$this->lastObjectSyncDates[\$key];
        }

        if (MauticSyncDataExchange::NAME !== \$integration && \$lastSync = \$this->getLastSyncDateForObject(\$integration, \$object)) {
            // Use the latest sync date recorded
            \$this->lastObjectSyncDates[\$key] = \$lastSync;
        } else {
            // Otherwise, just sync the last 24 hours
            \$this->lastObjectSyncDates[\$key] = new \\DateTimeImmutable(\x27-24 hours\x27, new \\DateTimeZone(\x27UTC\x27));
        }

        return \$this->lastObjectSyncDates[\$key];
    }

    public function getSyncToDateTime(): ?\\DateTimeInterface
    {
        if (\$this->syncToDateTime) {
            return \$this->syncToDateTime;
        }

        return \$this->syncDateTime;
    }

    public function getSyncDateTime(): ?\\DateTimeInterface
    {
        return \$this->syncDateTime;
    }

    /**
     * @return \\DateTimeImmutable|null
     */
    public function getLastSyncDateForObject(string \$integration, string \$object): ?\\DateTimeInterface
    {
        \$qb = \$this->connection->createQueryBuilder();

        \$result = \$qb
            ->select(\x27max(m.last_sync_date)\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27sync_object_mapping\x27, \x27m\x27)
            ->where(
                \$qb->expr()->eq(\x27m.integration\x27, \x27:integration\x27),
                \$qb->expr()->eq(\x27m.integration_object_name\x27, \x27:object\x27)
            )
            ->setParameter(\x27integration\x27, \$integration)
            ->setParameter(\x27object\x27, \$object)
            ->executeQuery()
            ->fetchOne();

        if (!\$result) {
            return null;
        }

        \$lastSync = new \\DateTimeImmutable(\$result, new \\DateTimeZone(\x27UTC\x27));

        // The last sync is out of the requested sync date/time range
        if (\$this->syncFromDateTime && \$lastSync < \$this->syncFromDateTime) {
            return null;
        }

        // The last sync is out of the requested sync date/time range
        if (\$lastSync > \$this->getSyncToDateTime()) {
            return null;
        }

        return \$lastSync;
    }

    public function getInternalSyncStartDateTime(): ?\\DateTimeInterface
    {
        return \$this->internalSyncStartDateTime;
    }

    public function setInternalSyncStartDateTime(): void
    {
        if (\$this->internalSyncStartDateTime) {
            return;
        }

        \$this->internalSyncStartDateTime = \$this->calculateInternalSyncStartDateTime();
    }

    private function calculateInternalSyncStartDateTime(): \\DateTimeInterface
    {
        \$now = new \\DateTimeImmutable(\x27now\x27, new \\DateTimeZone(\x27UTC\x27));
        // If there is no syncToDateTime value use \"now\"
        if (!\$this->getSyncToDateTime()) {
            return \$now;
        }

        // Clone it so that we don\x27t modify the initial object
        \$syncToDateTime = clone \$this->getSyncToDateTime();

        // We should compare in UTC timezone
        if (method_exists(\$syncToDateTime, \x27setTimezone\x27)) {
            \$syncToDateTime->setTimezone(new \\DateTimeZone(\x27UTC\x27));
        }

        // If syncToDate is less than now then use syncToDate, because otherwise we may delete
        // changes that aren\x27t supposed to be deleted from the sync_object_field_change_report table
        return min(\$now, \$syncToDateTime);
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
        return "@bundles/IntegrationsBundle/Sync/Helper/SyncDateHelper.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Sync/Helper/SyncDateHelper.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Sync/Helper/SyncDateHelper.php");
    }
}
