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

/* @bundles/DynamicContentBundle/EventListener/CampaignSubscriber.php */
class __TwigTemplate_e7325ac519167dfe4e67ba6ed5cc59b0 extends Template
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

namespace Mautic\\DynamicContentBundle\\EventListener;

use Mautic\\CacheBundle\\Cache\\CacheProvider;
use Mautic\\CampaignBundle\\CampaignEvents;
use Mautic\\CampaignBundle\\Event\\CampaignBuilderEvent;
use Mautic\\CampaignBundle\\Event\\CampaignExecutionEvent;
use Mautic\\CoreBundle\\Event\\TokenReplacementEvent;
use Mautic\\DynamicContentBundle\\DynamicContentEvents;
use Mautic\\DynamicContentBundle\\Entity\\DynamicContent;
use Mautic\\DynamicContentBundle\\Form\\Type\\DynamicContentDecisionType;
use Mautic\\DynamicContentBundle\\Form\\Type\\DynamicContentSendType;
use Mautic\\DynamicContentBundle\\Model\\DynamicContentModel;
use Psr\\Cache\\CacheItemInterface;
use Psr\\Cache\\InvalidArgumentException;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class CampaignSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private DynamicContentModel \$dynamicContentModel,
        protected CacheProvider \$cache,
        private EventDispatcherInterface \$dispatcher,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CampaignEvents::CAMPAIGN_ON_BUILD                  => [\x27onCampaignBuild\x27, 0],
            DynamicContentEvents::ON_CAMPAIGN_TRIGGER_DECISION => [\x27onCampaignTriggerDecision\x27, 0],
            DynamicContentEvents::ON_CAMPAIGN_TRIGGER_ACTION   => [\x27onCampaignTriggerAction\x27, 0],
        ];
    }

    public function onCampaignBuild(CampaignBuilderEvent \$event): void
    {
        \$event->addAction(
            \x27dwc.push_content\x27,
            [
                \x27label\x27                  => \x27mautic.dynamicContent.campaign.send_dwc\x27,
                \x27description\x27            => \x27mautic.dynamicContent.campaign.send_dwc.tooltip\x27,
                \x27eventName\x27              => DynamicContentEvents::ON_CAMPAIGN_TRIGGER_ACTION,
                \x27formType\x27               => DynamicContentSendType::class,
                \x27formTypeOptions\x27        => [\x27update_select\x27 => \x27campaignevent_properties_dynamicContent\x27],
                \x27formTheme\x27              => \x27@MauticDynamicContent/FormTheme/DynamicContentPushList/_dynamiccontentpush_list_row.html.twig\x27,
                \x27timelineTemplate\x27       => \x27@MauticDynamicContent/SubscribedEvents/Timeline/index.html.twig\x27,
                \x27hideTriggerMode\x27        => true,
                \x27connectionRestrictions\x27 => [
                    \x27anchor\x27 => [
                        \x27decision.inaction\x27,
                    ],
                    \x27source\x27 => [
                        \x27decision\x27 => [
                            \x27dwc.decision\x27,
                        ],
                    ],
                ],
                \x27channel\x27        => \x27dynamicContent\x27,
                \x27channelIdField\x27 => \x27dwc_slot_name\x27,
            ]
        );

        \$event->addDecision(
            \x27dwc.decision\x27,
            [
                \x27label\x27           => \x27mautic.dynamicContent.campaign.decision_dwc\x27,
                \x27description\x27     => \x27mautic.dynamicContent.campaign.decision_dwc.tooltip\x27,
                \x27eventName\x27       => DynamicContentEvents::ON_CAMPAIGN_TRIGGER_DECISION,
                \x27formType\x27        => DynamicContentDecisionType::class,
                \x27formTypeOptions\x27 => [\x27update_select\x27 => \x27campaignevent_properties_dynamicContent\x27],
                \x27formTheme\x27       => \x27@MauticDynamicContent/FormTheme/DynamicContentDecisionList/_dynamiccontentdecision_list_row.html.twig\x27,
                \x27channel\x27         => \x27dynamicContent\x27,
                \x27channelIdField\x27  => \x27dynamicContent\x27,
            ]
        );
    }

    /**
     * @return false|CampaignExecutionEvent
     *
     * @throws InvalidArgumentException
     */
    public function onCampaignTriggerDecision(CampaignExecutionEvent \$event)
    {
        \$eventConfig  = \$event->getConfig();
        \$eventDetails = \$event->getEventDetails();
        \$lead         = \$event->getLead();

        // stop
        if (\$eventConfig[\x27dwc_slot_name\x27] !== \$eventDetails) {
            \$event->setResult(false);

            return false;
        }

        \$defaultDwc = \$this->dynamicContentModel->getRepository()->getEntity(\$eventConfig[\x27dynamicContent\x27]);

        if (\$defaultDwc instanceof DynamicContent) {
            // Set the default content in case none of the actions return data
            \$this->dynamicContentModel->setSlotContentForLead(\$defaultDwc, \$lead, \$eventDetails);
        }

        \$item = \$this->cache->getItem(\x27dwc.slot_name.lead.\x27.\$lead->getId());
        \$item->set(\$eventDetails);
        \$item->expiresAfter(86400); // one day in seconds
        \$this->cache->save(\$item);

        \$event->stopPropagation();

        return \$event->setResult(true);
    }

    public function onCampaignTriggerAction(CampaignExecutionEvent \$event)
    {
        \$eventConfig = \$event->getConfig();
        \$lead        = \$event->getLead();
        /* @var CacheItemInterface \$item */
        \$item = \$this->cache->getItem(\x27dwc.slot_name.lead.\x27.\$lead->getId());
        \$slot = \$item->get();

        \$dwc = \$this->dynamicContentModel->getRepository()->getEntity(\$eventConfig[\x27dynamicContent\x27]);

        if (\$dwc instanceof DynamicContent) {
            // Use translation if available
            [\$ignore, \$dwc] = \$this->dynamicContentModel->getTranslatedEntity(\$dwc, \$lead);
            \\assert(\$dwc instanceof DynamicContent);

            if (\$slot) {
                \$this->dynamicContentModel->setSlotContentForLead(\$dwc, \$lead, \$slot);
            }

            \$stat = \$this->dynamicContentModel->createStatEntry(\$dwc, \$lead, \$slot);

            \$tokenEvent = new TokenReplacementEvent(\$dwc->getContent(), \$lead, [\x27slot\x27 => \$slot, \x27dynamic_content_id\x27 => \$dwc->getId()]);
            \$tokenEvent->setStat(\$stat);
            \$this->dispatcher->dispatch(\$tokenEvent, DynamicContentEvents::TOKEN_REPLACEMENT);

            \$content = \$tokenEvent->getContent();
            \$content = preg_replace(\x27#<script(.*?)>(.*?)</script>#is\x27, \x27\x27, \$content);

            \$event->stopPropagation();

            \$result = \$event->setResult(\$content);
            \$event->setChannel(\x27dynamicContent\x27, \$dwc->getId());

            return \$result;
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
        return "@bundles/DynamicContentBundle/EventListener/CampaignSubscriber.php";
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
        return new Source("", "@bundles/DynamicContentBundle/EventListener/CampaignSubscriber.php", "/var/www/html/mautic/app/bundles/DynamicContentBundle/EventListener/CampaignSubscriber.php");
    }
}
