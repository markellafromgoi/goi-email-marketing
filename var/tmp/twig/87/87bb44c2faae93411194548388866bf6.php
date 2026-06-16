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

/* @bundles/NotificationBundle/Form/Type/MobileNotificationListType.php */
class __TwigTemplate_28239e9e6302f689026dcb60347d1e2e extends Template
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

use Mautic\\CoreBundle\\Form\\Type\\EntityLookupType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\OptionsResolver\\Options;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<array<mixed>>
 */
class MobileNotificationListType extends AbstractType
{
    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27modal_route\x27         => \x27mautic_mobile_notification_action\x27,
                \x27modal_header\x27        => \x27mautic.notification.mobile.header.new\x27,
                \x27model\x27               => \x27notification\x27,
                \x27model_lookup_method\x27 => \x27getLookupResults\x27,
                \x27lookup_arguments\x27    => fn (Options \$options): array => [
                    \x27type\x27    => \x27mobile_notification\x27,
                    \x27filter\x27  => \x27\$data\x27,
                    \x27limit\x27   => 0,
                    \x27start\x27   => 0,
                    \x27options\x27 => [
                        \x27notification_type\x27 => \$options[\x27notification_type\x27],
                        \x27top_level\x27         => \$options[\x27top_level\x27],
                        \x27ignore_ids\x27        => \$options[\x27ignore_ids\x27],
                    ],
                ],
                \x27ajax_lookup_action\x27 => function (Options \$options): string {
                    \$query = [
                        \x27notification_type\x27 => \$options[\x27notification_type\x27],
                        \x27top_level\x27         => \$options[\x27top_level\x27],
                        \x27ignore_ids\x27        => \$options[\x27ignore_ids\x27],
                    ];

                    return \x27notification:getLookupChoiceList&\x27.http_build_query(\$query);
                },
                \x27expanded\x27          => false,
                \x27multiple\x27          => true,
                \x27required\x27          => false,
                \x27notification_type\x27 => \x27template\x27,
                \x27top_level\x27         => \x27translation\x27,
                \x27ignore_ids\x27        => [],
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27mobilenotification_list\x27;
    }

    public function getParent(): ?string
    {
        return EntityLookupType::class;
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
        return "@bundles/NotificationBundle/Form/Type/MobileNotificationListType.php";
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
        return new Source("", "@bundles/NotificationBundle/Form/Type/MobileNotificationListType.php", "/var/www/html/mautic/app/bundles/NotificationBundle/Form/Type/MobileNotificationListType.php");
    }
}
