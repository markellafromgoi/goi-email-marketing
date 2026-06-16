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

/* @bundles/AssetBundle/EventListener/LeadSubscriber.php */
class __TwigTemplate_0cd004f4186ed9e0ce034cbe0dd65fad extends Template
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

namespace Mautic\\AssetBundle\\EventListener;

use Mautic\\AssetBundle\\Entity\\DownloadRepository;
use Mautic\\AssetBundle\\Model\\AssetModel;
use Mautic\\LeadBundle\\Event\\LeadChangeEvent;
use Mautic\\LeadBundle\\Event\\LeadMergeEvent;
use Mautic\\LeadBundle\\Event\\LeadTimelineEvent;
use Mautic\\LeadBundle\\LeadEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class LeadSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private AssetModel \$assetModel,
        private TranslatorInterface \$translator,
        private RouterInterface \$router,
        private DownloadRepository \$downloadRepository,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            LeadEvents::TIMELINE_ON_GENERATE => [\x27onTimelineGenerate\x27, 0],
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
        \$eventTypeKey  = \x27asset.download\x27;
        \$eventTypeName = \$this->translator->trans(\x27mautic.asset.event.download\x27);
        \$event->addEventType(\$eventTypeKey, \$eventTypeName);
        \$event->addSerializerGroup(\x27assetList\x27);

        // Decide if those events are filtered
        if (!\$event->isApplicable(\$eventTypeKey)) {
            return;
        }

        \$downloads = \$this->downloadRepository->getLeadDownloads(\$event->getLeadId(), \$event->getQueryOptions());

        // Add total number to counter
        \$event->addToCounter(\$eventTypeKey, \$downloads);

        if (!\$event->isEngagementCount()) {
            // Add the downloads to the event array
            foreach (\$downloads[\x27results\x27] as \$download) {
                \$asset = \$this->assetModel->getEntity(\$download[\x27asset_id\x27]);
                \$event->addEvent(
                    [
                        \x27event\x27      => \$eventTypeKey,
                        \x27eventId\x27    => \$eventTypeKey.\$download[\x27download_id\x27],
                        \x27eventLabel\x27 => [
                            \x27label\x27 => \$download[\x27title\x27],
                            \x27href\x27  => \$this->router->generate(\x27mautic_asset_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$download[\x27asset_id\x27]]),
                        ],
                        \x27extra\x27 => [
                            \x27asset\x27            => \$asset,
                            \x27assetDownloadUrl\x27 => \$this->assetModel->generateUrl(\$asset),
                        ],
                        \x27eventType\x27       => \$eventTypeName,
                        \x27timestamp\x27       => \$download[\x27dateDownload\x27],
                        \x27icon\x27            => \x27ri-download-line\x27,
                        \x27contentTemplate\x27 => \x27@MauticAsset/SubscribedEvents/Timeline/index.html.twig\x27,
                        \x27contactId\x27       => \$download[\x27lead_id\x27],
                    ]
                );
            }
        }
    }

    public function onLeadChange(LeadChangeEvent \$event): void
    {
        \$this->assetModel->getDownloadRepository()->updateLeadByTrackingId(
            \$event->getNewLead()->getId(),
            \$event->getNewTrackingId(),
            \$event->getOldTrackingId()
        );
    }

    public function onLeadMerge(LeadMergeEvent \$event): void
    {
        \$this->assetModel->getDownloadRepository()->updateLead(\$event->getLoser()->getId(), \$event->getVictor()->getId());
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
        return "@bundles/AssetBundle/EventListener/LeadSubscriber.php";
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
        return new Source("", "@bundles/AssetBundle/EventListener/LeadSubscriber.php", "/var/www/html/mautic/app/bundles/AssetBundle/EventListener/LeadSubscriber.php");
    }
}
