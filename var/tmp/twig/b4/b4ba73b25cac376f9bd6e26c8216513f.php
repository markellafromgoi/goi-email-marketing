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

/* @bundles/LeadBundle/Controller/Api/ListApiController.php */
class __TwigTemplate_d5e1d9e78a9a0c6016f456533fe8798e extends Template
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

namespace Mautic\\LeadBundle\\Controller\\Api;

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\ApiBundle\\Controller\\CommonApiController;
use Mautic\\ApiBundle\\Helper\\EntityResultHelper;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\AppVersion;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\LeadBundle\\Controller\\LeadAccessTrait;
use Mautic\\LeadBundle\\Entity\\LeadList;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\LeadBundle\\Model\\ListModel;
use Mautic\\LeadBundle\\Security\\Permissions\\LeadPermissions;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Routing\\RouterInterface;

/**
 * @extends CommonApiController<LeadList>
 */
class ListApiController extends CommonApiController
{
    use LeadAccessTrait;

    /**
     * @var ListModel|null
     */
    protected \$model;

    public function __construct(CorePermissions \$security, Translator \$translator, EntityResultHelper \$entityResultHelper, RouterInterface \$router, FormFactoryInterface \$formFactory, AppVersion \$appVersion, RequestStack \$requestStack, ManagerRegistry \$doctrine, ModelFactory \$modelFactory, EventDispatcherInterface \$dispatcher, CoreParametersHelper \$coreParametersHelper)
    {
        \$listModel = \$modelFactory->getModel(\x27lead.list\x27);
        \\assert(\$listModel instanceof ListModel);

        \$this->model            = \$listModel;
        \$this->entityClass      = LeadList::class;
        \$this->entityNameOne    = \x27list\x27;
        \$this->entityNameMulti  = \x27lists\x27;
        \$this->serializerGroups = [
            \x27leadListDetails\x27,
            \x27userList\x27,
            \x27publishDetails\x27,
            \x27ipAddress\x27,
            \x27categoryList\x27,
        ];

        parent::__construct(\$security, \$translator, \$entityResultHelper, \$router, \$formFactory, \$appVersion, \$requestStack, \$doctrine, \$modelFactory, \$dispatcher, \$coreParametersHelper);
    }

    /**
     * @deprecated This conversion won\x27t be needed in couple of years.
     *
     * The \x27filter\x27 and \x27display\x27 fields used to be part of each segment filter root array.
     * Those fields were moved to \x27properties\x27 subarray. We have to ensure BC and remove them
     * from filter root array so Symfony forms would not fail with unknown field error.
     */
    protected function prepareParametersForBinding(Request \$request, \$parameters, \$entity, \$action)
    {
        if (empty(\$parameters[\x27filters\x27]) || !is_array(\$parameters[\x27filters\x27])) {
            return \$parameters;
        }

        foreach (\$parameters[\x27filters\x27] as \$key => \$filter) {
            \$bcFilterValue                                       = \$filter[\x27filter\x27] ?? null;
            \$filterValue                                         = \$filter[\x27properties\x27][\x27filter\x27] ?? \$bcFilterValue;
            \$parameters[\x27filters\x27][\$key][\x27properties\x27][\x27filter\x27] = \$filterValue;

            if (!empty(\$filter[\x27display\x27]) && !isset(\$filter[\x27properties\x27][\x27display\x27])) {
                \$parameters[\x27filters\x27][\$key][\x27properties\x27][\x27display\x27] = \$filter[\x27display\x27];
            }

            unset(\$parameters[\x27filters\x27][\$key][\x27filter\x27], \$parameters[\x27filters\x27][\$key][\x27display\x27]);
        }

        return \$parameters;
    }

    /**
     * Obtains a list of entities.
     */
    public function getEntitiesAction(Request \$request, UserHelper \$userHelper): Response
    {
        \$withCounts = \$request->query->has(\x27withCounts\x27);
        \$response   = parent::getEntitiesAction(\$request, \$userHelper);

        if (\$withCounts && \$response instanceof Response && 200 === \$response->getStatusCode()) {
            \$content = json_decode(\$response->getContent(), true);

            if (isset(\$content[\x27lists\x27]) && is_array(\$content[\x27lists\x27])) {
                \$segmentIds = array_column(\$content[\x27lists\x27], \x27id\x27);

                if (\$segmentIds) {
                    /** @var ListModel \$model */
                    \$model      = \$this->model;
                    \$leadCounts = \$model->getSegmentContactCount(\$segmentIds);

                    foreach (\$content[\x27lists\x27] as &\$segment) {
                        \$segment[\x27contactCount\x27] = \$leadCounts[\$segment[\x27id\x27]] ?? 0;
                    }

                    \$view = \$this->view(\$content, Response::HTTP_OK);
                    \$this->setSerializationContext(\$view);

                    return \$this->handleView(\$view);
                }
            }
        }

        return \$response;
    }

    /**
     * Obtains a list of smart lists for the user.
     *
     * @return Response
     */
    public function getListsAction()
    {
        \$listModel = \$this->getModel(\x27lead.list\x27);
        \\assert(\$listModel instanceof ListModel);
        \$lists   = \$listModel->getUserLists();
        \$view    = \$this->view(\$lists, Response::HTTP_OK);
        \$context = \$view->getContext()->setGroups([\x27leadListList\x27]);
        \$view->setContext(\$context);

        return \$this->handleView(\$view);
    }

    /**
     * Adds a lead to a list.
     *
     * @param int \$id     List ID
     * @param int \$leadId Lead ID
     *
     * @return Response
     *
     * @throws \\Symfony\\Component\\HttpKernel\\Exception\\NotFoundHttpException
     */
    public function addLeadAction(\$id, \$leadId)
    {
        \$entity = \$this->model->getEntity(\$id);

        if (null === \$entity) {
            return \$this->notFound();
        }

        \$contact = \$this->checkLeadAccess(\$leadId, \x27edit\x27);
        if (\$contact instanceof Response) {
            return \$contact;
        }

        // Does the user have access to the list
        \$lists = \$this->model->getUserLists();
        if (!isset(\$lists[\$id])) {
            return \$this->accessDenied();
        }

        \$leadModel = \$this->getModel(\x27lead\x27);
        \\assert(\$leadModel instanceof LeadModel);
        \$leadModel->addToLists(\$leadId, \$entity);

        \$view = \$this->view([\x27success\x27 => 1], Response::HTTP_OK);

        return \$this->handleView(\$view);
    }

    /**
     * Adds a leads to a list.
     *
     * @param int \$id segement ID
     *
     * @return Response
     *
     * @throws \\Symfony\\Component\\HttpKernel\\Exception\\NotFoundHttpException
     */
    public function addLeadsAction(Request \$request, \$id)
    {
        \$contactIds = \$request->request->all()[\x27ids\x27] ?? null;
        if (null === \$contactIds) {
            return \$this->returnError(\x27mautic.core.error.badrequest\x27, Response::HTTP_BAD_REQUEST);
        }

        \$entity = \$this->model->getEntity(\$id);

        if (null === \$entity) {
            return \$this->notFound();
        }

        // Does the user have access to the list
        \$lists = \$this->model->getUserLists();
        if (!isset(\$lists[\$id])) {
            return \$this->accessDenied();
        }

        \$responseDetail = [];
        foreach (\$contactIds as \$contactId) {
            \$contact = \$this->checkLeadAccess(\$contactId, \x27edit\x27);
            if (\$contact instanceof Response) {
                \$responseDetail[\$contactId] = [\x27success\x27 => false];
            } else {
                \$leadModel = \$this->getModel(\x27lead\x27);
                \\assert(\$leadModel instanceof LeadModel);
                /* @var \\Mautic\\LeadBundle\\Entity\\Lead \$contact */
                \$leadModel->addToLists(\$contact, \$entity);
                \$responseDetail[\$contact->getId()] = [\x27success\x27 => true];
            }
        }

        \$view = \$this->view([\x27success\x27 => 1, \x27details\x27 => \$responseDetail], Response::HTTP_OK);

        return \$this->handleView(\$view);
    }

    /**
     * Removes given contact from a list.
     *
     * @param int \$id     List ID
     * @param int \$leadId Lead ID
     *
     * @return Response
     *
     * @throws \\Symfony\\Component\\HttpKernel\\Exception\\NotFoundHttpException
     */
    public function removeLeadAction(\$id, \$leadId)
    {
        \$entity = \$this->model->getEntity(\$id);

        if (null === \$entity) {
            return \$this->notFound();
        }

        \$contact = \$this->checkLeadAccess(\$leadId, \x27edit\x27);
        if (\$contact instanceof Response) {
            return \$contact;
        }

        // Does the user have access to the list
        \$lists = \$this->model->getUserLists();
        if (!isset(\$lists[\$id])) {
            return \$this->accessDenied();
        }

        \$leadModel = \$this->getModel(\x27lead\x27);
        \\assert(\$leadModel instanceof LeadModel);
        \$leadModel->removeFromLists(\$leadId, \$entity);

        \$view = \$this->view([\x27success\x27 => 1], Response::HTTP_OK);

        return \$this->handleView(\$view);
    }

    /**
     * Checks if user has permission to access retrieved entity.
     *
     * @param mixed  \$entity
     * @param string \$action view|create|edit|publish|delete
     *
     * @return bool
     */
    protected function checkEntityAccess(\$entity, \$action = \x27view\x27)
    {
        if (\x27create\x27 == \$action || \x27edit\x27 == \$action || \x27view\x27 == \$action) {
            return \$this->security->isGranted(LeadPermissions::LISTS_VIEW_OWN);
        } elseif (\x27delete\x27 == \$action) {
            return \$this->security->hasEntityAccess(
                true, LeadPermissions::LISTS_DELETE_OTHER, \$entity->getCreatedBy()
            );
        }

        return parent::checkEntityAccess(\$entity, \$action);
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
        return "@bundles/LeadBundle/Controller/Api/ListApiController.php";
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
        return new Source("", "@bundles/LeadBundle/Controller/Api/ListApiController.php", "/var/www/html/mautic/app/bundles/LeadBundle/Controller/Api/ListApiController.php");
    }
}
