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

/* @bundles/CampaignBundle/EventListener/ConfigSubscriber.php */
class __TwigTemplate_5946642e365c396b052296c2d2cf6b4e extends Template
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

namespace Mautic\\CampaignBundle\\EventListener;

use Mautic\\CampaignBundle\\Form\\Type\\ConfigType;
use Mautic\\ConfigBundle\\ConfigEvents;
use Mautic\\ConfigBundle\\Event\\ConfigBuilderEvent;
use Mautic\\ConfigBundle\\Event\\ConfigEvent;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class ConfigSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            ConfigEvents::CONFIG_ON_GENERATE => [\x27onConfigGenerate\x27, 0],
            ConfigEvents::CONFIG_PRE_SAVE    => [\x27onConfigSave\x27, 0],
        ];
    }

    public function onConfigGenerate(ConfigBuilderEvent \$event): void
    {
        \$event->addForm(
            [
                \x27bundle\x27     => \x27CampaignBundle\x27,
                \x27formAlias\x27  => \x27campaignconfig\x27,
                \x27formType\x27   => ConfigType::class,
                \x27formTheme\x27  => \x27@MauticCampaign/FormTheme/Config/_config_campaignconfig_widget.html.twig\x27,
                \x27parameters\x27 => \$event->getParametersFromConfig(\x27MauticCampaignBundle\x27),
            ]
        );
    }

    public function onConfigSave(ConfigEvent \$event): void
    {
        /** @var array \$values */
        \$values = \$event->getConfig();

        // Manipulate the values
        if (!empty(\$values[\x27campaignconfig\x27][\x27campaign_time_wait_on_event_false\x27])) {
            \$values[\x27campaignconfig\x27][\x27campaign_time_wait_on_event_false\x27] = htmlspecialchars(\$values[\x27campaignconfig\x27][\x27campaign_time_wait_on_event_false\x27]);
        }

        // Set updated values
        \$event->setConfig(\$values);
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
        return "@bundles/CampaignBundle/EventListener/ConfigSubscriber.php";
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
        return new Source("", "@bundles/CampaignBundle/EventListener/ConfigSubscriber.php", "/var/www/html/mautic/app/bundles/CampaignBundle/EventListener/ConfigSubscriber.php");
    }
}
