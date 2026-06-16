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

/* @bundles/CampaignBundle/EventListener/PublishToggleSubscriber.php */
class __TwigTemplate_dbed6ac3b9e62f689e3bff2c87db103c extends Template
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

declare(strict_types=1);

namespace Mautic\\CampaignBundle\\EventListener;

use Mautic\\CampaignBundle\\Entity\\Campaign;
use Mautic\\CoreBundle\\CoreEvents;
use Mautic\\CoreBundle\\Event\\CustomTemplateEvent;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

final class PublishToggleSubscriber implements EventSubscriberInterface
{
    public function __construct(private CoreParametersHelper \$coreParametersHelper, private TranslatorInterface \$translator)
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CoreEvents::VIEW_INJECT_CUSTOM_TEMPLATE => [\x27onTemplateRender\x27, 0],
        ];
    }

    public function onTemplateRender(CustomTemplateEvent \$event): void
    {
        if (\x27@MauticCore/Helper/publishstatus_icon.html.twig\x27 !== \$event->getTemplate()) {
            return;
        }

        if (empty(\$event->getVars()[\x27item\x27]) || !\$event->getVars()[\x27item\x27] instanceof Campaign) {
            return;
        }

        \$republishBehavior  = \$event->getVars()[\x27item\x27]->getRepublishBehavior() ?? \$this->coreParametersHelper->get(\x27campaign_republish_behavior\x27);
        \$republishBehavior  = \$this->translator->trans(\x27mautic.campaignconfig.campaign_republish_behavior.\x27.\$republishBehavior);
        \$vars               = \$event->getVars();
        \$vars[\x27onclick\x27]    = \x27Mautic.confirmationCampaignPublishStatus(mQuery(this));\x27;
        \$vars[\x27attributes\x27] = [
            \x27data-toggle\x27           => \x27confirmation\x27,
            \x27data-confirm-callback\x27 => \x27confirmCallbackCampaignPublishStatus\x27,
            \x27data-cancel-callback\x27  => \x27dismissConfirmation\x27,
        ];
        \$vars[\x27transKeys\x27] = [
            \x27data-message-publish\x27   => \$this->translator->trans(\x27mautic.campaign.form.confirmation.message.publish\x27, [\x27%republishBehavior%\x27 => \$republishBehavior]),
            \x27data-message-unpublish\x27 => \$this->translator->trans(\x27mautic.campaign.form.confirmation.message\x27),
            \x27data-confirm-text\x27      => \x27mautic.campaign.form.confirmation.confirm_text\x27,
            \x27data-cancel-text\x27       => \x27mautic.campaign.form.confirmation.cancel_text\x27,
        ];

        \$event->setVars(\$vars);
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
        return "@bundles/CampaignBundle/EventListener/PublishToggleSubscriber.php";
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
        return new Source("", "@bundles/CampaignBundle/EventListener/PublishToggleSubscriber.php", "/var/www/html/mautic/app/bundles/CampaignBundle/EventListener/PublishToggleSubscriber.php");
    }
}
