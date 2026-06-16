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

/* @bundles/IntegrationsBundle/Sync/SyncDataExchange/Internal/ReportBuilder/FullObjectReportBuilder.php */
class __TwigTemplate_7989a19795eb954e3e3d6bf8bba6e5ac extends Template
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

namespace Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Internal\\ReportBuilder;

use Mautic\\IntegrationsBundle\\Event\\InternalCompanyEvent;
use Mautic\\IntegrationsBundle\\Event\\InternalContactEvent;
use Mautic\\IntegrationsBundle\\Event\\InternalObjectFindByIdEvent;
use Mautic\\IntegrationsBundle\\Event\\InternalObjectFindEvent;
use Mautic\\IntegrationsBundle\\Exception\\InvalidValueException;
use Mautic\\IntegrationsBundle\\IntegrationEvents;
use Mautic\\IntegrationsBundle\\Sync\\DAO\\DateRange;
use Mautic\\IntegrationsBundle\\Sync\\DAO\\Sync\\Report\\ObjectDAO as ReportObjectDAO;
use Mautic\\IntegrationsBundle\\Sync\\DAO\\Sync\\Report\\ReportDAO;
use Mautic\\IntegrationsBundle\\Sync\\DAO\\Sync\\Request\\ObjectDAO;
use Mautic\\IntegrationsBundle\\Sync\\DAO\\Sync\\Request\\RequestDAO;
use Mautic\\IntegrationsBundle\\Sync\\Exception\\FieldNotFoundException;
use Mautic\\IntegrationsBundle\\Sync\\Exception\\ObjectNotFoundException;
use Mautic\\IntegrationsBundle\\Sync\\Logger\\DebugLogger;
use Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Internal\\ObjectProvider;
use Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\MauticSyncDataExchange;
use Mautic\\LeadBundle\\Entity\\Company;
use Mautic\\LeadBundle\\Entity\\Lead;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;

class FullObjectReportBuilder
{
    public function __construct(
        private FieldBuilder \$fieldBuilder,
        private ObjectProvider \$objectProvider,
        private EventDispatcherInterface \$dispatcher,
    ) {
    }

    public function buildReport(RequestDAO \$requestDAO): ReportDAO
    {
        \$syncReport       = new ReportDAO(\$requestDAO->getSyncToIntegration());
        \$requestedObjects = \$requestDAO->getObjects();
        \$limit            = 200;
        \$start            = \$limit * (\$requestDAO->getSyncIteration() - 1);

        foreach (\$requestedObjects as \$requestedObjectDAO) {
            try {
                DebugLogger::log(
                    \$requestDAO->getSyncToIntegration(),
                    sprintf(
                        \x27Searching for %s objects between %s and %s (%d,%d)\x27,
                        \$requestedObjectDAO->getObject(),
                        \$requestedObjectDAO->getFromDateTime()->format(DATE_ATOM),
                        \$requestedObjectDAO->getToDateTime()->format(DATE_ATOM),
                        \$start,
                        \$limit
                    ),
                    self::class.\x27:\x27.__FUNCTION__
                );

                \$event = new InternalObjectFindEvent(
                    \$this->objectProvider->getObjectByName(\$requestedObjectDAO->getObject())
                );

                if (\$requestDAO->getInputOptionsDAO()->getMauticObjectIds()) {
                    \$idChunks = array_chunk(\$requestDAO->getInputOptionsDAO()->getMauticObjectIds()->getObjectIdsFor(\$requestedObjectDAO->getObject()), \$limit);
                    \$idChunk  = \$idChunks[\$requestDAO->getSyncIteration() - 1] ?? [];
                    \$event->setIds(\$idChunk);
                } else {
                    \$event->setDateRange(
                        new DateRange(
                            \$requestedObjectDAO->getFromDateTime(),
                            \$requestedObjectDAO->getToDateTime()
                        )
                    );
                    \$event->setStart(\$start);
                    \$event->setLimit(\$limit);
                }

                \$this->dispatcher->dispatch(
                    \$event,
                    IntegrationEvents::INTEGRATION_FIND_INTERNAL_RECORDS
                );

                \$foundObjects = \$event->getFoundObjects();

                \$this->processObjects(\$requestedObjectDAO, \$syncReport, \$foundObjects);
            } catch (ObjectNotFoundException \$exception) {
                DebugLogger::log(
                    MauticSyncDataExchange::NAME,
                    \$exception->getMessage(),
                    self::class.\x27:\x27.__FUNCTION__
                );
            }
        }

        return \$syncReport;
    }

    /**
     * @throws ObjectNotFoundException
     */
    private function processObjects(ObjectDAO \$requestedObjectDAO, ReportDAO \$syncReport, array \$foundObjects): void
    {
        \$fields = \$requestedObjectDAO->getFields();

        if (\$this->dispatcher->hasListeners(IntegrationEvents::INTEGRATION_FIND_INTERNAL_RECORD)) {
            \$event = new InternalObjectFindByIdEvent(\$this->objectProvider->getObjectByName(\$requestedObjectDAO->getObject()));
        }

        foreach (\$foundObjects as \$object) {
            \$modifiedDateTime = new \\DateTime(
                !empty(\$object[\x27date_modified\x27]) ? \$object[\x27date_modified\x27] : \$object[\x27date_added\x27],
                new \\DateTimeZone(\x27UTC\x27)
            );
            \$reportObjectDAO = new ReportObjectDAO(\$requestedObjectDAO->getObject(), \$object[\x27id\x27], \$modifiedDateTime);
            \$syncReport->addObject(\$reportObjectDAO);

            if (isset(\$event)) {
                // Update object id rather than creating the event again.
                \$event->setId((int) \$object[\x27id\x27]);
                \$this->dispatcher->dispatch(\$event, IntegrationEvents::INTEGRATION_FIND_INTERNAL_RECORD);

                if (!\$event->getEntity()) {
                    // Object not found, continue.
                    continue;
                }

                try {
                    \$this->dispatchBeforeFieldChangesEvent(\$syncReport->getIntegration(), \$event->getEntity());
                } catch (InvalidValueException) {
                    // Object is not eligible, continue.
                    continue;
                }
            }

            foreach (\$fields as \$field) {
                try {
                    \$reportFieldDAO = \$this->fieldBuilder->buildObjectField(\$field, \$object, \$requestedObjectDAO, \$syncReport->getIntegration());
                    \$reportObjectDAO->addField(\$reportFieldDAO);
                } catch (FieldNotFoundException \$exception) {
                    // Field is not supported so keep going
                    DebugLogger::log(
                        MauticSyncDataExchange::NAME,
                        \$exception->getMessage(),
                        self::class.\x27:\x27.__FUNCTION__
                    );
                }
            }
        }
    }

    /**
     * @throws InvalidValueException
     */
    private function dispatchBeforeFieldChangesEvent(string \$integrationName, object \$object): void
    {
        if (\$object instanceof Lead) {
            if (\$this->dispatcher->hasListeners(IntegrationEvents::INTEGRATION_BEFORE_FULL_CONTACT_REPORT_BUILD)) {
                \$this->dispatcher->dispatch(
                    new InternalContactEvent(\$integrationName, \$object),
                    IntegrationEvents::INTEGRATION_BEFORE_FULL_CONTACT_REPORT_BUILD
                );
            }

            return;
        }

        if (\$object instanceof Company) {
            if (\$this->dispatcher->hasListeners(IntegrationEvents::INTEGRATION_BEFORE_FULL_COMPANY_REPORT_BUILD)) {
                \$this->dispatcher->dispatch(
                    new InternalCompanyEvent(\$integrationName, \$object),
                    IntegrationEvents::INTEGRATION_BEFORE_FULL_COMPANY_REPORT_BUILD
                );
            }

            return;
        }

        throw new InvalidValueException(\x27An object type should be specified. None matches.\x27);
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
        return "@bundles/IntegrationsBundle/Sync/SyncDataExchange/Internal/ReportBuilder/FullObjectReportBuilder.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Sync/SyncDataExchange/Internal/ReportBuilder/FullObjectReportBuilder.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Sync/SyncDataExchange/Internal/ReportBuilder/FullObjectReportBuilder.php");
    }
}
