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

/* @bundles/DashboardBundle/Controller/AjaxController.php */
class __TwigTemplate_765676c52878e5b41f76ae034352cb01 extends Template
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

namespace Mautic\\DashboardBundle\\Controller;

use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\CoreBundle\\Controller\\AjaxController as CommonAjaxController;
use Mautic\\DashboardBundle\\Entity\\Widget;
use Mautic\\DashboardBundle\\Form\\Type\\WidgetType;
use Mautic\\DashboardBundle\\Model\\DashboardModel;
use Mautic\\PageBundle\\Entity\\Hit;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;

class AjaxController extends CommonAjaxController
{
    /**
     * Count how many visitors are currently viewing a page.
     */
    public function viewingVisitorsAction(EntityManagerInterface \$entityManager): JsonResponse
    {
        \$dataArray = [\x27success\x27 => 0];

        /** @var \\Mautic\\PageBundle\\Entity\\PageRepository \$pageRepository */
        \$pageRepository               = \$entityManager->getRepository(Hit::class);
        \$dataArray[\x27viewingVisitors\x27] = \$pageRepository->countVisitors(60, true);

        \$dataArray[\x27success\x27] = 1;

        return \$this->sendJsonResponse(\$dataArray);
    }

    /**
     * Returns HTML of a new widget based on its values.
     */
    public function updateWidgetFormAction(Request \$request, FormFactoryInterface \$formFactory): JsonResponse
    {
        \$data      = \$request->request->all()[\x27widget\x27] ?? [];
        \$dataArray = [\x27success\x27 => 0];

        // Clear params if type is not selected
        if (empty(\$data[\x27type\x27])) {
            unset(\$data[\x27params\x27]);
        }

        \$widget   = new Widget();
        \$form     = \$formFactory->create(WidgetType::class, \$widget);
        \$formHtml = \$this->render(\x27@MauticDashboard/Widget/form.html.twig\x27,
            [\x27form\x27 => \$form->submit(\$data)->createView()]
        )->getContent();

        \$dataArray[\x27formHtml\x27] = \$formHtml;
        \$dataArray[\x27success\x27]  = 1;

        return \$this->sendJsonResponse(\$dataArray);
    }

    /**
     * Saves the new ordering of dashboard widgets.
     */
    public function updateWidgetOrderingAction(Request \$request): JsonResponse
    {
        \$data           = \$request->request->all()[\x27ordering\x27] ?? [];
        \$dashboardModel = \$this->getModel(\x27dashboard\x27);
        \\assert(\$dashboardModel instanceof DashboardModel);
        \$repo = \$dashboardModel->getRepository();
        \$repo->updateOrdering(array_flip(\$data), \$this->user->getId());
        \$dataArray = [\x27success\x27 => 1];

        return \$this->sendJsonResponse(\$dataArray);
    }

    /**
     * Deletes the entity.
     */
    public function deleteAction(Request \$request): JsonResponse
    {
        \$objectId  = \$request->request->get(\x27widget\x27);
        \$dataArray = [\x27success\x27 => 0];

        // @todo: build permissions
        // if (!\$this->security->isGranted(\x27dashobard:widgets:delete\x27)) {
        //     return \$this->accessDenied();
        // }

        /** @var DashboardModel \$model */
        \$model  = \$this->getModel(\x27dashboard\x27);
        \$entity = \$model->getEntity(\$objectId);
        if (\$entity) {
            \$model->deleteEntity(\$entity);
            \$name                 = \$entity->getName();
            \$dataArray[\x27success\x27] = 1;
        }

        return \$this->sendJsonResponse(\$dataArray);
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
        return "@bundles/DashboardBundle/Controller/AjaxController.php";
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
        return new Source("", "@bundles/DashboardBundle/Controller/AjaxController.php", "/var/www/html/mautic/app/bundles/DashboardBundle/Controller/AjaxController.php");
    }
}
