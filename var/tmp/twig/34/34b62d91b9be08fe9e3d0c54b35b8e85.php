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

/* @bundles/NotificationBundle/Form/Type/MobileNotificationDetailsType.php */
class __TwigTemplate_e9342c4c7795190788dcf36bb54ea3db extends Template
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

namespace Mautic\\NotificationBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\Type\\ButtonGroupType;
use Mautic\\CoreBundle\\Form\\Type\\SortableListType;
use Mautic\\PluginBundle\\Helper\\IntegrationHelper;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\CheckboxType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\FileType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\IntegerType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<array<mixed>>
 */
class MobileNotificationDetailsType extends AbstractType
{
    public function __construct(
        protected IntegrationHelper \$integrationHelper,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$integration = \$this->integrationHelper->getIntegrationObject(\x27OneSignal\x27);
        \$settings    = \$integration->getIntegrationSettings()->getFeatureSettings();

        \$builder->add(
            \x27additional_data\x27,
            SortableListType::class,
            [
                \x27required\x27        => false,
                \x27label\x27           => \x27mautic.notification.tab.data\x27,
                \x27option_required\x27 => false,
                \x27with_labels\x27     => true,
            ]
        );

        if (!isset(\$settings[\x27platforms\x27])) {
            return;
        }

        if (in_array(\x27ios\x27, \$settings[\x27platforms\x27], true)) {
            \$builder->add(
                \x27ios_subtitle\x27,
                TextType::class,
                [
                    \x27label\x27 => \x27mautic.notification.form.mobile.ios_subtitle\x27,
                    \x27attr\x27  => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.notification.form.mobile.ios_subtitle.tooltip\x27,
                    ],
                    \x27required\x27 => false,
                ]
            );
            \$builder->add(
                \x27ios_sound\x27,
                TextType::class,
                [
                    \x27label\x27 => \x27mautic.notification.form.mobile.ios_sound\x27,
                    \x27attr\x27  => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.notification.form.mobile.ios_sound.tooltip\x27,
                    ],
                    \x27required\x27 => false,
                ]
            );

            \$builder->add(
                \x27ios_badges\x27,
                ButtonGroupType::class,
                [
                    \x27choices\x27 => [
                        \x27mautic.notification.form.mobile.ios_badges.set\x27       => \x27SetTo\x27,
                        \x27mautic.notification.form.mobile.ios_badges.increment\x27 => \x27Increase\x27,
                    ],
                    \x27attr\x27              => [
                        \x27tooltip\x27 => \x27mautic.notification.form.mobile.ios_badges.tooltip\x27,
                    ],
                    \x27label\x27       => \x27mautic.notification.form.mobile.ios_badges\x27,
                    \x27empty_data\x27  => \x27None\x27,
                    \x27required\x27    => false,
                    \x27placeholder\x27 => \x27mautic.notification.form.mobile.ios_badges.placeholder\x27,
                    \x27expanded\x27    => true,
                    \x27multiple\x27    => false,
                ]
            );

            \$builder->add(
                \x27ios_badgeCount\x27,
                IntegerType::class,
                [
                    \x27label\x27 => \x27mautic.notification.form.mobile.ios_badgecount\x27,
                    \x27attr\x27  => [
                        \x27class\x27        => \x27form-control\x27,
                        \x27tooltip\x27      => \x27mautic.notification.form.mobile.ios_badgecount.tooltip\x27,
                        \x27data-show-on\x27 => \x27{\"mobile_notification_mobileSettings_ios_badges_placeholder\":\"\"}\x27,
                    ],
                    \x27required\x27 => false,
                ]
            );

            \$builder->add(
                \x27ios_contentAvailable\x27,
                CheckboxType::class,
                [
                    \x27label\x27 => \x27mautic.notification.form.mobile.ios_contentavailable\x27,
                    \x27attr\x27  => [
                        \x27tooltip\x27 => \x27mautic.notification.form.mobile.ios_contentavailable.tooltip\x27,
                    ],
                    \x27required\x27 => false,
                ]
            );

            \$builder->add(
                \x27ios_media\x27,
                FileType::class,
                [
                    \x27label\x27 => \x27mautic.notification.form.mobile.ios_media\x27,
                    \x27attr\x27  => [
                        \x27tooltip\x27 => \x27mautic.notification.form.mobile.ios_media.tooltip\x27,
                    ],
                    \x27required\x27 => false,
                ]
            );

            \$builder->add(
                \x27ios_mutableContent\x27,
                CheckboxType::class,
                [
                    \x27label\x27 => \x27mautic.notification.form.mobile.ios_mutablecontent\x27,
                    \x27attr\x27  => [
                        \x27tooltip\x27 => \x27mautic.notification.form.mobile.mutablecontent.tooltip\x27,
                    ],
                    \x27required\x27 => false,
                ]
            );
        }

        if (in_array(\x27android\x27, \$settings[\x27platforms\x27], true)) {
            \$builder->add(
                \x27android_sound\x27,
                TextType::class,
                [
                    \x27label\x27 => \x27mautic.notification.form.mobile.android_sound\x27,
                    \x27attr\x27  => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.notification.form.mobile.android_sound.tooltip\x27,
                    ],
                    \x27required\x27 => false,
                ]
            );

            \$builder->add(
                \x27android_small_icon\x27,
                TextType::class,
                [
                    \x27label\x27 => \x27mautic.notification.form.mobile.android_small_icon\x27,
                    \x27attr\x27  => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.notification.form.mobile.android_small_icon.tooltip\x27,
                    ],
                    \x27required\x27 => false,
                ]
            );

            \$builder->add(
                \x27android_large_icon\x27,
                TextType::class,
                [
                    \x27label\x27 => \x27mautic.notification.form.mobile.android_large_icon\x27,
                    \x27attr\x27  => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.notification.form.mobile.android_large_icon.tooltip\x27,
                    ],
                    \x27required\x27 => false,
                ]
            );

            \$builder->add(
                \x27android_big_picture\x27,
                TextType::class,
                [
                    \x27label\x27 => \x27mautic.notification.form.mobile.android_big_picture\x27,
                    \x27attr\x27  => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.notification.form.mobile.android_big_picture.tooltip\x27,
                    ],
                    \x27required\x27 => false,
                ]
            );

            \$builder->add(
                \x27android_led_color\x27,
                TextType::class,
                [
                    \x27label\x27 => \x27mautic.notification.form.mobile.android_led_color\x27,
                    \x27attr\x27  => [
                        \x27class\x27       => \x27form-control\x27,
                        \x27tooltip\x27     => \x27mautic.notification.form.mobile.android_led_color.tooltip\x27,
                        \x27data-toggle\x27 => \x27color\x27,
                    ],
                    \x27required\x27 => false,
                ]
            );

            \$builder->add(
                \x27android_accent_color\x27,
                TextType::class,
                [
                    \x27label\x27 => \x27mautic.notification.form.mobile.android_accent_color\x27,
                    \x27attr\x27  => [
                        \x27class\x27       => \x27form-control\x27,
                        \x27tooltip\x27     => \x27mautic.notification.form.mobile.android_accent_color.tooltip\x27,
                        \x27data-toggle\x27 => \x27color\x27,
                    ],
                    \x27required\x27 => false,
                ]
            );

            \$builder->add(
                \x27android_group_key\x27,
                TextType::class,
                [
                    \x27label\x27 => \x27mautic.notification.form.mobile.android_group_key\x27,
                    \x27attr\x27  => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.notification.form.mobile.android_group_key.tooltip\x27,
                    ],
                    \x27required\x27 => false,
                ]
            );

            \$builder->add(
                \x27android_lockscreen_visibility\x27,
                ButtonGroupType::class,
                [
                    \x27choices\x27 => [
                        \x27mautic.notification.form.mobile.android_lockscreen_visibility.private\x27 => \x270\x27,
                        \x27mautic.notification.form.mobile.android_lockscreen_visibility.secret\x27  => \x27-1\x27,
                    ],
                    \x27attr\x27              => [
                        \x27tooltip\x27 => \x27mautic.notification.form.mobile.android_lockscreen_visibility.tooltip\x27,
                    ],
                    \x27label\x27       => \x27mautic.notification.form.mobile.android_lockscreen_visibility\x27,
                    \x27empty_data\x27  => \x271\x27,
                    \x27required\x27    => false,
                    \x27placeholder\x27 => \x27mautic.notification.form.mobile.android_lockscreen_visibility.placeholder\x27,
                    \x27expanded\x27    => true,
                    \x27multiple\x27    => false,
                ]
            );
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
        return "@bundles/NotificationBundle/Form/Type/MobileNotificationDetailsType.php";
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
        return new Source("", "@bundles/NotificationBundle/Form/Type/MobileNotificationDetailsType.php", "/var/www/html/mautic/app/bundles/NotificationBundle/Form/Type/MobileNotificationDetailsType.php");
    }
}
