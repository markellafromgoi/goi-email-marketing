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

/* @bundles/WebhookBundle/Controller/Api/WebhookApiController.php */
class __TwigTemplate_8a8a59bf0d916a3318df5465e750de8f extends Template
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

namespace Mautic\\WebhookBundle\\Controller\\Api;

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\ApiBundle\\Controller\\CommonApiController;
use Mautic\\ApiBundle\\Helper\\EntityResultHelper;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\AppVersion;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\WebhookBundle\\Entity\\Webhook;
use Mautic\\WebhookBundle\\Model\\WebhookModel;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\Routing\\RouterInterface;

/**
 * @extends CommonApiController<Webhook>
 */
class WebhookApiController extends CommonApiController
{
    /**
     * @var WebhookModel|null
     */
    protected \$model;

    public function __construct(
        CorePermissions \$security,
        Translator \$translator,
        EntityResultHelper \$entityResultHelper,
        RouterInterface \$router,
        FormFactoryInterface \$formFactory,
        AppVersion \$appVersion,
        private RequestStack \$requestStack,
        ManagerRegistry \$doctrine,
        ModelFactory \$modelFactory,
        EventDispatcherInterface \$dispatcher,
        CoreParametersHelper \$coreParametersHelper,
    ) {
        \$webhookModel = \$modelFactory->getModel(\x27webhook\x27);
        \\assert(\$webhookModel instanceof WebhookModel);

        \$this->model            = \$webhookModel;
        \$this->entityClass      = Webhook::class;
        \$this->entityNameOne    = \x27hook\x27;
        \$this->entityNameMulti  = \x27hooks\x27;
        \$this->serializerGroups = [\x27hookDetails\x27, \x27categoryList\x27, \x27publishDetails\x27];

        parent::__construct(\$security, \$translator, \$entityResultHelper, \$router, \$formFactory, \$appVersion, \$requestStack, \$doctrine, \$modelFactory, \$dispatcher, \$coreParametersHelper);
    }

    /**
     * Gives child controllers opportunity to analyze and do whatever to an entity before going through serializer.
     */
    protected function preSerializeEntity(object \$entity, string \$action = \x27view\x27): void
    {
        // We have to use this hack to have a simple array instead of the one the serializer gives us
        \$entity->buildTriggers();
    }

    protected function preSaveEntity(&\$entity, \$form, \$parameters, \$action = \x27edit\x27)
    {
        \$eventsToKeep = [];

        // Build webhook events from the triggers
        if (isset(\$parameters[\x27triggers\x27]) && is_array(\$parameters[\x27triggers\x27])) {
            \$entity->setTriggers(\$parameters[\x27triggers\x27]);
            \$eventsToKeep = \$parameters[\x27triggers\x27];
        }

        // Remove events missing in the PUT request
        if (\x27PUT\x27 === \$this->requestStack->getCurrentRequest()->getMethod()) {
            foreach (\$entity->getEvents() as \$event) {
                if (!in_array(\$event->getEventType(), \$eventsToKeep)) {
                    \$entity->removeEvent(\$event);
                }
            }
        }
    }

    public function getTriggersAction()
    {
        return \$this->handleView(
            \$this->view(
                [
                    \x27triggers\x27 => \$this->model->getEvents(),
                ]
            )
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
        return "@bundles/WebhookBundle/Controller/Api/WebhookApiController.php";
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
        return new Source("", "@bundles/WebhookBundle/Controller/Api/WebhookApiController.php", "/var/www/html/mautic/app/bundles/WebhookBundle/Controller/Api/WebhookApiController.php");
    }
}
