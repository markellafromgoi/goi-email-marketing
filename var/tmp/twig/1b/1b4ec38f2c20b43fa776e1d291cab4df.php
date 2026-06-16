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

/* @bundles/FormBundle/Model/FormModel.php */
class __TwigTemplate_58197c4ab2a64defb9088d5e1a273a84 extends Template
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

use Doctrine\\ORM\\EntityManagerInterface;
use Doctrine\\ORM\\Tools\\Pagination\\Paginator;
use Mautic\\CoreBundle\\Doctrine\\Helper\\ColumnSchemaHelper;
use Mautic\\CoreBundle\\Doctrine\\Helper\\TableSchemaHelper;
use Mautic\\CoreBundle\\DTO\\GlobalSearchFilterDTO;
use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\ThemeHelperInterface;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\FormModel as CommonFormModel;
use Mautic\\CoreBundle\\Model\\GlobalSearchInterface;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\FormBundle\\Collector\\MappedObjectCollectorInterface;
use Mautic\\FormBundle\\Entity\\Action;
use Mautic\\FormBundle\\Entity\\Field;
use Mautic\\FormBundle\\Entity\\Form;
use Mautic\\FormBundle\\Entity\\FormRepository;
use Mautic\\FormBundle\\Event\\FormBuilderEvent;
use Mautic\\FormBundle\\Event\\FormEvent;
use Mautic\\FormBundle\\Form\\Type\\FormType;
use Mautic\\FormBundle\\FormEvents;
use Mautic\\FormBundle\\Helper\\FormFieldHelper;
use Mautic\\FormBundle\\Helper\\FormUploader;
use Mautic\\FormBundle\\ProgressiveProfiling\\DisplayManager;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Helper\\CustomFieldValueHelper;
use Mautic\\LeadBundle\\Helper\\FormFieldHelper as ContactFieldHelper;
use Mautic\\LeadBundle\\Helper\\PrimaryCompanyHelper;
use Mautic\\LeadBundle\\Model\\FieldModel as LeadFieldModel;
use Mautic\\LeadBundle\\Tracker\\ContactTracker;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpKernel\\Exception\\MethodNotAllowedHttpException;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Contracts\\EventDispatcher\\Event;
use Twig\\Environment;

/**
 * @extends CommonFormModel<Form>
 */
class FormModel extends CommonFormModel implements GlobalSearchInterface
{
    public function __construct(
        protected RequestStack \$requestStack,
        protected Environment \$twig,
        protected ThemeHelperInterface \$themeHelper,
        protected ActionModel \$formActionModel,
        protected FieldModel \$formFieldModel,
        protected FormFieldHelper \$fieldHelper,
        private PrimaryCompanyHelper \$primaryCompanyHelper,
        protected LeadFieldModel \$leadFieldModel,
        private FormUploader \$formUploader,
        private ContactTracker \$contactTracker,
        private ColumnSchemaHelper \$columnSchemaHelper,
        private TableSchemaHelper \$tableSchemaHelper,
        private MappedObjectCollectorInterface \$mappedObjectCollector,
        EntityManagerInterface \$em,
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

    /**
     * @return FormRepository
     */
    public function getRepository()
    {
        return \$this->em->getRepository(Form::class);
    }

    public function getPermissionBase(): string
    {
        return \x27form:forms\x27;
    }

    public function getNameGetter(): string
    {
        return \x27getName\x27;
    }

    public function createForm(\$entity, FormFactoryInterface \$formFactory, \$action = null, \$options = []): \\Symfony\\Component\\Form\\FormInterface
    {
        if (!\$entity instanceof Form) {
            throw new MethodNotAllowedHttpException([\x27Form\x27]);
        }

        if (!empty(\$action)) {
            \$options[\x27action\x27] = \$action;
        }

        return \$formFactory->create(FormType::class, \$entity, \$options);
    }

    /**
     * @param string|int|null \$id
     */
    public function getEntity(\$id = null): ?Form
    {
        if (null === \$id) {
            return new Form();
        }

        \$entity = parent::getEntity(\$id);

        if (\$entity && \$entity->getFields()) {
            foreach (\$entity->getFields() as \$field) {
                \$this->addMappedFieldOptions(\$field);
            }
        }

        return \$entity;
    }

    /**
     * @throws MethodNotAllowedHttpException
     */
    protected function dispatchEvent(\$action, &\$entity, \$isNew = false, ?Event \$event = null): ?Event
    {
        if (!\$entity instanceof Form) {
            throw new MethodNotAllowedHttpException([\x27Form\x27]);
        }

        switch (\$action) {
            case \x27pre_save\x27:
                \$name = FormEvents::FORM_PRE_SAVE;
                break;
            case \x27post_save\x27:
                \$name = FormEvents::FORM_POST_SAVE;
                break;
            case \x27pre_delete\x27:
                \$name = FormEvents::FORM_PRE_DELETE;
                break;
            case \x27post_delete\x27:
                \$name = FormEvents::FORM_POST_DELETE;
                break;
            default:
                return null;
        }

        if (\$this->dispatcher->hasListeners(\$name)) {
            if (empty(\$event)) {
                \$event = new FormEvent(\$entity, \$isNew);
                \$event->setEntityManager(\$this->em);
            }

            \$this->dispatcher->dispatch(\$event, \$name);

            return \$event;
        }

        return null;
    }

    public function setFields(Form \$entity, \$sessionFields): void
    {
        \$order          = 1;
        \$existingFields = \$entity->getFields()->toArray();
        \$formName       = \$entity->generateFormName();
        foreach (\$sessionFields as \$key => \$properties) {
            \$isNew = (!empty(\$properties[\x27id\x27]) && isset(\$existingFields[\$properties[\x27id\x27]])) ? false : true;
            \$field = !\$isNew ? \$existingFields[\$properties[\x27id\x27]] : new Field();

            if (!\$isNew) {
                if (empty(\$properties[\x27alias\x27])) {
                    \$properties[\x27alias\x27] = \$field->getAlias();
                }
                if (empty(\$properties[\x27label\x27])) {
                    \$properties[\x27label\x27] = \$field->getLabel();
                }
            }

            if (\$formName === \$properties[\x27alias\x27]) {
                // Change the alias to prevent potential ID collisions in the rendered HTML
                \$properties[\x27alias\x27] = \x27f_\x27.\$properties[\x27alias\x27];
            }

            foreach (\$properties as \$f => \$v) {
                if (in_array(\$f, [\x27id\x27, \x27order\x27])) {
                    continue;
                }

                \$func = \x27set\x27.ucfirst(\$f);
                if (method_exists(\$field, \$func)) {
                    \$field->\$func(\$v);
                }
            }
            \$field->setForm(\$entity);
            \$field->setSessionId(\$key);
            if (!\$field->getParent()) {
                \$field->setOrder(\$order);
                ++\$order;
            } else {
                if (isset(\$sessionFields[\$field->getParent()][\x27order\x27])) {
                    \$field->setOrder(\$sessionFields[\$field->getParent()][\x27order\x27]);
                } else {
                    \$field->setOrder(\$order);
                }
            }
            \$entity->addField(\$properties[\x27id\x27], \$field);
        }

        // Persist if the entity is known
        if (\$entity->getId()) {
            \$this->formFieldModel->saveEntities(\$existingFields);
        }
    }

    public function deleteFields(Form \$entity, \$sessionFields): void
    {
        if (empty(\$sessionFields)) {
            return;
        }

        \$existingFields = \$entity->getFields()->toArray();
        \$deleteFields   = [];
        foreach (\$sessionFields as \$fieldId) {
            if (!isset(\$existingFields[\$fieldId ?? \x27\x27])) {
                continue;
            }
            \$this->handleFilesDelete(\$existingFields[\$fieldId ?? \x27\x27]);
            \$entity->removeField(\$fieldId, \$existingFields[\$fieldId ?? \x27\x27]);
            \$deleteFields[] = \$fieldId;
        }

        // Delete fields from db
        if (count(\$deleteFields)) {
            \$this->formFieldModel->deleteEntities(\$deleteFields);
        }
    }

    private function handleFilesDelete(Field \$field): void
    {
        if (!\$field->isFileType()) {
            return;
        }

        \$this->formUploader->deleteAllFilesOfFormField(\$field);
    }

    public function setActions(Form \$entity, \$sessionActions): void
    {
        \$order           = 1;
        \$existingActions = \$entity->getActions()->toArray();
        \$savedFields     = \$entity->getFields()->toArray();

        // match sessionId with field Id to update mapped fields
        \$fieldIds = [];
        foreach (\$savedFields as \$field) {
            \$fieldIds[\$field->getSessionId()] = \$field->getId();
        }

        foreach (\$sessionActions as \$properties) {
            \$isNew  = (!empty(\$properties[\x27id\x27]) && isset(\$existingActions[\$properties[\x27id\x27]])) ? false : true;
            \$action = !\$isNew ? \$existingActions[\$properties[\x27id\x27]] : new Action();

            foreach (\$properties as \$f => \$v) {
                if (in_array(\$f, [\x27id\x27, \x27order\x27])) {
                    continue;
                }

                \$func = \x27set\x27.ucfirst(\$f);

                if (\x27properties\x27 == \$f) {
                    if (isset(\$v[\x27mappedFields\x27])) {
                        foreach (\$v[\x27mappedFields\x27] as \$pk => \$pv) {
                            if (str_contains(\$pv, \x27new\x27)) {
                                \$v[\x27mappedFields\x27][\$pk] = \$fieldIds[\$pv];
                            }
                        }
                    }
                }

                if (method_exists(\$action, \$func)) {
                    \$action->\$func(\$v);
                }
            }
            \$action->setForm(\$entity);
            \$action->setOrder(\$order);
            ++\$order;
            \$entity->addAction(\$properties[\x27id\x27], \$action);
        }

        // Persist if form is being edited
        if (\$entity->getId()) {
            \$this->formActionModel->saveEntities(\$existingActions);
        }
    }

    /**
     * @param array \$actions
     */
    public function deleteActions(Form \$entity, \$actions): void
    {
        if (empty(\$actions)) {
            return;
        }

        \$existingActions = \$entity->getActions()->toArray();
        \$deleteActions   = [];
        foreach (\$actions as \$actionId) {
            if (isset(\$existingActions[\$actionId])) {
                \$actionEntity = \$this->em->getReference(Action::class, (int) \$actionId);
                \$entity->removeAction(\$actionEntity);
                \$deleteActions[] = \$actionId;
            }
        }

        // Delete actions from db
        if (count(\$deleteActions)) {
            \$this->formActionModel->deleteEntities(\$deleteActions);
        }
    }

    public function saveEntity(\$entity, \$unlock = true): void
    {
        \$isNew = (\$entity->getId()) ? false : true;

        if (\$isNew && !\$entity->getAlias()) {
            \$alias = \$this->cleanAlias(\$entity->getName(), \x27\x27, 10);
            \$entity->setAlias(\$alias);
        }

        \$this->backfillReplacedPropertiesForBc(\$entity);

        // save the form so that the ID is available for the form html
        parent::saveEntity(\$entity, \$unlock);

        // now build the form table
        if (\$entity->getId()) {
            \$this->createTableSchema(\$entity, \$isNew);
        }

        \$this->generateHtml(\$entity);
    }

    /**
     * Obtains the content.
     *
     * @param bool|true \$withScript
     * @param bool|true \$useCache
     */
    public function getContent(Form \$form, \$withScript = true, \$useCache = true): string
    {
        \$html = \$this->getFormHtml(\$form, \$useCache);

        if (\$withScript) {
            \$html = \$this->getFormScript(\$form).\"\\n\\n\".\$this->removeScriptTag(\$html);
        } else {
            \$html = \$this->removeScriptTag(\$html);
        }

        return \$html;
    }

    /**
     * Obtains the cached HTML of a form and generates it if missing.
     *
     * @param bool|true \$useCache
     *
     * @return string
     */
    public function getFormHtml(Form \$form, \$useCache = true)
    {
        if (\$useCache && !\$form->usesProgressiveProfiling()) {
            \$cachedHtml = \$form->getCachedHtml();
        }

        if (empty(\$cachedHtml)) {
            \$cachedHtml = \$this->generateHtml(\$form, \$useCache);
        }

        if (!\$form->getInKioskMode()) {
            \$this->populateValuesWithLead(\$form, \$cachedHtml);
        }

        return \$cachedHtml;
    }

    /**
     * Get results for a form and lead.
     *
     * @param int \$leadId
     * @param int \$limit
     */
    public function getLeadSubmissions(Form \$form, \$leadId, \$limit = 200): array
    {
        return \$this->getRepository()->getFormResults(
            \$form,
            [
                \x27leadId\x27 => \$leadId,
                \x27limit\x27  => \$limit,
            ]
        );
    }

    /**
     * Generate the form\x27s html.
     *
     * @param bool \$persist
     */
    public function generateHtml(Form \$entity, \$persist = true): string
    {
        // Use specific template or system-wide default theme
        \$theme         = \$entity->getTemplate() ?? \$this->coreParametersHelper->get(\x27theme\x27);
        \$submissions   = null;
        \$lead          = (\$this->requestStack->getCurrentRequest()) ? \$this->contactTracker->getContact() : null;
        \$style         = \x27\x27;
        \$styleToRender = \x27@MauticForm/Builder/_style.html.twig\x27;
        \$formToRender  = \x27@MauticForm/Builder/form.html.twig\x27;

        foreach ([\x27_style\x27, \x27style\x27] as \$styleFile) {
            \$stylePath = \"@themes/{\$theme}/html/MauticFormBundle/Builder/{\$styleFile}.html.twig\";
            if (\$this->twig->getLoader()->exists(\$stylePath)) {
                \$styleToRender = \$stylePath;
            }
        }

        if (\$this->twig->getLoader()->exists(\x27@themes/\x27.\$theme.\x27/html/MauticFormBundle/Builder/form.html.twig\x27)) {
            \$formToRender = \x27@themes/\x27.\$theme.\x27/html/MauticFormBundle/Builder/form.html.twig\x27;
        }

        if (\$lead instanceof Lead && \$lead->getId() && \$entity->usesProgressiveProfiling()) {
            \$submissions = \$this->getLeadSubmissions(\$entity, \$lead->getId());
        }

        if (\$entity->getRenderStyle()) {
            \$styleTheme = \$styleToRender;
            \$style      = \$this->themeHelper->renderThemeTemplate(\$this->themeHelper->checkForTwigTemplate(\$styleTheme), []);
        }

        // Determine pages
        \$fields = \$entity->getFields()->toArray();

        // Ensure the correct order in case this is generated right after a form save with new fields
        uasort(\$fields, fn (\$a, \$b): int => \$a->getOrder() <=> \$b->getOrder());

        \$viewOnlyFields     = \$this->getCustomComponents()[\x27viewOnlyFields\x27];
        \$displayManager     = new DisplayManager(\$entity, !empty(\$viewOnlyFields) ? \$viewOnlyFields : []);
        [\$pages, \$lastPage] = \$this->getPages(\$fields);
        \$html               = \$this->themeHelper->renderThemeTemplate(
            \$formToRender,
            [
                \x27fieldSettings\x27          => \$this->getCustomComponents()[\x27fields\x27],
                \x27viewOnlyFields\x27         => \$viewOnlyFields,
                \x27fields\x27                 => \$fields,
                \x27mappedFields\x27           => \$this->mappedObjectCollector->buildCollection(...\$entity->getMappedFieldObjects()),
                \x27form\x27                   => \$entity,
                \x27theme\x27                  => \x27@themes/\x27.\$entity->getTemplate().\x27/Field/\x27,
                \x27submissions\x27            => \$submissions,
                \x27lead\x27                   => \$lead,
                \x27formPages\x27              => \$pages,
                \x27lastFormPage\x27           => \$lastPage,
                \x27style\x27                  => \$style,
                \x27inBuilder\x27              => false,
                \x27displayManager\x27         => \$displayManager,
                \x27successfulSubmitAction\x27 => \$this->coreParametersHelper->get(\x27successful_submit_action\x27),
            ]
        );

        if (!\$entity->usesProgressiveProfiling()) {
            \$entity->setCachedHtml(\$html);

            if (\$persist) {
                // bypass model function as events aren\x27t needed for this
                \$this->getRepository()->saveEntity(\$entity);
            }
        }

        return \$html;
    }

    public function getPages(array \$fields): array
    {
        \$pages = [\x27open\x27 => [], \x27close\x27 => []];

        \$openFieldId  =
        \$previousId   =
        \$lastPage     = false;
        \$pageCount    = 1;

        foreach (\$fields as \$fieldId => \$field) {
            if (\x27pagebreak\x27 == \$field->getType() && \$openFieldId) {
                // Open the page
                \$pages[\x27open\x27][\$openFieldId] = \$pageCount;
                \$openFieldId                 = false;
                \$lastPage                    = \$fieldId;

                // Close the page at the next page break
                if (\$previousId) {
                    \$pages[\x27close\x27][\$previousId] = \$pageCount;

                    ++\$pageCount;
                }
            } else {
                if (!\$openFieldId) {
                    \$openFieldId = \$fieldId;
                }
            }

            \$previousId = \$fieldId;
        }

        if (\$openFieldId) {
            \$pages[\x27open\x27][\$openFieldId] = \$pageCount;
        }
        if (\$previousId !== \$lastPage) {
            \$pages[\x27close\x27][\$previousId] = \$pageCount;
        }

        return [\$pages, \$lastPage];
    }

    /**
     * Creates the table structure for form results.
     *
     * @param bool \$isNew
     * @param bool \$dropExisting
     */
    public function createTableSchema(Form \$entity, \$isNew = false, \$dropExisting = false): void
    {
        // create the field as its own column in the leads table
        \$name         = \x27form_results_\x27.\$entity->getId().\x27_\x27.\$entity->getAlias();
        \$columns      = \$this->generateFieldColumns(\$entity);
        if (\$isNew || !\$this->tableSchemaHelper->checkTableExists(\$name)) {
            \$this->tableSchemaHelper->addTable([
                \x27name\x27    => \$name,
                \x27columns\x27 => \$columns,
                \x27options\x27 => [
                    \x27primaryKey\x27  => [\x27submission_id\x27],
                    \x27uniqueIndex\x27 => [\x27submission_id\x27, \x27form_id\x27],
                ],
            ], true, \$dropExisting);
            \$this->tableSchemaHelper->executeChanges();
        } else {
            // check to make sure columns exist
            \$columnSchemaHelper = \$this->columnSchemaHelper->setName(\$name);
            foreach (\$columns as \$c) {
                if (!\$columnSchemaHelper->checkColumnExists(\$c[\x27name\x27])) {
                    \$columnSchemaHelper->addColumn(\$c, false);
                }
            }
            \$columnSchemaHelper->executeChanges();
        }
    }

    public function deleteEntity(\$entity): void
    {
        /* @var Form \$entity */
        \$this->deleteFormFiles(\$entity);

        if (!\$entity->getId()) {
            // delete the associated results table
            \$this->tableSchemaHelper->deleteTable(\x27form_results_\x27.\$entity->deletedId.\x27_\x27.\$entity->getAlias());
            \$this->tableSchemaHelper->executeChanges();
        }
        parent::deleteEntity(\$entity);
    }

    /**
     * @param mixed[] \$ids
     *
     * @return mixed[]
     */
    public function deleteEntities(\$ids): array
    {
        \$entities     = parent::deleteEntities(\$ids);
        foreach (\$entities as \$id => \$entity) {
            /* @var Form \$entity */
            // delete the associated results table
            \$this->tableSchemaHelper->deleteTable(\x27form_results_\x27.\$id.\x27_\x27.\$entity->getAlias());
            \$this->deleteFormFiles(\$entity);
        }
        \$this->tableSchemaHelper->executeChanges();

        return \$entities;
    }

    private function deleteFormFiles(Form \$form): void
    {
        \$this->formUploader->deleteFilesOfForm(\$form);
    }

    /**
     * Generate an array of columns from fields.
     */
    public function generateFieldColumns(Form \$form): array
    {
        \$fields = \$form->getFields()->toArray();

        \$columns = [
            [
                \x27name\x27 => \x27submission_id\x27,
                \x27type\x27 => \x27integer\x27,
            ],
            [
                \x27name\x27 => \x27form_id\x27,
                \x27type\x27 => \x27integer\x27,
            ],
        ];
        \$ignoreTypes = \$this->getCustomComponents()[\x27viewOnlyFields\x27];
        foreach (\$fields as \$f) {
            if (!in_array(\$f->getType(), \$ignoreTypes)) {
                \$columns[] = [
                    \x27name\x27    => \$f->getAlias(),
                    \x27type\x27    => \x27text\x27,
                    \x27options\x27 => [
                        \x27notnull\x27 => false,
                    ],
                ];
            }
        }

        return \$columns;
    }

    /**
     * Gets array of custom fields and submit actions from bundles subscribed FormEvents::FORM_ON_BUILD.
     *
     * @return mixed
     */
    public function getCustomComponents()
    {
        static \$customComponents;

        if (empty(\$customComponents)) {
            // build them
            \$event = new FormBuilderEvent(\$this->translator);
            \$this->dispatcher->dispatch(\$event, FormEvents::FORM_ON_BUILD);
            \$customComponents[\x27fields\x27]     = \$event->getFormFields();
            \$customComponents[\x27actions\x27]    = \$event->getSubmitActions();
            \$customComponents[\x27choices\x27]    = \$event->getSubmitActionGroups();
            \$customComponents[\x27validators\x27] = \$event->getValidators();

            // Generate a list of fields that are not persisted to the database by default
            \$notPersist = [\x27button\x27, \x27captcha\x27, \x27freetext\x27, \x27freehtml\x27, \x27pagebreak\x27];
            foreach (\$customComponents[\x27fields\x27] as \$type => \$field) {
                if (isset(\$field[\x27builderOptions\x27]) && isset(\$field[\x27builderOptions\x27][\x27addSaveResult\x27]) && false === \$field[\x27builderOptions\x27][\x27addSaveResult\x27]) {
                    \$notPersist[] = \$type;
                }
            }
            \$customComponents[\x27viewOnlyFields\x27] = \$notPersist;
        }

        return \$customComponents;
    }

    /**
     * Get the document write javascript for the form.
     */
    public function getAutomaticJavascript(Form \$form): string
    {
        \$html       = \$this->getContent(\$form, false);
        \$formScript = \$this->getFormScript(\$form);

        // replace line breaks with literal symbol and escape quotations
        \$search        = [\"\\r\\n\", \"\\n\", \x27\"\x27];
        \$replace       = [\x27\x27, \x27\x27, \x27\\\"\x27];
        \$html          = str_replace(\$search, \$replace, \$html);
        \$oldFormScript = str_replace(\$search, \$replace, \$formScript);
        \$newFormScript = \$this->generateJsScript(\$formScript);

        // Write html for all browser and fallback for IE
        \$script = \x27
            var scr  = document.currentScript;
            var html = \"\x27.\$html.\x27\";

            if (scr !== undefined) {
                scr.insertAdjacentHTML(\"afterend\", html);
                \x27.\$newFormScript.\x27
            } else {
                document.write(\"\x27.\$oldFormScript.\x27\"+html);
            }
        \x27;

        return \$script;
    }

    public function getFormScript(Form \$form): string
    {
        \$theme          = \$form->getTemplate();
        \$scriptToRender = \x27@MauticForm/Builder/_script.html.twig\x27;

        if (!empty(\$theme)) {
            if (\$this->twig->getLoader()->exists(\x27@themes/\x27.\$theme.\x27/MauticForm/Builder/_script.html.twig\x27)) {
                \$scriptToRender = \x27@themes/\x27.\$theme.\x27/MauticForm/Builder/_script.html.twig\x27;
            }
        }

        \$script = \$this->themeHelper->renderThemeTemplate(
            \$scriptToRender,
            [
                \x27form\x27  => \$form,
                \x27theme\x27 => \$theme,
            ]
        );

        \$html    = \$this->getFormHtml(\$form);
        \$scripts = \$this->extractScriptTag(\$html);

        foreach (\$scripts as \$item) {
            \$script .= \$item.\"\\n\";
        }

        return \$script;
    }

    /**
     * Writes in form values from get parameters.
     */
    public function populateValuesWithGetParameters(Form \$form, &\$formHtml): void
    {
        \$formName = \$form->generateFormName();
        \$request  = \$this->requestStack->getCurrentRequest();

        \$fields = \$form->getFields()->toArray();
        /** @var Field \$f */
        foreach (\$fields as \$f) {
            \$alias = \$f->getAlias();
            if (\$request->query->has(\$alias)) {
                \$value = urlencode(\$request->query->get(\$alias));

                \$this->fieldHelper->populateField(\$f, \$value, \$formName, \$formHtml);
            }
        }
    }

    /**
     * @param string \$formHtml
     */
    public function populateValuesWithLead(Form \$form, &\$formHtml, ?string \$formName = null): void
    {
        \$formName ??= \$form->generateFormName();
        \$fields            = \$form->getFields();
        \$autoFillFields    = [];
        \$objectsToAutoFill = [\x27contact\x27, \x27company\x27];

        /** @var Field \$field */
        foreach (\$fields as \$key => \$field) {
            // we want work just with matched autofill fields
            if (
                \$field->getMappedField()
                && \$field->getIsAutoFill()
                && in_array(\$field->getMappedObject(), \$objectsToAutoFill)
            ) {
                \$autoFillFields[\$key] = \$field;
            }
        }

        // no fields for populate
        if (!count(\$autoFillFields)) {
            return;
        }

        \$lead = \$this->contactTracker->getContact();
        if (!\$lead instanceof Lead) {
            return;
        }

        // get the contact (lead) and primary company field values
        \$leadArray = \$this->primaryCompanyHelper->getProfileFieldsWithPrimaryCompany(\$lead);
        if (!is_array(\$leadArray) || count(\$leadArray) <= 0) {
            return;
        }

        foreach (\$autoFillFields as \$field) {
            \$value = \$leadArray[\$field->getMappedField()] ?? \x27\x27;
            // just skip string empty field
            if (\x27\x27 !== \$value) {
                \$mappedFieldAlias = \$field->getMappedField();
                \$mappedField      = \$this->leadFieldModel->getEntityByAlias(\$mappedFieldAlias);
                if (\$mappedField && \x27boolean\x27 === \$mappedField->getType()) {
                    \$properties = \$mappedField->getProperties();
                    \$value      = CustomFieldValueHelper::normalize(\$value, \x27boolean\x27, \$properties);
                }
                \$this->fieldHelper->populateField(\$field, \$value, \$formName, \$formHtml);
            }
        }
    }

    public function getFilterExpressionFunctions(\$operator = null): array
    {
        \$operatorOptions = [
            \x27=\x27 => [
                \x27label\x27       => \x27mautic.lead.list.form.operator.equals\x27,
                \x27expr\x27        => \x27eq\x27,
                \x27negate_expr\x27 => \x27neq\x27,
            ],
            \x27!=\x27 => [
                \x27label\x27       => \x27mautic.lead.list.form.operator.notequals\x27,
                \x27expr\x27        => \x27neq\x27,
                \x27negate_expr\x27 => \x27eq\x27,
            ],
            \x27gt\x27 => [
                \x27label\x27       => \x27mautic.lead.list.form.operator.greaterthan\x27,
                \x27expr\x27        => \x27gt\x27,
                \x27negate_expr\x27 => \x27lt\x27,
            ],
            \x27gte\x27 => [
                \x27label\x27       => \x27mautic.lead.list.form.operator.greaterthanequals\x27,
                \x27expr\x27        => \x27gte\x27,
                \x27negate_expr\x27 => \x27lt\x27,
            ],
            \x27lt\x27 => [
                \x27label\x27       => \x27mautic.lead.list.form.operator.lessthan\x27,
                \x27expr\x27        => \x27lt\x27,
                \x27negate_expr\x27 => \x27gt\x27,
            ],
            \x27lte\x27 => [
                \x27label\x27       => \x27mautic.lead.list.form.operator.lessthanequals\x27,
                \x27expr\x27        => \x27lte\x27,
                \x27negate_expr\x27 => \x27gt\x27,
            ],
            \x27like\x27 => [
                \x27label\x27       => \x27mautic.lead.list.form.operator.islike\x27,
                \x27expr\x27        => \x27like\x27,
                \x27negate_expr\x27 => \x27notLike\x27,
            ],
            \x27!like\x27 => [
                \x27label\x27       => \x27mautic.lead.list.form.operator.isnotlike\x27,
                \x27expr\x27        => \x27notLike\x27,
                \x27negate_expr\x27 => \x27like\x27,
            ],
            \x27startsWith\x27 => [
                \x27label\x27       => \x27mautic.core.operator.starts.with\x27,
                \x27expr\x27        => \x27startsWith\x27,
                \x27negate_expr\x27 => \x27startsWith\x27,
            ],
            \x27endsWith\x27 => [
                \x27label\x27       => \x27mautic.core.operator.ends.with\x27,
                \x27expr\x27        => \x27endsWith\x27,
                \x27negate_expr\x27 => \x27endsWith\x27,
            ],
            \x27contains\x27 => [
                \x27label\x27       => \x27mautic.core.operator.contains\x27,
                \x27expr\x27        => \x27contains\x27,
                \x27negate_expr\x27 => \x27contains\x27,
            ],
        ];

        return (null === \$operator) ? \$operatorOptions : \$operatorOptions[\$operator];
    }

    /**
     * Get a list of assets in a date range.
     *
     * @param int   \$limit
     * @param array \$filters
     * @param array \$options
     */
    public function getFormList(\$limit = 10, ?\\DateTime \$dateFrom = null, ?\\DateTime \$dateTo = null, \$filters = [], \$options = []): array
    {
        \$q = \$this->em->getConnection()->createQueryBuilder();
        \$q->select(\x27t.id, t.name, t.date_added, t.date_modified\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27forms\x27, \x27t\x27)
            ->setMaxResults(\$limit);

        if (!empty(\$options[\x27canViewOthers\x27])) {
            \$q->andWhere(\x27t.created_by = :userId\x27)
                ->setParameter(\x27userId\x27, \$this->userHelper->getUser()->getId());
        }

        \$chartQuery = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);
        \$chartQuery->applyFilters(\$q, \$filters);
        \$chartQuery->applyDateFilters(\$q, \x27date_added\x27);

        return \$q->executeQuery()->fetchAllAssociative();
    }

    /**
     * Load HTML consider Libxml < 2.7.8.
     */
    private function loadHTML(&\$dom, \$html): void
    {
        if (defined(\x27LIBXML_HTML_NOIMPLIED\x27) && defined(\x27LIBXML_HTML_NODEFDTD\x27)) {
            \$dom->loadHTML(mb_encode_numericentity(\$html, [0x80, 0x10FFFF, 0, 0xFFFFF], \x27UTF-8\x27), LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        } else {
            \$dom->loadHTML(mb_encode_numericentity(\$html, [0x80, 0x10FFFF, 0, 0xFFFFF], \x27UTF-8\x27));
        }
    }

    /**
     * Save HTML consider Libxml < 2.7.8.
     *
     * @return string
     */
    private function saveHTML(\$dom, \$html)
    {
        if (defined(\x27LIBXML_HTML_NOIMPLIED\x27) && defined(\x27LIBXML_HTML_NODEFDTD\x27)) {
            return \$dom->saveHTML(\$html);
        }

        // remove DOCTYPE, <html>, and <body> tags for old libxml
        return preg_replace(\x27/^<!DOCTYPE.+?>/\x27, \x27\x27, str_replace([\x27<html>\x27, \x27</html>\x27, \x27<body>\x27, \x27</body>\x27], [\x27\x27, \x27\x27, \x27\x27, \x27\x27], \$dom->saveHTML(\$html)));
    }

    /**
     * Extract script from html.
     */
    private function extractScriptTag(\$html): array
    {
        libxml_use_internal_errors(true);
        \$dom = new \\DOMDocument();
        \$this->loadHTML(\$dom, \$html);
        \$items = \$dom->getElementsByTagName(\x27script\x27);

        \$scripts = [];
        foreach (\$items as \$script) {
            \$scripts[] = \$this->saveHTML(\$dom, \$script);
        }

        return \$scripts;
    }

    /**
     * Remove script from html.
     */
    private function removeScriptTag(\$html): string
    {
        libxml_use_internal_errors(true);
        \$dom = new \\DOMDocument();
        \$this->loadHTML(\$dom, \x27<div>\x27.\$html.\x27</div>\x27);
        \$items = \$dom->getElementsByTagName(\x27script\x27);

        \$remove = [];
        foreach (\$items as \$item) {
            \$remove[] = \$item;
        }

        foreach (\$remove as \$item) {
            \$item->parentNode->removeChild(\$item);
        }

        \$root   = \$dom->documentElement;
        \$result = \x27\x27;
        foreach (\$root->childNodes as \$childNode) {
            \$result .= \$this->saveHTML(\$dom, \$childNode);
        }

        return \$result;
    }

    /**
     * Generate dom manipulation javascript to include all script.
     */
    private function generateJsScript(\$html): string
    {
        libxml_use_internal_errors(true);
        \$dom = new \\DOMDocument();
        \$this->loadHTML(\$dom, \x27<div>\x27.\$html.\x27</div>\x27);
        \$items = \$dom->getElementsByTagName(\x27script\x27);

        \$javascript = \x27\x27;
        foreach (\$items as \$key => \$script) {
            if (\$script->hasAttribute(\x27src\x27)) {
                \$javascript .= \"
                var script\$key = document.createElement(\x27script\x27);
                script\$key.src = \x27\".\$script->getAttribute(\x27src\x27).\"\x27;
                document.getElementsByTagName(\x27head\x27)[0].appendChild(script\$key);\";
            } else {
                \$scriptContent = \$script->nodeValue;
                \$scriptContent = str_replace([\"\\r\\n\", \"\\n\", \x27\"\x27], [\x27\x27, \x27\x27, \x27\\\"\x27], \$scriptContent);

                \$javascript .= \"
                var inlineScript\$key = document.createTextNode(\\\"\$scriptContent\\\");
                var script\$key       = document.createElement(\x27script\x27);
                script\$key.appendChild(inlineScript\$key);
                document.getElementsByTagName(\x27head\x27)[0].appendChild(script\$key);\";
            }
        }

        return \$javascript;
    }

    /**
     * Finds out whether the.
     */
    private function addMappedFieldOptions(Field \$formField): void
    {
        \$formFieldProps   = \$formField->getProperties();
        \$mappedFieldAlias = \$formField->getMappedField();

        if (empty(\$formFieldProps[\x27syncList\x27]) || empty(\$mappedFieldAlias) || \x27contact\x27 !== \$formField->getMappedObject()) {
            return;
        }

        \$list = \$this->getContactFieldPropertiesList(\$mappedFieldAlias);

        if (!empty(\$list)) {
            \$formFieldProps[\x27list\x27] = [\x27list\x27 => \$list];
            if (array_key_exists(\x27optionlist\x27, \$formFieldProps)) {
                \$formFieldProps[\x27optionlist\x27] = [\x27list\x27 => \$list];
            }
            \$formField->setProperties(\$formFieldProps);
        }
    }

    /**
     * @return mixed[]|null
     */
    public function getContactFieldPropertiesList(string \$contactFieldAlias): ?array
    {
        \$contactField = \$this->leadFieldModel->getEntityByAlias(\$contactFieldAlias); // @todo this must use all objects as well. Not just contact.

        if (empty(\$contactField) || !in_array(\$contactField->getType(), ContactFieldHelper::getListTypes())) {
            return null;
        }

        \$contactFieldProps = \$contactField->getProperties();

        switch (\$contactField->getType()) {
            case \x27select\x27:
            case \x27multiselect\x27:
                \$list = \$contactFieldProps[\x27list\x27] ?? [];
                break;
            case \x27lookup\x27:
                \$list = \$contactFieldProps[\x27list\x27] ?? [];
                \$list = array_combine(array_column(\$list, \x27value\x27), array_column(\$list, \x27label\x27));
                break;
            case \x27boolean\x27:
                \$list = [\$contactFieldProps[\x27no\x27], \$contactFieldProps[\x27yes\x27]];
                break;
            case \x27country\x27:
                \$list = ContactFieldHelper::getCountryChoices();
                break;
            case \x27region\x27:
                \$list = ContactFieldHelper::getRegionChoices();
                break;
            case \x27timezone\x27:
                \$list = ContactFieldHelper::getTimezonesChoices();
                break;
            case \x27locale\x27:
                \$list = ContactFieldHelper::getLocaleChoices();
                break;
            default:
                return null;
        }

        return \$list;
    }

    /**
     * @param string \$fieldAlias
     *
     * @return Field|null
     */
    public function findFormFieldByAlias(Form \$form, \$fieldAlias)
    {
        foreach (\$form->getFields() as \$field) {
            if (\$field->getAlias() === \$fieldAlias) {
                return \$field;
            }
        }

        return null;
    }

    private function backfillReplacedPropertiesForBc(Form \$entity): void
    {
        /** @var Field \$field */
        foreach (\$entity->getFields() as \$field) {
            if (!\$field->getLeadField() && \$field->getMappedField()) {
                \$field->setLeadField(\$field->getMappedField());
            } elseif (\$field->getLeadField() && !\$field->getMappedField()) {
                \$field->setMappedField(\$field->getLeadField());
                \$field->setMappedObject(
                    str_starts_with(\$field->getLeadField(), \x27company\x27) && \x27company\x27 !== \$field->getLeadField() ? \x27company\x27 : \x27contact\x27
                );
            }
        }
    }

    public function getEntitiesForGlobalSearch(GlobalSearchFilterDTO \$filterDTO): ?Paginator
    {
        \$filter = \$filterDTO->getFilters();

        if (!\$this->canViewOthersEntity()) {
            \$filter[\x27force\x27][] = [
                \x27column\x27 => \$this->getRepository()->getTableAlias().\x27.createdBy\x27,
                \x27expr\x27   => \x27eq\x27,
                \x27value\x27  => \$this->userHelper->getUser()->getId(),
            ];
        }

        return \$this->getRepository()->getEntitiesForGlobalSearch(\$filter);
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
        return "@bundles/FormBundle/Model/FormModel.php";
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
        return new Source("", "@bundles/FormBundle/Model/FormModel.php", "/var/www/html/mautic/app/bundles/FormBundle/Model/FormModel.php");
    }
}
