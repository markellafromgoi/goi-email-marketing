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

/* @bundles/PointBundle/Model/TriggerModel.php */
class __TwigTemplate_412b65443ec0f68824293ce1ed040f57 extends Template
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

use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\FormModel as CommonFormModel;
use Mautic\\CoreBundle\\Model\\GlobalSearchInterface;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Entity\\LeadRepository;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\LeadBundle\\Tracker\\ContactTracker;
use Mautic\\PointBundle\\Entity\\GroupContactScore;
use Mautic\\PointBundle\\Entity\\LeadTriggerLog;
use Mautic\\PointBundle\\Entity\\Trigger;
use Mautic\\PointBundle\\Entity\\TriggerEvent;
use Mautic\\PointBundle\\Event as Events;
use Mautic\\PointBundle\\Event\\TriggerBuilderEvent;
use Mautic\\PointBundle\\Form\\Type\\TriggerType;
use Mautic\\PointBundle\\PointEvents;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpKernel\\Exception\\MethodNotAllowedHttpException;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Contracts\\EventDispatcher\\Event;

/**
 * @extends CommonFormModel<Trigger>
 */
class TriggerModel extends CommonFormModel implements GlobalSearchInterface
{
    protected \$triggers = [];

    /**
     * @var array<string, mixed[]>
     */
    private \$cachedEvents = [];

    public function __construct(
        protected IpLookupHelper \$ipLookupHelper,
        protected LeadModel \$leadModel,
        protected TriggerEventModel \$pointTriggerEventModel,
        private ContactTracker \$contactTracker,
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
     * @return \\Mautic\\PointBundle\\Entity\\TriggerRepository
     */
    public function getRepository()
    {
        return \$this->em->getRepository(Trigger::class);
    }

    /**
     * Retrieves an instance of the TriggerEventRepository.
     *
     * @return \\Mautic\\PointBundle\\Entity\\TriggerEventRepository
     */
    public function getEventRepository()
    {
        return \$this->em->getRepository(TriggerEvent::class);
    }

    public function getPermissionBase(): string
    {
        return \x27point:triggers\x27;
    }

    /**
     * @throws MethodNotAllowedHttpException
     */
    public function createForm(\$entity, FormFactoryInterface \$formFactory, \$action = null, \$options = []): \\Symfony\\Component\\Form\\FormInterface
    {
        if (!\$entity instanceof Trigger) {
            throw new MethodNotAllowedHttpException([\x27Trigger\x27]);
        }

        if (!empty(\$action)) {
            \$options[\x27action\x27] = \$action;
        }

        return \$formFactory->create(TriggerType::class, \$entity, \$options);
    }

    /**
     * @param Trigger \$entity
     * @param bool    \$unlock
     */
    public function saveEntity(\$entity, \$unlock = true): void
    {
        \$isNew = (\$entity->getId()) ? false : true;

        parent::saveEntity(\$entity, \$unlock);

        // should we trigger for existing leads?
        if (\$entity->getTriggerExistingLeads() && \$entity->isPublished()) {
            \$events      = \$entity->getEvents();
            \$repo        = \$this->getEventRepository();
            \$persist     = [];
            \$ipAddress   = \$this->ipLookupHelper->getIpAddress();
            \$pointGroup  = \$entity->getGroup();

            /** @var LeadRepository \$leadRepository */
            \$leadRepository = \$this->em->getRepository(Lead::class);

            foreach (\$events as \$event) {
                \$args = [
                    \x27filter\x27 => [
                        \x27force\x27 => [
                            [
                                \x27column\x27 => \x27l.date_added\x27,
                                \x27expr\x27   => \x27lte\x27,
                                \x27value\x27  => (new DateTimeHelper(\$entity->getDateAdded()))->toUtcString(),
                            ],
                        ],
                    ],
                ];

                if (!\$pointGroup) {
                    \$args[\x27filter\x27][\x27force\x27][] = [
                        \x27column\x27 => \x27l.points\x27,
                        \x27expr\x27   => \x27gte\x27,
                        \x27value\x27  => \$entity->getPoints(),
                    ];
                } else {
                    \$args[\x27qb\x27] = \$leadRepository->getEntitiesDbalQueryBuilder()
                        ->leftJoin(\x27l\x27, MAUTIC_TABLE_PREFIX.GroupContactScore::TABLE_NAME, \x27pls\x27, \x27l.id = pls.contact_id\x27);
                    \$args[\x27filter\x27][\x27force\x27][] = [
                        \x27column\x27 => \x27pls.score\x27,
                        \x27expr\x27   => \x27gte\x27,
                        \x27value\x27  => \$entity->getPoints(),
                    ];
                    \$args[\x27filter\x27][\x27force\x27][] = [
                        \x27column\x27 => \x27pls.group_id\x27,
                        \x27expr\x27   => \x27eq\x27,
                        \x27value\x27  => \$entity->getGroup()->getId(),
                    ];
                }

                if (!\$isNew) {
                    // get a list of leads that has already had this event applied
                    \$leadIds = \$repo->getLeadsForEvent(\$event->getId());
                    if (!empty(\$leadIds)) {
                        \$args[\x27filter\x27][\x27force\x27][] = [
                            \x27column\x27 => \x27l.id\x27,
                            \x27expr\x27   => \x27notIn\x27,
                            \x27value\x27  => \$leadIds,
                        ];
                    }
                }

                // get a list of leads that are before the trigger\x27s date_added and trigger if not already done so
                \$leads = \$this->leadModel->getEntities(\$args);

                /** @var Lead \$l */
                foreach (\$leads as \$l) {
                    if (\$this->triggerEvent(\$event->convertToArray(), \$l, true)) {
                        \$log = new LeadTriggerLog();
                        \$log->setIpAddress(\$ipAddress);
                        \$log->setEvent(\$event);
                        \$log->setLead(\$l);
                        \$log->setDateFired(new \\DateTime());
                        \$event->addLog(\$log);
                        \$persist[] = \$event;
                    }
                }
            }

            if (!empty(\$persist)) {
                \$repo->saveEntities(\$persist);
            }
        }
    }

    public function getEntity(\$id = null): ?Trigger
    {
        if (null === \$id) {
            return new Trigger();
        }

        return parent::getEntity(\$id);
    }

    /**
     * @throws MethodNotAllowedHttpException
     */
    protected function dispatchEvent(\$action, &\$entity, \$isNew = false, ?Event \$event = null): ?Event
    {
        if (!\$entity instanceof Trigger) {
            throw new MethodNotAllowedHttpException([\x27Trigger\x27]);
        }

        switch (\$action) {
            case \x27pre_save\x27:
                \$name = PointEvents::TRIGGER_PRE_SAVE;
                break;
            case \x27post_save\x27:
                \$name = PointEvents::TRIGGER_POST_SAVE;
                break;
            case \x27pre_delete\x27:
                \$name = PointEvents::TRIGGER_PRE_DELETE;
                break;
            case \x27post_delete\x27:
                \$name = PointEvents::TRIGGER_POST_DELETE;
                break;
            default:
                return null;
        }

        if (\$this->dispatcher->hasListeners(\$name)) {
            if (empty(\$event)) {
                \$event = new Events\\TriggerEvent(\$entity, \$isNew);
            }

            \$this->dispatcher->dispatch(\$event, \$name);

            return \$event;
        }

        return null;
    }

    /**
     * @param array \$sessionEvents
     */
    public function setEvents(Trigger \$entity, \$sessionEvents): void
    {
        \$order           = 1;
        \$existingActions = \$entity->getEvents();

        foreach (\$sessionEvents as \$properties) {
            \$isNew = (!empty(\$properties[\x27id\x27]) && isset(\$existingActions[\$properties[\x27id\x27]])) ? false : true;
            \$event = !\$isNew ? \$existingActions[\$properties[\x27id\x27]] : new TriggerEvent();

            foreach (\$properties as \$f => \$v) {
                if (in_array(\$f, [\x27id\x27, \x27order\x27])) {
                    continue;
                }

                \$func = \x27set\x27.ucfirst(\$f);
                if (method_exists(\$event, \$func)) {
                    \$event->\$func(\$v);
                }
            }
            \$event->setTrigger(\$entity);
            \$event->setOrder(\$order);
            ++\$order;
            \$entity->addTriggerEvent(\$properties[\x27id\x27], \$event);
        }

        // Persist if editing the trigger
        if (\$entity->getId()) {
            \$this->pointTriggerEventModel->saveEntities(\$entity->getEvents());
        }
    }

    /**
     * Gets array of custom events from bundles subscribed PointEvents::TRIGGER_ON_BUILD.
     *
     * @return mixed[]
     */
    public function getEvents()
    {
        if (empty(\$this->cachedEvents)) {
            \$event = new TriggerBuilderEvent(\$this->translator);
            \$this->dispatcher->dispatch(\$event, PointEvents::TRIGGER_ON_BUILD);
            \$this->cachedEvents = \$event->getEvents();
        }

        return \$this->cachedEvents;
    }

    /**
     * Gets array of custom events from bundles inside groups.
     *
     * @return mixed[]
     */
    public function getEventGroups(): array
    {
        \$events = \$this->getEvents();
        \$groups = [];
        foreach (\$events as \$key => \$event) {
            \$groups[\$event[\x27group\x27]][\$key] = \$event;
        }

        return \$groups;
    }

    /**
     * Triggers a specific event.
     *
     * @param array \$event triggerEvent converted to array
     * @param bool  \$force
     *
     * @return bool Was event triggered
     */
    public function triggerEvent(\$event, ?Lead \$lead = null, \$force = false)
    {
        // only trigger events for anonymous users
        if (!\$force && !\$this->security->isAnonymous()) {
            return false;
        }

        if (null === \$lead) {
            \$lead = \$this->contactTracker->getContact();
        }

        if (!\$force) {
            // get a list of events that has already been performed on this lead
            \$appliedEvents = \$this->getEventRepository()->getLeadTriggeredEvents(\$lead->getId());

            // if it\x27s already been done, then skip it
            if (isset(\$appliedEvents[\$event[\x27id\x27]])) {
                return false;
            }
        }

        \$availableEvents = \$this->getEvents();
        \$eventType       = \$event[\x27type\x27];

        // make sure the event still exists
        if (!isset(\$availableEvents[\$eventType])) {
            return false;
        }

        \$settings = \$availableEvents[\$eventType];

        if (isset(\$settings[\x27callback\x27]) && is_callable(\$settings[\x27callback\x27])) {
            return \$this->invokeCallback(\$event, \$lead, \$settings);
        }
        /** @var TriggerEvent \$triggerEvent */
        \$triggerEvent = \$this->getEventRepository()->find(\$event[\x27id\x27]);

        \$triggerExecutedEvent = new Events\\TriggerExecutedEvent(\$triggerEvent, \$lead);

        \$this->dispatcher->dispatch(\$triggerExecutedEvent, \$settings[\x27eventName\x27]);

        return \$triggerExecutedEvent->getResult();
    }

    private function invokeCallback(\$event, Lead \$lead, array \$settings): mixed
    {
        \$args = [
            \x27event\x27  => \$event,
            \x27lead\x27   => \$lead,
            \x27config\x27 => \$event[\x27properties\x27],
        ];

        if (is_array(\$settings[\x27callback\x27])) {
            \$reflection = new \\ReflectionMethod(\$settings[\x27callback\x27][0], \$settings[\x27callback\x27][1]);
        } elseif (str_contains(\$settings[\x27callback\x27], \x27::\x27)) {
            \$parts      = explode(\x27::\x27, \$settings[\x27callback\x27]);
            \$reflection = new \\ReflectionMethod(\$parts[0], \$parts[1]);
        } else {
            \$reflection = new \\ReflectionMethod(null, \$settings[\x27callback\x27]);
        }

        \$pass = [];
        foreach (\$reflection->getParameters() as \$param) {
            if (isset(\$args[\$param->getName()])) {
                \$pass[] = \$args[\$param->getName()];
            } else {
                \$pass[] = null;
            }
        }

        return \$reflection->invokeArgs(\$this, \$pass);
    }

    /**
     * Trigger events for the current lead.
     */
    public function triggerEvents(Lead \$lead): void
    {
        \$points = \$lead->getPoints();

        // find all published triggers that is applicable to this points
        /** @var \\Mautic\\PointBundle\\Entity\\TriggerEventRepository \$repo */
        \$repo         = \$this->getEventRepository();
        \$events       = \$repo->getPublishedByPointTotal(\$points);
        \$groupEvents  = \$repo->getPublishedByGroupScore(\$lead->getGroupScores());
        \$events       = array_merge(\$events, \$groupEvents);

        if (!empty(\$events)) {
            // get a list of actions that has already been applied to this lead
            \$appliedEvents = \$repo->getLeadTriggeredEvents(\$lead->getId());
            \$ipAddress     = \$this->ipLookupHelper->getIpAddress();
            \$persist       = [];

            foreach (\$events as \$event) {
                if (isset(\$appliedEvents[\$event[\x27id\x27]])) {
                    // don\x27t apply the event to the lead if it\x27s already been done
                    continue;
                }

                if (\$this->triggerEvent(\$event, \$lead, true)) {
                    \$log = new LeadTriggerLog();
                    \$log->setIpAddress(\$ipAddress);
                    \$log->setEvent(\$triggerEvent = \$this->getEventRepository()->find(\$event[\x27id\x27]));
                    \$log->setLead(\$lead);
                    \$log->setDateFired(new \\DateTime());
                    \$persist[] = \$log;
                }
            }

            if (!empty(\$persist)) {
                \$this->getEventRepository()->saveEntities(\$persist);
                \$this->getEventRepository()->detachEntities(\$persist);
            }
        }
    }

    /**
     * Returns configured color based on passed in \$points.
     *
     * @return string
     */
    public function getColorForLeadPoints(\$points)
    {
        if (!\$this->triggers) {
            \$this->triggers = \$this->getRepository()->getTriggerColors();
        }

        foreach (\$this->triggers as \$trigger) {
            if (\$points >= \$trigger[\x27points\x27]) {
                return \$trigger[\x27color\x27];
            }
        }

        return \x27\x27;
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
        return "@bundles/PointBundle/Model/TriggerModel.php";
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
        return new Source("", "@bundles/PointBundle/Model/TriggerModel.php", "/var/www/html/mautic/app/bundles/PointBundle/Model/TriggerModel.php");
    }
}
