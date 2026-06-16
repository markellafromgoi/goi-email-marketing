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

/* @bundles/FormBundle/Model/SubmissionModel.php */
class __TwigTemplate_2bf05fe6f1ae211b285cca2ee990b645 extends Template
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

namespace Mautic\\FormBundle\\Model;

use Doctrine\\ORM\\EntityManager;
use Doctrine\\ORM\\ORMException;
use Doctrine\\ORM\\Tools\\Pagination\\Paginator;
use Mautic\\CampaignBundle\\Entity\\Campaign;
use Mautic\\CampaignBundle\\Membership\\MembershipManager;
use Mautic\\CampaignBundle\\Model\\CampaignModel;
use Mautic\\CoreBundle\\Doctrine\\Paginator\\SimplePaginator;
use Mautic\\CoreBundle\\Exception\\FileUploadException;
use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;
use Mautic\\CoreBundle\\Helper\\Chart\\LineChart;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\CsvHelper;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\FormModel as CommonFormModel;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\CoreBundle\\Twig\\Helper\\DateHelper;
use Mautic\\FormBundle\\Crate\\UploadFileCrate;
use Mautic\\FormBundle\\Entity\\Action;
use Mautic\\FormBundle\\Entity\\Field;
use Mautic\\FormBundle\\Entity\\Form;
use Mautic\\FormBundle\\Entity\\Submission;
use Mautic\\FormBundle\\Entity\\SubmissionRepository;
use Mautic\\FormBundle\\Event\\Service\\FieldValueTransformer;
use Mautic\\FormBundle\\Event\\SubmissionEvent;
use Mautic\\FormBundle\\Event\\ValidationEvent;
use Mautic\\FormBundle\\Exception\\FileValidationException;
use Mautic\\FormBundle\\Exception\\NoFileGivenException;
use Mautic\\FormBundle\\Exception\\ValidationException;
use Mautic\\FormBundle\\FormEvents;
use Mautic\\FormBundle\\Helper\\FormFieldHelper;
use Mautic\\FormBundle\\Helper\\FormUploader;
use Mautic\\FormBundle\\ProgressiveProfiling\\DisplayManager;
use Mautic\\FormBundle\\Validator\\UploadFieldValidator;
use Mautic\\LeadBundle\\DataObject\\LeadManipulator;
use Mautic\\LeadBundle\\Deduplicate\\ContactMerger;
use Mautic\\LeadBundle\\Deduplicate\\Exception\\SameContactException;
use Mautic\\LeadBundle\\Entity\\Company;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Field\\FieldsWithUniqueIdentifier;
use Mautic\\LeadBundle\\Helper\\CustomFieldValueHelper;
use Mautic\\LeadBundle\\Helper\\IdentifyCompanyHelper;
use Mautic\\LeadBundle\\Model\\CompanyModel;
use Mautic\\LeadBundle\\Model\\FieldModel as LeadFieldModel;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\LeadBundle\\Tracker\\ContactTracker;
use Mautic\\LeadBundle\\Tracker\\Service\\DeviceTrackingService\\DeviceTrackingServiceInterface;
use Mautic\\PageBundle\\Model\\PageModel;
use Mautic\\StageBundle\\Entity\\Stage;
use Mautic\\UserBundle\\Entity\\User;
use Mautic\\UserBundle\\Entity\\UserRepository;
use PhpOffice\\PhpSpreadsheet\\IOFactory;
use PhpOffice\\PhpSpreadsheet\\Spreadsheet;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\HttpFoundation\\StreamedResponse;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Twig\\Environment;

/**
 * @extends CommonFormModel<Submission>
 */
class SubmissionModel extends CommonFormModel
{
    public function __construct(
        protected IpLookupHelper \$ipLookupHelper,
        protected Environment \$twig,
        protected FormModel \$formModel,
        protected PageModel \$pageModel,
        protected LeadModel \$leadModel,
        protected CampaignModel \$campaignModel,
        protected MembershipManager \$membershipManager,
        protected LeadFieldModel \$leadFieldModel,
        protected CompanyModel \$companyModel,
        protected FormFieldHelper \$fieldHelper,
        private UploadFieldValidator \$uploadFieldValidator,
        private FormUploader \$formUploader,
        private DeviceTrackingServiceInterface \$deviceTrackingService,
        private FieldValueTransformer \$fieldValueTransformer,
        private DateHelper \$dateHelper,
        private ContactTracker \$contactTracker,
        private ContactMerger \$contactMerger,
        private FieldsWithUniqueIdentifier \$fieldsWithUniqueIdentifier,
        EntityManager \$em,
        CorePermissions \$security,
        EventDispatcherInterface \$dispatcher,
        UrlGeneratorInterface \$router,
        Translator \$translator,
        UserHelper \$userHelper,
        LoggerInterface \$mauticLogger,
        CoreParametersHelper \$coreParametersHelper,
    ) {
        parent::__construct(\$em, \$security, \$dispatcher, \$router, \$translator, \$userHelper, \$mauticLogger, \$coreParametersHelper);
    }

    public function getRepository(): SubmissionRepository
    {
        return \$this->em->getRepository(Submission::class);
    }

    /**
     * @param bool \$returnEvent
     *
     * @return bool|array
     *
     * @throws ORMException
     */
    public function saveSubmission(\$post, \$server, Form \$form, Request \$request, \$returnEvent = false)
    {
        \$leadFields = array_merge(\$this->leadFieldModel->getFieldListWithProperties(false), \$this->leadFieldModel->getSpecialLeadFields());

        // everything matches up so let\x27s save the results
        \$submission = new Submission();
        \$submission->setDateSubmitted(new \\DateTime());
        \$submission->setForm(\$form);

        // set the landing page the form was submitted from if applicable
        if (!empty(\$post[\x27mauticpage\x27])) {
            \$page = \$this->pageModel->getEntity((int) \$post[\x27mauticpage\x27]);
            if (null != \$page) {
                \$submission->setPage(\$page);
            }
        }

        \$ipAddress = \$this->ipLookupHelper->getIpAddress();
        \$submission->setIpAddress(\$ipAddress);

        if (!empty(\$post[\x27return\x27])) {
            \$referer = \$post[\x27return\x27];
        } elseif (!empty(\$server[\x27HTTP_REFERER\x27])) {
            \$referer = \$server[\x27HTTP_REFERER\x27];
        } else {
            \$referer = \x27\x27;
        }

        // clean the referer by removing mauticError and mauticMessage
        \$referer = InputHelper::url(\$referer, null, null, [\x27mauticError\x27, \x27mauticMessage\x27]);
        \$submission->setReferer(\$referer);

        // Create an event to be dispatched through the processes
        \$submissionEvent = new SubmissionEvent(\$submission, \$post, \$server, \$request);

        // Get a list of components to build custom fields from
        \$components = \$this->formModel->getCustomComponents();

        \$fields           = \$form->getFields();
        \$fieldArray       = [];
        \$results          = [];
        \$tokens           = [];
        \$leadFieldMatches = [];
        \$validationErrors = [];
        \$filesToUpload    = new UploadFileCrate();
        \$company          = null;

        /** @var Field \$f */
        foreach (\$fields as \$f) {
            \$id    = \$f->getId();
            \$type  = \$f->getType();
            \$alias = \$f->getAlias();
            \$value = \$post[\$alias ?? \x27\x27] ?? \x27\x27;

            \$fieldArray[\$id ?? \x27\x27] = [
                \x27id\x27    => \$id,
                \x27type\x27  => \$type,
                \x27alias\x27 => \$alias,
            ];

            if (\$f->isCaptchaType()) {
                \$captcha = \$this->fieldHelper->validateFieldValue(\$type, \$value, \$f);
                if (!empty(\$captcha)) {
                    \$props = \$f->getProperties();
                    // check for a custom message
                    \$validationErrors[\$alias] = (!empty(\$props[\x27errorMessage\x27])) ? \$props[\x27errorMessage\x27] : implode(\x27<br />\x27, \$captcha);
                }
                continue;
            } elseif (\$f->isFileType()) {
                try {
                    \$file  = \$this->uploadFieldValidator->processFileValidation(\$f, \$request);
                    \$value = \$file->getClientOriginalName();
                    \$filesToUpload->addFile(\$file, \$f);
                } catch (NoFileGivenException) { // No error here, we just move to another validation, eg. if a field is required
                } catch (FileValidationException \$e) {
                    \$validationErrors[\$alias] = \$e->getMessage();
                }
            }

            if (!\$f->showForConditionalField(\$post)) {
                continue;
            }

            if (\x27\x27 === \$value && \$f->isRequired()) {
                // field is required, but hidden from form because of \x27ShowWhenValueExists\x27
                if (false === \$f->getShowWhenValueExists() && !isset(\$post[\$alias])) {
                    continue;
                }

                // somehow the user got passed the JS validation
                \$msg = \$f->getValidationMessage();
                if (empty(\$msg)) {
                    \$msg = \$this->translator->trans(
                        \x27mautic.form.field.generic.validationfailed\x27,
                        [
                            \x27%label%\x27 => \$f->getLabel(),
                        ],
                        \x27validators\x27
                    );
                }

                \$validationErrors[\$alias] = \$msg;

                continue;
            }

            if (isset(\$components[\x27viewOnlyFields\x27]) && in_array(\$type, \$components[\x27viewOnlyFields\x27])) {
                // don\x27t save items that don\x27t have a value associated with it
                continue;
            }

            // clean and validate the input
            if (\$f->isCustom()) {
                if (!isset(\$components[\x27fields\x27][\$f->getType()])) {
                    continue;
                }

                \$params = \$components[\x27fields\x27][\$f->getType()];
                if (!empty(\$value)) {
                    if (isset(\$params[\x27valueFilter\x27])) {
                        if (is_string(\$params[\x27valueFilter\x27]) && is_callable([InputHelper::class, \$params[\x27valueFilter\x27]])) {
                            \$value = InputHelper::_(\$value, \$params[\x27valueFilter\x27]);
                        } elseif (is_callable(\$params[\x27valueFilter\x27])) {
                            \$value = call_user_func_array(\$params[\x27valueFilter\x27], [\$f, \$value]);
                        } else {
                            \$value = InputHelper::_(\$value, \x27string\x27);
                        }
                    } else {
                        \$value = InputHelper::_(\$value, \x27string\x27);
                    }
                }
            } elseif (!empty(\$value)) {
                \$filter = \$this->fieldHelper->getFieldFilter(\$type);
                \$value  = InputHelper::_(\$value, \$filter);

                \$isValid = \$this->validateFieldValue(\$f, \$value);
                if (true !== \$isValid) {
                    \$validationErrors[\$alias] = is_array(\$isValid) ? implode(\x27<br />\x27, \$isValid) : \$isValid;
                }
            }

            // Check for custom validators
            \$isValid = \$this->validateFieldValue(\$f, \$value);
            if (true !== \$isValid) {
                \$validationErrors[\$alias] = \$isValid;
            }

            \$mappedField = \$f->getMappedField();
            if (!empty(\$mappedField) && in_array(\$f->getMappedObject(), [\x27company\x27, \x27contact\x27])) {
                \$leadValue = \$value;

                \$leadFieldMatches[\$mappedField] = \$leadValue;
            }

            if (\x27companyLookup\x27 === \$f->getType() && !empty(\$value)) {
                \$company = \$this->companyModel->getEntity(\$value);
                if (\$company instanceof Company) {
                    \$value = \$company->getName();
                }
            }

            \$tokens[\"{formfield={\$alias}}\"] = \$this->normalizeValue(\$value, \$f);

            // convert array from checkbox groups and multiple selects
            if (is_array(\$value)) {
                \$value = implode(\x27, \x27, \$value);
            }

            // save the result
            if (false !== \$f->getSaveResult()) {
                \$results[\$alias] = \$value;
            }
        }

        // Set the results
        \$submission->setResults(\$results);

        // Update the event
        \$submissionEvent->setFields(\$fieldArray)
            ->setTokens(\$tokens)
            ->setResults(\$results)
            ->setContactFieldMatches(\$leadFieldMatches);

        \$lead = \$this->contactTracker->getContact();

        // Remove validation errors if the field is not visible
        if (\$lead && \$form->usesProgressiveProfiling()) {
            \$leadSubmissions = \$this->formModel->getLeadSubmissions(\$form, \$lead->getId());

            \$displayManager = new DisplayManager(\$form, \$this->formModel->getCustomComponents()[\x27viewOnlyFields\x27]);
            foreach (\$fields as \$field) {
                if (\$field->showForContact(\$leadSubmissions, \$lead, \$form, \$displayManager)) {
                    \$displayManager->increaseDisplayedFields(\$field);
                } elseif (isset(\$validationErrors[\$field->getAlias()])) {
                    unset(\$validationErrors[\$field->getAlias()]);
                }
            }
        }

        // return errors if there any
        if (!empty(\$validationErrors)) {
            return [\x27errors\x27 => \$validationErrors];
        }

        // Create/update lead
        if (!empty(\$leadFieldMatches)) {
            \$lead = \$this->createLeadFromSubmit(\$form, \$leadFieldMatches, \$leadFields, \$company);
        }

        \$trackedDevice = \$this->deviceTrackingService->getTrackedDevice();
        \$trackingId    = (null === \$trackedDevice ? null : \$trackedDevice->getTrackingId());

        // set tracking ID for stats purposes to determine unique hits
        \$submission->setTrackingId(\$trackingId)
            ->setLead(\$lead);

        /*
         * Process File upload and save the result to the entity
         * Upload is here to minimize a need for deleting file if there is a validation error
         * The action can still be invalidated below - deleteEntity takes care for File deletion
         *
         * @todo Refactor form validation to execute this code only if Submission is valid
         */
        try {
            \$this->formUploader->uploadFiles(\$filesToUpload, \$submission);
        } catch (FileUploadException \$e) {
            \$msg                                = \$this->translator->trans(\x27mautic.form.submission.error.file.uploadFailed\x27, [], \x27validators\x27);
            \$validationErrors[\$e->getMessage()] = \$msg;

            return [\x27errors\x27 => \$validationErrors];
        }

        // set results after uploader what can change file name if file name exists
        \$submissionEvent->setResults(\$submission->getResults());

        // Save the submission
        \$this->saveEntity(\$submission);
        \$this->fieldValueTransformer->transformValuesAfterSubmit(\$submissionEvent);
        // Now handle post submission actions
        try {
            \$this->executeFormActions(\$submissionEvent);
        } catch (ValidationException \$exception) {
            // The action invalidated the form for whatever reason
            \$this->deleteEntity(\$submission);

            if (\$validationErrors = \$exception->getViolations()) {
                return [\x27errors\x27 => \$validationErrors];
            }

            return [\x27errors\x27 => [\$exception->getMessage()]];
        }

        // update contact fields with transform values
        if (!empty(\$this->fieldValueTransformer->getContactFieldsToUpdate())) {
            \$this->leadModel->setFieldValues(\$lead, \$this->fieldValueTransformer->getContactFieldsToUpdate());
            \$this->leadModel->saveEntity(\$lead, false);
        }

        // Find and add the lead to the associated campaigns
        \$campaigns = \$this->campaignModel->getCampaignsByForm(\$form);
        /** @var Campaign \$campaign */
        foreach (\$campaigns ?? [] as \$campaign) {
            if (\$campaign->isPublished()) {
                \$this->membershipManager->addContact(\$lead, \$campaign);
            }
        }

        if (\$this->dispatcher->hasListeners(FormEvents::FORM_ON_SUBMIT)) {
            // Reset action config from executeFormActions()
            \$submissionEvent->setAction(null);

            // Dispatch to on submit listeners
            \$this->dispatcher->dispatch(\$submissionEvent, FormEvents::FORM_ON_SUBMIT);
        }

        // get callback commands from the submit action
        if (\$submissionEvent->hasPostSubmitCallbacks()) {
            return [\x27callback\x27 => \$submissionEvent];
        }

        // made it to the end so return the submission event to give the calling method access to tokens, results, etc
        // otherwise return false that no errors were encountered (to keep BC really)
        return (\$returnEvent) ? [\x27submission\x27 => \$submissionEvent] : false;
    }

    /**
     * @param Submission \$submission
     */
    public function deleteEntity(\$submission): void
    {
        \$this->formUploader->deleteUploadedFiles(\$submission);

        parent::deleteEntity(\$submission);
    }

    /**
     * @param array<string,mixed> \$args
     *
     * @return Submission[]|array<int,Submission>|iterable<Submission>|\\Doctrine\\ORM\\Internal\\Hydration\\IterableResult<Submission>|Paginator<Submission>|SimplePaginator<Submission>
     */
    public function getEntities(array \$args = [])
    {
        return \$this->getRepository()->getEntities(\$args);
    }

    /**
     * @param array<string, mixed> \$args
     *
     * @return array<mixed>
     */
    public function getEntitiesByPage(array \$args = []): array
    {
        return \$this->getRepository()->getEntitiesByPage(\$args);
    }

    /**
     * @return StreamedResponse|Response
     *
     * @throws \\Exception
     */
    public function exportResults(\$format, \$form, \$queryArgs)
    {
        \$viewOnlyFields              = \$this->formModel->getCustomComponents()[\x27viewOnlyFields\x27];
        \$queryArgs[\x27viewOnlyFields\x27] = \$viewOnlyFields;
        \$queryArgs[\x27simpleResults\x27]  = true;
        \$results                     = \$this->getEntities(\$queryArgs);

        \$date = (new DateTimeHelper())->toLocalString();
        \$name = str_replace(\x27 \x27, \x27_\x27, \$date).\x27_\x27.\$form->getAlias();

        switch (\$format) {
            case \x27csv\x27:
                \$response = new StreamedResponse(
                    function () use (\$results, \$form, \$viewOnlyFields): void {
                        \$handle = fopen(\x27php://output\x27, \x27r+\x27);

                        // build the header row
                        \$header = \$this->getExportHeader(\$form, \$viewOnlyFields);

                        // write the row
                        \$this->putCsvExportRow(\$handle, \$header);

                        // build the data rows
                        foreach (\$results as \$k => \$s) {
                            \$row = \$this->getExportRow(\$s, \$viewOnlyFields);
                            \$this->putCsvExportRow(\$handle, \$row);

                            // free memory
                            unset(\$row, \$results[\$k]);
                        }

                        fclose(\$handle);
                    }
                );

                \$this->setResponseHeaders(\$response, \$name.\x27.csv\x27, [
                    \x27application/force-download\x27,
                    \x27application/octet-stream\x27,
                ]);

                return \$response;
            case \x27html\x27:
                \$content = \$this->twig->render(
                    \x27@MauticForm/Result/export.html.twig\x27,
                    [
                        \x27form\x27           => \$form,
                        \x27results\x27        => \$results,
                        \x27pageTitle\x27      => \$name,
                        \x27viewOnlyFields\x27 => \$viewOnlyFields,
                    ]
                );

                return new Response(\$content);
            case \x27xlsx\x27:
                if (class_exists(Spreadsheet::class)) {
                    \$response = new StreamedResponse(
                        function () use (\$results, \$form, \$name, \$viewOnlyFields): void {
                            \$objPHPExcel = new Spreadsheet();
                            \$objPHPExcel->getProperties()->setTitle(\$name);

                            \$objPHPExcel->createSheet();

                            // build the header row
                            \$header = \$this->getExportHeader(\$form, \$viewOnlyFields);

                            // write the row
                            \$objPHPExcel->getActiveSheet()->fromArray(\$header, null, \x27A1\x27);

                            // build the data rows
                            \$count = 2;
                            foreach (\$results as \$k => \$s) {
                                \$row = \$this->getExportRow(\$s, \$viewOnlyFields);

                                \$objPHPExcel->getActiveSheet()->fromArray(\$row, null, \"A{\$count}\");

                                // free memory
                                unset(\$row, \$results[\$k]);

                                // increment letter
                                ++\$count;
                            }

                            \$objWriter = IOFactory::createWriter(\$objPHPExcel, \x27Xlsx\x27);
                            \$objWriter->setPreCalculateFormulas(false);

                            \$objWriter->save(\x27php://output\x27);
                        }
                    );

                    \$this->setResponseHeaders(\$response, \$name.\x27.xlsx\x27, [
                        \x27application/force-download\x27,
                        \x27application/octet-stream\x27,
                    ]);

                    return \$response;
                }
                throw new \\Exception(\x27PHPSpreadsheet is required to export to Excel spreadsheets\x27);
            default:
                return new Response();
        }
    }

    /**
     * @param string               \$format
     * @param object               \$page
     * @param array<string, mixed> \$queryArgs
     *
     * @return StreamedResponse|Response
     *
     * @throws \\Exception
     */
    public function exportResultsForPage(\$format, \$page, \$queryArgs)
    {
        \$results    = \$this->getEntitiesByPage(\$queryArgs);
        \$results    = \$results[\x27results\x27];

        \$date = (new DateTimeHelper())->toLocalString();
        \$name = str_replace(\x27 \x27, \x27_\x27, \$date).\x27_\x27.\$page->getAlias();

        switch (\$format) {
            case \x27csv\x27:
                \$response = new StreamedResponse(
                    function () use (\$results): void {
                        \$handle = fopen(\x27php://output\x27, \x27r+\x27);

                        // build the header row
                        \$header = \$this->getExportHeaderForPage();
                        \$this->putCsvExportRow(\$handle, \$header);

                        // build the data rows
                        foreach (\$results as \$k => \$s) {
                            \$row = \$this->getExportRowForPage(\$s);
                            \$this->putCsvExportRow(\$handle, \$row);

                            // free memory
                            unset(\$row, \$results[\$k]);
                        }

                        fclose(\$handle);
                    }
                );
                \$this->setResponseHeaders(\$response, \$name.\x27.csv\x27, [
                    \x27text/csv; charset=UTF-8\x27,
                ]);

                return \$response;
            case \x27html\x27:
                \$content = \$this->twig->render(
                    \x27@MauticPage/Result/export.html.twig\x27,
                    [
                        \x27page\x27      => \$page,
                        \x27results\x27   => \$results,
                        \x27pageTitle\x27 => \$name,
                    ]
                );

                return new Response(\$content);
            case \x27xlsx\x27:
                if (!class_exists(Spreadsheet::class)) {
                    throw new \\Exception(\x27PHPSpreadsheet is required to export to Excel spreadsheets\x27);
                }
                \$response = new StreamedResponse(
                    function () use (\$results, \$name): void {
                        \$objPHPExcel = new Spreadsheet();
                        \$objPHPExcel->getProperties()->setTitle(\$name);

                        \$objPHPExcel->createSheet();
                        \$header = \$this->getExportHeaderForPage(\x27xlsx\x27);

                        // write the row
                        \$objPHPExcel->getActiveSheet()->fromArray(\$header, null, \x27A1\x27);

                        // build the data rows
                        \$count = 2;
                        foreach (\$results as \$k => \$s) {
                            \$row = \$this->getExportRowForPage(\$s, \x27xlsx\x27);
                            \$objPHPExcel->getActiveSheet()->fromArray(\$row, null, \"A{\$count}\");

                            // free memory
                            unset(\$row, \$results[\$k]);

                            // increment letter
                            ++\$count;
                        }

                        \$objWriter = IOFactory::createWriter(\$objPHPExcel, \x27Xlsx\x27);
                        \$objWriter->setPreCalculateFormulas(false);

                        \$objWriter->save(\x27php://output\x27);
                    }
                );
                \$this->setResponseHeaders(\$response, \$name.\x27.xlsx\x27, [
                    \x27application/vnd.openxmlformats-officedocument.spreadsheetml.sheet\x27,
                ]);

                return \$response;
            default:
                return new Response();
        }
    }

    /**
     * @param array<string> \$contentType
     */
    private function setResponseHeaders(StreamedResponse \$response, string \$filename, array \$contentType): void
    {
        foreach (\$contentType as \$ct) {
            \$response->headers->set(\x27Content-Type\x27, \$ct);
        }

        \$response->headers->set(\x27Content-Disposition\x27, \x27attachment; filename=\"\x27.\$filename.\x27\"\x27);
        \$response->headers->set(\x27Expires\x27, \x270\x27);
        \$response->headers->set(\x27Cache-Control\x27, \x27must-revalidate\x27);
        \$response->headers->set(\x27Pragma\x27, \x27public\x27);
    }

    /**
     * @param resource     \$handle
     * @param array<mixed> \$row
     */
    private function putCsvExportRow(\$handle, array \$row): bool|int
    {
        return CsvHelper::putCsv(\$handle, \$row);
    }

    /**
     * @param array<mixed> \$values
     *
     * @return array<mixed>
     */
    private function getExportRowForPage(array \$values, string \$format = \x27csv\x27): array
    {
        \$row = [
            \$values[\x27id\x27],
            \$values[\x27leadId\x27],
            \$this->dateHelper->toFull(\$values[\x27dateSubmitted\x27], \x27UTC\x27),
            \$values[\x27ipAddress\x27],
            \$values[\x27referer\x27],
        ];

        if (\x27csv\x27 === \$format) {
            array_splice(\$row, 2, 0, \$values[\x27formId\x27]);
        }

        return \$row;
    }

    /**
     * @param array<mixed> \$values
     * @param array<mixed> \$viewOnlyFields
     *
     * @return array<mixed>
     */
    private function getExportRow(array \$values, array \$viewOnlyFields = []): array
    {
        \$row = [
            \$values[\x27id\x27],
            \$values[\x27leadId\x27],
            \$this->dateHelper->toFull(\$values[\x27dateSubmitted\x27], \x27UTC\x27),
            \$values[\x27ipAddress\x27],
            \$values[\x27referer\x27],
        ];

        foreach (\$values[\x27results\x27] as \$k2 => \$r) {
            if (in_array(\$r[\x27type\x27], \$viewOnlyFields)) {
                continue;
            }

            \$row[] = htmlspecialchars_decode(\$r[\x27value\x27], ENT_QUOTES);
            // free memory
            unset(\$values[\x27results\x27][\$k2]);
        }

        return \$row;
    }

    /**
     * @return array<string>
     */
    private function getExportHeaderForPage(string \$format = \x27csv\x27): array
    {
        \$header = [
            \$this->translator->trans(\x27mautic.form.report.submission.id\x27),
            \$this->translator->trans(\x27mautic.lead.report.contact_id\x27),
            \$this->translator->trans(\x27mautic.form.result.thead.date\x27),
            \$this->translator->trans(\x27mautic.core.ipaddress\x27),
            \$this->translator->trans(\x27mautic.form.result.thead.referrer\x27),
        ];

        if (\x27csv\x27 === \$format) {
            array_splice(\$header, 2, 0, \$this->translator->trans(\x27mautic.form.report.form_id\x27));
        }

        return \$header;
    }

    /**
     * @param array<mixed> \$viewOnlyFields
     *
     * @return array<string>
     */
    private function getExportHeader(Form \$form, \$viewOnlyFields): array
    {
        \$fields = \$form->getFields();

        \$header = [
            \$this->translator->trans(\x27mautic.form.report.submission.id\x27),
            \$this->translator->trans(\x27mautic.lead.report.contact_id\x27),
            \$this->translator->trans(\x27mautic.form.result.thead.date\x27),
            \$this->translator->trans(\x27mautic.core.ipaddress\x27),
            \$this->translator->trans(\x27mautic.form.result.thead.referrer\x27),
        ];

        foreach (\$fields as \$f) {
            if (in_array(\$f->getType(), \$viewOnlyFields) || false === \$f->getSaveResult()) {
                continue;
            }
            \$header[] = \$f->getLabel();
        }

        return \$header;
    }

    /**
     * Get line chart data of submissions.
     *
     * @param string|null \$unit          {@link php.net/manual/en/function.date.php#refsect1-function.date-parameters}
     * @param string      \$dateFormat
     * @param array       \$filter
     * @param bool        \$canViewOthers
     */
    public function getSubmissionsLineChartData(
        ?string \$unit,
        \\DateTime \$dateFrom,
        \\DateTime \$dateTo,
        \$dateFormat = null,
        \$filter = [],
        \$canViewOthers = true,
    ): array {
        \$chart = new LineChart(\$unit, \$dateFrom, \$dateTo, \$dateFormat);
        \$query = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);
        \$q     = \$query->prepareTimeDataQuery(\x27form_submissions\x27, \x27date_submitted\x27, \$filter);

        if (!\$canViewOthers) {
            \$q->join(\x27t\x27, MAUTIC_TABLE_PREFIX.\x27forms\x27, \x27f\x27, \x27f.id = t.form_id\x27)
                ->andWhere(\x27f.created_by = :userId\x27)
                ->setParameter(\x27userId\x27, \$this->userHelper->getUser()->getId());
        }

        \$data = \$query->loadAndBuildTimeData(\$q);
        \$chart->setDataset(\$this->translator->trans(\x27mautic.form.submission.count\x27), \$data);

        return \$chart->render();
    }

    /**
     * Get a list of top submission referrers.
     *
     * @param int    \$limit
     * @param string \$dateFrom
     * @param string \$dateTo
     * @param array  \$filters
     * @param bool   \$canViewOthers
     */
    public function getTopSubmissionReferrers(\$limit = 10, \$dateFrom = null, \$dateTo = null, \$filters = [], \$canViewOthers = true): array
    {
        \$q = \$this->em->getConnection()->createQueryBuilder();
        \$q->select(\x27COUNT(DISTINCT t.id) AS submissions, t.referer\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27form_submissions\x27, \x27t\x27)
            ->orderBy(\x27submissions\x27, \x27DESC\x27)
            ->groupBy(\x27t.referer\x27)
            ->setMaxResults(\$limit);

        if (!\$canViewOthers) {
            \$q->join(\x27t\x27, MAUTIC_TABLE_PREFIX.\x27forms\x27, \x27f\x27, \x27f.id = t.form_id\x27)
                ->andWhere(\x27f.created_by = :userId\x27)
                ->setParameter(\x27userId\x27, \$this->userHelper->getUser()->getId());
        }

        \$chartQuery = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);
        \$chartQuery->applyFilters(\$q, \$filters);
        \$chartQuery->applyDateFilters(\$q, \x27date_submitted\x27);

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * Get a list of the most submisions per lead.
     *
     * @param int    \$limit
     * @param string \$dateFrom
     * @param string \$dateTo
     * @param array  \$filters
     * @param bool   \$canViewOthers
     */
    public function getTopSubmitters(\$limit = 10, \$dateFrom = null, \$dateTo = null, \$filters = [], \$canViewOthers = true): array
    {
        \$q = \$this->em->getConnection()->createQueryBuilder();
        \$q->select(\x27COUNT(DISTINCT t.id) AS submissions, t.lead_id, l.firstname, l.lastname, l.email\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27form_submissions\x27, \x27t\x27)
            ->join(\x27t\x27, MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27, \x27l.id = t.lead_id\x27)
            ->orderBy(\x27submissions\x27, \x27DESC\x27)
            ->groupBy(\x27t.lead_id, l.firstname, l.lastname, l.email\x27)
            ->setMaxResults(\$limit);

        if (!\$canViewOthers) {
            \$q->join(\x27t\x27, MAUTIC_TABLE_PREFIX.\x27forms\x27, \x27f\x27, \x27f.id = t.form_id\x27)
                ->andWhere(\x27f.created_by = :userId\x27)
                ->setParameter(\x27userId\x27, \$this->userHelper->getUser()->getId());
        }

        \$chartQuery = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);
        \$chartQuery->applyFilters(\$q, \$filters);
        \$chartQuery->applyDateFilters(\$q, \x27date_submitted\x27);

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * Execute a form submit action.
     *
     * @throws ValidationException
     */
    protected function executeFormActions(SubmissionEvent \$event): void
    {
        \$actions          = \$event->getSubmission()->getForm()->getActions();
        \$customComponents = \$this->formModel->getCustomComponents();
        \$availableActions = \$customComponents[\x27actions\x27] ?? [];

        \$actions->filter(fn (Action \$action): bool => array_key_exists(\$action->getType(), \$availableActions))->map(function (Action \$action) use (\$event, \$availableActions): void {
            \$event->setAction(\$action);
            \$this->dispatcher->dispatch(\$event, \$availableActions[\$action->getType()][\x27eventName\x27]);
        });
    }

    /**
     * Create/update lead from form submit.
     *
     * @throws ORMException
     */
    protected function createLeadFromSubmit(Form \$form, array \$leadFieldMatches, \$leadFields, ?Company \$companyEntity = null): Lead
    {
        // set the mapped data
        \$inKioskMode   = \$form->isInKioskMode();
        \$leadId        = null;
        \$lead          = new Lead();
        \$currentFields = \$leadFieldMatches;
        \$companyFields = \$this->leadFieldModel->getFieldListWithProperties(\x27company\x27);

        if (!\$inKioskMode) {
            // Default to currently tracked lead
            if (\$currentLead = \$this->contactTracker->getContact()) {
                \$lead          = \$currentLead;
                \$leadId        = \$lead->getId();
                \$currentFields = \$lead->getProfileFields();
            }

            \$this->logger->debug(\x27FORM: Not in kiosk mode so using current contact ID #\x27.\$leadId);
        } else {
            // Default to a new lead in kiosk mode
            \$lead->setNewlyCreated(true);

            \$this->logger->debug(\x27FORM: In kiosk mode so assuming a new contact\x27);
        }

        \$uniqueLeadFields = \$this->fieldsWithUniqueIdentifier->getFieldsWithUniqueIdentifier();

        // Closure to get data and unique fields
        \$getData = function (\$currentFields, \$uniqueOnly = false) use (\$leadFields, \$uniqueLeadFields): array {
            \$uniqueFieldsWithData = \$data = [];
            foreach (\$leadFields as \$alias => \$properties) {
                if (isset(\$currentFields[\$alias])) {
                    \$value        = \$currentFields[\$alias];
                    \$data[\$alias] = \$value;

                    // make sure the value is actually there and the field is one of our uniques
                    if (!empty(\$value) && array_key_exists(\$alias, \$uniqueLeadFields)) {
                        \$uniqueFieldsWithData[\$alias] = \$value;
                    }
                }
            }

            return (\$uniqueOnly) ? \$uniqueFieldsWithData : [\$data, \$uniqueFieldsWithData];
        };

        // Closure to get data and unique fields
        \$getCompanyData = function (\$currentFields) use (\$companyFields): array {
            \$companyData = [];
            // force add company contact field to company fields check
            \$companyFields = array_merge(\$companyFields, [\x27company\x27 => \x27company\x27]);
            foreach (\$companyFields as \$alias => \$properties) {
                if (isset(\$currentFields[\$alias])) {
                    \$value               = \$currentFields[\$alias];
                    \$companyData[\$alias] = \$value;
                }
            }

            return \$companyData;
        };

        // Closure to help search for a conflict
        \$checkForIdentifierConflict = function (\$fieldSet1, \$fieldSet2): array {
            // Find fields in both sets
            \$potentialConflicts = array_keys(
                array_intersect_key(\$fieldSet1, \$fieldSet2)
            );

            \$this->logger->debug(
                \x27FORM: Potential conflicts \x27.implode(\x27, \x27, array_keys(\$potentialConflicts)).\x27 = \x27.implode(\x27, \x27, \$potentialConflicts)
            );

            \$conflicts = [];
            foreach (\$potentialConflicts as \$field) {
                if (!empty(\$fieldSet1[\$field]) && !empty(\$fieldSet2[\$field])) {
                    if (strtolower(\$fieldSet1[\$field]) !== strtolower(\$fieldSet2[\$field])) {
                        \$conflicts[] = \$field;
                    }
                }
            }

            return [count(\$conflicts), \$conflicts];
        };

        // Get data for the form submission
        [\$data, \$uniqueFieldsWithData] = \$getData(\$leadFieldMatches);
        \$this->logger->debug(\x27FORM: Unique fields submitted include \x27.implode(\x27, \x27, \$uniqueFieldsWithData));

        // Check for duplicate lead
        /** @var Lead[] \$leads */
        \$leads = (!empty(\$uniqueFieldsWithData)) ? \$this->em->getRepository(Lead::class)->getLeadsByUniqueFields(
            \$uniqueFieldsWithData,
            \$leadId
        ) : [];

        \$uniqueFieldsCurrent = \$getData(\$currentFields, true);
        if (count(\$leads)) {
            \$this->logger->debug(count(\$leads).\x27 found based on unique identifiers\x27);

            /** @var Lead \$foundLead */
            \$foundLead = \$leads[0];

            \$this->logger->debug(\x27FORM: Testing contact ID# \x27.\$foundLead->getId().\x27 for conflicts\x27);

            // Check for a conflict with the currently tracked lead
            \$foundLeadFields = \$foundLead->getProfileFields();

            // Get unique identifier fields for the found lead then compare with the lead currently tracked
            \$uniqueFieldsFound         = \$getData(\$foundLeadFields, true);
            [\$hasConflict, \$conflicts] = \$checkForIdentifierConflict(\$uniqueFieldsFound, \$uniqueFieldsCurrent);

            if (\$inKioskMode || \$hasConflict || !\$lead->getId()) {
                // Use the found lead without merging because there is some sort of conflict with unique identifiers or in kiosk mode and thus should not merge
                \$lead = \$foundLead;

                if (\$hasConflict) {
                    \$this->logger->debug(\x27FORM: Conflicts found in \x27.implode(\x27, \x27, \$conflicts).\x27 so not merging\x27);
                } else {
                    \$this->logger->debug(\x27FORM: In kiosk mode so not merging\x27);
                }
            } else {
                \$this->logger->debug(\x27FORM: Merging contacts \x27.\$lead->getId().\x27 and \x27.\$foundLead->getId());

                // Merge the found lead with currently tracked lead
                try {
                    \$lead = \$this->contactMerger->merge(\$lead, \$foundLead);
                } catch (SameContactException) {
                }
            }

            // Update unique fields data for comparison with submitted data
            \$currentFields       = \$lead->getProfileFields();
            \$uniqueFieldsCurrent = \$getData(\$currentFields, true);
        }

        if (!\$inKioskMode) {
            // Check for conflicts with the submitted data and the currently tracked lead
            [\$hasConflict, \$conflicts] = \$checkForIdentifierConflict(\$uniqueFieldsWithData, \$uniqueFieldsCurrent);

            \$this->logger->debug(
                \x27FORM: Current unique contact fields \x27.implode(\x27, \x27, array_keys(\$uniqueFieldsCurrent)).\x27 = \x27.implode(\x27, \x27, \$uniqueFieldsCurrent)
            );

            \$this->logger->debug(
                \x27FORM: Submitted unique contact fields \x27.implode(\x27, \x27, array_keys(\$uniqueFieldsWithData)).\x27 = \x27.implode(\x27, \x27, \$uniqueFieldsWithData)
            );
            if (\$hasConflict) {
                // There\x27s a conflict so create a new lead
                \$lead = new Lead();
                \$lead->setNewlyCreated(true);

                \$this->logger->debug(
                    \x27FORM: Conflicts found in \x27.implode(\x27, \x27, \$conflicts)
                    .\x27 between current tracked contact and submitted data so assuming a new contact\x27
                );
            }
        }

        // check for existing IP address
        \$ipAddress = \$this->ipLookupHelper->getIpAddress();

        // no lead was found by a mapped email field so create a new one
        if (\$lead->isNewlyCreated()) {
            if (!\$inKioskMode) {
                \$lead->addIpAddress(\$ipAddress);
                \$this->logger->debug(\x27FORM: Associating \x27.\$ipAddress->getIpAddress().\x27 to contact\x27);
            }
        } elseif (!\$inKioskMode) {
            \$leadIpAddresses = \$lead->getIpAddresses();
            if (!\$leadIpAddresses->contains(\$ipAddress)) {
                \$lead->addIpAddress(\$ipAddress);

                \$this->logger->debug(\x27FORM: Associating \x27.\$ipAddress->getIpAddress().\x27 to contact\x27);
            }
        }

        // set the mapped fields
        \$this->leadModel->setFieldValues(\$lead, \$data, false, true, true);

        // last active time
        \$lead->setLastActive(new \\DateTime());

        // Set stage.
        if (!empty(\$data[\x27stagebyname\x27])) {
            \$stage = \$this->em->getRepository(Stage::class)->findOneBy([\x27name\x27 => \$data[\x27stagebyname\x27]]);

            if (\$stage instanceof Stage) {
                \$lead->setStage(\$stage);

                // Add a contact stage change log
                \$lead->stageChangeLogEntry(
                    \$stage,
                    sprintf(\x27%d:%s\x27, \$stage->getId(), \$stage->getName()),
                    \$this->translator->trans(
                        \x27mautic.stage.import.action.name\x27,
                        [\x27%name%\x27 => \$this->userHelper->getUser()->getUsername()]
                    )
                );
            } else {
                \$this->logger->warning(sprintf(
                    \x27Form: Associating stage failed as %s\x27,
                    \$this->translator->trans(
                        \x27mautic.lead.import.stage.not.exists\x27,
                        [\x27%id%\x27 => \$data[\x27stagebyname\x27]]
                    )
                ));
            }
        }

        // Set owner
        \$userRepo = \$this->em->getRepository(User::class);
        \\assert(\$userRepo instanceof UserRepository);

        \$user = null;
        if (!empty(\$data[\x27ownerbyemail\x27])) {
            \$user = \$userRepo->findOneBy([\x27email\x27 => \$data[\x27ownerbyemail\x27]]);
        } elseif (!empty(\$data[\x27ownerbyid\x27])) {
            \$user = \$userRepo->find(\$data[\x27ownerbyid\x27]);
        }

        if (\$user instanceof User) {
            \$lead->setOwner(\$user);
        }

        // create a new lead
        \$lead->setManipulator(new LeadManipulator(
            \x27form\x27,
            \x27submission\x27,
            \$form->getId(),
            \$form->getName()
        ));
        \$this->leadModel->saveEntity(\$lead, false);

        if (!\$inKioskMode) {
            // Set the current lead which will generate tracking cookies
            \$this->contactTracker->setTrackedContact(\$lead);
        } else {
            // Set system current lead which will still allow execution of events without generating tracking cookies
            \$this->contactTracker->setSystemContact(\$lead);
        }

        if (\$companyEntity instanceof Company) {
            \$this->companyModel->addLeadToCompany(\$companyEntity, \$lead);

            return \$lead;
        }

        \$companyFieldMatches = \$getCompanyData(\$leadFieldMatches);
        if (!empty(\$companyFieldMatches)) {
            [\$company, \$leadAdded, \$companyEntity] = IdentifyCompanyHelper::identifyLeadsCompany(\$companyFieldMatches, \$lead, \$this->companyModel);
            \$companyChangeLog                      = null;
            if (\$leadAdded) {
                \$companyChangeLog = \$lead->addCompanyChangeLogEntry(\x27form\x27, \x27Identify Company\x27, \x27Lead added to the company, \x27.\$company[\x27companyname\x27], \$company[\x27id\x27]);
            }

            if (\$companyEntity instanceof Company) {
                \$this->companyModel->setFieldValues(\$companyEntity, \$companyFieldMatches);
                \$this->companyModel->saveEntity(\$companyEntity);
            }

            if (!empty(\$company) and \$companyEntity instanceof Company) {
                // Save after the lead in for new leads created through the API and maybe other places
                \$this->companyModel->addLeadToCompany(\$companyEntity, \$lead);
                \$this->leadModel->setPrimaryCompany(\$companyEntity->getId(), \$lead->getId());
            }
            if (null !== \$companyChangeLog) {
                \$this->companyModel->getCompanyLeadRepository()->detachEntity(\$companyChangeLog);
            }
        }

        return \$lead;
    }

    /**
     * Validates a field value.
     *
     * @return bool|string True if valid; otherwise string with invalid reason
     */
    protected function validateFieldValue(Field \$field, \$value)
    {
        \$standardValidation = \$this->fieldHelper->validateFieldValue(\$field->getType(), \$value, \$field);
        if (!empty(\$standardValidation)) {
            return \$standardValidation;
        }

        \$components = \$this->formModel->getCustomComponents();
        foreach ([\$field->getType(), \x27form\x27] as \$type) {
            if (isset(\$components[\x27validators\x27][\$type])) {
                if (!is_array(\$components[\x27validators\x27][\$type])) {
                    \$components[\x27validators\x27][\$type] = [\$components[\x27validators\x27][\$type]];
                }
                foreach (\$components[\x27validators\x27][\$type] as \$validator) {
                    if (!is_array(\$validator)) {
                        \$validator = [\x27eventName\x27 => \$validator];
                    }
                    \$event = \$this->dispatcher->dispatch(new ValidationEvent(\$field, \$value), \$validator[\x27eventName\x27]);
                    if (!\$event->isValid()) {
                        return \$event->getInvalidReason();
                    }
                }
            }
        }

        return true;
    }

    private function normalizeValue(\$value, Field \$f): string
    {
        \$value = !is_array(\$value) ? [\$value] : \$value;

        // select and multiselect normalization
        if (\$properties = \$f->getProperties()[\x27list\x27] ?? null) {
            foreach (\$value as \$key => \$item) {
                \$value[\$key] = CustomFieldValueHelper::setValueFromPropertiesList(\$properties, \$item);
            }
        }

        return implode(\x27, \x27, \$value);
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
        return "@bundles/FormBundle/Model/SubmissionModel.php";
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
        return new Source("", "@bundles/FormBundle/Model/SubmissionModel.php", "/var/www/html/mautic/app/bundles/FormBundle/Model/SubmissionModel.php");
    }
}
