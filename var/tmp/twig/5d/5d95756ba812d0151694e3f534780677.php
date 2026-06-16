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

/* @bundles/LeadBundle/EventListener/LeadSubscriber.php */
class __TwigTemplate_ebdc3b95d248d17ee8a85ff023018309 extends Template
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

namespace Mautic\\LeadBundle\\EventListener;

use Doctrine\\DBAL\\Exception;
use Doctrine\\ORM\\EntityManager;
use Mautic\\CoreBundle\\EventListener\\ChannelTrait;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\LeadBundle\\Entity\\CompanyLeadRepository;
use Mautic\\LeadBundle\\Entity\\DoNotContact;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Entity\\LeadDevice;
use Mautic\\LeadBundle\\Entity\\LeadEventLog;
use Mautic\\LeadBundle\\Entity\\LeadEventLogRepository;
use Mautic\\LeadBundle\\Entity\\LeadListRepository;
use Mautic\\LeadBundle\\Entity\\LeadNote;
use Mautic\\LeadBundle\\Entity\\ListLead;
use Mautic\\LeadBundle\\Entity\\PointsChangeLog;
use Mautic\\LeadBundle\\Entity\\UtmTag;
use Mautic\\LeadBundle\\Event as Events;
use Mautic\\LeadBundle\\Event\\LeadChangeCompanyEvent;
use Mautic\\LeadBundle\\Event\\LeadEvent;
use Mautic\\LeadBundle\\Helper\\LeadChangeEventDispatcher;
use Mautic\\LeadBundle\\Helper\\SegmentCountCacheHelper;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\LeadBundle\\Model\\ChannelTimelineInterface;
use Mautic\\LeadBundle\\Twig\\Helper\\DncReasonHelper;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class LeadSubscriber implements EventSubscriberInterface
{
    use ChannelTrait;

    /**
     * @var string[]
     */
    private array \$preventLoop = [];

    private ?int \$lastContactId = null;

    /**
     * @param ModelFactory<object> \$modelFactory
     * @param bool                 \$isTest       whether or not we\x27re running in a test environment
     */
    public function __construct(
        private IpLookupHelper \$ipLookupHelper,
        private AuditLogModel \$auditLogModel,
        private LeadChangeEventDispatcher \$leadEventDispatcher,
        private DncReasonHelper \$dncReasonHelper,
        private EntityManager \$entityManager,
        private TranslatorInterface \$translator,
        private RouterInterface \$router,
        private LeadListRepository \$leadListRepository,
        private SegmentCountCacheHelper \$segmentCountCacheHelper,
        private CoreParametersHelper \$coreParametersHelper,
        private CompanyLeadRepository \$companyLeadRepository,
        ?ModelFactory \$modelFactory = null,
        private \$isTest = false,
    ) {
        if (\$modelFactory) {
            \$this->setModelFactory(\$modelFactory);
        }
    }

    public static function getSubscribedEvents(): array
    {
        return [
            LeadEvents::LEAD_POST_SAVE       => [\x27onLeadPostSave\x27, 0],
            LeadEvents::LEAD_PRE_DELETE      => [\x27onLeadPreDelete\x27, 0],
            LeadEvents::LEAD_POST_DELETE     => [\x27onLeadDelete\x27, 0],
            LeadEvents::LEAD_PRE_MERGE       => [\x27preLeadMerge\x27, 0],
            LeadEvents::LEAD_POST_MERGE      => [\x27onLeadMerge\x27, 0],
            LeadEvents::FIELD_POST_SAVE      => [\x27onFieldPostSave\x27, 0],
            LeadEvents::FIELD_POST_DELETE    => [\x27onFieldDelete\x27, 0],
            LeadEvents::NOTE_POST_SAVE       => [\x27onNotePostSave\x27, 0],
            LeadEvents::NOTE_POST_DELETE     => [\x27onNoteDelete\x27, 0],
            LeadEvents::TIMELINE_ON_GENERATE => [\x27onTimelineGenerate\x27, 0],
            LeadEvents::LEAD_COMPANY_CHANGE  => [\x27onLeadCompanyChange\x27, 0],
        ];
    }

    /**
     * Add a lead entry to the audit log.
     */
    public function onLeadPostSave(LeadEvent \$event): void
    {
        \$lead = \$event->getLead();

        if (!\$details = \$event->getChanges()) {
            return;
        }

        // Unset dateLastActive and dateModified and ipAddress to prevent un-necessary audit log entries
        unset(\$details[\x27dateLastActive\x27], \$details[\x27dateModified\x27], \$details[\x27ipAddressList\x27], \$details[\x27manipulator\x27]);
        if (empty(\$details)) {
            return;
        }

        if (\$manipulator = \$lead->getManipulator()) {
            \$details[\x27manipulated_by\x27]  = \$manipulator->getManipulatedBy();
            \$details[\x27manipulator_key\x27] = \$manipulator->getManipulatorKey();
        }

        // Reset the loop prevention if processing a new contact to prevent a memory leak when manipulating large numbers of contacts
        if (\$lead->getId() !== \$this->lastContactId) {
            \$this->preventLoop   = [];
            \$this->lastContactId = \$lead->getId();
        }

        // Because there is an event within an event, there is a risk that something will trigger a loop which needs to be prevented
        \$check = base64_encode(\$lead->getId().md5(json_encode(\$details)));
        if (in_array(\$check, \$this->preventLoop)) {
            return;
        }

        \$this->preventLoop[] = \$check;

        // Change entry
        \$log = [
            \x27bundle\x27    => \x27lead\x27,
            \x27object\x27    => \x27lead\x27,
            \x27objectId\x27  => \$lead->getId(),
            \x27action\x27    => (\$event->isNew()) ? \x27create\x27 : \x27update\x27,
            \x27details\x27   => \$details,
            \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
        ];
        \$this->auditLogModel->writeToLog(\$log);

        // Date identified entry
        if (isset(\$details[\x27dateIdentified\x27])) {
            // log the day lead was identified
            \$log = [
                \x27bundle\x27    => \x27lead\x27,
                \x27object\x27    => \x27lead\x27,
                \x27objectId\x27  => \$lead->getId(),
                \x27action\x27    => \x27identified\x27,
                \x27details\x27   => [],
                \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
            ];
            \$this->auditLogModel->writeToLog(\$log);
        }

        // IP added entry
        if (isset(\$details[\x27ipAddresses\x27]) && !empty(\$details[\x27ipAddresses\x27][1])) {
            \$log = [
                \x27bundle\x27    => \x27lead\x27,
                \x27object\x27    => \x27lead\x27,
                \x27objectId\x27  => \$lead->getId(),
                \x27action\x27    => \x27ipadded\x27,
                \x27details\x27   => \$details[\x27ipAddresses\x27],
                \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
            ];
            \$this->auditLogModel->writeToLog(\$log);
        }

        \$this->leadEventDispatcher->dispatchEvents(\$event, \$details);
    }

    /**
     * Add a lead delete entry to the audit log.
     */
    public function onLeadDelete(LeadEvent \$event): void
    {
        \$lead = \$event->getLead();
        \$log  = [
            \x27bundle\x27    => \x27lead\x27,
            \x27object\x27    => \x27lead\x27,
            \x27objectId\x27  => \$lead->deletedId,
            \x27action\x27    => \x27delete\x27,
            \x27details\x27   => [\x27name\x27 => \$lead->getPrimaryIdentifier()],
            \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
        ];
        \$this->auditLogModel->writeToLog(\$log);
    }

    /**
     * Find lead linked segment ids to update post delete.
     */
    public function onLeadPreDelete(LeadEvent \$event): void
    {
        if (\$this->coreParametersHelper->get(\x27update_segment_contact_count_in_background\x27, false)) {
            return;
        }
        \$leadId     = (int) \$event->getLead()->getId();
        \$segmentIds = \$this->leadListRepository->getLeadSegmentIds(\$leadId);

        foreach (\$segmentIds as \$segmentId) {
            \$this->segmentCountCacheHelper->decrementSegmentContactCount(\$segmentId);
        }
    }

    /**
     * Add a field entry to the audit log.
     */
    public function onFieldPostSave(Events\\LeadFieldEvent \$event): void
    {
        \$field = \$event->getField();
        if (\$details = \$event->getChanges()) {
            \$log = [
                \x27bundle\x27    => \x27lead\x27,
                \x27object\x27    => \x27field\x27,
                \x27objectId\x27  => \$field->getId(),
                \x27action\x27    => (\$event->isNew()) ? \x27create\x27 : \x27update\x27,
                \x27details\x27   => \$details,
                \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
            ];
            \$this->auditLogModel->writeToLog(\$log);
        }
    }

    /**
     * Add a field delete entry to the audit log.
     */
    public function onFieldDelete(Events\\LeadFieldEvent \$event): void
    {
        \$field = \$event->getField();
        \$log   = [
            \x27bundle\x27    => \x27lead\x27,
            \x27object\x27    => \x27field\x27,
            \x27objectId\x27  => \$field->deletedId,
            \x27action\x27    => \x27delete\x27,
            \x27details\x27   => [\x27name\x27, \$field->getLabel()],
            \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
        ];
        \$this->auditLogModel->writeToLog(\$log);
    }

    /**
     * Add a note entry to the audit log.
     */
    public function onNotePostSave(Events\\LeadNoteEvent \$event): void
    {
        \$note = \$event->getNote();
        if (\$details = \$event->getChanges()) {
            \$log = [
                \x27bundle\x27    => \x27lead\x27,
                \x27object\x27    => \x27note\x27,
                \x27objectId\x27  => \$note->getId(),
                \x27action\x27    => (\$event->isNew()) ? \x27create\x27 : \x27update\x27,
                \x27details\x27   => \$details,
                \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
            ];
            \$this->auditLogModel->writeToLog(\$log);
        }
    }

    /**
     * Add a note delete entry to the audit log.
     */
    public function onNoteDelete(Events\\LeadNoteEvent \$event): void
    {
        \$note = \$event->getNote();
        \$log  = [
            \x27bundle\x27    => \x27lead\x27,
            \x27object\x27    => \x27note\x27,
            \x27objectId\x27  => \$note->deletedId,
            \x27action\x27    => \x27delete\x27,
            \x27details\x27   => [\x27text\x27, \$note->getText()],
            \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
        ];
        \$this->auditLogModel->writeToLog(\$log);
    }

    public function preLeadMerge(Events\\LeadMergeEvent \$event): void
    {
        \$this->entityManager->getRepository(LeadEventLog::class)->updateLead(
            \$event->getLoser()->getId(),
            \$event->getVictor()->getId()
        );
    }

    public function onLeadMerge(Events\\LeadMergeEvent \$event): void
    {
        \$this->entityManager->getRepository(PointsChangeLog::class)->updateLead(
            \$event->getLoser()->getId(),
            \$event->getVictor()->getId()
        );

        \$this->entityManager->getRepository(ListLead::class)->updateLead(
            \$event->getLoser()->getId(),
            \$event->getVictor()->getId()
        );

        \$this->entityManager->getRepository(LeadNote::class)->updateLead(
            \$event->getLoser()->getId(),
            \$event->getVictor()->getId()
        );

        \$this->entityManager->getRepository(LeadDevice::class)->updateLead(
            \$event->getLoser()->getId(),
            \$event->getVictor()->getId()
        );

        \$log = [
            \x27bundle\x27    => \x27lead\x27,
            \x27object\x27    => \x27lead\x27,
            \x27objectId\x27  => \$event->getLoser()->getId(),
            \x27action\x27    => \x27merge\x27,
            \x27details\x27   => [\x27merged_into\x27 => \$event->getVictor()->getId()],
            \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
        ];
        \$this->auditLogModel->writeToLog(\$log);
    }

    /**
     * Compile events for the lead timeline.
     */
    public function onTimelineGenerate(Events\\LeadTimelineEvent \$event): void
    {
        \$eventTypes = [
            \x27lead.utmtagsadded\x27 => \x27mautic.lead.event.utmtagsadded\x27,
            \x27lead.donotcontact\x27 => \x27mautic.lead.event.donotcontact\x27,
            \x27lead.imported\x27     => \x27mautic.lead.event.imported\x27,
        ];

        // Following events takes the event from the lead itself, so not applicable for API
        // where we are getting events for all leads.
        if (\$event->isForTimeline()) {
            \$eventTypes[\x27lead.create\x27]     = \x27mautic.lead.event.create\x27;
            \$eventTypes[\x27lead.identified\x27] = \x27mautic.lead.event.identified\x27;
            \$eventTypes[\x27lead.ipadded\x27]    = \x27mautic.lead.event.ipadded\x27;
            \$eventTypes[\x27lead.apiadded\x27]   = \x27mautic.lead.event.apiadded\x27;
        }

        \$filters = \$event->getEventFilters();

        // Temporary measure as the other event types don\x27t have tests yet
        if (\$this->isTest) {
            \$eventTypes = [
                \x27lead.apiadded\x27 => \x27mautic.lead.event.apiadded\x27,
            ];
        }

        foreach (\$eventTypes as \$type => \$label) {
            \$name = \$this->translator->trans(\$label);
            \$event->addEventType(\$type, \$name);

            if (!\$event->isApplicable(\$type) || (\x27lead.utmtagsadded\x27 != \$type && !empty(\$filters[\x27search\x27]))) {
                continue;
            }

            switch (\$type) {
                case \x27lead.create\x27:
                    \$this->addTimelineDateCreatedEntry(\$event, \$type, \$name);
                    break;

                case \x27lead.identified\x27:
                    \$this->addTimelineDateIdentifiedEntry(\$event, \$type, \$name);
                    break;

                case \x27lead.ipadded\x27:
                    \$this->addTimelineIpAddressEntries(\$event, \$type, \$name);
                    break;

                case \x27lead.utmtagsadded\x27:
                    \$this->addTimelineUtmEntries(\$event, \$type, \$name);
                    break;

                case \x27lead.donotcontact\x27:
                    \$this->addTimelineDoNotContactEntries(\$event, \$type, \$name);
                    break;

                case \x27lead.imported\x27:
                    \$this->addTimelineImportedEntries(\$event, \$type, \$name);
                    break;

                case \x27lead.apiadded\x27:
                    \$this->addTimelineApiCreatedEntries(\$event, \$type, \$name);
                    break;
            }
        }
    }

    private function addTimelineIpAddressEntries(Events\\LeadTimelineEvent \$event, \$eventTypeKey, \$eventTypeName): void
    {
        \$lead = \$event->getLead();
        \$rows = \$this->auditLogModel->getRepository()->getLeadIpLogs(\$lead, \$event->getQueryOptions());

        if (!\$event->isEngagementCount()) {
            // Add to counter
            \$event->addToCounter(\$eventTypeKey, \$rows);

            // Add the entries to the event array
            \$ipAddresses = (\$lead instanceof Lead) ? \$lead->getIpAddresses()->toArray() : null;

            foreach (\$rows[\x27results\x27] as \$row) {
                if (null !== \$ipAddresses && !isset(\$ipAddresses[\$row[\x27ip_address\x27]])) {
                    continue;
                }

                \$event->addEvent(
                    [
                        \x27event\x27         => \$eventTypeKey,
                        \x27eventId\x27       => \$eventTypeKey.\$row[\x27id\x27],
                        \x27eventLabel\x27    => \$row[\x27ip_address\x27],
                        \x27eventType\x27     => \$eventTypeName,
                        \x27eventPriority\x27 => -1, // Usually an IP is added after another event
                        \x27timestamp\x27     => \$row[\x27date_added\x27],
                        \x27extra\x27         => [
                            \x27ipDetails\x27 => \$ipAddresses[\$row[\x27ip_address\x27]],
                        ],
                        \x27contentTemplate\x27 => \x27@MauticLead/SubscribedEvents/Timeline/ipadded.html.twig\x27,
                        \x27contactId\x27       => \$row[\x27lead_id\x27],
                    ]
                );
            }
        }
        // Purposively not including this in engagements graph as it\x27s info only
    }

    private function addTimelineDateCreatedEntry(Events\\LeadTimelineEvent \$event, \$eventTypeKey, \$eventTypeName): void
    {
        // Do nothing if the lead is not set
        if (!\$event->getLead() instanceof Lead) {
            return;
        }

        \$dateAdded = \$event->getLead()->getDateAdded();
        if (!\$event->isEngagementCount()) {
            \$event->addToCounter(\$eventTypeKey, 1);

            \$start = \$event->getEventLimit()[\x27start\x27];
            if (empty(\$start)) {
                \$event->addEvent(
                    [
                        \x27event\x27         => \$eventTypeKey,
                        \x27eventId\x27       => \$eventTypeKey.\$event->getLead()->getId(),
                        \x27icon\x27          => \x27ri-spy-line\x27,
                        \x27eventType\x27     => \$eventTypeName,
                        \x27eventPriority\x27 => -5, // Usually something happened to create the lead so this should display afterward
                        \x27timestamp\x27     => \$dateAdded,
                    ]
                );
            }
        }
        // Purposively not including this in engagements graph as it\x27s info only
    }

    /**
     * @throws Exception
     */
    public function onLeadCompanyChange(LeadChangeCompanyEvent \$event): void
    {
        \$leadId                 = \$event->getLead()->getId();
        \$allowMultipleCompanies = \$this->coreParametersHelper->get(\x27contact_allow_multiple_companies\x27);

        if (\$leadId && !\$allowMultipleCompanies) {
            \$this->companyLeadRepository->removeContactSecondaryCompanies(\$leadId);
        }
    }

    private function addTimelineDateIdentifiedEntry(Events\\LeadTimelineEvent \$event, \$eventTypeKey, \$eventTypeName): void
    {
        // Do nothing if the lead is not set
        if (!\$event->getLead() instanceof Lead) {
            return;
        }

        if (\$dateIdentified = \$event->getLead()->getDateIdentified()) {
            if (!\$event->isEngagementCount()) {
                \$event->addToCounter(\$eventTypeKey, 1);

                \$start = \$event->getEventLimit()[\x27start\x27];
                if (empty(\$start)) {
                    \$event->addEvent(
                        [
                            \x27event\x27         => \$eventTypeKey,
                            \x27eventId\x27       => \$eventTypeKey.\$event->getLead()->getId(),
                            \x27icon\x27          => \x27ri-user-6-fill\x27,
                            \x27eventType\x27     => \$eventTypeName,
                            \x27eventPriority\x27 => -4, // A lead is created prior to being identified
                            \x27timestamp\x27     => \$dateIdentified,
                            \x27featured\x27      => true,
                        ]
                    );
                }
            }
            // Purposively not including this in engagements graph as it\x27s info only
        }
    }

    private function addTimelineUtmEntries(Events\\LeadTimelineEvent \$event, \$eventTypeKey, \$eventTypeName): void
    {
        \$utmRepo = \$this->entityManager->getRepository(UtmTag::class);
        \$utmTags = \$utmRepo->getUtmTagsByLead(\$event->getLead(), \$event->getQueryOptions());
        // Add to counter
        \$event->addToCounter(\$eventTypeKey, \$utmTags);

        if (!\$event->isEngagementCount()) {
            // Add the logs to the event array
            foreach (\$utmTags[\x27results\x27] as \$utmTag) {
                \$icon = \x27ri-hashtag\x27;
                if (isset(\$utmTag[\x27utm_medium\x27])) {
                    switch (strtolower(\$utmTag[\x27utm_medium\x27])) {
                        case \x27social\x27:
                        case \x27socialmedia\x27:
                            \$icon = \x27ri-\x27.((isset(\$utmTag[\x27utm_source\x27])) ? strtolower(\$utmTag[\x27utm_source\x27]) : \x27share-line\x27);
                            break;
                        case \x27email\x27:
                        case \x27newsletter\x27:
                            \$icon = \x27ri-mail-open-line\x27;
                            break;
                        case \x27banner\x27:
                        case \x27ad\x27:
                            \$icon = \x27ri-focus-2-line\x27;
                            break;
                        case \x27cpc\x27:
                            \$icon = \x27ri-cash-line\x27;
                            break;
                        case \x27location\x27:
                            \$icon = \x27ri-map-pin-2-line\x27;
                            break;
                        case \x27device\x27:
                            \$icon = \x27ri-\x27.((isset(\$utmTag[\x27utm_source\x27])) ? strtolower(\$utmTag[\x27utm_source\x27]) : \x27tablet-line\x27);
                            break;
                    }
                }
                \$event->addEvent(
                    [
                        \x27event\x27      => \$eventTypeKey,
                        \x27eventType\x27  => \$eventTypeName,
                        \x27eventId\x27    => \$eventTypeKey.\$utmTag[\x27id\x27],
                        \x27eventLabel\x27 => !empty(\$utmTag[\x27utm_campaign\x27]) ? \$this->translator->trans(\x27mautic.lead.timeline.event.utmcampaign\x27).\x27: \x27.\$utmTag[\x27utm_campaign\x27] : \$eventTypeName,
                        \x27timestamp\x27  => \$utmTag[\x27date_added\x27],
                        \x27icon\x27       => \$icon,
                        \x27extra\x27      => [
                            \x27utmtags\x27 => \$utmTag,
                        ],
                        \x27contentTemplate\x27 => \x27@MauticLead/SubscribedEvents/Timeline/utmadded.html.twig\x27,
                        \x27contactId\x27       => \$utmTag[\x27lead_id\x27],
                    ]
                );
            }
        }
        // Purposively not including this in engagements graph as the engagement is counted by the page hit
    }

    private function addTimelineDoNotContactEntries(Events\\LeadTimelineEvent \$event, \$eventTypeKey, \$eventTypeName): void
    {
        /** @var \\Mautic\\LeadBundle\\Entity\\DoNotContactRepository \$dncRepo */
        \$dncRepo = \$this->entityManager->getRepository(DoNotContact::class);

        \$rows = \$dncRepo->getTimelineStats(\$event->getLeadId(), \$event->getQueryOptions());

        // Add to counter
        \$event->addToCounter(\$eventTypeKey, \$rows);

        if (!\$event->isEngagementCount()) {
            foreach (\$rows[\x27results\x27] as \$row) {
                \$row[\x27reason\x27] = \$this->dncReasonHelper->toText((int) \$row[\x27reason\x27]);

                \$template = \x27@MauticLead/SubscribedEvents/Timeline/donotcontact.html.twig\x27;
                \$icon     = \x27ri-prohibited-line\x27;

                if (!empty(\$row[\x27channel\x27])) {
                    if (\$channelModel = \$this->getChannelModel(\$row[\x27channel\x27])) {
                        if (\$channelModel instanceof ChannelTimelineInterface) {
                            if (\$overrideTemplate = \$channelModel->getChannelTimelineTemplate(\$eventTypeKey, \$row)) {
                                \$template = \$overrideTemplate;
                            }

                            if (\$overrideEventTypeName = \$channelModel->getChannelTimelineLabel(\$eventTypeKey, \$row)) {
                                \$eventTypeName = \$overrideEventTypeName;
                            }

                            if (\$overrideIcon = \$channelModel->getChannelTimelineIcon(\$eventTypeKey, \$row)) {
                                \$icon = \$overrideIcon;
                            }
                        }

                        if (!empty(\$row[\x27channel_id\x27])) {
                            if (\$item = \$this->getChannelEntityName(\$row[\x27channel\x27], \$row[\x27channel_id\x27], true)) {
                                \$row[\x27itemName\x27]  = \$item[\x27name\x27];
                                \$row[\x27itemRoute\x27] = \$item[\x27url\x27];
                            }
                        }
                    }
                }
                \$contactId = \$row[\x27lead_id\x27];
                unset(\$row[\x27lead_id\x27]);
                \$event->addEvent(
                    [
                        \x27event\x27      => \$eventTypeKey,
                        \x27eventId\x27    => \$eventTypeKey.\$row[\x27id\x27],
                        \x27eventLabel\x27 => (isset(\$row[\x27itemName\x27])) ?
                            [
                                \x27label\x27 => ucfirst(\$row[\x27channel\x27]).\x27 / \x27.\$row[\x27itemName\x27],
                                \x27href\x27  => \$row[\x27itemRoute\x27],
                            ] : ucfirst(\$row[\x27channel\x27]),
                        \x27eventType\x27 => \$eventTypeName,
                        \x27timestamp\x27 => \$row[\x27date_added\x27],
                        \x27extra\x27     => [
                            \x27dnc\x27 => \$row,
                        ],
                        \x27contentTemplate\x27 => \$template,
                        \x27icon\x27            => \$icon,
                        \x27contactId\x27       => \$contactId,
                    ]
                );
            }
        }
    }

    private function addTimelineImportedEntries(Events\\LeadTimelineEvent \$event, \$eventTypeKey, \$eventTypeName): void
    {
        /** @var LeadEventLogRepository \$eventLogRepo */
        \$eventLogRepo = \$this->entityManager->getRepository(LeadEventLog::class);
        \$imports      = \$eventLogRepo->getEvents(
            \$event->getLead(),
            \x27lead\x27,
            \x27import\x27,
            [\x27failed\x27, \x27inserted\x27, \x27updated\x27],
            \$event->getQueryOptions()
        );

        // Add to counter
        \$event->addToCounter(\$eventTypeKey, \$imports);

        if (!\$event->isEngagementCount()) {
            // Add the logs to the event array
            foreach (\$imports[\x27results\x27] as \$import) {
                if (is_string(\$import[\x27properties\x27])) {
                    \$import[\x27properties\x27] = json_decode(\$import[\x27properties\x27], true);
                }
                \$eventLabel = \x27N/A\x27;
                if (!empty(\$import[\x27properties\x27][\x27file\x27])) {
                    \$eventLabel = \$import[\x27properties\x27][\x27file\x27];
                } elseif (\$import[\x27object_id\x27]) {
                    \$eventLabel = \$import[\x27object_id\x27];
                }
                \$eventLabel = \$this->translator->trans(\x27mautic.lead.import.contact.action.\x27.\$import[\x27action\x27], [\x27%name%\x27 => \$eventLabel]);
                \$event->addEvent(
                    [
                        \x27event\x27      => \$eventTypeKey,
                        \x27eventId\x27    => \$eventTypeKey.\$import[\x27id\x27],
                        \x27eventType\x27  => \$eventTypeName,
                        \x27eventLabel\x27 => !empty(\$import[\x27object_id\x27]) ? [
                            \x27label\x27 => \$eventLabel,
                            \x27href\x27  => \$this->router->generate(
                                \x27mautic_import_action\x27,
                                [
                                    \x27objectAction\x27 => \x27view\x27,
                                    \x27object\x27       => \x27contacts\x27,
                                    \x27objectId\x27     => \$import[\x27object_id\x27],
                                ]
                            ),
                        ] : \$eventLabel,
                        \x27timestamp\x27       => \$import[\x27date_added\x27],
                        \x27icon\x27            => \x27ri-download-line\x27,
                        \x27extra\x27           => \$import,
                        \x27contentTemplate\x27 => \x27@MauticLead/SubscribedEvents/Timeline/import.html.twig\x27,
                        \x27contactId\x27       => \$import[\x27lead_id\x27],
                    ]
                );
            }
        }
        // Purposively not including this
    }

    private function addTimelineApiCreatedEntries(Events\\LeadTimelineEvent \$event, \$eventTypeKey, \$eventTypeName): void
    {
        /** @var LeadEventLogRepository \$eventLogRepo */
        \$eventLogRepo    = \$this->entityManager->getRepository(LeadEventLog::class);
        \$apiSingleEvents = \$eventLogRepo->getEvents(
            \$event->getLead(),
            \x27lead\x27,
            \x27api-single\x27,
            null,
            \$event->getQueryOptions()
        );
        \$apiBatchEvents = \$eventLogRepo->getEvents(
            \$event->getLead(),
            \x27lead\x27,
            \x27api-batch\x27,
            null,
            \$event->getQueryOptions()
        );

        // Add to counter
        \$event->addToCounter(\$eventTypeKey, \$apiSingleEvents);
        \$event->addToCounter(\$eventTypeKey, \$apiBatchEvents);

        if (!\$event->isEngagementCount()) {
            \$apiEvents = [
                \x27total\x27   => intval(\$apiSingleEvents[\x27total\x27]) + intval(\$apiBatchEvents[\x27total\x27]),
                \x27results\x27 => array_merge(\$apiSingleEvents[\x27results\x27], \$apiBatchEvents[\x27results\x27]),
            ];

            // Add the logs to the event array
            foreach (\$apiEvents[\x27results\x27] as \$apiEvent) {
                \$event->addEvent(
                    [
                        \x27event\x27      => \$eventTypeKey,
                        \x27eventId\x27    => \$eventTypeKey.\$apiEvent[\x27id\x27],
                        \x27eventType\x27  => \$eventTypeName,
                        \x27eventLabel\x27 => \$eventTypeName,
                        \x27timestamp\x27  => \$apiEvent[\x27date_added\x27],
                        \x27icon\x27       => \x27ri-list-settings-line\x27,
                        \x27extra\x27      => \$apiEvent,
                        \x27contactId\x27  => \$apiEvent[\x27lead_id\x27],
                    ]
                );
            }
        }
        // Purposively not including this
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
        return "@bundles/LeadBundle/EventListener/LeadSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/LeadSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/LeadSubscriber.php");
    }
}
