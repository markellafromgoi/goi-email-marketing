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

/* @bundles/PageBundle/EventListener/CampaignSubscriber.php */
class __TwigTemplate_b879653277f8bfc4f10449a175784688 extends Template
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

use Mautic\\CampaignBundle\\CampaignEvents;
use Mautic\\CampaignBundle\\Event\\CampaignBuilderEvent;
use Mautic\\CampaignBundle\\Event\\CampaignExecutionEvent;
use Mautic\\CampaignBundle\\Executioner\\RealTimeExecutioner;
use Mautic\\LeadBundle\\Form\\Type\\CampaignEventLeadDeviceType;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\PageBundle\\Entity\\Page;
use Mautic\\PageBundle\\Event\\PageHitEvent;
use Mautic\\PageBundle\\Form\\Type\\CampaignEventPageHitType;
use Mautic\\PageBundle\\Form\\Type\\TrackingPixelSendType;
use Mautic\\PageBundle\\Helper\\TrackingHelper;
use Mautic\\PageBundle\\PageEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class CampaignSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private LeadModel \$leadModel,
        private TrackingHelper \$trackingHelper,
        private RealTimeExecutioner \$realTimeExecutioner,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CampaignEvents::CAMPAIGN_ON_BUILD        => [\x27onCampaignBuild\x27, 0],
            PageEvents::PAGE_ON_HIT                  => [\x27onPageHit\x27, 0],
            PageEvents::ON_CAMPAIGN_TRIGGER_DECISION => [
                [\x27onCampaignTriggerDecision\x27, 0],
                [\x27onCampaignTriggerDecisionDeviceHit\x27, 1],
            ],
            PageEvents::ON_CAMPAIGN_TRIGGER_ACTION => [\x27onCampaignTriggerAction\x27, 0],
        ];
    }

    /**
     * Add event triggers and actions.
     */
    public function onCampaignBuild(CampaignBuilderEvent \$event): void
    {
        // Add trigger
        \$pageHitTrigger = [
            \x27label\x27          => \x27mautic.page.campaign.event.pagehit\x27,
            \x27description\x27    => \x27mautic.page.campaign.event.pagehit_descr\x27,
            \x27formType\x27       => CampaignEventPageHitType::class,
            \x27eventName\x27      => PageEvents::ON_CAMPAIGN_TRIGGER_DECISION,
            \x27channel\x27        => \x27page\x27,
            \x27channelIdField\x27 => \x27pages\x27,
        ];
        \$event->addDecision(\x27page.pagehit\x27, \$pageHitTrigger);

        // Add trigger
        \$deviceHitTrigger = [
            \x27label\x27          => \x27mautic.page.campaign.event.devicehit\x27,
            \x27description\x27    => \x27mautic.page.campaign.event.devicehit_descr\x27,
            \x27formType\x27       => CampaignEventLeadDeviceType::class,
            \x27eventName\x27      => PageEvents::ON_CAMPAIGN_TRIGGER_DECISION,
            \x27channel\x27        => \x27page\x27,
            \x27channelIdField\x27 => \x27pages\x27,
        ];
        \$event->addDecision(\x27page.devicehit\x27, \$deviceHitTrigger);

        \$trackingServices = \$this->trackingHelper->getEnabledServices();
        if (!empty(\$trackingServices)) {
            \$action = [
                \x27label\x27                  => \x27mautic.page.tracking.pixel.event.send\x27,
                \x27description\x27            => \x27mautic.page.tracking.pixel.event.send_desc\x27,
                \x27eventName\x27              => PageEvents::ON_CAMPAIGN_TRIGGER_ACTION,
                \x27formType\x27               => TrackingPixelSendType::class,
                \x27connectionRestrictions\x27 => [
                    \x27anchor\x27 => [
                        \x27decision.inaction\x27,
                    ],
                    \x27source\x27 => [
                        \x27decision\x27 => [
                            \x27page.pagehit\x27,
                        ],
                    ],
                ],
            ];
            \$event->addAction(\x27tracking.pixel.send\x27, \$action);
        }
    }

    /**
     * Trigger actions for page hits.
     */
    public function onPageHit(PageHitEvent \$event): void
    {
        \$hit       = \$event->getHit();
        \$channel   = \x27page\x27;
        \$channelId = null;
        if (\$redirect = \$hit->getRedirect()) {
            \$channel   = \x27page.redirect\x27;
            \$channelId = \$redirect->getId();
        } elseif (\$page = \$hit->getPage()) {
            \$channelId = \$page->getId();
        }
        \$this->realTimeExecutioner->execute(\x27page.pagehit\x27, \$hit, \$channel, \$channelId);
        \$this->realTimeExecutioner->execute(\x27page.devicehit\x27, \$hit, \$channel, \$channelId);
    }

    public function onCampaignTriggerDecisionDeviceHit(CampaignExecutionEvent \$event)
    {
        \$eventDetails = \$event->getEventDetails();
        \$config       = \$event->getConfig();
        \$lead         = \$event->getLead();

        if (!\$event->checkContext(\x27page.devicehit\x27)) {
            return false;
        }

        \$deviceRepo = \$this->leadModel->getDeviceRepository();
        \$result     = false;

        \$deviceId     = \$eventDetails->getDeviceStat() ? \$eventDetails->getDeviceStat()->getId() : null;
        \$deviceType   = \$config[\x27device_type\x27];
        \$deviceBrands = \$config[\x27device_brand\x27];
        \$deviceOs     = \$config[\x27device_os\x27];

        if (!empty(\$deviceType)) {
            \$result = false;
            if (!empty(\$deviceRepo->getDevice(\$lead, \$deviceType, null, null, null, \$deviceId))) {
                \$result = true;
            }
        }

        if (!empty(\$deviceBrands)) {
            \$result = false;
            if (!empty(\$deviceRepo->getDevice(\$lead, null, \$deviceBrands, null, null, \$deviceId))) {
                \$result = true;
            }
        }

        if (!empty(\$deviceOs)) {
            \$result = false;
            if (!empty(\$deviceRepo->getDevice(\$lead, null, null, null, \$deviceOs, \$deviceId))) {
                \$result = true;
            }
        }

        return \$event->setResult(\$result);
    }

    public function onCampaignTriggerDecision(CampaignExecutionEvent \$event)
    {
        \$eventDetails = \$event->getEventDetails();
        \$config       = \$event->getConfig();

        if (!\$event->checkContext(\x27page.pagehit\x27)) {
            return false;
        }

        if (null == \$eventDetails) {
            return true;
        }
        \$pageHit = \$eventDetails->getPage();

        // Check Landing Pages
        if (\$pageHit instanceof Page) {
            [\$parent, \$children] = \$pageHit->getVariants();
            // use the parent (self or configured parent)
            \$pageHitId = \$parent->getId();
        } else {
            \$pageHitId = 0;
        }

        \$limitToPages = \$config[\x27pages\x27] ?? [];

        \$urlMatches = [];

        // Check Landing Pages URL or Tracing Pixel URL
        if (isset(\$config[\x27url\x27]) && \$config[\x27url\x27]) {
            \$pageUrl     = html_entity_decode(\$eventDetails->getUrl());
            \$limitToUrls = explode(\x27,\x27, \$config[\x27url\x27]);

            foreach (\$limitToUrls as \$url) {
                \$url              = html_entity_decode(trim(\$url));
                \$urlMatches[\$url] = fnmatch(\$url, \$pageUrl);
            }
        }

        \$refererMatches = [];

        // Check Landing Pages URL or Tracing Pixel URL
        if (isset(\$config[\x27referer\x27]) && \$config[\x27referer\x27]) {
            \$refererUrl      = html_entity_decode(\$eventDetails->getReferer());
            \$limitToReferers = explode(\x27,\x27, \$config[\x27referer\x27]);

            foreach (\$limitToReferers as \$referer) {
                \$referer                  = html_entity_decode(trim(\$referer));
                \$refererMatches[\$referer] = fnmatch(\$referer, \$refererUrl);
            }
        }

        // **Page hit is true if:**
        // 1. no landing page is set and no URL rule is set
        \$applyToAny = (empty(\$config[\x27url\x27]) && empty(\$config[\x27referer\x27]) && empty(\$limitToPages));

        // 2. some landing pages are set and page ID match
        \$langingPageIsHit = (!empty(\$limitToPages) && in_array(\$pageHitId, \$limitToPages));

        // 3. URL rule is set and match with URL hit
        \$urlIsHit = (!empty(\$config[\x27url\x27]) && in_array(true, \$urlMatches));

        // 3. URL rule is set and match with URL hit
        \$refererIsHit = (!empty(\$config[\x27referer\x27]) && in_array(true, \$refererMatches));

        if (\$applyToAny || \$langingPageIsHit || \$urlIsHit || \$refererIsHit) {
            return \$event->setResult(true);
        }

        return \$event->setResult(false);
    }

    public function onCampaignTriggerAction(CampaignExecutionEvent \$event)
    {
        \$config = \$event->getConfig();
        if (empty(\$config[\x27services\x27])) {
            return \$event->setResult(false);
        }

        \$values = [];
        foreach (\$config[\x27services\x27] as \$service) {
            \$values[\$service][] = [\x27category\x27 => \$config[\x27category\x27], \x27action\x27 => \$config[\x27action\x27], \x27label\x27 => \$config[\x27label\x27]];
        }
        \$this->trackingHelper->updateCacheItem(\$values);

        return \$event->setResult(true);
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
        return "@bundles/PageBundle/EventListener/CampaignSubscriber.php";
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
        return new Source("", "@bundles/PageBundle/EventListener/CampaignSubscriber.php", "/var/www/html/mautic/app/bundles/PageBundle/EventListener/CampaignSubscriber.php");
    }
}
