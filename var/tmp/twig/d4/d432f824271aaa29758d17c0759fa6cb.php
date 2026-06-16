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

/* @bundles/CampaignBundle/Model/EventLogModel.php */
class __TwigTemplate_b1f1a330234e553a88b8d5743b788c11 extends Template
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

use Doctrine\\Common\\Collections\\ArrayCollection;
use Doctrine\\ORM\\EntityManager;
use Mautic\\CampaignBundle\\Entity\\Event;
use Mautic\\CampaignBundle\\Entity\\LeadEventLog;
use Mautic\\CampaignBundle\\Entity\\LeadEventLogRepository;
use Mautic\\CampaignBundle\\Executioner\\Scheduler\\EventScheduler;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\AbstractCommonModel;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\LeadBundle\\Entity\\Lead;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;

/**
 * @extends AbstractCommonModel<LeadEventLog>
 */
class EventLogModel extends AbstractCommonModel
{
    public function __construct(
        protected EventModel \$eventModel,
        protected CampaignModel \$campaignModel,
        protected IpLookupHelper \$ipLookupHelper,
        protected EventScheduler \$eventScheduler,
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

    public function getRepository(): LeadEventLogRepository
    {
        return \$this->em->getRepository(LeadEventLog::class);
    }

    public function getPermissionBase(): string
    {
        return \x27campaign:campaigns\x27;
    }

    public function getEntities(array \$args = [])
    {
        /** @var LeadEventLog[] \$logs */
        \$logs = parent::getEntities(\$args);

        if (!empty(\$args[\x27campaign_id\x27]) && !empty(\$args[\x27contact_id\x27])) {
            /** @var Event[] \$events */
            \$events = \$this->eventModel->getEntities(
                [
                    \x27campaign_id\x27      => \$args[\x27campaign_id\x27],
                    \x27ignore_children\x27  => true,
                    \x27index_by\x27         => \x27id\x27,
                    \x27ignore_paginator\x27 => true,
                ]
            );

            foreach (\$logs as \$log) {
                \$event = \$log->getEvent()->getId();
                \$events[\$event]->addContactLog(\$log);
            }

            return array_values(\$events);
        }

        return \$logs;
    }

    /**
     * @return string|mixed[]
     */
    public function updateContactEvent(Event \$event, Lead \$contact, array \$parameters): string|array
    {
        \$campaign = \$event->getCampaign();

        // Check that contact is part of the campaign
        \$membership = \$campaign->getContactMembership(\$contact);
        if (0 === count(\$membership)) {
            return \$this->translator->trans(
                \x27mautic.campaign.error.contact_not_in_campaign\x27,
                [\x27%campaign%\x27 => \$campaign->getId(), \x27%contact%\x27 => \$contact->getId()],
                \x27flashes\x27
            );
        }

        /** @var \\Mautic\\CampaignBundle\\Entity\\Lead \$m */
        foreach (\$membership as \$m) {
            if (\$m->getManuallyRemoved()) {
                return \$this->translator->trans(
                    \x27mautic.campaign.error.contact_not_in_campaign\x27,
                    [\x27%campaign%\x27 => \$campaign->getId(), \x27%contact%\x27 => \$contact->getId()],
                    \x27flashes\x27
                );
            }
        }

        // Check that contact has not executed the event already
        \$logs    = \$event->getContactLog(\$contact);
        \$created = false;
        if (count(\$logs)) {
            \$log = \$logs[0];
            if (\$log->getDateTriggered()) {
                return \$this->translator->trans(
                    \x27mautic.campaign.error.event_already_executed\x27,
                    [
                        \x27%campaign%\x27      => \$campaign->getId(),
                        \x27%event%\x27         => \$event->getId(),
                        \x27%contact%\x27       => \$contact->getId(),
                        \x27%dateTriggered%\x27 => \$log->getDateTriggered()->format(\\DateTimeInterface::ATOM),
                    ],
                    \x27flashes\x27
                );
            }
        } else {
            if (!isset(\$parameters[\x27triggerDate\x27]) && !isset(\$parameters[\x27dateTriggered\x27])) {
                return \$this->translator->trans(
                    \x27mautic.campaign.error.event_must_be_scheduled\x27,
                    [
                        \x27%campaign%\x27 => \$campaign->getId(),
                        \x27%event%\x27    => \$event->getId(),
                        \x27%contact%\x27  => \$contact->getId(),
                    ],
                    \x27flashes\x27
                );
            }

            \$log = (new LeadEventLog())
                ->setLead(\$contact)
                ->setEvent(\$event);
            \$created = true;
        }

        foreach (\$parameters as \$property => \$value) {
            switch (\$property) {
                case \x27dateTriggered\x27:
                    \$log->setDateTriggered(
                        new \\DateTime(\$value)
                    );
                    break;
                case \x27triggerDate\x27:
                    if (Event::TYPE_DECISION === \$event->getEventType()) {
                        return \$this->translator->trans(
                            \x27mautic.campaign.error.decision_cannot_be_scheduled\x27,
                            [
                                \x27%campaign%\x27 => \$campaign->getId(),
                                \x27%event%\x27    => \$event->getId(),
                                \x27%contact%\x27  => \$contact->getId(),
                            ],
                            \x27flashes\x27
                        );
                    }
                    \$log->setTriggerDate(
                        new \\DateTime(\$value),
                        \x27Trigger date updated via EventLogModel (API)\x27
                    );
                    break;
                case \x27ipAddress\x27:
                    if (!defined(\x27MAUTIC_CAMPAIGN_SYSTEM_TRIGGERED\x27)) {
                        \$log->setIpAddress(
                            \$this->ipLookupHelper->getIpAddress(\$value)
                        );
                    }
                    break;
                case \x27metadata\x27:
                    \$metadata = \$log->getMetadata();
                    if (is_array(\$value)) {
                        \$newMetadata = \$value;
                    } elseif (\$jsonDecoded = json_decode(\$value, true)) {
                        \$newMetadata = \$jsonDecoded;
                    } else {
                        \$newMetadata = (array) \$value;
                    }

                    \$newMetadata = InputHelper::cleanArray(\$newMetadata);
                    \$log->setMetadata(array_merge(\$metadata, \$newMetadata));
                    break;
                case \x27nonActionPathTaken\x27:
                    \$log->setNonActionPathTaken((bool) \$value);
                    break;
                case \x27channel\x27:
                    \$log->setChannel(InputHelper::clean(\$value));
                    break;
                case \x27channelId\x27:
                    \$log->setChannel(intval(\$value));
                    break;
            }
        }

        \$this->saveEntity(\$log);

        return [\$log, \$created];
    }

    public function saveEntity(LeadEventLog \$entity): void
    {
        \$triggerDate = \$entity->getTriggerDate();
        if (null === \$triggerDate) {
            // Reschedule for now
            \$triggerDate = new \\DateTime();
        }

        \$this->eventScheduler->rescheduleLogs(new ArrayCollection([\$entity]), \$triggerDate);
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
        return "@bundles/CampaignBundle/Model/EventLogModel.php";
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
        return new Source("", "@bundles/CampaignBundle/Model/EventLogModel.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Model/EventLogModel.php");
    }
}
