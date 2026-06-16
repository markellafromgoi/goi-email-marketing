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

/* @bundles/PageBundle/EventListener/ConfigSubscriber.php */
class __TwigTemplate_c5a9161e6d658eb4ccfc832b9ee05b32 extends Template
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

namespace Mautic\\PageBundle\\EventListener;

use Mautic\\ConfigBundle\\ConfigEvents;
use Mautic\\ConfigBundle\\Event\\ConfigBuilderEvent;
use Mautic\\ConfigBundle\\Event\\ConfigEvent;
use Mautic\\PageBundle\\Form\\Type\\ConfigTrackingPageType;
use Mautic\\PageBundle\\Form\\Type\\ConfigType;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class ConfigSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            ConfigEvents::CONFIG_ON_GENERATE => [
                [\x27onConfigGenerate\x27, 0],
                [\x27onConfigGenerateTracking\x27, 0],
            ],
            ConfigEvents::CONFIG_PRE_SAVE => [\x27onConfigSave\x27, 0],
        ];
    }

    public function onConfigGenerate(ConfigBuilderEvent \$event): void
    {
        \$event->addForm([
            \x27bundle\x27     => \x27PageBundle\x27,
            \x27formAlias\x27  => \x27pageconfig\x27,
            \x27formType\x27   => ConfigType::class,
            \x27formTheme\x27  => \x27@MauticPage/FormTheme/Config/_config_pageconfig_widget.html.twig\x27,
            // parameters must be defined directly in case there are 2 config forms per bundle.
            // \$event->getParametersFromConfig(\x27MauticPageBundle\x27) would return all params for PageBundle
            // and trackingconfig form would overwrote values in the pageconfig form. See #5559.
            \x27parameters\x27 => [
                \x27cat_in_page_url\x27  => false,
                \x27google_analytics\x27 => false,
            ],
        ]);
    }

    public function onConfigGenerateTracking(ConfigBuilderEvent \$event): void
    {
        \$event->addForm([
            \x27bundle\x27     => \x27PageBundle\x27,
            \x27formAlias\x27  => \x27trackingconfig\x27,
            \x27formType\x27   => ConfigTrackingPageType::class,
            \x27formTheme\x27  => \x27@MauticPage/FormTheme/Config/_config_trackingconfig_widget.html.twig\x27,
            // parameters defined this way because of the reason as above.
            \x27parameters\x27 => [
                \x27anonymize_ip\x27                          => false,
                \x27track_contact_by_ip\x27                   => false,
                \x27facebook_pixel_id\x27                     => null,
                \x27facebook_pixel_trackingpage_enabled\x27   => false,
                \x27facebook_pixel_landingpage_enabled\x27    => false,
                \x27google_analytics_id\x27                   => null,
                \x27google_analytics_trackingpage_enabled\x27 => false,
                \x27google_analytics_landingpage_enabled\x27  => false,
                \x27google_analytics_anonymize_ip\x27         => false,
                \x27do_not_track_404_anonymous\x27            => false,
                \x27append_segment_id_tracking_url\x27        => false,
            ],
        ]);
    }

    public function onConfigSave(ConfigEvent \$event): void
    {
        \$values = \$event->getConfig();

        if (!empty(\$values[\x27pageconfig\x27][\x27google_analytics\x27])) {
            \$values[\x27pageconfig\x27][\x27google_analytics\x27] = htmlspecialchars(\$values[\x27pageconfig\x27][\x27google_analytics\x27]);
            \$event->setConfig(\$values);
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
        return "@bundles/PageBundle/EventListener/ConfigSubscriber.php";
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
        return new Source("", "@bundles/PageBundle/EventListener/ConfigSubscriber.php", "/var/www/html/mautic/app/bundles/PageBundle/EventListener/ConfigSubscriber.php");
    }
}
