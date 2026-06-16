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

/* @bundles/CoreBundle/EventListener/ConfigThemeSubscriber.php */
class __TwigTemplate_52b472369200276f60a0fe5b56535495 extends Template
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

namespace Mautic\\CoreBundle\\EventListener;

use Mautic\\ConfigBundle\\ConfigEvents;
use Mautic\\ConfigBundle\\Event\\ConfigBuilderEvent;
use Mautic\\CoreBundle\\Form\\Type\\ConfigThemeType;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class ConfigThemeSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            ConfigEvents::CONFIG_ON_GENERATE => [\x27onConfigGenerate\x27, 0],
        ];
    }

    public function onConfigGenerate(ConfigBuilderEvent \$event): void
    {
        \$event->addForm(
            [
                \x27bundle\x27     => \x27CoreBundle\x27,
                \x27formAlias\x27  => \x27themeconfig\x27,
                \x27formType\x27   => ConfigThemeType::class,
                \x27formTheme\x27  => \x27@MauticCore/FormTheme/Config/_config_themeconfig_widget.html.twig\x27,
                \x27parameters\x27 => [
                    \x27theme\x27                           => \$event->getParametersFromConfig(\x27MauticCoreBundle\x27)[\x27theme\x27],
                    \x27theme_import_allowed_extensions\x27 => \$event->getParametersFromConfig(\x27MauticCoreBundle\x27)[\x27theme_import_allowed_extensions\x27],
                    \x27brand_name\x27                      => \$event->getParametersFromConfig(\x27MauticCoreBundle\x27)[\x27brand_name\x27] ?? \x27\x27,
                    \x27primary_brand_color\x27             => \$event->getParametersFromConfig(\x27MauticCoreBundle\x27)[\x27primary_brand_color\x27] ?? \x27000000\x27,
                    \x27rounded_corners\x27                 => \$event->getParametersFromConfig(\x27MauticCoreBundle\x27)[\x27rounded_corners\x27] ?? \x270\x27,
                ],
            ]
        );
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
        return "@bundles/CoreBundle/EventListener/ConfigThemeSubscriber.php";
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
        return new Source("", "@bundles/CoreBundle/EventListener/ConfigThemeSubscriber.php", "/var/www/html/mautic/app/bundles/CoreBundle/EventListener/ConfigThemeSubscriber.php");
    }
}
