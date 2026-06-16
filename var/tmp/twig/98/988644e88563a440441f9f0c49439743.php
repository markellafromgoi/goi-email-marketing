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

/* @bundles/NotificationBundle/Integration/OneSignalIntegration.php */
class __TwigTemplate_3bd2b9daf803321f7a66246b0f93175a extends Template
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

namespace Mautic\\NotificationBundle\\Integration;

use Mautic\\PluginBundle\\Integration\\AbstractIntegration;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\Form;
use Symfony\\Component\\Form\\FormBuilder;

class OneSignalIntegration extends AbstractIntegration
{
    protected bool \$coreIntegration = true;

    public function getName(): string
    {
        return \x27OneSignal\x27;
    }

    public function getIcon(): string
    {
        return \x27app/bundles/NotificationBundle/Assets/img/OneSignal.png\x27;
    }

    public function getSupportedFeatures(): array
    {
        return [
            \x27mobile\x27,
            \x27landing_page_enabled\x27,
            \x27welcome_notification_enabled\x27,
            \x27tracking_page_enabled\x27,
        ];
    }

    public function getSupportedFeatureTooltips(): array
    {
        return [
            \x27landing_page_enabled\x27  => \x27mautic.integration.form.features.landing_page_enabled.tooltip\x27,
            \x27tracking_page_enabled\x27 => \x27mautic.integration.form.features.tracking_page_enabled.tooltip\x27,
        ];
    }

    /**
     * @return array<string, string>
     */
    public function getRequiredKeyFields(): array
    {
        return [
            \x27app_id\x27        => \x27mautic.notification.config.form.notification.app_id\x27,
            \x27safari_web_id\x27 => \x27mautic.notification.config.form.notification.safari_web_id\x27,
            \x27rest_api_key\x27  => \x27mautic.notification.config.form.notification.rest_api_key\x27,
            \x27gcm_sender_id\x27 => \x27mautic.notification.config.form.notification.gcm_sender_id\x27,
        ];
    }

    public function getAuthenticationType(): string
    {
        return \x27none\x27;
    }

    /**
     * @param Form|FormBuilder \$builder
     * @param array            \$data
     * @param string           \$formArea
     */
    public function appendToForm(&\$builder, \$data, \$formArea): void
    {
        if (\x27features\x27 == \$formArea) {
            \$builder->add(
                \x27subdomain_name\x27,
                TextType::class,
                [
                    \x27label\x27    => \x27mautic.notification.form.subdomain_name.label\x27,
                    \x27required\x27 => false,
                    \x27attr\x27     => [
                        \x27class\x27 => \x27form-control\x27,
                    ],
                ]
            );

            \$builder->add(
                \x27platforms\x27,
                ChoiceType::class,
                [
                    \x27choices\x27 => [
                        \x27mautic.integration.form.platforms.ios\x27     => \x27ios\x27,
                        \x27mautic.integration.form.platforms.android\x27 => \x27android\x27,
                    ],
                    \x27attr\x27              => [
                        \x27tooltip\x27      => \x27mautic.integration.form.platforms.tooltip\x27,
                        \x27data-show-on\x27 => \x27{\"integration_details_supportedFeatures_0\":\"checked\"}\x27,
                    ],
                    \x27expanded\x27    => true,
                    \x27multiple\x27    => true,
                    \x27label\x27       => \x27mautic.integration.form.platforms\x27,
                    \x27placeholder\x27 => false,
                    \x27required\x27    => false,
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
        return "@bundles/NotificationBundle/Integration/OneSignalIntegration.php";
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
        return new Source("", "@bundles/NotificationBundle/Integration/OneSignalIntegration.php", "/var/www/html/mautic/app/bundles/NotificationBundle/Integration/OneSignalIntegration.php");
    }
}
