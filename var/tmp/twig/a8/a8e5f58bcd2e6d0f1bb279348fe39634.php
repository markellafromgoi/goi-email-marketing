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

/* @bundles/PageBundle/Form/Type/ConfigTrackingPageType.php */
class __TwigTemplate_3da5b6e0bc5ca81b745ab2b3cda237e5 extends Template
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

namespace Mautic\\PageBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<array<mixed>>
 */
class ConfigTrackingPageType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27anonymize_ip\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.page.config.form.anonymize_ip\x27,
                \x27data\x27  => isset(\$options[\x27data\x27][\x27anonymize_ip\x27]) && (bool) \$options[\x27data\x27][\x27anonymize_ip\x27],
                \x27attr\x27  => [
                    \x27tooltip\x27  => \x27mautic.page.config.form.anonymize_ip.tooltip\x27,
                    \x27onchange\x27 => \x27Mautic.showAnonymizeWarningMessage(this)\x27,
                ],
            ]
        );

        \$builder->add(
            \x27track_contact_by_ip\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.page.config.form.track_contact_by_ip\x27,
                \x27data\x27  => isset(\$options[\x27data\x27][\x27track_contact_by_ip\x27]) && (bool) \$options[\x27data\x27][\x27track_contact_by_ip\x27],
                \x27attr\x27  => [
                    \x27tooltip\x27        => \x27mautic.page.config.form.track_contact_by_ip.tooltip\x27,
                    \x27data-enable-on\x27 => \x27{\"config_trackingconfig_anonymize_ip_0\":\"checked\"}\x27,
                ],
            ]
        );

        \$builder->add(
            \x27do_not_track_404_anonymous\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.page.config.form.do_not_track_404_anonymous\x27,
                \x27data\x27  => isset(\$options[\x27data\x27][\x27do_not_track_404_anonymous\x27]) && (bool) \$options[\x27data\x27][\x27do_not_track_404_anonymous\x27],
                \x27attr\x27  => [
                    \x27tooltip\x27      => \x27mautic.page.config.form.do_not_track_404_anonymous.tooltip\x27,
                ],
            ]
        );

        \$builder->add(
            \x27append_segment_id_tracking_url\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.page.config.form.append_segment_id_tracking_url\x27,
                \x27data\x27  => isset(\$options[\x27data\x27][\x27append_segment_id_tracking_url\x27]) && (bool) \$options[\x27data\x27][\x27append_segment_id_tracking_url\x27],
                \x27attr\x27  => [
                    \x27tooltip\x27 => \x27mautic.page.config.form.append_segment_id_tracking_url.tooltip\x27,
                ],
            ]
        );

        \$builder->add(
            \x27facebook_pixel_id\x27,
            TextType::class,
            [
                \x27label\x27 => \x27mautic.page.config.form.facebook.pixel.id\x27,
                \x27attr\x27  => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27facebook_pixel_trackingpage_enabled\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.page.config.form.tracking.trackingpage.enabled\x27,
                \x27data\x27  => isset(\$options[\x27data\x27][\x27facebook_pixel_trackingpage_enabled\x27]) && (bool) \$options[\x27data\x27][\x27facebook_pixel_trackingpage_enabled\x27],
            ]
        );

        \$builder->add(
            \x27facebook_pixel_landingpage_enabled\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.page.config.form.tracking.landingpage.enabled\x27,
                \x27data\x27  => isset(\$options[\x27data\x27][\x27facebook_pixel_landingpage_enabled\x27]) && (bool) \$options[\x27data\x27][\x27facebook_pixel_landingpage_enabled\x27],
            ]
        );

        \$builder->add(
            \x27google_analytics_id\x27,
            TextType::class,
            [
                \x27label\x27 => \x27mautic.page.config.form.google.analytics.id\x27,
                \x27attr\x27  => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27google_analytics_trackingpage_enabled\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.page.config.form.tracking.trackingpage.enabled\x27,
                \x27data\x27  => isset(\$options[\x27data\x27][\x27google_analytics_trackingpage_enabled\x27]) && (bool) \$options[\x27data\x27][\x27google_analytics_trackingpage_enabled\x27],
            ]
        );

        \$builder->add(
            \x27google_analytics_landingpage_enabled\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.page.config.form.tracking.landingpage.enabled\x27,
                \x27data\x27  => isset(\$options[\x27data\x27][\x27google_analytics_landingpage_enabled\x27]) && (bool) \$options[\x27data\x27][\x27google_analytics_landingpage_enabled\x27],
            ]
        );

        \$builder->add(
            \x27google_analytics_anonymize_ip\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.page.config.form.tracking.anonymize.ip.enabled\x27,
                \x27data\x27  => isset(\$options[\x27data\x27][\x27google_analytics_anonymize_ip\x27]) && (bool) \$options[\x27data\x27][\x27google_analytics_anonymize_ip\x27],
                \x27attr\x27  => [
                    \x27tooltip\x27 => \x27mautic.page.config.form.tracking.anonymize.ip.enabled.tooltip\x27,
                ],
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27trackingconfig\x27;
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
        return "@bundles/PageBundle/Form/Type/ConfigTrackingPageType.php";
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
        return new Source("", "@bundles/PageBundle/Form/Type/ConfigTrackingPageType.php", "/var/www/html/mautic/app/bundles/PageBundle/Form/Type/ConfigTrackingPageType.php");
    }
}
