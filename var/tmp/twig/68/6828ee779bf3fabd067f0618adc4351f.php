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

/* @bundles/PluginBundle/EventListener/CampaignSubscriber.php */
class __TwigTemplate_8b323cb8abec9fbbf5aab165a2614b58 extends Template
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

namespace Mautic\\PluginBundle\\EventListener;

use Mautic\\CampaignBundle\\CampaignEvents;
use Mautic\\CampaignBundle\\Event\\CampaignBuilderEvent;
use Mautic\\CampaignBundle\\Event\\CampaignExecutionEvent;
use Mautic\\PluginBundle\\Form\\Type\\IntegrationsListType;
use Mautic\\PluginBundle\\PluginEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class CampaignSubscriber implements EventSubscriberInterface
{
    use PushToIntegrationTrait;

    public static function getSubscribedEvents(): array
    {
        return [
            CampaignEvents::CAMPAIGN_ON_BUILD        => [\x27onCampaignBuild\x27, 0],
            PluginEvents::ON_CAMPAIGN_TRIGGER_ACTION => [\x27onCampaignTriggerAction\x27, 0],
        ];
    }

    public function onCampaignBuild(CampaignBuilderEvent \$event): void
    {
        \$action = [
            \x27label\x27       => \x27mautic.plugin.actions.push_lead\x27,
            \x27description\x27 => \x27mautic.plugin.actions.tooltip\x27,
            \x27formType\x27    => IntegrationsListType::class,
            \x27formTheme\x27   => \x27@MauticPlugin/FormTheme/Integration/layout.html.twig\x27,
            \x27eventName\x27   => PluginEvents::ON_CAMPAIGN_TRIGGER_ACTION,
        ];

        \$event->addAction(\x27plugin.leadpush\x27, \$action);
    }

    public function onCampaignTriggerAction(CampaignExecutionEvent \$event): void
    {
        \$config                  = \$event->getConfig();
        \$config[\x27campaignEvent\x27] = \$event->getEvent();
        \$config[\x27leadEventLog\x27]  = \$event->getLogEntry();
        \$lead                    = \$event->getLead();
        \$errors                  = [];
        \$success                 = \$this->pushToIntegration(\$config, \$lead, \$errors);

        if (count(\$errors)) {
            \$log = \$event->getLogEntry();
            \$log->appendToMetadata(
                [
                    \x27failed\x27 => 1,
                    \x27reason\x27 => implode(\x27<br />\x27, \$errors),
                ]
            );
        }

        \$event->setResult(\$success);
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
        return "@bundles/PluginBundle/EventListener/CampaignSubscriber.php";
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
        return new Source("", "@bundles/PluginBundle/EventListener/CampaignSubscriber.php", "/var/www/html/mautic/app/bundles/PluginBundle/EventListener/CampaignSubscriber.php");
    }
}
