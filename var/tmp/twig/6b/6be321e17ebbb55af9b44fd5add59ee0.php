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

/* @bundles/FormBundle/Controller/Api/FormApiController.php */
class __TwigTemplate_f837ddda825713636670a51078c36f35 extends Template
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

namespace Mautic\\FormBundle\\Controller\\Api;

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\ApiBundle\\Controller\\CommonApiController;
use Mautic\\ApiBundle\\Helper\\EntityResultHelper;
use Mautic\\CoreBundle\\Entity\\CommonEntity;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\AppVersion;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\FormBundle\\Entity\\Action;
use Mautic\\FormBundle\\Entity\\Field;
use Mautic\\FormBundle\\Entity\\Form;
use Mautic\\FormBundle\\Model\\ActionModel;
use Mautic\\FormBundle\\Model\\FieldModel;
use Mautic\\FormBundle\\Model\\FormModel;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Routing\\RouterInterface;

/**
 * @extends CommonApiController<Form>
 */
class FormApiController extends CommonApiController
{
    /**
     * @var FormModel|null
     */
    protected \$model;

    public function __construct(
        CorePermissions \$security,
        Translator \$translator,
        EntityResultHelper \$entityResultHelper,
        RouterInterface \$router,
        FormFactoryInterface \$formFactory,
        AppVersion \$appVersion,
        RequestStack \$requestStack,
        ManagerRegistry \$doctrine,
        ModelFactory \$modelFactory,
        EventDispatcherInterface \$dispatcher,
        CoreParametersHelper \$coreParametersHelper,
    ) {
        \$formModel = \$modelFactory->getModel(\x27form\x27);
        \\assert(\$formModel instanceof FormModel);

        \$this->model            = \$formModel;
        \$this->entityClass      = Form::class;
        \$this->entityNameOne    = \x27form\x27;
        \$this->entityNameMulti  = \x27forms\x27;
        \$this->serializerGroups = [\x27formDetails\x27, \x27categoryList\x27, \x27publishDetails\x27];

        \$this->dataInputMasks  = [
            \x27text\x27    => \x27html\x27,
            \x27message\x27 => \x27html\x27,
        ];

        parent::__construct(\$security, \$translator, \$entityResultHelper, \$router, \$formFactory, \$appVersion, \$requestStack, \$doctrine, \$modelFactory, \$dispatcher, \$coreParametersHelper);
    }

    /**
     * Delete fields from a form.
     *
     * @return Response
     */
    public function deleteFieldsAction(Request \$request, \$formId)
    {
        if (!\$this->security->isGranted([\x27form:forms:editown\x27, \x27form:forms:editother\x27], \x27MATCH_ONE\x27)) {
            return \$this->accessDenied();
        }

        \$entity = \$this->model->getEntity(\$formId);

        if (null === \$entity) {
            return \$this->notFound();
        }

        \$fieldsToDelete = \$request->query->all()[\x27fields\x27] ?? \$request->request->all()[\x27fields\x27] ?? [];

        if (!is_array(\$fieldsToDelete)) {
            return \$this->badRequest(\x27The fields attribute must be array.\x27);
        }

        \$this->model->deleteFields(\$entity, \$fieldsToDelete);

        \$view = \$this->view([\$this->entityNameOne => \$entity]);

        return \$this->handleView(\$view);
    }

    /**
     * Delete fields from a form.
     *
     * @return Response
     */
    public function deleteActionsAction(Request \$request, \$formId)
    {
        if (!\$this->security->isGranted([\x27form:forms:editown\x27, \x27form:forms:editother\x27], \x27MATCH_ONE\x27)) {
            return \$this->accessDenied();
        }

        \$entity = \$this->model->getEntity(\$formId);

        if (null === \$entity) {
            return \$this->notFound();
        }

        \$actionsToDelete = \$request->query->all()[\x27actions\x27] ?? \$request->request->all()[\x27actions\x27] ?? [];

        if (!is_array(\$actionsToDelete)) {
            return \$this->badRequest(\x27The actions attribute must be array.\x27);
        }

        \$this->model->deleteActions(\$entity, \$actionsToDelete);

        \$view = \$this->view([\$this->entityNameOne => \$entity]);

        return \$this->handleView(\$view);
    }

    protected function preSaveEntity(&\$entity, \$form, \$parameters, \$action = \x27edit\x27)
    {
        \$fieldModel = \$this->getModel(\x27form.field\x27);
        \\assert(\$fieldModel instanceof FieldModel);
        \$actionModel = \$this->getModel(\x27form.action\x27);
        \\assert(\$actionModel instanceof ActionModel);
        \$method = \$this->getCurrentRequest()->getMethod();
        \$isNew  = false;
        \$alias  = \$entity->getAlias();

        if (empty(\$alias)) {
            // Set clean alias to prevent SQL errors
            \$alias = \$this->model->cleanAlias(\$entity->getName(), \x27\x27, 10);
            \$entity->setAlias(\$alias);
        }

        // Set timestamps
        \$this->model->setTimestamps(\$entity, true, false);

        if (!\$entity->getId()) {
            \$isNew = true;

            // Save the form first to get the form ID.
            // Using the repository function to not trigger the listeners twice.
            \$this->model->getRepository()->saveEntity(\$entity);
        }

        \$formId             = \$entity->getId();
        \$requestFieldIds    = [];
        \$requestActionIds   = [];
        \$requestUsedAliases = [];
        \$currentFields      = \$entity->getFields();
        \$currentActions     = \$entity->getActions();

        // Add fields from the request
        if (!empty(\$parameters[\x27fields\x27]) && is_array(\$parameters[\x27fields\x27])) {
            \$aliases = \$entity->getFieldAliases();

            foreach (\$parameters[\x27fields\x27] as &\$fieldParams) {
                if (empty(\$fieldParams[\x27id\x27])) {
                    // Create an unique ID if not set - the following code requires one
                    \$fieldParams[\x27id\x27] = \x27new\x27.hash(\x27sha1\x27, uniqid(mt_rand()));
                    /** @var ?Field \$fieldEntity */
                    \$fieldEntity       = \$fieldModel->getEntity();
                } else {
                    /** @var ?Field \$fieldEntity */
                    \$fieldEntity       = \$fieldModel->getEntity(\$fieldParams[\x27id\x27]);
                    \$requestFieldIds[] = \$fieldParams[\x27id\x27];
                }

                if (is_null(\$fieldEntity)) {
                    \$msg = \$this->translator->trans(
                        \x27mautic.core.error.entity.not.found\x27,
                        [
                            \x27%entity%\x27 => \$this->translator->trans(\x27mautic.form.field\x27),
                            \x27%id%\x27     => \$fieldParams[\x27id\x27],
                        ],
                        \x27flashes\x27
                    );

                    return \$this->returnError(\$msg, Response::HTTP_NOT_FOUND);
                }

                \$fieldEntityArray                 = \$fieldEntity->convertToArray();
                \$fieldEntityArray[\x27formId\x27]       = \$formId;
                \$fieldEntityArray[\x27mappedObject\x27] = \$fieldParams[\x27mappedObject\x27] ?? null;

                if (!empty(\$fieldParams[\x27alias\x27])) {
                    \$fieldParams[\x27alias\x27] = \$fieldModel->cleanAlias(\$fieldParams[\x27alias\x27], \x27f_\x27, 25);

                    if (!in_array(\$fieldParams[\x27alias\x27], \$aliases)) {
                        \$fieldEntityArray[\x27alias\x27] = \$fieldParams[\x27alias\x27];
                    }
                }

                if (empty(\$fieldEntityArray[\x27alias\x27])) {
                    \$fieldEntityArray[\x27alias\x27] = \$fieldParams[\x27alias\x27] = \$fieldModel->generateAlias(\$fieldEntityArray[\x27label\x27] ?? \x27\x27, \$aliases);
                }

                // Check that the alias is not already in use by another field
                if (in_array(\$fieldEntityArray[\x27alias\x27], \$requestUsedAliases)) {
                    \$msg = \$this->translator->trans(\x27mautic.form.field.alias.unique\x27, [\x27%alias%\x27 => \$fieldEntityArray[\x27alias\x27]], \x27validators\x27);

                    return \$this->returnError(\$msg, Response::HTTP_BAD_REQUEST);
                }
                \$requestUsedAliases[] = \$fieldEntityArray[\x27alias\x27];

                \$fieldForm = \$this->createFieldEntityForm(\$fieldEntityArray);
                \$fieldForm->submit(\$fieldParams, \x27PATCH\x27 !== \$method);

                if (!\$fieldForm->isValid()) {
                    \$formErrors = \$this->getFormErrorMessages(\$fieldForm);
                    \$msg        = \$this->getFormErrorMessage(\$formErrors);

                    return \$this->returnError(\$msg, Response::HTTP_BAD_REQUEST);
                }
            }

            \$this->model->setFields(\$entity, \$parameters[\x27fields\x27]);
        }

        // Remove fields which weren\x27t in the PUT request
        if (!\$isNew && \x27PUT\x27 === \$method) {
            \$fieldsToDelete = [];

            foreach (\$currentFields as \$currentField) {
                if (!in_array(\$currentField->getId(), \$requestFieldIds)) {
                    \$fieldsToDelete[] = \$currentField->getId();
                }
            }

            if (\$fieldsToDelete) {
                \$this->model->deleteFields(\$entity, \$fieldsToDelete);
            }
        }

        // Add actions from the request
        if (!empty(\$parameters[\x27actions\x27]) && is_array(\$parameters[\x27actions\x27])) {
            \$actions = [];
            foreach (\$parameters[\x27actions\x27] as &\$actionParams) {
                if (empty(\$actionParams[\x27id\x27])) {
                    \$actionParams[\x27id\x27] = \x27new\x27.hash(\x27sha1\x27, uniqid(mt_rand()));
                    \$actionEntity       = \$actionModel->getEntity();
                } else {
                    \$actionEntity       = \$actionModel->getEntity(\$actionParams[\x27id\x27]);
                    \$requestActionIds[] = \$actionParams[\x27id\x27];
                }

                \$actionEntity->setForm(\$entity);

                \$actionForm = \$this->createActionEntityForm(\$actionEntity, \$actionParams);
                \$actionForm->submit(\$actionParams, \x27PATCH\x27 !== \$method);

                if (!\$actionForm->isValid()) {
                    \$formErrors = \$this->getFormErrorMessages(\$actionForm);
                    \$msg        = \$this->getFormErrorMessage(\$formErrors);

                    return \$this->returnError(\$msg, Response::HTTP_BAD_REQUEST);
                }
                \$actions[] = \$actionForm->getNormData();
            }

            // Save the form first and new actions so that new fields are available to actions.
            // Using the repository function to not trigger the listeners twice.
            \$this->model->getRepository()->saveEntity(\$entity);
            \$this->model->setActions(\$entity, \$actions);
        }

        // Remove actions which weren\x27t in the PUT request
        if (!\$isNew && \x27PUT\x27 === \$method) {
            \$actionsToDelete = [];

            foreach (\$currentActions as \$currentAction) {
                if (!in_array(\$currentAction->getId(), \$requestActionIds)) {
                    \$actionsToDelete[] = \$currentAction->getId();
                }
            }

            if (\$actionsToDelete) {
                \$this->model->deleteActions(\$entity, \$actionsToDelete);
            }
        }
    }

    /**
     * Creates the form instance.
     *
     * @return FormInterface<mixed>
     */
    protected function createActionEntityForm(Action \$entity, array \$action)
    {
        /** @var FormModel \$formModel */
        \$formModel  = \$this->getModel(\x27form\x27);
        \$components = \$formModel->getCustomComponents();
        \$type       = \$action[\x27type\x27] ?? \$entity->getType();

        \$formActionModel = \$this->getModel(\x27form.action\x27);
        \\assert(\$formActionModel instanceof ActionModel);

        return \$formActionModel->createForm(
            \$entity,
            \$this->formFactory,
            null,
            [
                \x27csrf_protection\x27    => false,
                \x27allow_extra_fields\x27 => true,
                \x27settings\x27           => \$components[\x27actions\x27][\$type],
            ]
        );
    }

    /**
     * Creates the form instance.
     *
     * @return FormInterface<mixed>
     */
    protected function createFieldEntityForm(\$entity)
    {
        \$formFieldModel = \$this->getModel(\x27form.field\x27);
        \\assert(\$formFieldModel instanceof FieldModel);

        return \$formFieldModel->createForm(
            \$entity,
            \$this->formFactory,
            null,
            [
                \x27csrf_protection\x27    => false,
                \x27allow_extra_fields\x27 => true,
            ]
        );
    }

    /**
     * @param CommonEntity \$entity
     * @param array<mixed> \$parameters
     *
     * @return mixed
     */
    protected function processForm(Request \$request, \$entity, \$parameters = null, \$method = \x27PUT\x27)
    {
        if (!isset(\$parameters[\x27postAction\x27])) {
            \$parameters[\x27postAction\x27] = \x27return\x27;
        }

        return parent::processForm(\$request, \$entity, \$parameters, \$method);
    }

    public function newEntityAction(Request \$request): Response
    {
        \$parameters = \$request->request->all();

        if (!isset(\$parameters[\x27postAction\x27])) {
            \$request->request->add([\x27postAction\x27 => \x27return\x27]);
        }

        return parent::newEntityAction(\$request);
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
        return "@bundles/FormBundle/Controller/Api/FormApiController.php";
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
        return new Source("", "@bundles/FormBundle/Controller/Api/FormApiController.php", "/var/www/html/mautic/app/bundles/FormBundle/Controller/Api/FormApiController.php");
    }
}
