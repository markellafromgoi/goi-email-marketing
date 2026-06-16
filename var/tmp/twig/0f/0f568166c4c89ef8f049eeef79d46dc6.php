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

/* @bundles/CampaignBundle/Model/CampaignModel.php */
class __TwigTemplate_6d98f85172272f3b74a8ba28b904fc7f extends Template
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

namespace Mautic\\CampaignBundle\\Model;

use Doctrine\\DBAL\\Exception;
use Doctrine\\ORM\\EntityManager;
use Doctrine\\ORM\\PersistentCollection;
use Mautic\\CampaignBundle\\CampaignEvents;
use Mautic\\CampaignBundle\\Entity\\Campaign;
use Mautic\\CampaignBundle\\Entity\\CampaignRepository;
use Mautic\\CampaignBundle\\Entity\\Event;
use Mautic\\CampaignBundle\\Entity\\EventRepository;
use Mautic\\CampaignBundle\\Entity\\Lead as CampaignLead;
use Mautic\\CampaignBundle\\Entity\\LeadEventLog;
use Mautic\\CampaignBundle\\Entity\\LeadEventLogRepository;
use Mautic\\CampaignBundle\\Entity\\LeadRepository;
use Mautic\\CampaignBundle\\Event as Events;
use Mautic\\CampaignBundle\\EventCollector\\EventCollector;
use Mautic\\CampaignBundle\\Executioner\\ContactFinder\\Limiter\\ContactLimiter;
use Mautic\\CampaignBundle\\Form\\Type\\CampaignType;
use Mautic\\CampaignBundle\\Helper\\ChannelExtractor;
use Mautic\\CampaignBundle\\Membership\\MembershipBuilder;
use Mautic\\CampaignBundle\\Model\\Exceptions\\CampaignAlreadyUnpublishedException;
use Mautic\\CampaignBundle\\Model\\Exceptions\\CampaignVersionMismatchedException;
use Mautic\\CoreBundle\\Doctrine\\Provider\\GeneratedColumnsProviderInterface;
use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;
use Mautic\\CoreBundle\\Helper\\Chart\\LineChart;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\FormModel as CommonFormModel;
use Mautic\\CoreBundle\\Model\\GlobalSearchInterface;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\EmailBundle\\Entity\\Stat;
use Mautic\\EmailBundle\\Entity\\StatRepository;
use Mautic\\FormBundle\\Entity\\Form;
use Mautic\\FormBundle\\Model\\FormModel;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Entity\\LeadList;
use Mautic\\LeadBundle\\Model\\ListModel;
use Mautic\\LeadBundle\\Tracker\\ContactTracker;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\HttpKernel\\Exception\\MethodNotAllowedHttpException;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;

/**
 * @extends CommonFormModel<Campaign>
 */
class CampaignModel extends CommonFormModel implements GlobalSearchInterface
{
    public function __construct(
        protected ListModel \$leadListModel,
        protected FormModel \$formModel,
        private EventCollector \$eventCollector,
        private MembershipBuilder \$membershipBuilder,
        private ContactTracker \$contactTracker,
        private GeneratedColumnsProviderInterface \$generatedColumnsProvider,
        EntityManager \$em,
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
     * @return CampaignRepository
     */
    public function getRepository()
    {
        \$repo = \$this->em->getRepository(Campaign::class);
        \$repo->setCurrentUser(\$this->userHelper->getUser());

        return \$repo;
    }

    /**
     * @return EventRepository
     */
    public function getEventRepository()
    {
        return \$this->em->getRepository(Event::class);
    }

    /**
     * @return LeadRepository
     */
    public function getCampaignLeadRepository()
    {
        return \$this->em->getRepository(CampaignLead::class);
    }

    /**
     * @return LeadEventLogRepository
     */
    public function getCampaignLeadEventLogRepository()
    {
        return \$this->em->getRepository(LeadEventLog::class);
    }

    public function getPermissionBase(): string
    {
        return \x27campaign:campaigns\x27;
    }

    /**
     * @param object      \$entity
     * @param string|null \$action
     * @param array       \$options
     */
    public function createForm(\$entity, FormFactoryInterface \$formFactory, \$action = null, \$options = []): FormInterface
    {
        if (!\$entity instanceof Campaign) {
            throw new MethodNotAllowedHttpException([\x27Campaign\x27]);
        }

        if (!empty(\$action)) {
            \$options[\x27action\x27] = \$action;
        }

        return \$formFactory->create(CampaignType::class, \$entity, \$options);
    }

    /**
     * Get a specific entity or generate a new one if id is empty.
     */
    public function getEntity(\$id = null): ?Campaign
    {
        if (null === \$id) {
            return new Campaign();
        }

        return parent::getEntity(\$id);
    }

    /**
     * Delete an array of campaigns.
     *
     * @param int[] \$campaignIds
     *
     * @return array<int,Campaign>
     */
    public function deleteEntities(\$campaignIds): array
    {
        \$entities = [];
        foreach (\$campaignIds as \$campaignId) {
            \$campaign = \$this->getEntity(\$campaignId);
            if (\$campaign) {
                \$entities[\$campaignId] = \$campaign;
                \$this->deleteEntity(\$campaign);
            }
        }

        return \$entities;
    }

    public function deleteEntity(\$entity): void
    {
        // Null all the event parents for this campaign to avoid database constraints
        \$this->getEventRepository()->nullEventParents(\$entity->getId());
        \$this->dispatchEvent(\x27pre_delete\x27, \$entity);
        \$this->getRepository()->setCampaignAsDeleted(\$entity->getId());

        \$this->dispatcher->dispatch(new Events\\DeleteCampaign(\$entity), CampaignEvents::ON_CAMPAIGN_DELETE);
    }

    public function deleteCampaign(Campaign \$campaign): void
    {
        \$campaign->deletedId = \$campaign->getId();
        \$this->getRepository()->deleteEntity(\$campaign);
        \$this->dispatchEvent(\x27post_delete\x27, \$campaign);
    }

    /**
     * @throws MethodNotAllowedHttpException
     */
    protected function dispatchEvent(\$action, &\$entity, \$isNew = false, ?\\Symfony\\Contracts\\EventDispatcher\\Event \$event = null): ?\\Symfony\\Contracts\\EventDispatcher\\Event
    {
        if (\$entity instanceof CampaignLead) {
            return null;
        }

        if (!\$entity instanceof Campaign) {
            throw new MethodNotAllowedHttpException([\x27Campaign\x27]);
        }

        switch (\$action) {
            case \x27pre_save\x27:
                \$name = CampaignEvents::CAMPAIGN_PRE_SAVE;
                break;
            case \x27post_save\x27:
                \$name = CampaignEvents::CAMPAIGN_POST_SAVE;
                break;
            case \x27pre_delete\x27:
                \$name = CampaignEvents::CAMPAIGN_PRE_DELETE;
                break;
            case \x27post_delete\x27:
                \$name = CampaignEvents::CAMPAIGN_POST_DELETE;
                break;
            default:
                return null;
        }

        if (\$this->dispatcher->hasListeners(\$name)) {
            if (empty(\$event)) {
                \$event = new Events\\CampaignEvent(\$entity, \$isNew);
            }

            \$this->dispatcher->dispatch(\$event, \$name);

            return \$event;
        }

        return null;
    }

    public function setEvents(Campaign \$entity, \$sessionEvents, \$sessionConnections, \$deletedEvents): array
    {
        \$existingEvents = \$entity->getEvents()->toArray();
        \$events         = [];
        \$hierarchy      = [];

        foreach (\$sessionEvents as \$properties) {
            \$isNew = (!empty(\$properties[\x27id\x27]) && isset(\$existingEvents[\$properties[\x27id\x27]])) ? false : true;
            \$event = !\$isNew ? \$existingEvents[\$properties[\x27id\x27]] : new Event();

            foreach (\$properties as \$f => \$v) {
                if (\x27id\x27 == \$f && str_starts_with(\$v, \x27new\x27)) {
                    // set the temp ID used to be able to match up connections
                    \$event->setTempId(\$v);
                }

                if (in_array(\$f, [\x27id\x27, \x27parent\x27, \x27campaign\x27])) {
                    continue;
                }

                if (\x27redirectEvent\x27 === \$f) {
                    \$this->setRedirectEvent(\$v, \$event);
                    continue;
                }

                \$func = \x27set\x27.ucfirst(\$f);
                if (method_exists(\$event, \$func)) {
                    \$event->\$func(\$v);
                }
            }

            ChannelExtractor::setChannel(\$event, \$event, \$this->eventCollector->getEventConfig(\$event));

            \$event->setCampaign(\$entity);
            \$events[\$properties[\x27id\x27]] = \$event;
        }

        // Process deleted events for the entity
        foreach (\$deletedEvents as \$deleteInfo) {
            \$eventId = \$deleteInfo[\x27id\x27];

            if (isset(\$existingEvents[\$eventId])) {
                // Remove child from parent
                \$parent = \$existingEvents[\$eventId]->getParent();
                if (\$parent) {
                    \$parent->removeChild(\$existingEvents[\$eventId]);
                    \$existingEvents[\$eventId]->removeParent();
                }

                \$entity->removeEvent(\$existingEvents[\$eventId]);

                unset(\$events[\$eventId]);
            }
        }

        \$relationships = [];

        if (isset(\$sessionConnections[\x27connections\x27])) {
            foreach (\$sessionConnections[\x27connections\x27] as \$connection) {
                \$source = \$connection[\x27sourceId\x27];
                \$target = \$connection[\x27targetId\x27];

                if (in_array(\$source, [\x27lists\x27, \x27forms\x27])) {
                    // Only concerned with events and not sources
                    continue;
                }

                if (isset(\$connection[\x27anchors\x27][\x27source\x27])) {
                    \$sourceDecision = \$connection[\x27anchors\x27][\x27source\x27];
                } else {
                    \$sourceDecision = (!empty(\$connection[\x27anchors\x27][0])) ? \$connection[\x27anchors\x27][0][\x27endpoint\x27] : null;
                }

                if (\x27leadsource\x27 == \$sourceDecision) {
                    // Lead source connection that does not matter
                    continue;
                }

                \$relationships[\$target] = [
                    \x27parent\x27   => \$source,
                    \x27decision\x27 => \$sourceDecision,
                ];
            }
        }

        // Assign parent/child relationships
        foreach (\$events as \$id => \$e) {
            if (isset(\$relationships[\$id])) {
                // Has a parent
                \$anchor = in_array(\$relationships[\$id][\x27decision\x27], [\x27yes\x27, \x27no\x27]) ? \$relationships[\$id][\x27decision\x27] : null;
                \$events[\$id]->setDecisionPath(\$anchor);

                \$parentId = \$relationships[\$id][\x27parent\x27];
                \$events[\$id]->setParent(\$events[\$parentId]);

                \$hierarchy[\$id] = \$parentId;
            } elseif (\$events[\$id]->getParent()) {
                // No longer has a parent so null it out

                // Remove decision so that it doesn\x27t affect execution
                \$events[\$id]->setDecisionPath(null);

                // Remove child from parent
                \$parent = \$events[\$id]->getParent();
                \$parent->removeChild(\$events[\$id]);

                // Remove parent from child
                \$events[\$id]->removeParent();
                \$hierarchy[\$id] = \x27null\x27;
            } else {
                // Is a parent
                \$hierarchy[\$id] = \x27null\x27;

                // Remove decision so that it doesn\x27t affect execution
                \$events[\$id]->setDecisionPath(null);
            }
        }

        \$entity->addEvents(\$events);

        // set event order used when querying the events
        \$this->buildOrder(\$hierarchy, \$events, \$entity);

        uasort(
            \$events,
            function (\$a, \$b): int {
                \$aOrder = \$a->getOrder();
                \$bOrder = \$b->getOrder();

                return \$aOrder <=> \$bOrder;
            }
        );

        // Persist events if campaign is being edited
        if (\$entity->getId()) {
            \$this->getEventRepository()->saveEntities(\$events);

            \$this->handleDeletedEventsWithRedirect(\$deletedEvents);
        }

        return \$events;
    }

    /**
     * @param bool \$persist
     *
     * @return array
     */
    public function setCanvasSettings(\$entity, \$settings, \$persist = true, \$events = null)
    {
        if (null === \$events) {
            \$events = \$entity->getEvents();
        }

        \$tempIds = [];

        foreach (\$events as \$e) {
            if (\$e instanceof Event) {
                \$tempIds[\$e->getTempId() ?? \x27\x27] = \$e->getId();
            } else {
                \$tempIds[\$e[\x27tempId\x27] ?? \x27\x27] = \$e[\x27id\x27] ?? \x27\x27;
            }
        }

        if (!isset(\$settings[\x27nodes\x27])) {
            \$settings[\x27nodes\x27] = [];
        }

        foreach (\$settings[\x27nodes\x27] as &\$node) {
            if (str_contains(\$node[\x27id\x27], \x27new\x27)) {
                // Find the real one and update the node
                \$node[\x27id\x27] = str_replace(\$node[\x27id\x27], \$tempIds[\$node[\x27id\x27] ?? \x27\x27] ?? \x27\x27, \$node[\x27id\x27]);
            }
        }

        if (!isset(\$settings[\x27connections\x27])) {
            \$settings[\x27connections\x27] = [];
        }

        foreach (\$settings[\x27connections\x27] as &\$connection) {
            // Check source
            if (str_contains(\$connection[\x27sourceId\x27], \x27new\x27)) {
                // Find the real one and update the node
                \$connection[\x27sourceId\x27] = str_replace(\$connection[\x27sourceId\x27], \$tempIds[\$connection[\x27sourceId\x27]], \$connection[\x27sourceId\x27]);
            }

            // Check target
            if (str_contains(\$connection[\x27targetId\x27], \x27new\x27)) {
                // Find the real one and update the node
                \$connection[\x27targetId\x27] = str_replace(\$connection[\x27targetId\x27], \$tempIds[\$connection[\x27targetId\x27]], \$connection[\x27targetId\x27]);
            }

            // Rebuild anchors
            if (!isset(\$connection[\x27anchors\x27][\x27source\x27])) {
                \$anchors = [];
                foreach (\$connection[\x27anchors\x27] as \$k => \$anchor) {
                    \$type           = (0 === \$k) ? \x27source\x27 : \x27target\x27;
                    \$anchors[\$type] = \$anchor[\x27endpoint\x27];
                }

                \$connection[\x27anchors\x27] = \$anchors;
            }
        }

        \$entity->setCanvasSettings(\$settings);

        if (\$persist) {
            \$this->getRepository()->saveEntity(\$entity);
        }

        return \$settings;
    }

    /**
     * Get list of sources for a campaign.
     */
    public function getLeadSources(\$campaign): array
    {
        \$campaignId = (\$campaign instanceof Campaign) ? \$campaign->getId() : \$campaign;

        \$sources = [];

        // Lead lists
        \$sources[\x27lists\x27] = \$this->getRepository()->getCampaignListSources(\$campaignId);

        // Forms
        \$sources[\x27forms\x27] = \$this->getRepository()->getCampaignFormSources(\$campaignId);

        return \$sources;
    }

    /**
     * Add and/or delete lead sources from a campaign.
     */
    public function setLeadSources(Campaign \$entity, \$addedSources, \$deletedSources): void
    {
        foreach (\$addedSources as \$type => \$sources) {
            foreach (\$sources as \$id => \$label) {
                switch (\$type) {
                    case \x27lists\x27:
                        \$list = \$this->getLeadListSource(\$id);
                        if (\$list instanceof LeadList) {
                            \$entity->addList(\$list);
                        }
                        break;
                    case \x27forms\x27:
                        \$form = \$this->getFormSource(\$id);
                        if (\$form instanceof Form) {
                            \$entity->addForm(\$form);
                        }
                        break;
                    default:
                        break;
                }
            }
        }

        foreach (\$deletedSources as \$type => \$sources) {
            foreach (\$sources as \$id => \$label) {
                switch (\$type) {
                    case \x27lists\x27:
                        \$list = \$this->getLeadListSource(\$id);
                        if (\$list instanceof LeadList) {
                            \$entity->removeList(\$list);
                        }
                        break;
                    case \x27forms\x27:
                        \$form = \$this->getFormSource(\$id);
                        if (\$form instanceof Form) {
                            \$entity->removeForm(\$form);
                        }
                        break;
                    default:
                        break;
                }
            }
        }
    }

    private function getLeadListSource(int|string \$identifier): ?LeadList
    {
        if (!ctype_digit((string) \$identifier)) {
            return null;
        }

        \$list = \$this->em->find(LeadList::class, (int) \$identifier);

        return \$list instanceof LeadList ? \$list : null;
    }

    private function getFormSource(int|string \$identifier): ?Form
    {
        if (!ctype_digit((string) \$identifier)) {
            return null;
        }

        \$form = \$this->em->find(Form::class, (int) \$identifier);

        return \$form instanceof Form ? \$form : null;
    }

    /**
     * Get a list of source choices.
     *
     * @param string \$sourceType
     * @param bool   \$globalOnly
     */
    public function getSourceLists(\$sourceType = null, \$globalOnly = false, bool \$useIdsForLists = false): array
    {
        \$choices = [];
        switch (\$sourceType) {
            case \x27lists\x27:
            case null:
                \$choices[\x27lists\x27] = [];
                \$lists            = \$globalOnly ? \$this->leadListModel->getGlobalLists() : \$this->leadListModel->getUserLists();

                if (\$lists) {
                    foreach (\$lists as \$list) {
                        \$identifier                    = \$useIdsForLists ? \$list[\x27id\x27] : \$list[\x27alias\x27];
                        \$choices[\x27lists\x27][\$identifier] = \$list[\x27name\x27];
                    }
                }

                // no break
            case \x27forms\x27:
            case null:
                \$choices[\x27forms\x27] = [];
                \$viewOther        = \$this->security->isGranted(\x27form:forms:viewother\x27);
                \$repo             = \$this->formModel->getRepository();
                \$repo->setCurrentUser(\$this->userHelper->getUser());

                \$forms = \$repo->getFormList(\x27\x27, 0, 0, \$viewOther);

                foreach (\$forms as \$form) {
                    \$choices[\x27forms\x27][\$form[\x27id\x27]] = \$form[\x27name\x27];
                }
        }

        foreach (\$choices as &\$typeChoices) {
            asort(\$typeChoices);
        }

        return (null == \$sourceType) ? \$choices : \$choices[\$sourceType];
    }

    /**
     * @param mixed \$form
     *
     * @return array
     */
    public function getCampaignsByForm(\$form)
    {
        \$formId = (\$form instanceof Form) ? \$form->getId() : \$form;

        return \$this->getRepository()->findByFormId(\$formId);
    }

    /**
     * Gets the campaigns a specific lead is part of.
     *
     * @param bool \$forList
     *
     * @return mixed
     */
    public function getLeadCampaigns(?Lead \$lead = null, \$forList = false)
    {
        static \$campaigns = [];

        if (null === \$lead) {
            \$lead = \$this->contactTracker->getContact();
        }

        if (!isset(\$campaigns[\$lead->getId()])) {
            \$repo   = \$this->getRepository();
            \$leadId = \$lead->getId();
            // get the campaigns the lead is currently part of
            \$campaigns[\$leadId] = \$repo->getPublishedCampaigns(
                null,
                \$lead->getId(),
                \$forList,
                \$this->security->isGranted(\$this->getPermissionBase().\x27:viewother\x27)
            );
        }

        return \$campaigns[\$lead->getId()];
    }

    /**
     * Gets a list of published campaigns.
     *
     * @return array
     */
    public function getPublishedCampaigns(bool \$forList = false)
    {
        static \$campaigns = [];

        if (empty(\$campaigns)) {
            \$campaigns = \$this->getRepository()->getPublishedCampaigns(
                null,
                null,
                \$forList,
                \$this->security->isGranted(\$this->getPermissionBase().\x27:viewother\x27)
            );
        }

        return \$campaigns;
    }

    /**
     * Saves a campaign lead, logs the error if saving fails.
     */
    public function saveCampaignLead(CampaignLead \$campaignLead): bool
    {
        try {
            \$this->getCampaignLeadRepository()->saveEntity(\$campaignLead);

            return true;
        } catch (\\Exception \$exception) {
            \$this->logger->log(\x27error\x27, \$exception->getMessage(), [\x27exception\x27 => \$exception]);

            return false;
        }
    }

    /**
     * Get details of leads in a campaign.
     *
     * @return mixed
     */
    public function getLeadDetails(\$campaign, \$leads = null)
    {
        \$campaignId = (\$campaign instanceof Campaign) ? \$campaign->getId() : \$campaign;

        if (\$leads instanceof PersistentCollection) {
            \$leads = array_keys(\$leads->toArray());
        }

        return \$this->em->getRepository(CampaignLead::class)->getLeadDetails(\$campaignId, \$leads);
    }

    /**
     * Get leads for a campaign.  If \$event is passed in, only leads who have not triggered the event are returned.
     *
     * @param Campaign \$campaign
     * @param array    \$event
     *
     * @return mixed
     */
    public function getCampaignLeads(\$campaign, \$event = null)
    {
        \$campaignId = (\$campaign instanceof Campaign) ? \$campaign->getId() : \$campaign;
        \$eventId    = (is_array(\$event) && isset(\$event[\x27id\x27])) ? \$event[\x27id\x27] : \$event;

        return \$this->em->getRepository(CampaignLead::class)->getLeads(\$campaignId, \$eventId);
    }

    public function getCampaignListIds(\$id): array
    {
        return \$this->getRepository()->getCampaignListIds((int) \$id);
    }

    /**
     * Get line chart data of leads added to campaigns.
     *
     * @param string \$unit          {@link php.net/manual/en/function.date.php#refsect1-function.date-parameters}
     * @param string \$dateFormat
     * @param array  \$filter
     * @param bool   \$canViewOthers
     */
    public function getLeadsAddedLineChartData(\$unit, \\DateTime \$dateFrom, \\DateTime \$dateTo, \$dateFormat = null, \$filter = [], \$canViewOthers = true): array
    {
        \$chart = new LineChart(\$unit, \$dateFrom, \$dateTo, \$dateFormat);
        \$query = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);
        \$q     = \$query->prepareTimeDataQuery(\x27campaign_leads\x27, \x27date_added\x27, \$filter);

        if (!\$canViewOthers) {
            \$q->join(\x27t\x27, MAUTIC_TABLE_PREFIX.\x27campaigns\x27, \x27c\x27, \x27c.id = c.campaign_id\x27)
                ->andWhere(\x27c.created_by = :userId\x27)
                ->setParameter(\x27userId\x27, \$this->userHelper->getUser()->getId());
        }

        \$data = \$query->loadAndBuildTimeData(\$q);
        \$chart->setDataset(\$this->translator->trans(\x27mautic.campaign.campaign.leads\x27), \$data);

        return \$chart->render();
    }

    /**
     * Get line chart data of hits.
     *
     * @param string|null \$unit       {@link php.net/manual/en/function.date.php#refsect1-function.date-parameters}
     * @param string      \$dateFormat
     * @param array       \$filter
     */
    public function getCampaignMetricsLineChartData(\$unit, \\DateTime \$dateFrom, \\DateTime \$dateTo, \$dateFormat = null, \$filter = []): array
    {
        \$events = [];
        \$chart  = new LineChart(\$unit, \$dateFrom, \$dateTo, \$dateFormat);
        \$query  = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);
        \$query->setGeneratedColumnProvider(\$this->generatedColumnsProvider);

        \$contacts = \$query->fetchTimeData(\x27campaign_leads\x27, \x27date_added\x27, \$filter);
        \$chart->setDataset(\$this->translator->trans(\x27mautic.campaign.campaign.leads\x27), \$contacts);

        if (isset(\$filter[\x27campaign_id\x27])) {
            \$rawEvents = \$this->getEventRepository()->getCampaignEvents(\$filter[\x27campaign_id\x27]);

            // Group events by type
            foreach (\$rawEvents as \$event) {
                if (isset(\$events[\$event[\x27type\x27]])) {
                    \$events[\$event[\x27type\x27]][] = \$event[\x27id\x27];
                } else {
                    \$events[\$event[\x27type\x27]] = [\$event[\x27id\x27]];
                }
            }

            if (\$events) {
                foreach (\$events as \$type => \$eventIds) {
                    \$filter[\x27event_id\x27] = \$eventIds;

                    if (\$this->coreParametersHelper->get(\x27campaign_use_summary\x27)) {
                        \$q       = \$query->prepareTimeDataQuery(\x27campaign_summary\x27, \x27date_triggered\x27, \$filter, \x27triggered_count + non_action_path_taken_count\x27, \x27sum\x27);
                        \$rawData = \$q->executeQuery()->fetchAllAssociative();
                    } else {
                        // Exclude failed events
                        \$failedSq = \$this->em->getConnection()->createQueryBuilder();
                        \$failedSq->select(\x27null\x27)
                            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_lead_event_failed_log\x27, \x27fe\x27)
                            ->where(
                                \$failedSq->expr()->eq(\x27fe.log_id\x27, \x27t.id\x27)
                            );
                        \$filter[\x27failed_events\x27] = [
                            \x27subquery\x27 => sprintf(\x27NOT EXISTS (%s)\x27, \$failedSq->getSQL()),
                        ];

                        \$q       = \$query->prepareTimeDataQuery(\x27campaign_lead_event_log\x27, \x27date_triggered\x27, \$filter);
                        \$rawData = \$q->executeQuery()->fetchAllAssociative();
                    }

                    if (!empty(\$rawData)) {
                        \$triggers = \$query->completeTimeData(\$rawData);
                        \$chart->setDataset(\$this->translator->trans(\x27mautic.campaign.\x27.\$type), \$triggers);
                    }
                }
                unset(\$filter[\x27event_id\x27]);
            }
        }

        return \$chart->render();
    }

    /**
     * @param Campaign \$entity
     * @param string   \$root
     * @param int      \$order
     */
    protected function buildOrder(\$hierarchy, &\$events, \$entity, \$root = \x27null\x27, \$order = 1)
    {
        \$count = count(\$hierarchy);
        if (1 === \$count && \x27null\x27 === array_unique(array_values(\$hierarchy))[0]) {
            // no parents so leave order as is

            return;
        }
        foreach (\$hierarchy as \$eventId => \$parent) {
            if (\$parent == \$root || 1 === \$count) {
                \$events[\$eventId]->setOrder(\$order);
                unset(\$hierarchy[\$eventId]);
                if (count(\$hierarchy)) {
                    \$this->buildOrder(\$hierarchy, \$events, \$entity, \$eventId, \$order + 1);
                }
            }
        }
    }

    /**
     * @param int  \$limit
     * @param bool \$maxLeads
     */
    public function rebuildCampaignLeads(Campaign \$campaign, \$limit = 1000, \$maxLeads = false, ?OutputInterface \$output = null): int
    {
        \$contactLimiter = new ContactLimiter(\$limit);

        return \$this->membershipBuilder->build(\$campaign, \$contactLimiter, \$maxLeads, \$output);
    }

    public function getCampaignIdsWithDependenciesOnSegment(\$segmentId): array
    {
        \$entities = \$this->getRepository()->getEntities(
            [
                \x27filter\x27    => [
                    \x27force\x27 => [
                        [
                            \x27column\x27 => \x27l.id\x27,
                            \x27expr\x27   => \x27eq\x27,
                            \x27value\x27  => \$segmentId,
                        ],
                    ],
                ],
                \x27joinLists\x27 => true,
            ]
        );

        \$ids = [];
        foreach (\$entities as \$entity) {
            \$ids[] = \$entity->getId();
        }

        return \$ids;
    }

    /**
     * @return array<int, int>
     */
    public function getCampaignIdsWithDependenciesOnEmail(int \$emailId): array
    {
        return \$this->getRepository()->getCampaignIdsWithDependenciesOnEmail(\$emailId);
    }

    /**
     * @return array<int, int>
     */
    public function getCampaignIdsWithDependenciesOnTagName(string \$tagName): array
    {
        \$entities = \$this->getEventRepository()->getEntities(
            [
                \x27filter\x27 => [
                    \x27force\x27  => [
                        [
                            \x27column\x27 => \x27e.type\x27,
                            \x27expr\x27   => \x27IN\x27,
                            \x27value\x27  => [\x27lead.changetags\x27, \x27lead.tags\x27],
                        ],
                    ],
                ],
            ]
        );

        \$dependents = [];
        /** @var Event \$entity */
        foreach (\$entities as \$entity) {
            \$type       = \$entity->getType();
            \$properties = \$entity->getProperties();
            if (\x27lead.changetags\x27 === \$type) {
                \$eventTags = array_merge([], \$properties[\x27add_tags\x27], \$properties[\x27remove_tags\x27]);
            }
            if (\x27lead.tags\x27 === \$type) {
                \$eventTags = \$properties[\x27tags\x27];
            }
            if (in_array(\$tagName, \$eventTags)) {
                \$dependents[] = \$entity->getCampaign()->getId();
            }
        }

        return array_unique(\$dependents);
    }

    /**
     * @return array<string, array<int, array<string, int|string>>>
     *
     * @throws Exception
     */
    public function getCountryStats(Campaign \$entity, \\DateTimeImmutable \$dateFrom, \\DateTimeImmutable \$dateTo): array
    {
        /** @var StatRepository \$statRepo */
        \$statRepo            = \$this->em->getRepository(Stat::class);
        \$results[\x27contacts\x27] =  \$this->getCampaignMembersGroupByCountry(\$entity, \$dateFrom, \$dateTo);

        if (\$entity->isEmailCampaign()) {
            \$eventsEmailsSend     = \$entity->getEmailSendEvents();
            \$eventsIds            = \$eventsEmailsSend->getKeys();
            \$emailIds             = [];

            foreach (\$eventsEmailsSend as \$event) {
                \$emailIds[] = \$event->getChannelId();
            }

            \$emailStats            = \$statRepo->getStatsSummaryByCountry(\$dateFrom, \$dateTo, \$emailIds, \x27campaign\x27, \$eventsIds);
            \$results[\x27read_count\x27] = \$results[\x27clicked_through_count\x27] = [];

            foreach (\$emailStats as \$e) {
                \$results[\x27read_count\x27][]            = array_intersect_key(\$e, array_flip([\x27country\x27, \x27read_count\x27]));
                \$results[\x27clicked_through_count\x27][] = array_intersect_key(\$e, array_flip([\x27country\x27, \x27clicked_through_count\x27]));
            }
        }

        return \$results;
    }

    /**
     * Get leads in a campaign grouped by country.
     *
     * @return array{}|array<int, array<string, string|null>>
     */
    public function getCampaignMembersGroupByCountry(Campaign \$campaign, \\DateTimeImmutable \$dateFromObject, \\DateTimeImmutable \$dateToObject): array
    {
        return \$this->em->getRepository(CampaignLead::class)->getCampaignMembersGroupByCountry(\$campaign, \$dateFromObject, \$dateToObject);
    }

    /**
     * @throws CampaignAlreadyUnpublishedException
     * @throws CampaignVersionMismatchedException
     * @throws Exception
     */
    public function transactionalCampaignUnPublish(Campaign \$campaign): void
    {
        \$this->em->beginTransaction();
        \$result = \$this->getRepository()->getCampaignPublishAndVersionData(\$campaign->getId());

        if (!(int) \$result[\x27is_published\x27]) {
            \$this->em->commit();
            throw new CampaignAlreadyUnpublishedException(\x27Campaign is unpublished!\x27);
        }

        if ((int) \$result[\x27version\x27] !== \$campaign->getVersion()) {
            \$this->em->commit();
            throw new CampaignVersionMismatchedException(\x27Version do not match!\x27);
        }

        \$campaign->setIsPublished(false);
        \$campaign->markForVersionIncrement();
        \$this->saveEntity(\$campaign);
        \$this->em->commit();
    }

    /**
     * @param array<int, array<string, mixed>> \$deletedEvents
     */
    private function handleDeletedEventsWithRedirect(array \$deletedEvents): void
    {
        if (empty(\$deletedEvents)) {
            return;
        }

        \$deletedIds  = [];
        \$deletedData = [];

        foreach (\$deletedEvents as \$deleteInfo) {
            \$eventId       = \$deleteInfo[\x27id\x27];
            \$redirectEvent = \$deleteInfo[\x27redirectEvent\x27] ?? null;

            if (str_starts_with(\$eventId, \x27new\x27)) {
                continue;
            }

            \$deletedIds[]  = \$eventId;

            \$deletedData[] = [
                \x27id\x27            => \$eventId,
                \x27redirectEvent\x27 => \$redirectEvent,
            ];
        }

        if (\$deletedIds) {
            \$this->getEventRepository()->nullEventRelationships(\$deletedIds);

            \$this->getEventRepository()->setEventsAsDeletedWithRedirect(\$deletedData);
        }
    }

    private function setRedirectEvent(mixed \$redirectEventValue, Event \$event): void
    {
        if (empty(\$redirectEventValue) || is_array(\$redirectEventValue)) {
            return;
        }

        if (is_numeric(\$redirectEventValue) || is_string(\$redirectEventValue)) {
            \$redirectEvent = \$this->getEventRepository()->find(\$redirectEventValue);
            if (\$redirectEvent) {
                \$event->setRedirectEvent(\$redirectEvent);
            }
        }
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
        return "@bundles/CampaignBundle/Model/CampaignModel.php";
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
        return new Source("", "@bundles/CampaignBundle/Model/CampaignModel.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Model/CampaignModel.php");
    }
}
