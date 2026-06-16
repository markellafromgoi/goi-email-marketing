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

/* @bundles/NotificationBundle/EventListener/CampaignConditionSubscriber.php */
class __TwigTemplate_35521e1217cff0ec76ccfecde3bc96f7 extends Template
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

namespace Mautic\\NotificationBundle\\EventListener;

use Mautic\\CampaignBundle\\CampaignEvents;
use Mautic\\CampaignBundle\\Event\\CampaignBuilderEvent;
use Mautic\\CampaignBundle\\Event\\CampaignExecutionEvent;
use Mautic\\NotificationBundle\\Entity\\PushID;
use Mautic\\NotificationBundle\\NotificationEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class CampaignConditionSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            CampaignEvents::CAMPAIGN_ON_BUILD                 => [\x27onCampaignBuild\x27, 0],
            NotificationEvents::ON_CAMPAIGN_TRIGGER_CONDITION => [\x27onCampaignTriggerHasActiveCondition\x27, 0],
        ];
    }

    public function onCampaignBuild(CampaignBuilderEvent \$event): void
    {
        \$event->addCondition(
            \x27notification.has.active\x27,
            [
                \x27label\x27       => \x27mautic.notification.campaign.event.notification.has.active\x27,
                \x27description\x27 => \x27mautic.notification.campaign.event.notification.has.active.desc\x27,
                \x27eventName\x27   => NotificationEvents::ON_CAMPAIGN_TRIGGER_CONDITION,
            ]
        );
    }

    public function onCampaignTriggerHasActiveCondition(CampaignExecutionEvent \$event)
    {
        if (!\$event->checkContext(\x27notification.has.active\x27)) {
            return;
        }

        \$pushIds = \$event->getLead()->getPushIDs();
        /** @var PushID \$pushID */
        foreach (\$pushIds as \$pushID) {
            if (\$pushID->isEnabled()) {
                return \$event->setResult(true);
            }
        }

        return \$event->setResult(false);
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
        return "@bundles/NotificationBundle/EventListener/CampaignConditionSubscriber.php";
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
        return new Source("", "@bundles/NotificationBundle/EventListener/CampaignConditionSubscriber.php", "/var/www/html/mautic/app/bundles/NotificationBundle/EventListener/CampaignConditionSubscriber.php");
    }
}
