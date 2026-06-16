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

/* @bundles/PageBundle/EventListener/LeadSubscriber.php */
class __TwigTemplate_f6b4edfbad7db1d1677f7e14b66a7e44 extends Template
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

namespace Mautic\\PageBundle\\EventListener;

use Mautic\\CoreBundle\\EventListener\\ChannelTrait;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\LeadBundle\\Event\\LeadChangeEvent;
use Mautic\\LeadBundle\\Event\\LeadMergeEvent;
use Mautic\\LeadBundle\\Event\\LeadTimelineEvent;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\LeadBundle\\Model\\ChannelTimelineInterface;
use Mautic\\PageBundle\\Model\\PageModel;
use Mautic\\PageBundle\\Model\\VideoModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class LeadSubscriber implements EventSubscriberInterface
{
    use ChannelTrait;

    /**
     * @param ModelFactory<object> \$modelFactory
     */
    public function __construct(
        private PageModel \$pageModel,
        private VideoModel \$pageVideoModel,
        private TranslatorInterface \$translator,
        private RouterInterface \$router,
        ModelFactory \$modelFactory,
    ) {
        \$this->setModelFactory(\$modelFactory);
    }

    public static function getSubscribedEvents(): array
    {
        return [
            LeadEvents::TIMELINE_ON_GENERATE => [
                [\x27onTimelineGenerate\x27, 0],
                [\x27onTimelineGenerateVideo\x27, 0],
            ],
            LeadEvents::CURRENT_LEAD_CHANGED => [\x27onLeadChange\x27, 0],
            LeadEvents::LEAD_POST_MERGE      => [\x27onLeadMerge\x27, 0],
        ];
    }

    /**
     * Compile events for the lead timeline.
     */
    public function onTimelineGenerate(LeadTimelineEvent \$event): void
    {
        // Set available event types
        \$eventTypeKey  = \x27page.hit\x27;
        \$eventTypeName = \$this->translator->trans(\x27mautic.page.event.hit\x27);
        \$event->addEventType(\$eventTypeKey, \$eventTypeName);
        \$event->addSerializerGroup([\x27pageList\x27, \x27hitDetails\x27]);

        if (!\$event->isApplicable(\$eventTypeKey)) {
            return;
        }

        \$hits = \$this->pageModel->getHitRepository()->getLeadHits(
            \$event->getLeadId(),
            \$event->getQueryOptions()
        );

        // Add to counter
        \$event->addToCounter(\$eventTypeKey, \$hits);

        if (!\$event->isEngagementCount()) {
            // Add the hits to the event array
            foreach (\$hits[\x27results\x27] as \$hit) {
                \$template = \x27@MauticPage/SubscribedEvents/Timeline/index.html.twig\x27;
                \$icon     = \x27ri-link\x27;

                if (!empty(\$hit[\x27source\x27])) {
                    if (\$channelModel = \$this->getChannelModel(\$hit[\x27source\x27])) {
                        if (\$channelModel instanceof ChannelTimelineInterface) {
                            if (\$overrideTemplate = \$channelModel->getChannelTimelineTemplate(\$eventTypeKey, \$hit)) {
                                \$template = \$overrideTemplate;
                            }

                            if (\$overrideEventTypeName = \$channelModel->getChannelTimelineLabel(\$eventTypeKey, \$hit)) {
                                \$eventTypeName = \$overrideEventTypeName;
                            }

                            if (\$overrideIcon = \$channelModel->getChannelTimelineIcon(\$eventTypeKey, \$hit)) {
                                \$icon = \$overrideIcon;
                            }
                        }

                        if (!empty(\$hit[\x27sourceId\x27])) {
                            if (\$source = \$this->getChannelEntityName(\$hit[\x27source\x27], \$hit[\x27sourceId\x27], true)) {
                                \$hit[\x27sourceName\x27]  = \$source[\x27name\x27];
                                \$hit[\x27sourceRoute\x27] = \$source[\x27url\x27];
                            }
                        }
                    }
                }

                if (!empty(\$hit[\x27page_id\x27])) {
                    \$page       = \$this->pageModel->getEntity(\$hit[\x27page_id\x27]);
                    \$eventLabel = [
                        \x27label\x27 => \$page->getTitle(),
                        \x27href\x27  => \$this->router->generate(\x27mautic_page_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$hit[\x27page_id\x27]]),
                    ];
                } else {
                    \$eventLabel = [
                        \x27label\x27      => \$hit[\x27urlTitle\x27] ?? \$hit[\x27url\x27],
                        \x27href\x27       => \$hit[\x27url\x27],
                        \x27isExternal\x27 => true,
                    ];
                }

                \$contactId = \$hit[\x27lead_id\x27];
                unset(\$hit[\x27lead_id\x27]);

                \$event->addEvent(
                    [
                        \x27event\x27      => \$eventTypeKey,
                        \x27eventId\x27    => \$hit[\x27hitId\x27],
                        \x27eventLabel\x27 => \$eventLabel,
                        \x27eventType\x27  => \$eventTypeName,
                        \x27timestamp\x27  => \$hit[\x27dateHit\x27],
                        \x27extra\x27      => [
                            \x27hit\x27 => \$hit,
                        ],
                        \x27contentTemplate\x27 => \$template,
                        \x27icon\x27            => \$icon,
                        \x27contactId\x27       => \$contactId,
                    ]
                );
            }
        }
    }

    /**
     * Compile events for the lead timeline.
     */
    public function onTimelineGenerateVideo(LeadTimelineEvent \$event): void
    {
        // Set available event types
        \$eventTypeKey  = \x27page.videohit\x27;
        \$eventTypeName = \$this->translator->trans(\x27mautic.page.event.videohit\x27);
        \$event->addEventType(\$eventTypeKey, \$eventTypeName);
        \$event->addSerializerGroup([\x27pageList\x27, \x27hitDetails\x27]);

        if (!\$event->isApplicable(\$eventTypeKey)) {
            return;
        }

        \$hits = \$this->pageVideoModel->getHitRepository()->getTimelineStats(
            \$event->getLeadId(),
            \$event->getQueryOptions()
        );

        \$event->addToCounter(\$eventTypeKey, \$hits);

        if (!\$event->isEngagementCount()) {
            // Add the hits to the event array
            foreach (\$hits[\x27results\x27] as \$hit) {
                \$template   = \x27@MauticPage/SubscribedEvents/Timeline/videohit.html.twig\x27;
                \$eventLabel = \$eventTypeName;

                \$event->addEvent(
                    [
                        \x27event\x27      => \$eventTypeKey,
                        \x27eventLabel\x27 => \$eventLabel,
                        \x27eventType\x27  => \$eventTypeName,
                        \x27timestamp\x27  => \$hit[\x27date_hit\x27],
                        \x27extra\x27      => [
                            \x27hit\x27 => \$hit,
                        ],
                        \x27contentTemplate\x27 => \$template,
                        \x27icon\x27            => \x27ri-vidicon-2-line\x27,
                    ]
                );
            }
        }
    }

    public function onLeadChange(LeadChangeEvent \$event): void
    {
        \$this->pageModel->getHitRepository()->updateLeadByTrackingId(
            \$event->getNewLead()->getId(),
            \$event->getNewTrackingId(),
            \$event->getOldTrackingId()
        );
    }

    public function onLeadMerge(LeadMergeEvent \$event): void
    {
        \$this->pageModel->getHitRepository()->updateLead(
            \$event->getLoser()->getId(),
            \$event->getVictor()->getId()
        );

        \$this->pageVideoModel->getHitRepository()->updateLead(
            \$event->getLoser()->getId(),
            \$event->getVictor()->getId()
        );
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
        return "@bundles/PageBundle/EventListener/LeadSubscriber.php";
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
        return new Source("", "@bundles/PageBundle/EventListener/LeadSubscriber.php", "/var/www/html/mautic/app/bundles/PageBundle/EventListener/LeadSubscriber.php");
    }
}
