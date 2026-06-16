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

/* @bundles/ApiBundle/EventListener/ConfigSubscriber.php */
class __TwigTemplate_ec129a22bb96f509c208ec2a9d9a34fd extends Template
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

namespace Mautic\\ApiBundle\\EventListener;

use Mautic\\ApiBundle\\Form\\Type\\ConfigType;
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
        \$event->addForm([
            \x27bundle\x27     => \x27ApiBundle\x27,
            \x27formAlias\x27  => \x27apiconfig\x27,
            \x27formType\x27   => ConfigType::class,
            \x27formTheme\x27  => \x27@MauticApi/FormTheme/Config/_config_apiconfig_widget.html.twig\x27,
            \x27parameters\x27 => \$event->getParametersFromConfig(\x27MauticApiBundle\x27),
        ]);
    }

    public function onConfigSave(ConfigEvent \$event): void
    {
        // Symfony craps out with integer for firewall settings
        \$data = \$event->getConfig(\x27apiconfig\x27);
        if (isset(\$data[\x27api_enable_basic_auth\x27])) {
            \$data[\x27api_enable_basic_auth\x27] = (bool) \$data[\x27api_enable_basic_auth\x27];
            \$event->setConfig(\$data, \x27apiconfig\x27);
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
        return "@bundles/ApiBundle/EventListener/ConfigSubscriber.php";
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
        return new Source("", "@bundles/ApiBundle/EventListener/ConfigSubscriber.php", "/var/www/html/mautic/app/bundles/ApiBundle/EventListener/ConfigSubscriber.php");
    }
}
