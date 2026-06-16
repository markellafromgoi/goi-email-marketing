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

/* @bundles/CampaignBundle/Config/config.php */
class __TwigTemplate_026bbb71880d917be67ea18a474c6323 extends Template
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

return [
    \x27routes\x27 => [
        \x27main\x27 => [
            \x27mautic_campaignevent_action\x27  => [
                \x27path\x27       => \x27/campaigns/events/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\CampaignBundle\\Controller\\EventController::executeAction\x27,
            ],
            \x27mautic_campaignsource_action\x27 => [
                \x27path\x27       => \x27/campaigns/sources/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\CampaignBundle\\Controller\\SourceController::executeAction\x27,
            ],
            \x27mautic_campaign_index\x27        => [
                \x27path\x27       => \x27/campaigns/{page}\x27,
                \x27controller\x27 => \x27Mautic\\CampaignBundle\\Controller\\CampaignController::indexAction\x27,
            ],
            \x27mautic_campaign_action\x27       => [
                \x27path\x27       => \x27/campaigns/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\CampaignBundle\\Controller\\CampaignController::executeAction\x27,
            ],
            \x27mautic_campaign_contacts\x27     => [
                \x27path\x27       => \x27/campaigns/view/{objectId}/contact/{page}\x27,
                \x27controller\x27 => \x27Mautic\\CampaignBundle\\Controller\\CampaignController::contactsAction\x27,
            ],
            \x27mautic_campaign_event_stats\x27     => [
                \x27path\x27       => \x27/campaigns/event/stats/{objectId}/{dateFromValue}/{dateToValue}\x27,
                \x27controller\x27 => \x27Mautic\\CampaignBundle\\Controller\\CampaignController::eventStatsAction\x27,
            ],
            \x27mautic_campaign_graph\x27     => [
                \x27path\x27       => \x27/campaigns/graph/{objectId}/{dateFrom}/{dateTo}\x27,
                \x27controller\x27 => \x27Mautic\\CampaignBundle\\Controller\\CampaignController::graphAction\x27,
            ],
            \x27mautic_campaign_preview\x27      => [
                \x27path\x27       => \x27/campaign/preview/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\EmailBundle\\Controller\\PublicController::previewAction\x27,
            ],
            \x27mautic_campaign_map_stats\x27    => [
                \x27path\x27       => \x27/campaign-map-stats/{objectId}/{dateFrom}/{dateTo}\x27,
                \x27controller\x27 => \x27Mautic\\CampaignBundle\\Controller\\CampaignMapStatsController::viewAction\x27,
            ],
            \x27mautic_campaign_metrics_email_weekdays\x27 => [
                \x27path\x27       => \x27/campaign/metrics/email-weekdays/{objectId}/{dateFrom}/{dateTo}\x27,
                \x27controller\x27 => \x27Mautic\\CampaignBundle\\Controller\\CampaignMetricsController::emailWeekdaysAction\x27,
            ],
            \x27mautic_campaign_metrics_email_hours\x27 => [
                \x27path\x27       => \x27/campaign/metrics/email-hours/{objectId}/{dateFrom}/{dateTo}\x27,
                \x27controller\x27 => \x27Mautic\\CampaignBundle\\Controller\\CampaignMetricsController::emailHoursAction\x27,
            ],
            \x27mautic_campaign_import_index\x27 => [
                \x27path\x27       => \x27/campaign/import\x27,
                \x27controller\x27 => \x27Mautic\\CampaignBundle\\Controller\\ImportController::indexAction\x27,
            ],
            \x27mautic_campaign_import_action\x27 => [
                \x27path\x27       => \x27/campaign/import/{objectAction}\x27,
                \x27controller\x27 => \x27Mautic\\CampaignBundle\\Controller\\ImportController::executeAction\x27,
            ],
            \x27mautic_campaign_metrics_event_details\x27 => [
                \x27path\x27       => \x27/campaign/metrics/event-details/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\CampaignBundle\\Controller\\CampaignMetricsController::eventDetailsAction\x27,
            ],
        ],
        \x27api\x27  => [
            \x27mautic_api_campaignsstandard\x27            => [
                \x27standard_entity\x27 => true,
                \x27name\x27            => \x27campaigns\x27,
                \x27path\x27            => \x27/campaigns\x27,
                \x27controller\x27      => Mautic\\CampaignBundle\\Controller\\Api\\CampaignApiController::class,
            ],
            \x27mautic_api_campaigneventsstandard\x27       => [
                \x27standard_entity\x27     => true,
                \x27supported_endpoints\x27 => [
                    \x27getone\x27,
                    \x27getall\x27,
                ],
                \x27name\x27                => \x27events\x27,
                \x27path\x27                => \x27/campaigns/events\x27,
                \x27controller\x27          => Mautic\\CampaignBundle\\Controller\\Api\\EventApiController::class,
            ],
            \x27mautic_api_campaigns_events_contact\x27     => [
                \x27path\x27       => \x27/campaigns/events/contact/{contactId}\x27,
                \x27controller\x27 => \x27Mautic\\CampaignBundle\\Controller\\Api\\EventLogApiController::getContactEventsAction\x27,
                \x27method\x27     => \x27GET\x27,
            ],
            \x27mautic_api_campaigns_edit_contact_event\x27 => [
                \x27path\x27       => \x27/campaigns/events/{eventId}/contact/{contactId}/edit\x27,
                \x27controller\x27 => \x27Mautic\\CampaignBundle\\Controller\\Api\\EventLogApiController::editContactEventAction\x27,
                \x27method\x27     => \x27PUT\x27,
            ],
            \x27mautic_api_campaigns_batchedit_events\x27   => [
                \x27path\x27       => \x27/campaigns/events/batch/edit\x27,
                \x27controller\x27 => \x27Mautic\\CampaignBundle\\Controller\\Api\\EventLogApiController::editEventsAction\x27,
                \x27method\x27     => \x27PUT\x27,
            ],
            \x27mautic_api_campaign_contact_events\x27      => [
                \x27path\x27       => \x27/campaigns/{campaignId}/events/contact/{contactId}\x27,
                \x27controller\x27 => \x27Mautic\\CampaignBundle\\Controller\\Api\\EventLogApiController::getContactEventsAction\x27,
                \x27method\x27     => \x27GET\x27,
            ],
            \x27mautic_api_campaigngetcontacts\x27          => [
                \x27path\x27       => \x27/campaigns/{id}/contacts\x27,
                \x27controller\x27 => \x27Mautic\\CampaignBundle\\Controller\\Api\\CampaignApiController::getContactsAction\x27,
            ],
            \x27mautic_api_campaignaddcontact\x27           => [
                \x27path\x27       => \x27/campaigns/{id}/contact/{leadId}/add\x27,
                \x27controller\x27 => \x27Mautic\\CampaignBundle\\Controller\\Api\\CampaignApiController::addLeadAction\x27,
                \x27method\x27     => \x27POST\x27,
            ],
            \x27mautic_api_campaignremovecontact\x27        => [
                \x27path\x27       => \x27/campaigns/{id}/contact/{leadId}/remove\x27,
                \x27controller\x27 => \x27Mautic\\CampaignBundle\\Controller\\Api\\CampaignApiController::removeLeadAction\x27,
                \x27method\x27     => \x27POST\x27,
            ],
            \x27mautic_api_contact_clone_campaign\x27 => [
                \x27path\x27       => \x27/campaigns/clone/{campaignId}\x27,
                \x27controller\x27 => \x27Mautic\\CampaignBundle\\Controller\\Api\\CampaignApiController::cloneCampaignAction\x27,
                \x27method\x27     => \x27POST\x27,
            ],
            \x27mautic_api_export_campaign\x27 => [
                \x27path\x27       => \x27/campaigns/export/{campaignId}\x27,
                \x27controller\x27 => \x27Mautic\\CampaignBundle\\Controller\\Api\\CampaignApiController::exportCampaignAction\x27,
                \x27method\x27     => \x27GET\x27,
            ],
            \x27mautic_api_import_campaign\x27 => [
                \x27path\x27       => \x27/campaigns/import\x27,
                \x27controller\x27 => \x27Mautic\\CampaignBundle\\Controller\\Api\\CampaignApiController::importCampaignAction\x27,
                \x27method\x27     => \x27POST\x27,
            ],
        ],
    ],

    \x27menu\x27 => [
        \x27main\x27 => [
            \x27mautic.campaign.menu.index\x27 => [
                \x27iconClass\x27 => \x27ri-megaphone-fill\x27,
                \x27route\x27     => \x27mautic_campaign_index\x27,
                \x27access\x27    => \x27campaign:campaigns:view\x27,
                \x27priority\x27  => 50,
            ],
        ],
    ],

    \x27categories\x27 => [
        \x27campaign\x27 => [
            \x27class\x27 => Mautic\\CampaignBundle\\Entity\\Campaign::class,
        ],
    ],

    \x27services\x27 => [
        \x27execution\x27    => [
            \x27mautic.campaign.contact_finder.kickoff\x27  => [
                \x27class\x27     => Mautic\\CampaignBundle\\Executioner\\ContactFinder\\KickoffContactFinder::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.repository.lead\x27,
                    \x27mautic.campaign.repository.campaign\x27,
                    \x27monolog.logger.mautic\x27,
                ],
            ],
            \x27mautic.campaign.contact_finder.scheduled\x27  => [
                \x27class\x27     => Mautic\\CampaignBundle\\Executioner\\ContactFinder\\ScheduledContactFinder::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.repository.lead\x27,
                    \x27monolog.logger.mautic\x27,
                ],
            ],
            \x27mautic.campaign.contact_finder.inactive\x27     => [
                \x27class\x27     => Mautic\\CampaignBundle\\Executioner\\ContactFinder\\InactiveContactFinder::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.repository.lead\x27,
                    \x27mautic.campaign.repository.lead\x27,
                    \x27monolog.logger.mautic\x27,
                ],
            ],
            \x27mautic.campaign.dispatcher.action\x27        => [
                \x27class\x27     => Mautic\\CampaignBundle\\Executioner\\Dispatcher\\ActionDispatcher::class,
                \x27arguments\x27 => [
                    \x27event_dispatcher\x27,
                    \x27monolog.logger.mautic\x27,
                    \x27mautic.campaign.scheduler\x27,
                    \x27mautic.campaign.legacy_event_dispatcher\x27,
                ],
            ],
            \x27mautic.campaign.dispatcher.condition\x27        => [
                \x27class\x27     => Mautic\\CampaignBundle\\Executioner\\Dispatcher\\ConditionDispatcher::class,
                \x27arguments\x27 => [
                    \x27event_dispatcher\x27,
                ],
            ],
            \x27mautic.campaign.dispatcher.decision\x27        => [
                \x27class\x27     => Mautic\\CampaignBundle\\Executioner\\Dispatcher\\DecisionDispatcher::class,
                \x27arguments\x27 => [
                    \x27event_dispatcher\x27,
                    \x27mautic.campaign.legacy_event_dispatcher\x27,
                ],
            ],
            \x27mautic.campaign.event_collector\x27 => [
                \x27class\x27     => Mautic\\CampaignBundle\\EventCollector\\EventCollector::class,
                \x27arguments\x27 => [
                    \x27translator\x27,
                    \x27event_dispatcher\x27,
                ],
            ],
            \x27mautic.campaign.scheduler.datetime\x27      => [
                \x27class\x27     => Mautic\\CampaignBundle\\Executioner\\Scheduler\\Mode\\DateTime::class,
                \x27arguments\x27 => [
                    \x27monolog.logger.mautic\x27,
                ],
            ],
            \x27mautic.campaign.scheduler.interval\x27      => [
                \x27class\x27     => Mautic\\CampaignBundle\\Executioner\\Scheduler\\Mode\\Interval::class,
                \x27arguments\x27 => [
                    \x27monolog.logger.mautic\x27,
                    \x27mautic.helper.core_parameters\x27,
                ],
            ],
            \x27mautic.campaign.executioner.condition\x27 => [
                \x27class\x27     => Mautic\\CampaignBundle\\Executioner\\Event\\ConditionExecutioner::class,
                \x27arguments\x27 => [
                    \x27mautic.campaign.dispatcher.condition\x27,
                ],
            ],
            \x27mautic.campaign.executioner.decision\x27 => [
                \x27class\x27     => Mautic\\CampaignBundle\\Executioner\\Event\\DecisionExecutioner::class,
                \x27arguments\x27 => [
                    \x27mautic.campaign.event_logger\x27,
                    \x27mautic.campaign.dispatcher.decision\x27,
                ],
            ],
            \x27mautic.campaign.event_executioner\x27 => [
                \x27class\x27     => Mautic\\CampaignBundle\\Executioner\\EventExecutioner::class,
                \x27arguments\x27 => [
                    \x27mautic.campaign.event_collector\x27,
                    \x27mautic.campaign.event_logger\x27,
                    \x27mautic.campaign.executioner.action\x27,
                    \x27mautic.campaign.executioner.condition\x27,
                    \x27mautic.campaign.executioner.decision\x27,
                    \x27monolog.logger.mautic\x27,
                    \x27mautic.campaign.scheduler\x27,
                    \x27mautic.campaign.helper.removed_contact_tracker\x27,
                ],
            ],
            \x27mautic.campaign.helper.decision\x27 => [
                \x27class\x27     => Mautic\\CampaignBundle\\Executioner\\Helper\\DecisionHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.campaign.repository.lead\x27,
                ],
            ],
            \x27mautic.campaign.helper.inactivity\x27 => [
                \x27class\x27     => Mautic\\CampaignBundle\\Executioner\\Helper\\InactiveHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.campaign.scheduler\x27,
                    \x27mautic.campaign.contact_finder.inactive\x27,
                    \x27mautic.campaign.repository.lead_event_log\x27,
                    \x27mautic.campaign.repository.event\x27,
                    \x27monolog.logger.mautic\x27,
                    \x27mautic.campaign.helper.decision\x27,
                ],
            ],
            \x27mautic.campaign.helper.removed_contact_tracker\x27 => [
                \x27class\x27 => Mautic\\CampaignBundle\\Helper\\RemovedContactTracker::class,
            ],
            \x27mautic.campaign.helper.notification\x27 => [
                \x27class\x27     => Mautic\\CampaignBundle\\Executioner\\Helper\\NotificationHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.user.model.user\x27,
                    \x27mautic.core.model.notification\x27,
                    \x27translator\x27,
                    \x27router\x27,
                    \x27mautic.helper.core_parameters\x27,
                ],
            ],
            // @deprecated 2.13.0 for BC support; to be removed in 3.0
            \x27mautic.campaign.legacy_event_dispatcher\x27 => [
                \x27class\x27     => Mautic\\CampaignBundle\\Executioner\\Dispatcher\\LegacyEventDispatcher::class,
                \x27arguments\x27 => [
                    \x27event_dispatcher\x27,
                    \x27mautic.campaign.scheduler\x27,
                    \x27monolog.logger.mautic\x27,
                    \x27mautic.tracker.contact\x27,
                ],
            ],
        ],
        \x27membership\x27 => [
            \x27mautic.campaign.membership.adder\x27 => [
                \x27class\x27     => Mautic\\CampaignBundle\\Membership\\Action\\Adder::class,
                \x27arguments\x27 => [
                    \x27mautic.campaign.repository.lead\x27,
                    \x27mautic.campaign.repository.lead_event_log\x27,
                ],
            ],
            \x27mautic.campaign.membership.remover\x27 => [
                \x27class\x27     => Mautic\\CampaignBundle\\Membership\\Action\\Remover::class,
                \x27arguments\x27 => [
                    \x27mautic.campaign.repository.lead\x27,
                    \x27mautic.campaign.repository.lead_event_log\x27,
                    \x27translator\x27,
                    \x27mautic.helper.twig.date\x27,
                ],
            ],
            \x27mautic.campaign.membership.event_dispatcher\x27 => [
                \x27class\x27     => Mautic\\CampaignBundle\\Membership\\EventDispatcher::class,
                \x27arguments\x27 => [
                    \x27event_dispatcher\x27,
                ],
            ],
            \x27mautic.campaign.membership.manager\x27 => [
                \x27class\x27     => Mautic\\CampaignBundle\\Membership\\MembershipManager::class,
                \x27arguments\x27 => [
                    \x27mautic.campaign.membership.adder\x27,
                    \x27mautic.campaign.membership.remover\x27,
                    \x27mautic.campaign.membership.event_dispatcher\x27,
                    \x27mautic.campaign.repository.lead\x27,
                    \x27monolog.logger.mautic\x27,
                ],
            ],
            \x27mautic.campaign.membership.builder\x27 => [
                \x27class\x27     => Mautic\\CampaignBundle\\Membership\\MembershipBuilder::class,
                \x27arguments\x27 => [
                    \x27mautic.campaign.membership.manager\x27,
                    \x27mautic.campaign.repository.lead\x27,
                    \x27mautic.lead.repository.lead\x27,
                    \x27translator\x27,
                ],
            ],
        ],
        \x27services\x27 => [
            \x27mautic.campaign.service.campaign\x27=> [
                /** @phpstan-ignore-next-line */
                \x27class\x27     => Mautic\\CampaignBundle\\Service\\Campaign::class,
                \x27arguments\x27 => [
                    \x27mautic.campaign.repository.campaign\x27,
                    \x27mautic.email.repository.email\x27,
                ],
            ],
        ],
        \x27fixtures\x27 => [
            \x27mautic.campaign.fixture.campaign\x27 => [
                \x27class\x27    => Mautic\\CampaignBundle\\DataFixtures\\ORM\\CampaignData::class,
                \x27tag\x27      => Doctrine\\Bundle\\FixturesBundle\\DependencyInjection\\CompilerPass\\FixturesCompilerPass::FIXTURE_TAG,
                \x27optional\x27 => true,
            ],
        ],
    ],
    \x27parameters\x27 => [
        \x27campaign_time_wait_on_event_false\x27                                                     => \x27PT1H\x27,
        \x27campaign_use_summary\x27                                                                  => 0,
        \x27campaign_by_range\x27                                                                     => 0,
        \x27delete_campaign_event_log_in_background\x27                                               => false,
        \x27campaign_email_stats_enabled\x27                                                          => true,
        \x27peak_interaction_timer_cache_timeout\x27                                                  => Mautic\\LeadBundle\\Services\\PeakInteractionTimer::DEFAULT_CACHE_TIMEOUT,
        \x27peak_interaction_timer_best_default_hour_start\x27                                        => Mautic\\LeadBundle\\Services\\PeakInteractionTimer::DEFAULT_BEST_HOUR_START,
        \x27peak_interaction_timer_best_default_hour_end\x27                                          => Mautic\\LeadBundle\\Services\\PeakInteractionTimer::DEFAULT_BEST_HOUR_END,
        \x27peak_interaction_timer_best_default_days\x27                                              => Mautic\\LeadBundle\\Services\\PeakInteractionTimer::DEFAULT_BEST_DAYS,
        \x27peak_interaction_timer_fetch_interactions_from\x27                                        => Mautic\\LeadBundle\\Services\\PeakInteractionTimer::DEFAULT_FETCH_INTERACTIONS_FROM,
        \x27peak_interaction_timer_fetch_limit\x27                                                    => Mautic\\LeadBundle\\Services\\PeakInteractionTimer::DEFAULT_FETCH_LIMIT,
        \x27peak_interaction_timer_max_optimal_days\x27                                               => Mautic\\LeadBundle\\Services\\PeakInteractionTimer::DEFAULT_MAX_OPTIMAL_DAYS,
        \x27import_campaigns_dir\x27                                                                  => \x27%kernel.project_dir%/var/import\x27,
        \x27campaign_republish_behavior\x27                                                           => Mautic\\CampaignBundle\\Enum\\RepublishBehavior::COUNT_ALL_TIME->value,
        \x27campaign_contact_count_cache_ttl\x27                                                      => 43200, // 12 hours in seconds
    ],
];
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CampaignBundle/Config/config.php";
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
        return new Source("", "@bundles/CampaignBundle/Config/config.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Config/config.php");
    }
}
