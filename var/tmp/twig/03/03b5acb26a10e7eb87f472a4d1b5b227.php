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

/* @bundles/DashboardBundle/Controller/Api/WidgetApiController.php */
class __TwigTemplate_6abefc3805a2bd795eb4decd2f0c7f64 extends Template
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

namespace Mautic\\DashboardBundle\\Controller\\Api;

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\ApiBundle\\Controller\\CommonApiController;
use Mautic\\ApiBundle\\Helper\\EntityResultHelper;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\AppVersion;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\DashboardBundle\\DashboardEvents;
use Mautic\\DashboardBundle\\Entity\\Widget;
use Mautic\\DashboardBundle\\Event\\WidgetTypeListEvent;
use Mautic\\DashboardBundle\\Model\\DashboardModel;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Routing\\RouterInterface;

/**
 * @extends CommonApiController<Widget>
 */
class WidgetApiController extends CommonApiController
{
    /**
     * @var DashboardModel|null
     */
    protected \$model;

    public function __construct(CorePermissions \$security, Translator \$translator, EntityResultHelper \$entityResultHelper, RouterInterface \$router, FormFactoryInterface \$formFactory, AppVersion \$appVersion, RequestStack \$requestStack, ManagerRegistry \$doctrine, ModelFactory \$modelFactory, EventDispatcherInterface \$dispatcher, CoreParametersHelper \$coreParametersHelper)
    {
        \$dashboardModel = \$modelFactory->getModel(\x27dashboard\x27);
        \\assert(\$dashboardModel instanceof DashboardModel);

        \$this->model            = \$dashboardModel;
        \$this->entityClass      = Widget::class;
        \$this->entityNameOne    = \x27widget\x27;
        \$this->entityNameMulti  = \x27widgets\x27;
        \$this->serializerGroups = [];

        parent::__construct(\$security, \$translator, \$entityResultHelper, \$router, \$formFactory, \$appVersion, \$requestStack, \$doctrine, \$modelFactory, \$dispatcher, \$coreParametersHelper);
    }

    /**
     * Obtains a list of available widget types.
     *
     * @return Response
     */
    public function getTypesAction()
    {
        \$dispatcher = \$this->dispatcher;
        \$event      = new WidgetTypeListEvent();
        \$event->setTranslator(\$this->translator);
        \$dispatcher->dispatch(\$event, DashboardEvents::DASHBOARD_ON_MODULE_LIST_GENERATE);
        \$view = \$this->view([\x27success\x27 => 1, \x27types\x27 => \$event->getTypes()], Response::HTTP_OK);

        return \$this->handleView(\$view);
    }

    /**
     * Obtains a list of available widget types.
     *
     * @param string \$type of the widget
     *
     * @return Response
     */
    public function getDataAction(Request \$request, \$type)
    {
        \$start      = microtime(true);
        \$timezone   = InputHelper::clean(\$request->get(\x27timezone\x27, null));
        \$from       = InputHelper::clean(\$request->get(\x27dateFrom\x27, null));
        \$to         = InputHelper::clean(\$request->get(\x27dateTo\x27, null));
        \$dataFormat = InputHelper::clean(\$request->get(\x27dataFormat\x27, null));
        \$unit       = InputHelper::clean(\$request->get(\x27timeUnit\x27, \x27Y\x27));
        \$dataset    = InputHelper::clean(\$request->query->all()[\x27dataset\x27] ?? \$request->request->all()[\x27dataset\x27] ?? []);
        \$response   = [\x27success\x27 => 0];

        try {
            DateTimeHelper::validateMysqlDateTimeUnit(\$unit);
        } catch (\\InvalidArgumentException \$e) {
            return \$this->returnError(\$e->getMessage(), Response::HTTP_BAD_REQUEST);
        }

        if (\$timezone) {
            \$fromDate = new \\DateTime(\$from, new \\DateTimeZone(\$timezone));
            \$toDate   = new \\DateTime(\$to, new \\DateTimeZone(\$timezone));
        } else {
            \$fromDate = new \\DateTime(\$from);
            \$toDate   = new \\DateTime(\$to);
        }

        \$params = [
            \x27timeUnit\x27   => InputHelper::clean(\$request->get(\x27timeUnit\x27, \x27Y\x27)),
            \x27dateFormat\x27 => InputHelper::clean(\$request->get(\x27dateFormat\x27, null)),
            \x27dateFrom\x27   => \$fromDate,
            \x27dateTo\x27     => \$toDate,
            \x27limit\x27      => (int) \$request->get(\x27limit\x27, null),
            \x27filter\x27     => InputHelper::clean(\$request->query->all()[\x27filter\x27] ?? \$request->request->all()[\x27filter\x27] ?? []),
            \x27dataset\x27    => \$dataset,
        ];

        // Merge filters into the root array as well as that\x27s how widget edit forms send them.
        \$params = array_merge(\$params, \$params[\x27filter\x27]);

        \$cacheTimeout = (int) \$request->get(\x27cacheTimeout\x27, 0);
        \$widgetHeight = (int) \$request->get(\x27height\x27, 300);

        \$widget = new Widget();
        \$widget->setParams(\$params);
        \$widget->setType(\$type);
        \$widget->setHeight(\$widgetHeight);
        \$widget->setCacheTimeout(\$cacheTimeout);

        \$this->model->populateWidgetContent(\$widget);
        \$data = \$widget->getTemplateData();

        if (!\$data) {
            return \$this->notFound();
        }

        if (\x27raw\x27 == \$dataFormat) {
            if (isset(\$data[\x27chartData\x27][\x27labels\x27]) && isset(\$data[\x27chartData\x27][\x27datasets\x27])) {
                \$rawData = [];
                foreach (\$data[\x27chartData\x27][\x27datasets\x27] as \$dataset) {
                    \$rawData[\$dataset[\x27label\x27]] = [];
                    foreach (\$dataset[\x27data\x27] as \$key => \$value) {
                        \$rawData[\$dataset[\x27label\x27]][\$data[\x27chartData\x27][\x27labels\x27][\$key]] = \$value;
                    }
                }
                \$data = \$rawData;
            } elseif (isset(\$data[\x27raw\x27])) {
                \$data = \$data[\x27raw\x27];
            }
        } else {
            if (isset(\$data[\x27raw\x27])) {
                unset(\$data[\x27raw\x27]);
            }
        }

        \$response[\x27cached\x27]         = \$widget->isCached();
        \$response[\x27execution_time\x27] = microtime(true) - \$start;
        \$response[\x27success\x27]        = 1;
        \$response[\x27data\x27]           = \$data;

        \$view = \$this->view(\$response, Response::HTTP_OK);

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
        return "@bundles/DashboardBundle/Controller/Api/WidgetApiController.php";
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
        return new Source("", "@bundles/DashboardBundle/Controller/Api/WidgetApiController.php", "/var/www/html/mautic/app/bundles/DashboardBundle/Controller/Api/WidgetApiController.php");
    }
}
