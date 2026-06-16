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

/* @bundles/EmailBundle/EventListener/ConfigSubscriber.php */
class __TwigTemplate_ad2a11ee88c0f78ce3a7ae6d045538b9 extends Template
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

namespace Mautic\\EmailBundle\\EventListener;

use Mautic\\ConfigBundle\\ConfigEvents;
use Mautic\\ConfigBundle\\Event\\ConfigBuilderEvent;
use Mautic\\ConfigBundle\\Event\\ConfigEvent;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\EmailBundle\\Form\\Type\\ConfigType;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class ConfigSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private CoreParametersHelper \$coreParametersHelper,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            ConfigEvents::CONFIG_ON_GENERATE => [\x27onConfigGenerate\x27, 0],
            ConfigEvents::CONFIG_PRE_SAVE    => [\x27onConfigBeforeSave\x27, 0],
        ];
    }

    public function onConfigGenerate(ConfigBuilderEvent \$event): void
    {
        \$event->addForm([
            \x27bundle\x27     => \x27EmailBundle\x27,
            \x27formType\x27   => ConfigType::class,
            \x27formAlias\x27  => \x27emailconfig\x27,
            \x27formTheme\x27  => \x27@MauticEmail/FormTheme/Config/_config_emailconfig_widget.html.twig\x27,
            \x27parameters\x27 => \$event->getParametersFromConfig(\x27MauticEmailBundle\x27),
        ]);
    }

    public function onConfigBeforeSave(ConfigEvent \$event): void
    {
        \$data = \$event->getConfig(\x27emailconfig\x27);

        // Get the original data so that passwords aren\x27t lost
        \$monitoredEmail = \$this->coreParametersHelper->get(\x27monitored_email\x27);
        if (isset(\$data[\x27monitored_email\x27])) {
            foreach (\$data[\x27monitored_email\x27] as \$key => \$monitor) {
                if (empty(\$monitor[\x27password\x27]) && !empty(\$monitoredEmail[\$key][\x27password\x27])) {
                    \$data[\x27monitored_email\x27][\$key][\x27password\x27] = \$monitoredEmail[\$key][\x27password\x27];
                }

                if (\x27general\x27 != \$key) {
                    if (empty(\$monitor[\x27host\x27]) || empty(\$monitor[\x27address\x27]) || empty(\$monitor[\x27folder\x27])) {
                        // Reset to defaults
                        \$data[\x27monitored_email\x27][\$key][\x27override_settings\x27] = 0;
                        \$data[\x27monitored_email\x27][\$key][\x27address\x27]           = null;
                        \$data[\x27monitored_email\x27][\$key][\x27host\x27]              = null;
                        \$data[\x27monitored_email\x27][\$key][\x27user\x27]              = null;
                        \$data[\x27monitored_email\x27][\$key][\x27password\x27]          = null;
                        \$data[\x27monitored_email\x27][\$key][\x27encryption\x27]        = \x27/ssl\x27;
                        \$data[\x27monitored_email\x27][\$key][\x27port\x27]              = \x27993\x27;
                    }
                }
            }
        }

        \$event->setConfig(\$data, \x27emailconfig\x27);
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
        return "@bundles/EmailBundle/EventListener/ConfigSubscriber.php";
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
        return new Source("", "@bundles/EmailBundle/EventListener/ConfigSubscriber.php", "/var/www/html/mautic/app/bundles/EmailBundle/EventListener/ConfigSubscriber.php");
    }
}
