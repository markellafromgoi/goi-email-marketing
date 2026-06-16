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

/* @bundles/CampaignBundle/Controller/ImportController.php */
class __TwigTemplate_9d05332363d52b296d52e072deee5077 extends Template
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

namespace Mautic\\CampaignBundle\\Controller;

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\CampaignBundle\\Entity\\Campaign;
use Mautic\\CampaignBundle\\Entity\\Event;
use Mautic\\CampaignBundle\\Form\\Type\\CampaignImportType;
use Mautic\\CoreBundle\\Controller\\AbstractFormController;
use Mautic\\CoreBundle\\Event\\EntityImportAnalyzeEvent;
use Mautic\\CoreBundle\\Event\\EntityImportEvent;
use Mautic\\CoreBundle\\Event\\EntityImportUndoEvent;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Helper\\ImportHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Service\\FlashBag;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\FormBundle\\Entity\\Action;
use Mautic\\FormBundle\\Entity\\Field;
use Mautic\\FormBundle\\Entity\\Form;
use Psr\\Log\\LoggerInterface;
use Psr\\Log\\LogLevel;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Filesystem\\Filesystem;
use Symfony\\Component\\Form\\FormError;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\File\\Exception\\FileException;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;

final class ImportController extends AbstractFormController
{
    // Steps of the import
    public const STEP_UPLOAD_ZIP      = 1;

    public const STEP_PROGRESS_BAR    = 2;

    public const STEP_IMPORT_FROM_ZIP = 3;

    public function __construct(
        ManagerRegistry \$doctrine,
        CoreParametersHelper \$coreParametersHelper,
        ModelFactory \$modelFactory,
        private UserHelper \$userHelper,
        EventDispatcherInterface \$dispatcher,
        Translator \$translator,
        FlashBag \$flashBag,
        private RequestStack \$requestStack,
        CorePermissions \$security,
        private LoggerInterface \$logger,
        private PathsHelper \$pathsHelper,
        private FormFactoryInterface \$formFactory,
    ) {
        parent::__construct(\$doctrine, \$modelFactory, \$userHelper, \$coreParametersHelper, \$dispatcher, \$translator, \$flashBag, \$requestStack, \$security);
    }

    public function newAction(): Response
    {
        if (!\$this->security->isGranted(\x27campaign:imports:create\x27)) {
            return \$this->accessDenied();
        }

        \$session  = \$this->requestStack->getSession();
        \$filePath = \$session->get(\x27mautic.campaign.import.file\x27);

        if (\$filePath && file_exists(\$filePath)) {
            @unlink(\$filePath);
            \$this->logger->info(\"Removed leftover import file on refresh: {\$filePath}\");
        }

        \$this->resetImport();

        \$form = \$this->formFactory->create(CampaignImportType::class, [], [
            \x27action\x27 => \$this->generateUrl(\x27mautic_campaign_import_action\x27, [\x27objectAction\x27 => \x27upload\x27]),
        ]);

        return \$this->delegateView([
            \x27viewParameters\x27  => [
                \x27form\x27          => \$form->createView(),
                \x27mauticContent\x27 => \x27campaignImport\x27,
            ],
            \x27contentTemplate\x27 => \x27@MauticCampaign/Import/import.html.twig\x27,
        ]);
    }

    public function uploadAction(Request \$request): Response
    {
        if (!\$this->security->isGranted(\x27campaign:imports:create\x27)) {
            return \$this->accessDenied();
        }

        \$fullPath = \$this->pathsHelper->getImportCampaignsPath().\x27/\x27.\$this->getImportFileName();
        \$fileName = \$this->getImportFileName();

        \$importDir = \$this->pathsHelper->getImportCampaignsPath();
        \$form      = \$this->formFactory->create(CampaignImportType::class, [], [
            \x27action\x27 => \$this->generateUrl(\x27mautic_campaign_import_action\x27, [\x27objectAction\x27 => \x27upload\x27]),
        ]);

        // Handle cancel action
        if (\$this->isFormCancelled(\$form)) {
            \$this->resetImport();
            \$this->removeImportFile(\$fullPath);
            \$this->logger->log(LogLevel::WARNING, \"Import for file {\$fullPath} was canceled.\");

            return \$this->newAction();
        }

        // Validate form before processing
        if (!\$this->isFormValid(\$form)) {
            \$this->logger->error(\x27No file uploaded.\x27);
            \$form->addError(new FormError(\$this->translator->trans(\x27mautic.campaign.import.incorrectfile\x27, [], \x27validators\x27)));
        } else {
            // Retrieve uploaded file
            \$fileData = \$request->files->get(\x27campaign_import\x27)[\x27campaignFile\x27] ?? null;

            if (!\$fileData) {
                \$this->logger->error(\x27No file uploaded.\x27);
                \$form->addError(new FormError(\$this->translator->trans(\x27mautic.campaign.import.nofile\x27, [], \x27validators\x27)));
            } else {
                // Set progress to 0 before import starts
                \$this->requestStack->getSession()->set(\x27mautic.campaign.import.step\x27, self::STEP_PROGRESS_BAR);
                \$this->requestStack->getSession()->set(\x27mautic.campaign.import.progress\x27, 0);
                \$this->requestStack->getSession()->remove(\x27mautic.campaign.import.summary\x27);
                try {
                    // Ensure the import directory exists
                    (new Filesystem())->mkdir(\$importDir, 0755);

                    // Remove existing file if it exists
                    if (file_exists(\$fullPath)) {
                        if (!unlink(\$fullPath)) {
                            \$this->logger->error(\"Failed to delete existing file before new upload: {\$fullPath}\");
                        }
                    }

                    // Move uploaded file
                    \$fileData->move(\$importDir, \$fileName);

                    // Update session with the new file and progress reset
                    \$this->requestStack->getSession()->set(\x27mautic.campaign.import.file\x27, \$fullPath);
                    \$this->logger->info(\"File successfully uploaded: {\$fullPath}\");

                    return \$this->redirectToRoute(\x27mautic_campaign_import_action\x27, [\x27objectAction\x27 => \x27progress\x27]);
                } catch (FileException \$e) {
                    \$this->logger->error(\x27File upload failed: \x27.\$e->getMessage());

                    \$form->addError(new FormError(
                        \$this->translator->trans(
                            str_contains(\$e->getMessage(), \x27upload_max_filesize\x27)
                                ? \x27mautic.lead.import.filetoolarge\x27
                                : \x27mautic.lead.import.filenotreadable\x27,
                            [],
                            \x27validators\x27
                        )
                    ));
                }
            }
        }

        return \$this->delegateView([
            \x27viewParameters\x27  => [
                \x27mauticContent\x27 => \x27campaignImport\x27,
                \x27form\x27          => \$form->createView(),
            ],
            \x27contentTemplate\x27 => \x27@MauticCampaign/Import/import.html.twig\x27,
        ]);
    }

    /**
     * Cancels import by removing the uploaded file.
     */
    public function cancelAction(): Response
    {
        if (!\$this->security->isGranted(\x27campaign:imports:create\x27)) {
            return \$this->accessDenied();
        }

        \$filePath = \$this->requestStack->getSession()->get(\x27mautic.campaign.import.file\x27);

        if (is_string(\$filePath)) {
            \$this->removeImportFile(\$filePath);
        }

        \$this->resetImport();
        \$this->addFlashMessage(\x27mautic.campaign.notice.import.canceled\x27, [], FlashBag::LEVEL_NOTICE);

        return \$this->redirectToRoute(\x27mautic_campaign_import_action\x27, [\x27objectAction\x27 => \x27new\x27]);
    }

    private function resetImport(): void
    {
        \$this->requestStack->getSession()->set(\x27mautic.campaign.import.file\x27, null);
        \$this->requestStack->getSession()->set(\x27mautic.campaign.import.step\x27, self::STEP_UPLOAD_ZIP);
        \$this->requestStack->getSession()->set(\x27mautic.campaign.import.progress\x27, 0);
        \$this->requestStack->getSession()->remove(\x27mautic.campaign.import.analyzeSummary\x27);
    }

    private function removeImportFile(string \$filepath): void
    {
        if (file_exists(\$filepath) && is_readable(\$filepath)) {
            unlink(\$filepath);

            \$this->logger->log(LogLevel::WARNING, \"File {\$filepath} was removed.\");
        }
    }

    /**
     * Generates unique import directory name inside the cache dir if not stored in the session.
     * If it exists in the session, returns that one.
     */
    private function getImportFileName(): string
    {
        \$session  = \$this->requestStack->getSession();
        \$fileName = \$session->get(\x27mautic.campaign.import.file\x27);

        if (\$fileName && !str_contains(\$fileName, \x27/\x27)) {
            return \$fileName;
        }

        \$uniqueId = bin2hex(random_bytes(8));
        \$fileName = sprintf(\x27%s_%s.zip\x27, (new DateTimeHelper())->toUtcString(\x27YmdHis\x27), \$uniqueId);

        \$session->set(\x27mautic.campaign.import.file\x27, \$fileName);

        return \$fileName;
    }

    public function progressAction(ImportHelper \$importHelper): Response
    {
        \$session       = \$this->requestStack->getSession();
        \$session->get(\x27mautic.campaign.import.progress\x27, 0);
        \$step          = \$session->get(\x27mautic.campaign.import.step\x27, self::STEP_PROGRESS_BAR);
        \$fullPath      = \$session->get(\x27mautic.campaign.import.file\x27);

        // If there\x27s no valid file, show an error
        if (!\$fullPath || !file_exists(\$fullPath)) {
            if (self::STEP_UPLOAD_ZIP !== \$step) {
                \$this->addFlashMessage(\x27mautic.campaign.import.nofile\x27, [], FlashBag::LEVEL_ERROR, \x27validators\x27);
            }
            \$this->resetImport();

            return \$this->redirectToRoute(\x27mautic_campaign_import_action\x27, [\x27objectAction\x27 => \x27new\x27]);
        }

        if (self::STEP_PROGRESS_BAR === \$step) {
            \$analyzeSummary = \$this->analyzeData(\$importHelper, \$fullPath);

            if (empty(\$analyzeSummary)) {
                \$this->addFlashMessage(\x27mautic.campaign.import.nofile\x27, [], FlashBag::LEVEL_ERROR, \x27validators\x27);
                \$this->removeImportFile(\$fullPath);
                \$this->resetImport();

                return \$this->redirectToRoute(\x27mautic_campaign_import_action\x27, [\x27objectAction\x27 => \x27new\x27]);
            }
            \$session->set(\x27mautic.campaign.import.step\x27, self::STEP_IMPORT_FROM_ZIP);
            \$session->set(\x27mautic.campaign.import.analyzeSummary\x27, \$analyzeSummary);

            return \$this->delegateView([
                \x27viewParameters\x27 => [
                    \x27importProgress\x27  => 50,
                    \x27analyzeSummary\x27  => \$analyzeSummary,
                    \x27mauticContent\x27   => \x27campaignImport\x27,
                ],
                \x27contentTemplate\x27 => \x27@MauticCampaign/Import/progress.html.twig\x27,
            ]);
        }
        try {
            \$fileData      = \$importHelper->readZipFile(\$fullPath);
            \$userId        = \$this->userHelper->getUser()->getId();
            \$importSummary = [];

            \$importActions = \$this->requestStack->getCurrentRequest()->get(\x27importAction\x27, []);

            \$importHelper->recursiveRemoveEmailaddress(\$fileData);

            // Loop through importActions and clean UUIDs for \x27create\x27 actions
            foreach (\$fileData as &\$group) {
                foreach (\$importActions as \$entityType => \$entities) {
                    if (in_array(\$entityType, [Event::ENTITY_NAME, Field::ENTITY_NAME, Action::ENTITY_NAME], true)) {
                        continue;
                    }
                    if (!isset(\$group[\$entityType])) {
                        continue;
                    }

                    foreach (\$entities as \$entityUuid => \$action) {
                        if (\x27create\x27 !== \$action) {
                            continue;
                        }

                        foreach (\$group[\$entityType] as &\$item) {
                            if (isset(\$item[\x27uuid\x27]) && (int) \$item[\x27uuid\x27] === (int) \$entityUuid) {
                                if (Campaign::ENTITY_NAME == \$entityType) {
                                    foreach (\$group[Event::ENTITY_NAME] as &\$eventItem) {
                                        \$eventItem[\x27uuid\x27] = \x27\x27;
                                    }
                                }
                                if (Form::ENTITY_NAME == \$entityType) {
                                    if (isset(\$group[Field::ENTITY_NAME])) {
                                        foreach (\$group[Field::ENTITY_NAME] as &\$fieldItem) {
                                            \$fieldItem[\x27uuid\x27] = \x27\x27;
                                        }
                                    }
                                    if (isset(\$group[Action::ENTITY_NAME])) {
                                        foreach (\$group[Action::ENTITY_NAME] as &\$actionItem) {
                                            \$actionItem[\x27uuid\x27] = \x27\x27;
                                        }
                                    }
                                }
                                \$item[\x27uuid\x27] = \x27\x27;
                                break;
                            }
                        }
                    }
                }
            }

            foreach (\$fileData as \$entity) {
                \$event  = new EntityImportEvent(Campaign::ENTITY_NAME, \$entity, \$userId);
                \$this->dispatcher->dispatch(\$event);
                \$summary = \$event->getStatus();
                if (!empty(\$summary)) {
                    \$importSummary[] = \$summary;
                }
            }

            foreach (\$importSummary as \$summary) {
                foreach ([EntityImportEvent::NEW, EntityImportEvent::UPDATE] as \$status) {
                    if (!isset(\$summary[\$status][Campaign::ENTITY_NAME])) {
                        continue;
                    }

                    \$campaignData    = \$summary[\$status][Campaign::ENTITY_NAME];
                    \$campaignName    = \$campaignData[\x27names\x27][0] ?? \x27Unknown\x27;
                    \$campaignId      = \$campaignData[\x27ids\x27][0] ?? 0;

                    \$this->addFlashMessage(
                        \x27mautic.campaign.notice.import.finished\x27,
                        [
                            \x27%id%\x27   => \$campaignId,
                            \x27%name%\x27 => htmlspecialchars(\$campaignName, ENT_QUOTES, \x27UTF-8\x27),
                        ]
                    );
                }
            }

            \$this->removeImportFile(\$fullPath);
            \$session->set(\x27mautic.campaign.import.summary\x27, \$importSummary);
            \$this->resetImport();
        } catch (\\RuntimeException \$e) {
            \$this->logger->error(\$e->getMessage());
            \$this->addFlashMessage(\x27mautic.campaign.import.nofile\x27, [], FlashBag::LEVEL_ERROR, \x27validators\x27);

            \$this->removeImportFile(\$fullPath);
            \$importSummary = [
                EntityImportEvent::ERRORS => [\$e->getMessage()],
            ];
        }

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27importProgress\x27  => 100,
                \x27importSummary\x27   => \$importSummary,
                \x27mauticContent\x27   => \x27campaignImport\x27,
            ],
            \x27contentTemplate\x27 => \x27@MauticCampaign/Import/progress.html.twig\x27,
        ]);
    }

    /**
     * @return array<int|string, array<string, mixed>>
     */
    private function analyzeData(ImportHelper \$importHelper, string \$fullPath): array
    {
        try {
            \$fileData = \$importHelper->readZipFile(\$fullPath);
        } catch (\\RuntimeException \$e) {
            \$this->logger->error(\$e->getMessage());
            \$this->removeImportFile(\$fullPath);

            return [
                [
                    \x27errors\x27 => [
                        \x27messages\x27 => [\$e->getMessage()],
                    ],
                ],
            ];
        }

        \$allData = [];
        foreach (\$fileData as \$entityData) {
            \$mergedSummary = [];
            foreach (\$entityData as \$key => \$data) {
                if (empty(\$data)) {
                    continue;
                }

                \$event = new EntityImportAnalyzeEvent(\$key, \$data);
                \$this->dispatcher->dispatch(\$event);
                \$summary = \$event->getSummary();

                foreach (\$summary as \$status => \$entities) {
                    if (\x27errors\x27 === \$status) {
                        // Accumulate errors into a flat array
                        \$mergedSummary[\x27errors\x27] = array_merge(
                            \$mergedSummary[\x27errors\x27] ?? [],
                            is_array(\$entities) ? \$entities : [\$entities]
                        );
                        continue;
                    }
                    foreach (\$entities as \$entityName => \$info) {
                        if (!isset(\$mergedSummary[\$status][\$entityName])) {
                            \$mergedSummary[\$status][\$entityName] = [
                                \x27names\x27   => [],
                                \x27uuids\x27   => [],
                            ];
                        }

                        \$mergedSummary[\$status][\$entityName][\x27names\x27] = array_merge(
                            \$mergedSummary[\$status][\$entityName][\x27names\x27],
                            \$info[\x27names\x27] ?? []
                        );
                        \$mergedSummary[\$status][\$entityName][\x27uuids\x27] = array_merge(
                            \$mergedSummary[\$status][\$entityName][\x27uuids\x27],
                            \$info[\x27uuids\x27] ?? []
                        );
                    }
                }
            }
            if (!empty(\$mergedSummary)) {
                \$allData[] = \$mergedSummary;
            }
        }

        return \$allData;
    }

    public function undoAction(): JsonResponse
    {
        if (!\$this->security->isGranted(\x27campaign:imports:delete\x27)) {
            return \$this->accessDenied();
        }

        \$session         = \$this->requestStack->getSession();
        \$importSummaries = \$session->get(\x27mautic.campaign.import.summary\x27, []);

        \$hasUndoData = false;

        foreach (\$importSummaries as \$summary) {
            \$updates  = \$summary[EntityImportEvent::UPDATE] ?? [];
            \$newItems = \$summary[EntityImportEvent::NEW] ?? [];

            // Only trigger undo if there are no updates and we have new items
            if (empty(\$updates) && !empty(\$newItems)) {
                foreach (\$newItems as \$entityType => \$data) {
                    if (!empty(\$data[\x27ids\x27])) {
                        \$undoEvent = new EntityImportUndoEvent(\$entityType, \$data);
                        \$this->dispatcher->dispatch(\$undoEvent);
                        \$hasUndoData = true;
                    }
                }
            }
        }

        if (\$hasUndoData) {
            \$this->logger->info(\x27Undo import triggered for Campaign.\x27);
            \$this->addFlashMessage(\x27mautic.campaign.notice.import.undo\x27);
        } else {
            \$this->addFlashMessage(\x27mautic.campaign.notice.import.undo_no_data\x27);
        }

        return new JsonResponse([\x27flashes\x27 => \$this->getFlashContent()]);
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
        return "@bundles/CampaignBundle/Controller/ImportController.php";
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
        return new Source("", "@bundles/CampaignBundle/Controller/ImportController.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Controller/ImportController.php");
    }
}
