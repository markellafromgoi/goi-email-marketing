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

/* @bundles/SmsBundle/EventListener/CampaignSendSubscriber.php */
class __TwigTemplate_ff5ec8352e54841697c811056cac16a2 extends Template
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

namespace Mautic\\SmsBundle\\EventListener;

use Mautic\\CampaignBundle\\CampaignEvents;
use Mautic\\CampaignBundle\\Event\\CampaignBuilderEvent;
use Mautic\\CampaignBundle\\Event\\CampaignExecutionEvent;
use Mautic\\SmsBundle\\Form\\Type\\SmsSendType;
use Mautic\\SmsBundle\\Model\\SmsModel;
use Mautic\\SmsBundle\\Sms\\TransportChain;
use Mautic\\SmsBundle\\SmsEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class CampaignSendSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private SmsModel \$smsModel,
        private TransportChain \$transportChain,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CampaignEvents::CAMPAIGN_ON_BUILD     => [\x27onCampaignBuild\x27, 0],
            SmsEvents::ON_CAMPAIGN_TRIGGER_ACTION => [\x27onCampaignTriggerAction\x27, 0],
        ];
    }

    public function onCampaignBuild(CampaignBuilderEvent \$event): void
    {
        if (count(\$this->transportChain->getEnabledTransports()) > 0) {
            \$event->addAction(
                \x27sms.send_text_sms\x27,
                [
                    \x27label\x27            => \x27mautic.campaign.sms.send_text_sms\x27,
                    \x27description\x27      => \x27mautic.campaign.sms.send_text_sms.tooltip\x27,
                    \x27eventName\x27        => SmsEvents::ON_CAMPAIGN_TRIGGER_ACTION,
                    \x27formType\x27         => SmsSendType::class,
                    \x27formTypeOptions\x27  => [\x27update_select\x27 => \x27campaignevent_properties_sms\x27],
                    \x27formTheme\x27        => \x27@MauticSms/FormTheme/SmsSendList/smssend_list_row.html.twig\x27,
                    \x27channel\x27          => \x27sms\x27,
                    \x27channelIdField\x27   => \x27sms\x27,
                ]
            );
        }
    }

    public function onCampaignTriggerAction(CampaignExecutionEvent \$event): void
    {
        \$lead  = \$event->getLead();
        \$smsId = (int) \$event->getConfig()[\x27sms\x27];
        \$sms   = \$this->smsModel->getEntity(\$smsId);

        if (!\$sms) {
            \$event->setFailed(\x27mautic.sms.campaign.failed.missing_entity\x27);

            return;
        }

        if (!\$sms->isPublished()) {
            \$event->setFailed(\x27mautic.sms.campaign.failed.unpublished\x27);

            return;
        }

        \$result = \$this->smsModel->sendSms(\$sms, \$lead, [\x27channel\x27 => [\x27campaign.event\x27, \$event->getEvent()[\x27id\x27]]])[\$lead->getId()];

        if (\x27Authenticate\x27 === \$result[\x27status\x27]) {
            // Don\x27t fail the event but reschedule it for later
            \$event->setResult(false);

            return;
        }

        if (!empty(\$result[\x27sent\x27])) {
            \$event->setChannel(\x27sms\x27, \$sms->getId());
            \$event->setResult(\$result);
        } else {
            \$result[\x27failed\x27] = true;
            \$result[\x27reason\x27] = \$result[\x27status\x27];
            \$event->setResult(\$result);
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
        return "@bundles/SmsBundle/EventListener/CampaignSendSubscriber.php";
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
        return new Source("", "@bundles/SmsBundle/EventListener/CampaignSendSubscriber.php", "/var/www/html/mautic/app/bundles/SmsBundle/EventListener/CampaignSendSubscriber.php");
    }
}
