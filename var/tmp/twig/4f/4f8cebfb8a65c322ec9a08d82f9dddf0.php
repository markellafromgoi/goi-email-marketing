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

/* @bundles/PointBundle/Model/PointModel.php */
class __TwigTemplate_921220a1b993919335b35621dc9a5c60 extends Template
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

namespace Mautic\\PointBundle\\Model;

use Doctrine\\ORM\\EntityManager;
use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;
use Mautic\\CoreBundle\\Helper\\Chart\\LineChart;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\FormModel as CommonFormModel;
use Mautic\\CoreBundle\\Model\\GlobalSearchInterface;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\LeadBundle\\Tracker\\ContactTracker;
use Mautic\\PointBundle\\Entity\\LeadPointLog;
use Mautic\\PointBundle\\Entity\\Point;
use Mautic\\PointBundle\\Entity\\PointRepository;
use Mautic\\PointBundle\\Event\\PointActionEvent;
use Mautic\\PointBundle\\Event\\PointBuilderEvent;
use Mautic\\PointBundle\\Event\\PointEvent;
use Mautic\\PointBundle\\Form\\Type\\PointType;
use Mautic\\PointBundle\\PointEvents;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpKernel\\Exception\\MethodNotAllowedHttpException;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Contracts\\EventDispatcher\\Event;
use Symfony\\Contracts\\Service\\ResetInterface;

/**
 * @extends CommonFormModel<Point>
 */
class PointModel extends CommonFormModel implements GlobalSearchInterface, ResetInterface
{
    /**
     * @var array<string, mixed>
     */
    private array \$actions = [];

    public function __construct(
        protected RequestStack \$requestStack,
        protected IpLookupHelper \$ipLookupHelper,
        protected LeadModel \$leadModel,
        private ContactTracker \$contactTracker,
        EntityManager \$em,
        CorePermissions \$security,
        EventDispatcherInterface \$dispatcher,
        UrlGeneratorInterface \$router,
        Translator \$translator,
        UserHelper \$userHelper,
        LoggerInterface \$mauticLogger,
        CoreParametersHelper \$coreParametersHelper,
        private PointGroupModel \$pointGroupModel,
    ) {
        parent::__construct(\$em, \$security, \$dispatcher, \$router, \$translator, \$userHelper, \$mauticLogger, \$coreParametersHelper);
    }

    /**
     * @return PointRepository
     */
    public function getRepository()
    {
        return \$this->em->getRepository(Point::class);
    }

    public function getPermissionBase(): string
    {
        return \x27point:points\x27;
    }

    /**
     * @throws MethodNotAllowedHttpException
     */
    public function createForm(\$entity, FormFactoryInterface \$formFactory, \$action = null, \$options = []): \\Symfony\\Component\\Form\\FormInterface
    {
        if (!\$entity instanceof Point) {
            throw new MethodNotAllowedHttpException([\x27Point\x27]);
        }

        if (!empty(\$action)) {
            \$options[\x27action\x27] = \$action;
        }

        if (empty(\$options[\x27pointActions\x27])) {
            \$options[\x27pointActions\x27] = \$this->getPointActions();
        }

        return \$formFactory->create(PointType::class, \$entity, \$options);
    }

    public function getEntity(\$id = null): ?Point
    {
        if (null === \$id) {
            return new Point();
        }

        return parent::getEntity(\$id);
    }

    /**
     * @throws MethodNotAllowedHttpException
     */
    protected function dispatchEvent(\$action, &\$entity, \$isNew = false, ?Event \$event = null): ?Event
    {
        if (!\$entity instanceof Point) {
            throw new MethodNotAllowedHttpException([\x27Point\x27]);
        }

        switch (\$action) {
            case \x27pre_save\x27:
                \$name = PointEvents::POINT_PRE_SAVE;
                break;
            case \x27post_save\x27:
                \$name = PointEvents::POINT_POST_SAVE;
                break;
            case \x27pre_delete\x27:
                \$name = PointEvents::POINT_PRE_DELETE;
                break;
            case \x27post_delete\x27:
                \$name = PointEvents::POINT_POST_DELETE;
                break;
            default:
                return null;
        }

        if (\$this->dispatcher->hasListeners(\$name)) {
            if (empty(\$event)) {
                \$event = new PointEvent(\$entity, \$isNew);
                \$event->setEntityManager(\$this->em);
            }

            \$this->dispatcher->dispatch(\$event, \$name);

            return \$event;
        }

        return null;
    }

    /**
     * Gets array of custom actions from bundles subscribed PointEvents::POINT_ON_BUILD.
     *
     * @return mixed
     */
    public function getPointActions()
    {
        if ([] === \$this->actions) {
            // build them
            \$this->actions = [];
            \$event         = new PointBuilderEvent(\$this->translator);
            \$this->dispatcher->dispatch(\$event, PointEvents::POINT_ON_BUILD);
            \$this->actions[\x27actions\x27] = \$event->getActions();
            \$this->actions[\x27list\x27]    = \$event->getActionList();
            \$this->actions[\x27choices\x27] = \$event->getActionChoices();
        }

        return \$this->actions;
    }

    /**
     * Triggers a specific point change.
     *
     * @param mixed \$eventDetails     passthrough from function triggering action to the callback function
     * @param mixed \$typeId           Something unique to the triggering event to prevent  unnecessary duplicate calls
     * @param bool  \$allowUserRequest
     *
     * @throws \\ReflectionException
     */
    public function triggerAction(\$type, \$eventDetails = null, \$typeId = null, ?Lead \$lead = null, \$allowUserRequest = false): void
    {
        // only trigger actions for not logged Mautic users
        if (!\$this->security->isAnonymous() && !\$allowUserRequest) {
            return;
        }

        if (null !== \$typeId && MAUTIC_ENV === \x27prod\x27 && null !== \$this->requestStack->getMainRequest()) {
            // let\x27s prevent some unnecessary DB calls
            \$session         = \$this->requestStack->getMainRequest()->getSession();
            \$triggeredEvents = \$session->get(\x27mautic.triggered.point.actions\x27, []);
            if (in_array(\$typeId, \$triggeredEvents)) {
                return;
            }
            \$triggeredEvents[] = \$typeId;
            \$session->set(\x27mautic.triggered.point.actions\x27, \$triggeredEvents);
        }

        // find all the actions for published points
        /** @var PointRepository \$repo */
        \$repo            = \$this->getRepository();
        \$availablePoints = \$repo->getPublishedByType(\$type);
        if (empty(\$availablePoints)) {
            return;
        }
        \$ipAddress       = \$this->ipLookupHelper->getIpAddress();

        \$hasLeadPointChanges = false;
        if (null === \$lead) {
            \$lead = \$this->contactTracker->getContact();

            if (null === \$lead || !\$lead->getId()) {
                return;
            }
        }

        // get available actions
        \$availableActions = \$this->getPointActions();

        // get a list of actions that has already been performed on this lead
        \$completedActions = \$repo->getCompletedLeadActions(\$type, \$lead->getId());

        \$persist = [];
        /** @var Point \$action */
        foreach (\$availablePoints as \$action) {
            // if it\x27s already been done or not repeatable, then skip it
            if (!\$action->getRepeatable() && isset(\$completedActions[\$action->getId()])) {
                continue;
            }
            // make sure the action still exists
            if (!isset(\$availableActions[\x27actions\x27][\$action->getType()])) {
                continue;
            }
            \$settings = \$availableActions[\x27actions\x27][\$action->getType()];

            \$args = [
                \x27action\x27 => [
                    \x27id\x27         => \$action->getId(),
                    \x27type\x27       => \$action->getType(),
                    \x27name\x27       => \$action->getName(),
                    \x27properties\x27 => \$action->getProperties(),
                    \x27points\x27     => \$action->getDelta(),
                ],
                \x27lead\x27         => \$lead,
                \x27eventDetails\x27 => \$eventDetails,
            ];

            \$callback = \$settings[\x27callback\x27] ?? [\\Mautic\\PointBundle\\Helper\\EventHelper::class, \x27engagePointAction\x27];

            if (is_callable(\$callback)) {
                \$object = null;
                if (is_array(\$callback)) {
                    \$reflection = new \\ReflectionMethod(\$callback[0], \$callback[1]);
                    if (is_object(\$callback[0])) {
                        \$object = \$callback[0];
                    }
                } elseif (str_contains(\$callback, \x27::\x27)) {
                    \$parts      = explode(\x27::\x27, \$callback);
                    \$reflection = new \\ReflectionMethod(\$parts[0], \$parts[1]);
                } else {
                    \$reflection = new \\ReflectionMethod(null, \$callback);
                }

                \$pass = [];
                foreach (\$reflection->getParameters() as \$param) {
                    if (isset(\$args[\$param->getName()])) {
                        \$pass[] = \$args[\$param->getName()];
                    } else {
                        \$pass[] = null;
                    }
                }

                \$pointsChange = \$reflection->invokeArgs(\$object, \$pass);

                if (\$pointsChange) {
                    \$delta = \$action->getDelta();

                    \$pointsChangeLogEntryName = \$action->getId().\x27: \x27.\$action->getName();
                    \$pointGroup               = \$action->getGroup();
                    if (!empty(\$pointGroup)) {
                        \$this->pointGroupModel->adjustPoints(\$lead, \$pointGroup, \$delta);
                    } else {
                        \$lead->adjustPoints(\$delta);
                    }

                    \$hasLeadPointChanges = true;
                    \$parsed              = explode(\x27.\x27, \$action->getType());
                    \$lead->addPointsChangeLogEntry(
                        \$parsed[0],
                        \$pointsChangeLogEntryName,
                        \$parsed[1],
                        \$delta,
                        \$ipAddress,
                        \$pointGroup
                    );

                    \$event = new PointActionEvent(\$action, \$lead);
                    \$this->dispatcher->dispatch(\$event, PointEvents::POINT_ON_ACTION);

                    if (!\$action->getRepeatable()) {
                        \$log = new LeadPointLog();
                        \$log->setIpAddress(\$ipAddress);
                        \$log->setPoint(\$action);
                        \$log->setLead(\$lead);
                        \$log->setDateFired(new \\DateTime());
                        \$persist[] = \$log;
                    }
                }
            }
        }

        if (!empty(\$persist)) {
            \$this->getRepository()->saveEntities(\$persist);
            \$this->getRepository()->detachEntities(\$persist);
        }

        if (\$hasLeadPointChanges) {
            \$this->leadModel->saveEntity(\$lead);
        }
    }

    /**
     * Get line chart data of points.
     *
     * @param string \$unit          {@link php.net/manual/en/function.date.php#refsect1-function.date-parameters}
     * @param string \$dateFormat
     * @param array  \$filter
     * @param bool   \$canViewOthers
     */
    public function getPointLineChartData(\$unit, \\DateTime \$dateFrom, \\DateTime \$dateTo, \$dateFormat = null, \$filter = [], \$canViewOthers = true): array
    {
        \$chart = new LineChart(\$unit, \$dateFrom, \$dateTo, \$dateFormat);
        \$query = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);
        \$q     = \$query->prepareTimeDataQuery(\x27lead_points_change_log\x27, \x27date_added\x27, \$filter);

        if (!\$canViewOthers) {
            \$q->join(\x27t\x27, MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27, \x27l.id = t.lead_id\x27)
                ->andWhere(\x27l.owner_id = :userId\x27)
                ->setParameter(\x27userId\x27, \$this->userHelper->getUser()->getId());
        }

        \$data = \$query->loadAndBuildTimeData(\$q);
        \$chart->setDataset(\$this->translator->trans(\x27mautic.point.changes\x27), \$data);

        return \$chart->render();
    }

    /**
     * @return array<int, int>
     */
    public function getPointActionIdsWithDependenciesOnEmail(int \$emailId): array
    {
        \$filter = [
            \x27force\x27  => [
                [\x27column\x27 => \x27p.type\x27, \x27expr\x27 => \x27in\x27, \x27value\x27 => [\x27email.send\x27, \x27email.open\x27]],
            ],
        ];
        \$entities = \$this->getEntities(
            [
                \x27filter\x27     => \$filter,
            ]
        );
        \$pointActionIds = [];
        foreach (\$entities as \$entity) {
            \$properties = \$entity->getProperties();
            if (in_array(\$emailId, \$properties[\x27emails\x27] ?? [])) {
                \$pointActionIds[] = \$entity->getId();
            }
        }

        return array_unique(\$pointActionIds);
    }

    public function reset(): void
    {
        \$this->actions = [];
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
        return "@bundles/PointBundle/Model/PointModel.php";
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
        return new Source("", "@bundles/PointBundle/Model/PointModel.php", "/var/www/html/mautic/app/bundles/PointBundle/Model/PointModel.php");
    }
}
