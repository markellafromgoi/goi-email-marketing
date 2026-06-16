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

/* @bundles/PointBundle/Controller/Api/TriggerApiController.php */
class __TwigTemplate_9a62c035820629a82cc3980293076e77 extends Template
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

namespace Mautic\\PointBundle\\Controller\\Api;

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\ApiBundle\\Controller\\CommonApiController;
use Mautic\\ApiBundle\\Helper\\EntityResultHelper;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\AppVersion;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\PointBundle\\Entity\\Trigger;
use Mautic\\PointBundle\\Model\\TriggerEventModel;
use Mautic\\PointBundle\\Model\\TriggerModel;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Routing\\RouterInterface;

/**
 * @extends CommonApiController<Trigger>
 */
class TriggerApiController extends CommonApiController
{
    /**
     * @var TriggerModel|null
     */
    protected \$model;

    public function __construct(
        CorePermissions \$security,
        Translator \$translator,
        EntityResultHelper \$entityResultHelper,
        RouterInterface \$router,
        FormFactoryInterface \$formFactory,
        AppVersion \$appVersion,
        private ?RequestStack \$requestStack,
        ManagerRegistry \$doctrine,
        ModelFactory \$modelFactory,
        EventDispatcherInterface \$dispatcher,
        CoreParametersHelper \$coreParametersHelper,
    ) {
        \$triggerModel = \$modelFactory->getModel(\x27point.trigger\x27);
        \\assert(\$triggerModel instanceof TriggerModel);

        \$this->model            = \$triggerModel;
        \$this->entityClass      = Trigger::class;
        \$this->entityNameOne    = \x27trigger\x27;
        \$this->entityNameMulti  = \x27triggers\x27;
        \$this->serializerGroups = [\x27triggerDetails\x27, \x27categoryList\x27, \x27publishDetails\x27];

        parent::__construct(\$security, \$translator, \$entityResultHelper, \$router, \$formFactory, \$appVersion, \$requestStack, \$doctrine, \$modelFactory, \$dispatcher, \$coreParametersHelper);
    }

    protected function preSaveEntity(&\$entity, \$form, \$parameters, \$action = \x27edit\x27)
    {
        \$method            = \$this->requestStack->getCurrentRequest()->getMethod();
        \$triggerEventModel = \$this->getModel(\x27point.triggerevent\x27);
        \$isNew             = false;

        // Set timestamps
        \$this->model->setTimestamps(\$entity, true, false);

        if (!\$entity->getId()) {
            \$isNew = true;

            // Save the entitz first to get the ID.
            // Using the repository function to not trigger the listeners twice.
            \$this->model->getRepository()->saveEntity(\$entity);
        }

        \$requestTriggerIds = [];
        \$currentEvents     = \$entity->getEvents();

        // Add events from the request
        if (!empty(\$parameters[\x27events\x27]) && is_array(\$parameters[\x27events\x27])) {
            foreach (\$parameters[\x27events\x27] as &\$eventParams) {
                if (empty(\$eventParams[\x27id\x27])) {
                    // Create an unique ID if not set - the following code requires one
                    \$eventParams[\x27id\x27]  = \x27new\x27.hash(\x27sha1\x27, uniqid(mt_rand()));
                    \$triggerEventEntity = \$triggerEventModel->getEntity();
                } else {
                    \$triggerEventEntity  = \$triggerEventModel->getEntity(\$eventParams[\x27id\x27]);
                    \$requestTriggerIds[] = \$eventParams[\x27id\x27];
                }

                \$triggerEventForm = \$this->createTriggerEventEntityForm(\$triggerEventEntity);
                \$triggerEventForm->submit(\$eventParams, \x27PATCH\x27 !== \$method);

                if (!(\$triggerEventForm->isSubmitted() && \$triggerEventForm->isValid())) {
                    \$formErrors = \$this->getFormErrorMessages(\$triggerEventForm);
                    \$msg        = \$this->getFormErrorMessage(\$formErrors);

                    return \$this->returnError(\x27Trigger events: \x27.\$msg, Response::HTTP_BAD_REQUEST);
                }
            }

            \$this->model->setEvents(\$entity, \$parameters[\x27events\x27]);
        }

        // Remove events which weren\x27t in the PUT request
        if (!\$isNew && \x27PUT\x27 === \$method) {
            foreach (\$currentEvents as \$currentEvent) {
                if (!in_array(\$currentEvent->getId(), \$requestTriggerIds)) {
                    \$entity->removeTriggerEvent(\$currentEvent);
                }
            }
        }
    }

    /**
     * @return FormInterface<mixed>
     */
    protected function createTriggerEventEntityForm(\$entity): FormInterface
    {
        \$triggerEventModel = \$this->getModel(\x27point.triggerevent\x27);
        \\assert(\$triggerEventModel instanceof TriggerEventModel);

        return \$triggerEventModel->createForm(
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
     * Return array of available point trigger event types.
     */
    public function getPointTriggerEventTypesAction()
    {
        if (!\$this->security->isGranted([\$this->permissionBase.\x27:view\x27, \$this->permissionBase.\x27:viewown\x27])) {
            return \$this->accessDenied();
        }

        \$eventTypesRaw = \$this->model->getEvents();
        \$eventTypes    = [];

        foreach (\$eventTypesRaw as \$key => \$type) {
            \$eventTypes[\$key] = \$type[\x27label\x27];
        }

        \$view = \$this->view([\x27eventTypes\x27 => \$eventTypes]);

        return \$this->handleView(\$view);
    }

    /**
     * Delete events from a point trigger.
     *
     * @param int \$triggerId
     *
     * @return Response
     */
    public function deletePointTriggerEventsAction(\$triggerId)
    {
        if (!\$this->security->isGranted([\$this->permissionBase.\x27:editown\x27, \$this->permissionBase.\x27:editother\x27], \x27MATCH_ONE\x27)) {
            return \$this->accessDenied();
        }

        \$entity = \$this->model->getEntity(\$triggerId);

        if (null === \$entity) {
            return \$this->notFound();
        }

        \$eventsToDelete = \$this->requestStack->getCurrentRequest()->get(\x27events\x27);
        \$currentEvents  = \$entity->getEvents();

        if (!is_array(\$eventsToDelete)) {
            return \$this->badRequest(\x27The events attribute must be array.\x27);
        }

        foreach (\$currentEvents as \$currentEvent) {
            if (in_array(\$currentEvent->getId(), \$eventsToDelete)) {
                \$entity->removeTriggerEvent(\$currentEvent);
            }
        }

        \$view = \$this->view([\$this->entityNameOne => \$entity]);

        return \$this->handleView(\$view);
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
        return "@bundles/PointBundle/Controller/Api/TriggerApiController.php";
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
        return new Source("", "@bundles/PointBundle/Controller/Api/TriggerApiController.php", "/var/www/html/mautic/app/bundles/PointBundle/Controller/Api/TriggerApiController.php");
    }
}
