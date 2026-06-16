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

/* @bundles/LeadBundle/Model/ImportModel.php */
class __TwigTemplate_343543e8f0693948041582a8f8022a1c extends Template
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

namespace Mautic\\LeadBundle\\Model;

use Doctrine\\ORM\\EntityManagerInterface;
use Doctrine\\ORM\\Exception\\ORMException;
use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;
use Mautic\\CoreBundle\\Helper\\Chart\\LineChart;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\CsvHelper;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\FormModel;
use Mautic\\CoreBundle\\Model\\NotificationModel;
use Mautic\\CoreBundle\\ProcessSignal\\ProcessSignalService;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\LeadBundle\\Entity\\Company;
use Mautic\\LeadBundle\\Entity\\Import;
use Mautic\\LeadBundle\\Entity\\ImportRepository;
use Mautic\\LeadBundle\\Entity\\LeadEventLog;
use Mautic\\LeadBundle\\Entity\\LeadEventLogRepository;
use Mautic\\LeadBundle\\Event\\ImportEvent;
use Mautic\\LeadBundle\\Event\\ImportProcessEvent;
use Mautic\\LeadBundle\\Exception\\ImportDelayedException;
use Mautic\\LeadBundle\\Exception\\ImportFailedException;
use Mautic\\LeadBundle\\Helper\\Progress;
use Mautic\\LeadBundle\\LeadEvents;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\HttpKernel\\Exception\\MethodNotAllowedHttpException;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Contracts\\EventDispatcher\\Event;

/**
 * @extends FormModel<Import>
 */
class ImportModel extends FormModel
{
    protected LeadEventLogRepository \$leadEventLogRepo;

    public function __construct(
        protected PathsHelper \$pathsHelper,
        protected LeadModel \$leadModel,
        protected NotificationModel \$notificationModel,
        protected CoreParametersHelper \$config,
        protected CompanyModel \$companyModel,
        EntityManagerInterface \$em,
        CorePermissions \$security,
        EventDispatcherInterface \$dispatcher,
        UrlGeneratorInterface \$router,
        Translator \$translator,
        UserHelper \$userHelper,
        LoggerInterface \$mauticLogger,
        private ProcessSignalService \$processSignalService,
    ) {
        \$this->leadEventLogRepo  = \$leadModel->getEventLogRepository();

        parent::__construct(\$em, \$security, \$dispatcher, \$router, \$translator, \$userHelper, \$mauticLogger, \$config);
    }

    /**
     * Returns the Import entity which should be processed next.
     *
     * @return Import|null
     */
    public function getImportToProcess()
    {
        \$result = \$this->getRepository()->getImportsWithStatuses([Import::QUEUED, Import::DELAYED], 1);

        if (isset(\$result[0]) && \$result[0] instanceof Import) {
            return \$result[0];
        }

        return null;
    }

    /**
     * Compares current number of imports in progress with the limit from the configuration.
     */
    public function checkParallelImportLimit(): bool
    {
        \$parallelImportLimit = \$this->getParallelImportLimit();
        \$importsInProgress   = \$this->getRepository()->countImportsInProgress();

        return !(\$importsInProgress >= \$parallelImportLimit);
    }

    /**
     * Returns parallel import limit from the configuration.
     *
     * @param int \$default
     *
     * @return int
     */
    public function getParallelImportLimit(\$default = 1)
    {
        return \$this->config->get(\x27parallel_import_limit\x27, \$default);
    }

    /**
     * Generates a HTML link to the import detail.
     */
    public function generateLink(Import \$import, ?string \$text = null): string
    {
        \$linkText = \$text ?? \$import->getOriginalFile().\x27 (\x27.\$import->getId().\x27)\x27;

        return \x27<a href=\"\x27.\$this->router->generate(
            \x27mautic_import_action\x27,
            [\x27objectAction\x27 => \x27view\x27, \x27object\x27 => \x27lead\x27, \x27objectId\x27 => \$import->getId()]
        ).\x27\" data-toggle=\"ajax\">\x27.\$linkText.\x27</a>\x27;
    }

    /**
     * Check if there are some IN_PROGRESS imports which got stuck for a while.
     * Set those as failed.
     */
    public function setGhostImportsAsFailed()
    {
        \$ghostDelay = 2;
        \$imports    = \$this->getRepository()->getGhostImports(\$ghostDelay, 5);

        if (empty(\$imports)) {
            return null;
        }

        foreach (\$imports as \$import) {
            \$import->setStatus(\$import::FAILED)
                ->setStatusInfo(\$this->translator->trans(\x27mautic.lead.import.ghost.limit.hit\x27, [\x27%limit%\x27 => \$ghostDelay]))
                ->removeFile();

            if (\$import->getCreatedBy()) {
                \$this->notificationModel->addNotification(
                    \$this->translator->trans(
                        \x27mautic.lead.import.result.info\x27,
                        [\x27%import%\x27 => \$this->generateLink(\$import)]
                    ),
                    \x27info\x27,
                    false,
                    \$this->translator->trans(\x27mautic.lead.import.failed\x27, [\x27%reason%\x27 =>  \$import->getStatusInfo()]),
                    \x27ri-download-line\x27,
                    null,
                    \$this->em->getReference(\\Mautic\\UserBundle\\Entity\\User::class, \$import->getCreatedBy())
                );
            }
        }

        \$this->saveEntities(\$imports);
    }

    /**
     * Start import. This is meant for the CLI command since it will import
     * the whole file at once.
     *
     * @param int   \$limit Number of records to import before delaying the import. 0 will import all
     * @param float \$start Start time for timing calculation
     *
     * @throws ImportFailedException
     * @throws ImportDelayedException
     */
    public function beginImport(Import \$import, Progress \$progress, \$limit = 0, ?float \$start = null): void
    {
        if (null === \$start) {
            \$start = microtime(true);
        }

        \$this->setGhostImportsAsFailed();

        if (!\$import) {
            \$msg = \x27import is empty, closing the import process\x27;
            \$this->logDebug(\$msg, \$import);
            throw new ImportFailedException(\$msg);
        }

        if (!\$import->canProceed()) {
            \$this->saveEntity(\$import);
            \$msg = \x27import cannot be processed because \x27.\$import->getStatusInfo();
            \$this->logDebug(\$msg, \$import);
            throw new ImportFailedException(\$msg);
        }

        if (!\$this->checkParallelImportLimit()) {
            \$info = \$this->translator->trans(
                \x27mautic.lead.import.parallel.limit.hit\x27,
                [\x27%limit%\x27 => \$this->getParallelImportLimit()]
            );
            \$import->setStatus(\$import::DELAYED)->setStatusInfo(\$info);
            \$this->saveEntity(\$import);
            \$msg = \x27import is delayed because parrallel limit was hit. \x27.\$import->getStatusInfo();
            \$this->logDebug(\$msg, \$import);
            throw new ImportDelayedException(\$msg);
        }

        \$processed = \$import->getProcessedRows();
        \$total     = \$import->getLineCount();
        \$pending   = \$total - \$processed;

        if (\$limit && \$limit < \$pending) {
            \$processed = 0;
            \$total     = \$limit;
        }

        \$progress->setTotal(\$total);
        \$progress->setDone(\$processed);

        \$import->start();

        // Save the start changes so the user could see it
        \$this->saveEntity(\$import);
        \$this->logDebug(\x27The background import is about to start\x27, \$import);

        try {
            if (!\$this->process(\$import, \$progress, \$limit)) {
                throw new ImportFailedException(\$import->getStatusInfo());
            }
        } catch (ORMException \$e) {
            // The EntityManager is probably closed. The entity cannot be saved.
            \$info = \$this->translator->trans(
                \x27mautic.lead.import.database.exception\x27,
                [\x27%message%\x27 => \$e->getMessage()]
            );

            \$import->setStatus(\$import::DELAYED)->setStatusInfo(\$info);

            throw new ImportFailedException(\x27Database had been overloaded\x27);
        }

        \$import->end();
        \$this->logDebug(\x27The background import has ended\x27, \$import);

        // Save the end changes so the user could see it
        \$this->saveEntity(\$import);

        if (\$import->getCreatedBy()) {
            \$this->notificationModel->addNotification(
                \$this->translator->trans(
                    \x27mautic.lead.import.result\x27,
                    [
                        \x27%lines%\x27   => \$import->getProcessedRows(),
                        \x27%created%\x27 => \$import->getInsertedCount(),
                        \x27%updated%\x27 => \$import->getUpdatedCount(),
                        \x27%ignored%\x27 => \$import->getIgnoredCount(),
                        \x27%time%\x27    => round(microtime(true) - \$start, 2),
                    ]
                ),
                \x27info\x27,
                false,
                \$this->generateLink(\$import, \$this->translator->trans(\x27mautic.lead.import.completed\x27)),
                \x27ri-download-line\x27,
                null,
                \$this->em->getReference(\\Mautic\\UserBundle\\Entity\\User::class, \$import->getCreatedBy())
            );
        }
    }

    /**
     * Import the CSV file from configuration in the \$import entity.
     *
     * @param int \$limit Number of records to import before delaying the import
     */
    public function process(Import \$import, Progress \$progress, \$limit = 0): bool
    {
        try {
            \$file = new \\SplFileObject(\$import->getFilePath());
        } catch (\\Exception \$e) {
            \$import->setStatusInfo(\x27SplFileObject cannot read the file. \x27.\$e->getMessage());
            \$import->setStatus(Import::FAILED);
            \$this->logDebug(\x27import cannot be processed because \x27.\$import->getStatusInfo(), \$import);

            return false;
        }

        \$lastImportedLine = \$import->getLastLineImported();
        \$headers          = \$import->getHeaders();
        \$headerCount      = count(\$headers);
        \$config           = \$import->getParserConfig();
        \$counter          = 0;

        \$file->seek(\$lastImportedLine);

        \$lineNumber = \$lastImportedLine + 1;
        \$this->logDebug(\x27The import is starting on line \x27.\$lineNumber, \$import);

        \$batchSize = \$config[\x27batchlimit\x27];

        // Convert to field names
        array_walk(\$headers, function (&\$val): void {
            \$val = strtolower(InputHelper::alphanum(\$val, false, \x27_\x27));
        });

        while (\$batchSize && !\$file->eof()) {
            \$string = \$file->current();
            \$file->next();
            \$data = CsvHelper::strGetCsv(\$string, \$config[\x27delimiter\x27], \$config[\x27enclosure\x27], \$config[\x27escape\x27]);
            \$import->setLastLineImported(\$lineNumber);

            // Ignore the header row
            if (1 === \$lineNumber) {
                ++\$lineNumber;
                continue;
            }

            // Ensure the progress is changing
            ++\$lineNumber;
            --\$batchSize;
            \$progress->increase();

            \$errorMessage = null;
            \$eventLog     = \$this->initEventLog(\$import, \$lineNumber);

            if (\$this->isEmptyCsvRow(\$data)) {
                \$errorMessage = \x27mautic.lead.import.error.line_empty\x27;
            }

            if (\$this->hasMoreValuesThanColumns(\$data, \$headerCount)) {
                \$errorMessage = \x27mautic.lead.import.error.header_mismatch\x27;
            }

            if (!\$errorMessage) {
                \$data = \$this->trimArrayValues(\$data);
                if (!array_filter(\$data)) {
                    continue;
                }

                \$data  = array_combine(\$headers, \$data);
                \$event = new ImportProcessEvent(\$import, \$eventLog, \$data);
                try {
                    \$this->dispatcher->dispatch(\$event, LeadEvents::IMPORT_ON_PROCESS);

                    if (\$event->wasMerged()) {
                        \$this->logDebug(\x27Entity on line \x27.\$lineNumber.\x27 has been updated\x27, \$import);
                        \$import->increaseUpdatedCount();
                    } else {
                        \$this->logDebug(\x27Entity on line \x27.\$lineNumber.\x27 has been created\x27, \$import);
                        \$import->increaseInsertedCount();
                    }
                } catch (\\Exception \$e) {
                    // Email validation likely failed
                    \$errorMessage = \$e->getMessage();
                }
            }

            if (\$errorMessage) {
                // Log the error first
                \$import->increaseIgnoredCount();
                \$this->logDebug(\x27Line \x27.\$lineNumber.\x27 error: \x27.\$errorMessage, \$import);
                if (!\$this->em->isOpen()) {
                    // Something bad must have happened if the entity manager is closed.
                    // We will not be able to save any entities.
                    throw new ORMException(\$errorMessage);
                }
                // This should be called only if the entity manager is open
                \$this->logImportRowError(\$eventLog, \$errorMessage);
            } else {
                // adding warning logs for partial imports.
                if (\$event->getWarnings()) {
                    \$eventLog->addProperty(\x27error\x27, implode(\x27\\n\x27, \$event->getWarnings()))
                        ->setAction(\x27failed\x27);
                }
                \$this->leadEventLogRepo->saveEntity(\$eventLog);
            }

            // Release entities in Doctrine\x27s memory to prevent memory leak
            \$this->em->detach(\$eventLog);
            if (null !== \$leadEntity = \$eventLog->getLead()) {
                \$this->em->detach(\$leadEntity);

                \$company        = \$leadEntity->getCompany();
                \$primaryCompany = \$leadEntity->getPrimaryCompany();
                if (\$company instanceof Company) {
                    \$this->em->detach(\$company);
                }
                if (\$primaryCompany instanceof Company) {
                    \$this->em->detach(\$primaryCompany);
                }
            }
            \$eventLog = null;
            \$data     = null;

            // Save Import entity once per batch so the user could see the progress
            if (0 === \$batchSize && \$import->isBackgroundProcess()) {
                \$isPublished = \$this->getRepository()->getValue(\$import->getId(), \x27is_published\x27);

                if (!\$isPublished) {
                    \$import->setStatus(\$import::STOPPED);
                }

                \$this->saveEntity(\$import);
                \$this->dispatchEvent(\x27batch_processed\x27, \$import);

                // Stop the import loop if the import got unpublished
                if (!\$isPublished) {
                    \$this->logDebug(\x27The import has been unpublished. Stopping the import now.\x27, \$import);
                    break;
                }

                \$batchSize = \$config[\x27batchlimit\x27];
            }

            if (\$this->processSignalService->isSignalCaught()) {
                break;
            }

            ++\$counter;
            if (\$limit && \$counter >= \$limit) {
                break;
            }
        }

        \$isPublished = (bool) \$this->getRepository()->getValue(\$import->getId(), \x27is_published\x27);
        if (\$isPublished && \$import->getLastLineImported() < \$import->getLineCount()) {
            \$import->setStatus(\$import::DELAYED);
            \$this->saveEntity(\$import);
        }

        // Close the file
        \$file = null;

        return true;
    }

    /**
     * Check if the CSV row has more values than the CSV header has columns.
     * If it is less, generate empty values for the rest of the missing values.
     * If it is more, return true.
     *
     * @param int \$headerCount
     */
    public function hasMoreValuesThanColumns(array &\$data, \$headerCount): bool
    {
        \$dataCount = count(\$data);

        if (\$headerCount !== \$dataCount) {
            \$diffCount = (\$headerCount - \$dataCount);

            if (\$diffCount > 0) {
                // Fill in the data with empty string
                \$fill = array_fill(\$dataCount, \$diffCount, \x27\x27);
                \$data = \$data + \$fill;
            } else {
                return true;
            }
        }

        return false;
    }

    /**
     * Trim all values in a one dymensional array.
     */
    public function trimArrayValues(array \$data): array
    {
        return array_map(\x27trim\x27, \$data);
    }

    /**
     * Decide whether the CSV row is empty.
     *
     * @param mixed \$row
     */
    public function isEmptyCsvRow(\$row): bool
    {
        if (!is_array(\$row) || empty(\$row)) {
            return true;
        }

        if (1 === count(\$row) && (\x27\x27 === \$row[0] || null === \$row[0])) {
            return true;
        }

        return !array_filter(\$row);
    }

    /**
     * Save log about errored line.
     *
     * @param string \$errorMessage
     */
    public function logImportRowError(LeadEventLog \$eventLog, \$errorMessage): void
    {
        \$eventLog->addProperty(\x27error\x27, \$this->translator->trans(\$errorMessage))
            ->setAction(\x27failed\x27);

        \$this->leadEventLogRepo->saveEntity(\$eventLog);
    }

    /**
     * Initialize LeadEventLog object and configure it as the import event.
     *
     * @param int \$lineNumber
     */
    public function initEventLog(Import \$import, \$lineNumber): LeadEventLog
    {
        \$eventLog = new LeadEventLog();
        \$eventLog->setUserId(\$import->getModifiedBy())
            ->setUserName(\$import->getModifiedByUser())
            ->setBundle(\$import->getObject())
            ->setObject(\x27import\x27)
            ->setObjectId(\$import->getId())
            ->setProperties(
                [
                    \x27line\x27 => \$lineNumber,
                    \x27file\x27 => \$import->getOriginalFile(),
                ]
            );

        return \$eventLog;
    }

    /**
     * Get line chart data of imported rows.
     *
     * @param string \$unit       {@link php.net/manual/en/function.date.php#refsect1-function.date-parameters}
     * @param string \$dateFormat
     * @param array  \$filter
     */
    public function getImportedRowsLineChartData(\$unit, \\DateTimeInterface \$dateFrom, \\DateTimeInterface \$dateTo, \$dateFormat = null, \$filter = []): array
    {
        \$filter[\x27object\x27] = \x27import\x27;
        \$filter[\x27bundle\x27] = \x27lead\x27;

        // Clear the times for display by minutes
        /** @var \\DateTime \$dateFrom */
        /** @var \\DateTime \$dateTo */
        \$dateFrom->modify(\x27-1 minute\x27);
        \$dateFrom->setTime(\$dateFrom->format(\x27H\x27), \$dateFrom->format(\x27i\x27), 0);
        \$dateTo->modify(\x27+1 minute\x27);
        \$dateTo->setTime(\$dateTo->format(\x27H\x27), \$dateTo->format(\x27i\x27), 0);

        \$query = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo, \$unit);
        \$chart = new LineChart(\$unit, \$dateFrom, \$dateTo, \$dateFormat);
        \$data  = \$query->fetchTimeData(\x27lead_event_log\x27, \x27date_added\x27, \$filter);

        \$chart->setDataset(\$this->translator->trans(\x27mautic.lead.import.processed.rows\x27), \$data);

        return \$chart->render();
    }

    /**
     * Returns a list of failed rows for the import.
     *
     * @param int    \$importId
     * @param string \$object
     *
     * @return array|null
     */
    public function getFailedRows(\$importId = null, \$object = \x27lead\x27)
    {
        if (!\$importId) {
            return null;
        }

        return \$this->getEventLogRepository()->getFailedRows(\$importId, [\x27select\x27 => \x27properties,id\x27], \$object);
    }

    /**
     * @return ImportRepository
     */
    public function getRepository()
    {
        return \$this->em->getRepository(Import::class);
    }

    /**
     * @return LeadEventLogRepository
     */
    public function getEventLogRepository()
    {
        return \$this->em->getRepository(LeadEventLog::class);
    }

    public function getPermissionBase(): string
    {
        return \x27lead:imports\x27;
    }

    /**
     * Returns a unique name of a CSV file based on time.
     */
    public function getUniqueFileName(): string
    {
        return (new DateTimeHelper())->toUtcString(\x27YmdHis\x27).\x27.csv\x27;
    }

    /**
     * Returns a full path to the import dir.
     */
    public function getImportDir(): string
    {
        return \$this->pathsHelper->getImportLeadsPath();
    }

    /**
     * Get a specific entity or generate a new one if id is empty.
     */
    public function getEntity(\$id = null): ?Import
    {
        if (null === \$id) {
            return new Import();
        }

        return parent::getEntity(\$id);
    }

    /**
     * @throws MethodNotAllowedHttpException
     */
    protected function dispatchEvent(\$action, &\$entity, \$isNew = false, ?Event \$event = null): ?Event
    {
        if (!\$entity instanceof Import) {
            throw new MethodNotAllowedHttpException([\x27Import\x27]);
        }

        switch (\$action) {
            case \x27pre_save\x27:
                \$name = LeadEvents::IMPORT_PRE_SAVE;
                break;
            case \x27post_save\x27:
                \$name = LeadEvents::IMPORT_POST_SAVE;
                break;
            case \x27pre_delete\x27:
                \$name = LeadEvents::IMPORT_PRE_DELETE;
                break;
            case \x27post_delete\x27:
                \$name = LeadEvents::IMPORT_POST_DELETE;
                break;
            case \x27batch_processed\x27:
                \$name = LeadEvents::IMPORT_BATCH_PROCESSED;
                break;
            default:
                return null;
        }

        if (\$this->dispatcher->hasListeners(\$name)) {
            if (empty(\$event)) {
                \$event = new ImportEvent(\$entity, \$isNew);
                \$event->setEntityManager(\$this->em);
            }

            \$this->dispatcher->dispatch(\$event, \$name);

            return \$event;
        }

        return null;
    }

    /**
     * Logs a debug message if in dev environment.
     *
     * @param string \$msg
     */
    protected function logDebug(\$msg, ?Import \$import = null)
    {
        if (MAUTIC_ENV === \x27dev\x27) {
            \$importId = \$import ? \x27(\x27.\$import->getId().\x27)\x27 : \x27\x27;
            \$this->logger->debug(sprintf(\x27IMPORT%s: %s\x27, \$importId, \$msg));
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
        return "@bundles/LeadBundle/Model/ImportModel.php";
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
        return new Source("", "@bundles/LeadBundle/Model/ImportModel.php", "/var/www/html/mautic/app/bundles/LeadBundle/Model/ImportModel.php");
    }
}
