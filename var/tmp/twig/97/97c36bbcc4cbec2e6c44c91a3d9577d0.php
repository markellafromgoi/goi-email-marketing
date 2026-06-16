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

/* @bundles/LeadBundle/Controller/ImportController.php */
class __TwigTemplate_fa96143b46c976d1d993b4080910fe4f extends Template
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

namespace Mautic\\LeadBundle\\Controller;

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\CoreBundle\\Controller\\FormController;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\CsvHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Service\\FlashBag;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\FormBundle\\Helper\\FormFieldHelper;
use Mautic\\LeadBundle\\Entity\\Import;
use Mautic\\LeadBundle\\Event\\ImportInitEvent;
use Mautic\\LeadBundle\\Event\\ImportMappingEvent;
use Mautic\\LeadBundle\\Event\\ImportValidateEvent;
use Mautic\\LeadBundle\\Form\\Type\\LeadImportFieldType;
use Mautic\\LeadBundle\\Form\\Type\\LeadImportType;
use Mautic\\LeadBundle\\Helper\\Progress;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\LeadBundle\\Model\\ImportModel;
use Psr\\Log\\LoggerInterface;
use Psr\\Log\\LogLevel;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Filesystem\\Filesystem;
use Symfony\\Component\\Form\\Exception\\LogicException;
use Symfony\\Component\\Form\\FormError;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\HttpFoundation\\File\\Exception\\FileException;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\RedirectResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Component\\Security\\Core\\Exception\\AccessDeniedException;

class ImportController extends FormController
{
    // Steps of the import
    public const STEP_UPLOAD_CSV      = 1;

    public const STEP_MATCH_FIELDS    = 2;

    public const STEP_PROGRESS_BAR    = 3;

    public const STEP_IMPORT_FROM_CSV = 4;

    private ImportModel \$importModel;

    public function __construct(
        FormFactoryInterface \$formFactory,
        FormFieldHelper \$fieldHelper,
        private LoggerInterface \$logger,
        ManagerRegistry \$doctrine,
        ModelFactory \$modelFactory,
        UserHelper \$userHelper,
        CoreParametersHelper \$coreParametersHelper,
        EventDispatcherInterface \$dispatcher,
        Translator \$translator,
        FlashBag \$flashBag,
        private RequestStack \$requestStack,
        CorePermissions \$security,
    ) {
        /** @var ImportModel \$model */
        \$model = \$modelFactory->getModel(\$this->getModelName());

        \$this->importModel = \$model;

        parent::__construct(\$formFactory, \$fieldHelper, \$doctrine, \$modelFactory, \$userHelper, \$coreParametersHelper, \$dispatcher, \$translator, \$flashBag, \$requestStack, \$security);
    }

    /**
     * @param int \$page
     *
     * @return JsonResponse|RedirectResponse
     */
    public function indexAction(Request \$request, \$page = 1): Response
    {
        \$initEvent = \$this->dispatchImportOnInit();
        \$this->requestStack->getSession()->set(\x27mautic.import.object\x27, \$initEvent->objectSingular);

        return \$this->indexStandard(\$request, \$page);
    }

    /**
     * Get items for index list.
     *
     * @param int     \$start
     * @param int     \$limit
     * @param mixed[] \$filter
     * @param string  \$orderBy
     * @param string  \$orderByDir
     * @param mixed[] \$args
     */
    protected function getIndexItems(\$start, \$limit, \$filter, \$orderBy, \$orderByDir, array \$args = []): array
    {
        \$object = \$this->requestStack->getSession()->get(\x27mautic.import.object\x27);

        \$filter[\x27force\x27][] = [
            \x27column\x27 => \$this->importModel->getRepository()->getTableAlias().\x27.object\x27,
            \x27expr\x27   => \x27eq\x27,
            \x27value\x27  => \$object,
        ];

        \$items = \$this->importModel->getEntities(
            array_merge(
                [
                    \x27start\x27      => \$start,
                    \x27limit\x27      => \$limit,
                    \x27filter\x27     => \$filter,
                    \x27orderBy\x27    => \$orderBy,
                    \x27orderByDir\x27 => \$orderByDir,
                ],
                \$args
            )
        );

        \$count = count(\$items);

        return [\$count, \$items];
    }

    /**
     * @param int \$objectId
     *
     * @return array|JsonResponse|RedirectResponse|Response
     */
    public function viewAction(Request \$request, \$objectId)
    {
        return \$this->viewStandard(\$request, \$objectId, \x27import\x27, \x27lead\x27);
    }

    /**
     * Cancel and unpublish the import during manual import.
     *
     * @return JsonResponse|RedirectResponse
     */
    public function cancelAction(Request \$request): Response
    {
        \$initEvent   = \$this->dispatchImportOnInit();
        \$object      = \$initEvent->objectSingular;
        \$fullPath    = \$this->getFullCsvPath(\$object);
        \$import      = \$this->importModel->getEntity(\$this->requestStack->getSession()->get(\x27mautic.lead.import.id\x27, null));

        if (\$import && \$import->getId()) {
            \$import->setStatus(\$import::STOPPED)
                ->setIsPublished(false);
            \$this->importModel->saveEntity(\$import);
        }

        \$this->resetImport(\$object);
        \$this->removeImportFile(\$fullPath);
        \$this->logger->log(LogLevel::INFO, \"Import for file {\$fullPath} was canceled.\");

        return \$this->indexAction(\$request);
    }

    /**
     * Schedules manual import to background queue.
     */
    public function queueAction(Request \$request): Response
    {
        \$initEvent   = \$this->dispatchImportOnInit();
        \$object      = \$initEvent->objectSingular;
        \$fullPath    = \$this->getFullCsvPath(\$object);
        \$import      = \$this->importModel->getEntity(\$this->requestStack->getSession()->get(\x27mautic.lead.import.id\x27, null));

        if (\$import) {
            \$import->setStatus(\$import::QUEUED);
            \$this->importModel->saveEntity(\$import);
        }

        \$this->resetImport(\$object);
        \$this->logger->log(LogLevel::INFO, \"Import for file {\$fullPath} moved to be processed in the background.\");

        return \$this->indexAction(\$request);
    }

    /**
     * @param int  \$objectId
     * @param bool \$ignorePost
     */
    public function newAction(Request \$request, \$objectId = 0, \$ignorePost = false): Response
    {
        \$dispatcher = \$this->dispatcher;

        try {
            \$initEvent = \$this->dispatchImportOnInit();
        } catch (AccessDeniedException \$e) {
            return \$this->accessDenied();
        }

        if (!\$initEvent->objectSupported) {
            return \$this->notFound();
        }

        \$object = \$initEvent->objectSingular;

        \$this->requestStack->getSession()->set(\x27mautic.import.object\x27, \$object);

        // Move the file to cache and rename it
        \$forceStop = \$request->get(\x27cancel\x27, false);
        \$step      = (\$forceStop) ? self::STEP_UPLOAD_CSV : \$this->requestStack->getSession()->get(\x27mautic.\x27.\$object.\x27.import.step\x27, self::STEP_UPLOAD_CSV);
        \$fileName  = \$this->getImportFileName(\$object);
        \$importDir = \$this->getImportDirName();
        \$fullPath  = \$this->getFullCsvPath(\$object);
        \$fs        = new Filesystem();
        \$complete  = false;

        if (!file_exists(\$fullPath) && self::STEP_UPLOAD_CSV !== \$step) {
            // Force step one if the file doesn\x27t exist
            \$this->logger->log(LogLevel::WARNING, \"File {\$fullPath} does not exist anymore. Reseting import to step STEP_UPLOAD_CSV.\");
            \$this->addFlashMessage(\x27mautic.import.file.missing\x27, [\x27%file%\x27 => \$this->getImportFileName(\$object)], FlashBag::LEVEL_ERROR);
            \$step = self::STEP_UPLOAD_CSV;
            \$this->requestStack->getSession()->set(\x27mautic.\x27.\$object.\x27.import.step\x27, self::STEP_UPLOAD_CSV);
        }

        \$progress = (new Progress())->bindArray(\$this->requestStack->getSession()->get(\x27mautic.\x27.\$object.\x27.import.progress\x27, [0, 0]));
        \$import   = \$this->importModel->getEntity();
        \$action   = \$this->generateUrl(\x27mautic_import_action\x27, [\x27object\x27 => \$request->get(\x27object\x27), \x27objectAction\x27 => \x27new\x27]);

        switch (\$step) {
            case self::STEP_UPLOAD_CSV:
                if (\$forceStop) {
                    \$this->resetImport(\$object);
                    \$this->removeImportFile(\$fullPath);
                    \$this->logger->log(LogLevel::WARNING, \"Import for file {\$fullPath} was force-stopped.\");
                }

                \$form = \$this->formFactory->create(LeadImportType::class, [], [\x27action\x27 => \$action]);
                break;
            case self::STEP_MATCH_FIELDS:
                \$mappingEvent = \$dispatcher->dispatch(
                    new ImportMappingEvent(\$request->get(\x27object\x27)),
                    LeadEvents::IMPORT_ON_FIELD_MAPPING
                );

                try {
                    \$form = \$this->formFactory->create(
                        LeadImportFieldType::class,
                        [],
                        [
                            \x27object\x27           => \$object,
                            \x27action\x27           => \$action,
                            \x27all_fields\x27       => \$mappingEvent->fields,
                            \x27import_fields\x27    => \$this->requestStack->getSession()->get(\x27mautic.\x27.\$object.\x27.import.importfields\x27, []),
                            \x27line_count_limit\x27 => \$this->getLineCountLimit(),
                        ]
                    );
                } catch (LogicException \$e) {
                    \$this->resetImport(\$object);
                    \$this->removeImportFile(\$fullPath);
                    \$this->logger->log(LogLevel::INFO, \"Import for file {\$fullPath} failed with: {\$e->getMessage()}.\");

                    return \$this->newAction(\$request, 0, true);
                }

                break;
            case self::STEP_PROGRESS_BAR:
                // Just show the progress form
                \$this->requestStack->getSession()->set(\x27mautic.\x27.\$object.\x27.import.step\x27, self::STEP_IMPORT_FROM_CSV);
                break;

            case self::STEP_IMPORT_FROM_CSV:
                ignore_user_abort(true);

                \$inProgress = \$this->requestStack->getSession()->get(\x27mautic.\x27.\$object.\x27.import.inprogress\x27, false);
                \$checks     = \$this->requestStack->getSession()->get(\x27mautic.\x27.\$object.\x27.import.progresschecks\x27, 1);
                if (!\$inProgress || \$checks > 5) {
                    \$this->requestStack->getSession()->set(\x27mautic.\x27.\$object.\x27.import.inprogress\x27, true);
                    \$this->requestStack->getSession()->set(\x27mautic.\x27.\$object.\x27.import.progresschecks\x27, 1);

                    \$import = \$this->importModel->getEntity(\$this->requestStack->getSession()->get(\x27mautic.\x27.\$object.\x27.import.id\x27, null));

                    if (!\$import->getDateStarted()) {
                        \$import->setDateStarted(new \\DateTime());
                    }

                    \$this->importModel->process(\$import, \$progress);

                    // Clear in progress
                    if (\$progress->isFinished()) {
                        \$import->setStatus(\$import::IMPORTED)
                            ->setDateEnded(new \\DateTime());
                        \$this->resetImport(\$object);
                        \$this->removeImportFile(\$fullPath);
                        \$complete = true;
                    } else {
                        \$complete = false;
                        \$this->requestStack->getSession()->set(\x27mautic.\x27.\$object.\x27.import.inprogress\x27, false);
                        \$this->requestStack->getSession()->set(\x27mautic.\x27.\$object.\x27.import.progress\x27, \$progress->toArray());
                    }

                    \$this->importModel->saveEntity(\$import);

                    break;
                }
                ++\$checks;
                \$this->requestStack->getSession()->set(\x27mautic.\x27.\$object.\x27.import.progresschecks\x27, \$checks);
        }

        // /Check for a submitted form and process it
        if (!\$ignorePost && \x27POST\x27 === \$request->getMethod()) {
            if (!isset(\$form) || \$this->isFormCancelled(\$form)) {
                \$this->resetImport(\$object);
                \$this->removeImportFile(\$fullPath);
                \$reason = isset(\$form) ? \x27the form is empty\x27 : \x27the form was canceled\x27;
                \$this->logger->log(LogLevel::WARNING, \"Import for file {\$fullPath} was aborted because {\$reason}.\");

                return \$this->newAction(\$request, 0, true);
            }

            \$valid = \$this->isFormValid(\$form);
            switch (\$step) {
                case self::STEP_UPLOAD_CSV:
                    if (\$valid) {
                        if (file_exists(\$fullPath)) {
                            unlink(\$fullPath);
                        }

                        \$fileData = \$form[\x27file\x27]->getData();
                        if (!empty(\$fileData)) {
                            \$errorMessage    = null;
                            \$errorParameters = [];
                            try {
                                // Create the import dir recursively
                                \$fs->mkdir(\$importDir);

                                \$fileData->move(\$importDir, \$fileName);

                                \$file = new \\SplFileObject(\$fullPath);

                                \$config = \$form->getData();
                                unset(\$config[\x27file\x27]);
                                unset(\$config[\x27start\x27]);

                                foreach (\$config as \$key => &\$c) {
                                    \$c = htmlspecialchars_decode(\$c);

                                    if (\x27batchlimit\x27 == \$key) {
                                        \$c = (int) \$c;
                                    }
                                }

                                \$this->requestStack->getSession()->set(\x27mautic.\x27.\$object.\x27.import.config\x27, \$config);

                                // Get the headers for matching
                                \$headers = \$file->fgetcsv(\$config[\x27delimiter\x27], \$config[\x27enclosure\x27], \$config[\x27escape\x27]);

                                // Get the number of lines so we can track progress
                                \$file->seek(PHP_INT_MAX);
                                \$linecount = \$file->key();

                                if (!empty(\$headers) && is_array(\$headers)) {
                                    \$headers = CsvHelper::sanitizeHeaders(\$headers);

                                    \$this->requestStack->getSession()->set(\x27mautic.\x27.\$object.\x27.import.headers\x27, \$headers);
                                    \$this->requestStack->getSession()->set(\x27mautic.\x27.\$object.\x27.import.step\x27, self::STEP_MATCH_FIELDS);
                                    \$this->requestStack->getSession()->set(\x27mautic.\x27.\$object.\x27.import.importfields\x27, CsvHelper::convertHeadersIntoFields(\$headers));
                                    \$this->requestStack->getSession()->set(\x27mautic.\x27.\$object.\x27.import.progress\x27, [0, \$linecount]);
                                    \$this->requestStack->getSession()->set(\x27mautic.\x27.\$object.\x27.import.original.file\x27, \$fileData->getClientOriginalName());

                                    return \$this->newAction(\$request, 0, true);
                                }
                            } catch (FileException \$e) {
                                if (str_contains(\$e->getMessage(), \x27upload_max_filesize\x27)) {
                                    \$errorMessage    = \x27mautic.lead.import.filetoolarge\x27;
                                    \$errorParameters = [
                                        \x27%upload_max_filesize%\x27 => ini_get(\x27upload_max_filesize\x27),
                                    ];
                                } else {
                                    \$errorMessage = \x27mautic.lead.import.filenotreadable\x27;
                                }
                            } catch (\\Exception) {
                                \$errorMessage = \x27mautic.lead.import.filenotreadable\x27;
                            } finally {
                                if (!is_null(\$errorMessage)) {
                                    \$form->addError(
                                        new FormError(
                                            \$this->translator->trans(\$errorMessage, \$errorParameters, \x27validators\x27)
                                        )
                                    );
                                }
                            }
                        }
                    }
                    break;
                case self::STEP_MATCH_FIELDS:
                    \$validateEvent = new ImportValidateEvent(\$request->get(\x27object\x27), \$form);

                    \$dispatcher->dispatch(\$validateEvent, LeadEvents::IMPORT_ON_VALIDATE);

                    if (\$validateEvent->hasErrors()) {
                        break;
                    }

                    \$matchedFields = \$validateEvent->getMatchedFields();

                    if (empty(\$matchedFields)) {
                        \$this->resetImport(\$object);
                        \$this->removeImportFile(\$fullPath);
                        \$this->logger->log(LogLevel::WARNING, \"Import for file {\$fullPath} was aborted as there were no matched files found.\");

                        return \$this->newAction(\$request, 0, true);
                    }

                    /** @var Import \$import */
                    \$import = \$this->importModel->getEntity();

                    \$import->setMatchedFields(\$matchedFields)
                        ->setObject(\$object)
                        ->setDir(\$importDir)
                        ->setLineCount(\$this->getLineCount(\$object))
                        ->setFile(\$fileName)
                        ->setOriginalFile(\$this->requestStack->getSession()->get(\x27mautic.\x27.\$object.\x27.import.original.file\x27))
                        ->setDefault(\x27owner\x27, \$validateEvent->getOwnerId())
                        ->setDefault(\x27list\x27, \$validateEvent->getList())
                        ->setDefault(\x27tags\x27, \$validateEvent->getTags())
                        ->setDefault(\x27skip_if_exists\x27, \$validateEvent->getSkipIfExists())
                        ->setHeaders(\$this->requestStack->getSession()->get(\x27mautic.\x27.\$object.\x27.import.headers\x27))
                        ->setParserConfig(\$this->requestStack->getSession()->get(\x27mautic.\x27.\$object.\x27.import.config\x27));

                    \$successMessage = \x27mautic.lead.batch.import.created\x27;
                    if (!\$this->security->isGranted(\$this->getPermissionBase().\x27:publish\x27)) {
                        \$import->setIsPublished(false);
                        \$successMessage = \x27mautic.lead.batch.import.created.unpublished\x27;
                    }

                    // In case the user chose to import in browser
                    if (\$this->importInBrowser(\$form, \$object)) {
                        \$import->setStatus(\$import::MANUAL);
                        \$this->requestStack->getSession()->set(\x27mautic.\x27.\$object.\x27.import.step\x27, self::STEP_PROGRESS_BAR);
                    }
                    \$this->importModel->saveEntity(\$import);
                    \$this->requestStack->getSession()->set(\x27mautic.\x27.\$object.\x27.import.id\x27, \$import->getId());
                    // In case the user decided to queue the import
                    if (\$this->importInCli(\$form, \$object)) {
                        \$this->addFlashMessage(\$successMessage);
                        \$this->resetImport(\$object);

                        return \$this->indexAction(\$request);
                    }

                    return \$this->newAction(\$request, 0, true);
                default:
                    // Done or something wrong

                    \$this->resetImport(\$object);
                    \$this->removeImportFile(\$fullPath);
                    \$this->logger->log(LogLevel::ERROR, \"Import for file {\$fullPath} was aborted for unknown step of \x27{\$step}\x27\");

                    break;
            }
        }

        if (self::STEP_UPLOAD_CSV === \$step || self::STEP_MATCH_FIELDS === \$step) {
            \$contentTemplate = \x27@MauticLead/Import/new.html.twig\x27;
            \$viewParameters  = [
                \x27form\x27       => \$form->createView(),
                \x27objectName\x27 => \$initEvent->objectName,
            ];
        } else {
            \$contentTemplate = \x27@MauticLead/Import/progress.html.twig\x27;
            \$viewParameters  = [
                \x27progress\x27         => \$progress,
                \x27import\x27           => \$import,
                \x27complete\x27         => \$complete,
                \x27failedRows\x27       => \$this->importModel->getFailedRows(\$import->getId(), \$import->getObject()),
                \x27objectName\x27       => \$initEvent->objectName,
                \x27indexRoute\x27       => \$initEvent->indexRoute,
                \x27indexRouteParams\x27 => \$initEvent->indexRouteParams,
            ];
        }

        if (!\$complete && \$request->query->has(\x27importbatch\x27)) {
            // Ajax request to batch process so just return ajax response unless complete

            \$response = new JsonResponse([\x27success\x27 => 1, \x27ignore_wdt\x27 => 1]);
        } else {
            \$viewParameters[\x27step\x27] = \$step;

            \$response = \$this->delegateView(
                [
                    \x27viewParameters\x27  => \$viewParameters,
                    \x27contentTemplate\x27 => \$contentTemplate,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \$initEvent->activeLink,
                        \x27mauticContent\x27 => \x27leadImport\x27,
                        \x27route\x27         => \$this->generateUrl(
                            \x27mautic_import_action\x27,
                            [
                                \x27object\x27       => \$initEvent->routeObjectName,
                                \x27objectAction\x27 => \x27new\x27,
                            ]
                        ),
                        \x27step\x27     => \$step,
                        \x27progress\x27 => \$progress,
                    ],
                ]
            );
        }
        // For uploading file Keep-Alive should not be used.
        \$response->headers->set(\x27Connection\x27, \x27close\x27);

        return \$response;
    }

    /**
     * Returns line count from the session.
     *
     * @param string \$object
     *
     * @return int
     */
    protected function getLineCount(\$object)
    {
        \$progress = \$this->requestStack->getSession()->get(\x27mautic.\x27.\$object.\x27.import.progress\x27, [0, 0]);

        return \$progress[1] ?? 0;
    }

    /**
     * Decide whether the import will be processed in client\x27s browser.
     *
     * @param FormInterface<mixed> \$form
     * @param string               \$object
     */
    protected function importInBrowser(FormInterface \$form, \$object): bool
    {
        \$browserImportLimit = \$this->getLineCountLimit();

        if (\$browserImportLimit && \$this->getLineCount(\$object) < \$browserImportLimit) {
            return true;
        } elseif (!\$browserImportLimit && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked()) {
            return true;
        }

        return false;
    }

    protected function getLineCountLimit()
    {
        return \$this->coreParametersHelper->get(\x27background_import_if_more_rows_than\x27, 0);
    }

    /**
     * Decide whether the import will be queued to be processed by the CLI command in the background.
     *
     * @param FormInterface<mixed> \$form
     * @param string               \$object
     */
    protected function importInCli(FormInterface \$form, \$object): bool
    {
        \$browserImportLimit = \$this->getLineCountLimit();

        if (\$browserImportLimit && \$this->getLineCount(\$object) >= \$browserImportLimit) {
            return true;
        } elseif (!\$browserImportLimit && \$this->getFormButton(\$form, [\x27buttons\x27, \x27apply\x27])->isClicked()) {
            return true;
        }

        return false;
    }

    /**
     * Generates import directory path.
     */
    protected function getImportDirName(): string
    {
        return \$this->importModel->getImportDir();
    }

    /**
     * Generates unique import directory name inside the cache dir if not stored in the session.
     * If it exists in the session, returns that one.
     *
     * @param string \$object
     *
     * @return string
     */
    protected function getImportFileName(\$object)
    {
        // Return the dir path from session if exists
        if (\$fileName = \$this->requestStack->getSession()->get(\x27mautic.\x27.\$object.\x27.import.file\x27)) {
            return \$fileName;
        }

        \$fileName = \$this->importModel->getUniqueFileName();

        // Set the dir path to session
        \$this->requestStack->getSession()->set(\x27mautic.\x27.\$object.\x27.import.file\x27, \$fileName);

        return \$fileName;
    }

    /**
     * Return full absolute path to the CSV file.
     *
     * @param string \$object
     */
    protected function getFullCsvPath(\$object): string
    {
        return \$this->getImportDirName().\x27/\x27.\$this->getImportFileName(\$object);
    }

    private function resetImport(string \$object): void
    {
        \$this->requestStack->getSession()->set(\x27mautic.\x27.\$object.\x27.import.headers\x27, []);
        \$this->requestStack->getSession()->set(\x27mautic.\x27.\$object.\x27.import.file\x27, null);
        \$this->requestStack->getSession()->set(\x27mautic.\x27.\$object.\x27.import.step\x27, self::STEP_UPLOAD_CSV);
        \$this->requestStack->getSession()->set(\x27mautic.\x27.\$object.\x27.import.progress\x27, [0, 0]);
        \$this->requestStack->getSession()->set(\x27mautic.\x27.\$object.\x27.import.inprogress\x27, false);
        \$this->requestStack->getSession()->set(\x27mautic.\x27.\$object.\x27.import.importfields\x27, []);
        \$this->requestStack->getSession()->set(\x27mautic.\x27.\$object.\x27.import.original.file\x27, null);
        \$this->requestStack->getSession()->set(\x27mautic.\x27.\$object.\x27.import.id\x27, null);
    }

    private function removeImportFile(string \$filepath): void
    {
        if (file_exists(\$filepath) && is_readable(\$filepath)) {
            unlink(\$filepath);

            \$this->logger->log(LogLevel::WARNING, \"File {\$filepath} was removed.\");
        }
    }

    /**
     * @return mixed[]
     */
    public function getViewArguments(array \$args, \$action): array
    {
        switch (\$action) {
            case \x27view\x27:
                /** @var Import \$entity */
                \$entity = \$args[\x27entity\x27];

                \$args[\x27viewParameters\x27] = array_merge(
                    \$args[\x27viewParameters\x27],
                    [
                        \x27failedRows\x27        => \$this->importModel->getFailedRows(\$entity->getId(), \$entity->getObject()),
                        \x27importedRowsChart\x27 => \$entity->getDateStarted() ? \$this->importModel->getImportedRowsLineChartData(
                            \x27i\x27,
                            \$entity->getDateStarted(),
                            \$entity->getDateEnded() ?: \$entity->getDateModified(),
                            null,
                            [
                                \x27object_id\x27 => \$entity->getId(),
                            ]
                        ) : [],
                    ]
                );

                break;
        }

        return \$args;
    }

    /**
     * Support non-index pages such as modal forms.
     */
    protected function generateUrl(string \$route, array \$parameters = [], int \$referenceType = UrlGeneratorInterface::ABSOLUTE_PATH): string
    {
        if (!isset(\$parameters[\x27object\x27])) {
            \$request              = \$this->getCurrentRequest();
            \$parameters[\x27object\x27] = \$request->get(\x27object\x27, \x27contacts\x27);
        }

        return parent::generateUrl(\$route, \$parameters, \$referenceType);
    }

    protected function getModelName(): string
    {
        return \x27lead.import\x27;
    }

    protected function getSessionBase(\$objectId = null): string
    {
        \$initEvent = \$this->dispatchImportOnInit();
        \$object    = \$initEvent->objectSingular;

        return \$object.\x27.import\x27.((\$objectId) ? \x27.\x27.\$objectId : \x27\x27);
    }

    protected function getPermissionBase()
    {
        return \$this->getModel(\$this->getModelName())->getPermissionBase();
    }

    protected function getRouteBase(): string
    {
        return \x27import\x27;
    }

    protected function getTemplateBase(): string
    {
        return \x27@MauticLead/Import\x27;
    }

    /**
     * Provide the name of the column which is used for default ordering.
     */
    protected function getDefaultOrderColumn(): string
    {
        return \x27dateAdded\x27;
    }

    /**
     * Provide the direction for default ordering.
     */
    protected function getDefaultOrderDirection(): string
    {
        return \x27DESC\x27;
    }

    private function dispatchImportOnInit(): ImportInitEvent
    {
        \$request = \$this->getCurrentRequest();
        \$event   = new ImportInitEvent(\$request->get(\x27object\x27));

        \$this->dispatcher->dispatch(\$event, LeadEvents::IMPORT_ON_INITIALIZE);

        return \$event;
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
        return "@bundles/LeadBundle/Controller/ImportController.php";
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
        return new Source("", "@bundles/LeadBundle/Controller/ImportController.php", "/var/www/html/mautic/app/bundles/LeadBundle/Controller/ImportController.php");
    }
}
