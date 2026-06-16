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

/* @bundles/ReportBundle/Controller/Api/ReportApiController.php */
class __TwigTemplate_b2d259c4e2b64c988f4fd2ee0fda7d89 extends Template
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

namespace Mautic\\ReportBundle\\Controller\\Api;

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\ApiBundle\\Controller\\CommonApiController;
use Mautic\\ApiBundle\\Helper\\EntityResultHelper;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\AppVersion;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Security\\Exception\\PermissionException;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\ReportBundle\\Entity\\Report;
use Mautic\\ReportBundle\\Model\\ReportModel;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Routing\\RouterInterface;

/**
 * @extends CommonApiController<Report>
 */
class ReportApiController extends CommonApiController
{
    /**
     * @var ReportModel|null
     */
    protected \$model;

    public function __construct(CorePermissions \$security, Translator \$translator, EntityResultHelper \$entityResultHelper, RouterInterface \$router, FormFactoryInterface \$formFactory, AppVersion \$appVersion, RequestStack \$requestStack, ManagerRegistry \$doctrine, ModelFactory \$modelFactory, EventDispatcherInterface \$dispatcher, CoreParametersHelper \$coreParametersHelper, protected UserHelper \$userHelper)
    {
        \$reportModel = \$modelFactory->getModel(\x27report\x27);
        \\assert(\$reportModel instanceof ReportModel);

        \$this->model            = \$reportModel;
        \$this->entityClass      = Report::class;
        \$this->entityNameOne    = \x27report\x27;
        \$this->entityNameMulti  = \x27reports\x27;
        \$this->serializerGroups = [\x27reportList\x27, \x27reportDetails\x27];

        parent::__construct(\$security, \$translator, \$entityResultHelper, \$router, \$formFactory, \$appVersion, \$requestStack, \$doctrine, \$modelFactory, \$dispatcher, \$coreParametersHelper);
    }

    /**
     * Obtains a compiled report.
     *
     * @param int \$id Report ID
     */
    public function getEntityAction(Request \$request, \$id): Response
    {
        try {
            if (!\$this->security->isGranted(\$this->permissionBase.\x27:view\x27)) {
                return \$this->accessDenied();
            }
        } catch (PermissionException \$e) {
            return \$this->accessDenied(\$e->getMessage());
        }

        \$entity        = \$this->model->getEntity(\$id);

        if (!\$entity instanceof \$this->entityClass) {
            return \$this->notFound();
        }

        if (
            \$this->security->checkPermissionExists(\$this->permissionBase.\x27:viewother\x27)
            && !\$this->security->isGranted(\$this->permissionBase.\x27:viewother\x27)
            && \$entity->getCreatedBy() !== \$this->userHelper->getUser()->getId()
        ) {
            return \$this->accessDenied();
        }

        \$reportData = \$this->model->getReportData(\$entity, \$this->formFactory, \$this->getOptionsFromRequest(\$request));

        // Unset keys that we don\x27t need to send back
        foreach ([\x27graphs\x27, \x27contentTemplate\x27, \x27columns\x27] as \$key) {
            unset(\$reportData[\$key]);
        }

        // Include report metadata
        \$reportData[\$this->entityNameOne] = \$entity;

        return \$this->handleView(
            \$this->view(\$reportData, Response::HTTP_OK)
        );
    }

    public function getReportAction(Request \$request, int \$id): Response
    {
        return \$this->getEntityAction(\$request, \$id);
    }

    /**
     * This method is careful to add new options from the request to keep BC.
     * It originally loaded all rows without any filter or pagination applied.
     */
    private function getOptionsFromRequest(Request \$request): array
    {
        \$options = [\x27paginate\x27=> false, \x27ignoreGraphData\x27 => true];

        if (\$request->query->has(\x27dateFrom\x27)) {
            \$options[\x27dateFrom\x27] = DateTimeHelper::setTimeIfMissing(\$request->query->get(\x27dateFrom\x27), \x2700:00:00\x27);
        }

        if (\$request->query->has(\x27dateTo\x27)) {
            \$options[\x27dateTo\x27] = DateTimeHelper::setTimeIfMissing(\$request->query->get(\x27dateTo\x27), \x2723:59:59\x27);
        }

        if (\$request->query->has(\x27page\x27)) {
            \$options[\x27page\x27]     = \$request->query->getInt(\x27page\x27);
            \$options[\x27paginate\x27] = true;
        }

        if (\$request->query->has(\x27limit\x27)) {
            \$options[\x27limit\x27]    = \$request->query->getInt(\x27limit\x27);
            \$options[\x27paginate\x27] = true;
        }

        return \$options;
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
        return "@bundles/ReportBundle/Controller/Api/ReportApiController.php";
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
        return new Source("", "@bundles/ReportBundle/Controller/Api/ReportApiController.php", "/var/www/html/mautic/app/bundles/ReportBundle/Controller/Api/ReportApiController.php");
    }
}
