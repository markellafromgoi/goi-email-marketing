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

/* @bundles/NotificationBundle/EventListener/ChannelSubscriber.php */
class __TwigTemplate_4052027aa7e39bf04cc2e8fa98ea06bc extends Template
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

use Mautic\\ChannelBundle\\ChannelEvents;
use Mautic\\ChannelBundle\\Event\\ChannelEvent;
use Mautic\\ChannelBundle\\Model\\MessageModel;
use Mautic\\NotificationBundle\\Form\\Type\\NotificationListType;
use Mautic\\PluginBundle\\Helper\\IntegrationHelper;
use Mautic\\ReportBundle\\Model\\ReportModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class ChannelSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private IntegrationHelper \$integrationHelper,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            ChannelEvents::ADD_CHANNEL => [\x27onAddChannel\x27, 70],
        ];
    }

    public function onAddChannel(ChannelEvent \$event): void
    {
        \$integration = \$this->integrationHelper->getIntegrationObject(\x27OneSignal\x27);

        if (\$integration && \$integration->getIntegrationSettings()->getIsPublished()) {
            \$event->addChannel(
                \x27notification\x27,
                [
                    MessageModel::CHANNEL_FEATURE => [
                        \x27campaignAction\x27             => CampaignSubscriber::EVENT_ACTION_SEND_NOTIFICATION,
                        \x27campaignDecisionsSupported\x27 => [
                            \x27page.pagehit\x27,
                            \x27asset.download\x27,
                            \x27form.submit\x27,
                        ],
                        \x27lookupFormType\x27 => NotificationListType::class,
                        \x27repository\x27     => \\Mautic\\NotificationBundle\\Entity\\Notification::class,
                        \x27lookupOptions\x27  => [
                            \x27mobile\x27  => false,
                            \x27desktop\x27 => true,
                        ],
                    ],
                    ReportModel::CHANNEL_FEATURE => [
                        \x27table\x27 => \x27push_notifications\x27,
                    ],
                ]
            );

            \$supportedFeatures = \$integration->getSupportedFeatures();

            if (in_array(\x27mobile\x27, \$supportedFeatures)) {
                \$event->addChannel(
                    \x27mobile_notification\x27,
                    [
                        MessageModel::CHANNEL_FEATURE => [
                            \x27campaignAction\x27             => CampaignSubscriber::EVENT_ACTION_SEND_MOBILE_NOTIFICATION,
                            \x27campaignDecisionsSupported\x27 => [
                                \x27page.pagehit\x27,
                                \x27asset.download\x27,
                                \x27form.submit\x27,
                            ],
                            \x27lookupFormType\x27             => NotificationListType::class,
                            \x27repository\x27                 => \\Mautic\\NotificationBundle\\Entity\\Notification::class,
                            \x27lookupOptions\x27              => [
                                \x27mobile\x27  => true,
                                \x27desktop\x27 => false,
                            ],
                        ],
                    ]
                );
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
        return "@bundles/NotificationBundle/EventListener/ChannelSubscriber.php";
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
        return new Source("", "@bundles/NotificationBundle/EventListener/ChannelSubscriber.php", "/var/www/html/mautic/app/bundles/NotificationBundle/EventListener/ChannelSubscriber.php");
    }
}
