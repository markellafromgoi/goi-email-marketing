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

/* @bundles/PluginBundle/Form/Type/DetailsType.php */
class __TwigTemplate_3160b9e700729bc31f45ecfe72f477e7 extends Template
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

namespace Mautic\\PluginBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Form\\Type\\StandAloneButtonType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\PluginBundle\\Entity\\Integration;
use Mautic\\PluginBundle\\Form\\Constraint\\CanPublish;
use Mautic\\PluginBundle\\Integration\\AbstractIntegration;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<Integration>
 */
class DetailsType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(\x27isPublished\x27, YesNoButtonGroupType::class, [
            \x27constraints\x27 => [
                new CanPublish(\$options[\x27integration\x27] ?? \x27\x27),
            ],
        ]);

        /** @var AbstractIntegration \$integrationObject */
        \$integrationObject = \$options[\x27integration_object\x27];
        /** @var Integration \$integration */
        \$integration   = \$options[\x27data\x27];
        \$formSettings  = \$integrationObject->getFormDisplaySettings();
        \$decryptedKeys = \$integrationObject->decryptApiKeys(\$integration->getApiKeys());
        \$keys          = \$integrationObject->getRequiredKeyFields();

        if (!empty(\$formSettings[\x27hide_keys\x27])) {
            foreach (\$formSettings[\x27hide_keys\x27] as \$key) {
                unset(\$keys[\$key]);
            }
        }

        \$builder->add(
            \x27apiKeys\x27,
            KeysType::class,
            [
                \x27label\x27              => false,
                \x27integration_keys\x27   => \$keys,
                \x27data\x27               => \$decryptedKeys,
                \x27integration_object\x27 => \$integrationObject,
            ]
        );

        \$builder->addEventListener(
            FormEvents::PRE_SUBMIT,
            function (FormEvent \$event) use (\$keys, \$decryptedKeys, \$options): void {
                \$data = \$event->getData();
                \$form = \$event->getForm();

                \$form->add(
                    \x27apiKeys\x27,
                    KeysType::class,
                    [
                        \x27label\x27              => false,
                        \x27integration_keys\x27   => \$keys,
                        \x27data\x27               => \$decryptedKeys,
                        \x27integration_object\x27 => \$options[\x27integration_object\x27],
                        \x27is_published\x27       => (int) \$data[\x27isPublished\x27],
                    ]
                );
            }
        );

        if (!empty(\$formSettings[\x27requires_authorization\x27])) {
            \$label = (\$integrationObject->isAuthorized()) ? \x27reauthorize\x27 : \x27authorize\x27;

            \$builder->add(
                \x27authButton\x27,
                StandAloneButtonType::class,
                [
                    \x27attr\x27     => [
                        \x27class\x27   => \x27btn btn-success btn-lg\x27,
                        \x27onclick\x27 => \x27Mautic.initiateIntegrationAuthorization()\x27,
                        \x27icon\x27    => \x27ri-key-2-line\x27,
                    ],
                    \x27label\x27    => \x27mautic.integration.form.\x27.\$label,
                    \x27disabled\x27 => false,
                ]
            );
        }

        \$features = \$integrationObject->getSupportedFeatures();
        \$tooltips = \$integrationObject->getSupportedFeatureTooltips();
        if (!empty(\$features)) {
            // Check to see if the integration is a new entry and thus not configured
            \$configured      = null !== \$integration->getId();
            \$enabledFeatures = \$integration->getSupportedFeatures();
            \$data            = (\$configured) ? \$enabledFeatures : \$features;

            \$choices = [];
            foreach (\$features as \$f) {
                \$choices[\x27mautic.integration.form.feature.\x27.\$f] = \$f;
            }

            \$builder->add(
                \x27supportedFeatures\x27,
                ChoiceType::class,
                [
                    \x27choices\x27     => \$choices,
                    \x27expanded\x27    => true,
                    \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                    \x27multiple\x27    => true,
                    \x27label\x27       => \x27mautic.integration.form.features\x27,
                    \x27required\x27    => false,
                    \x27data\x27        => \$data,
                    \x27choice_attr\x27 => function (\$val) use (\$tooltips): array {
                        if (array_key_exists(\$val, \$tooltips)) {
                            return [
                                \x27data-toggle\x27 => \x27tooltip\x27,
                                \x27title\x27       => \$tooltips[\$val],
                            ];
                        }

                        return [];
                    },
                ]
            );
        }

        \$builder->add(
            \x27featureSettings\x27,
            FeatureSettingsType::class,
            [
                \x27label\x27              => \x27mautic.integration.form.feature.settings\x27,
                \x27required\x27           => true,
                \x27data\x27               => \$integration->getFeatureSettings(),
                \x27label_attr\x27         => [\x27class\x27 => \x27control-label\x27],
                \x27integration\x27        => \$options[\x27integration\x27],
                \x27integration_object\x27 => \$integrationObject,
                \x27lead_fields\x27        => \$options[\x27lead_fields\x27],
                \x27company_fields\x27     => \$options[\x27company_fields\x27],
            ]
        );

        \$builder->add(\x27name\x27, HiddenType::class, [\x27data\x27 => \$options[\x27integration\x27]]);

        \$builder->add(\x27in_auth\x27, HiddenType::class, [\x27mapped\x27 => false]);

        \$builder->add(\x27buttons\x27, FormButtonsType::class);

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }

        \$integrationObject->modifyForm(\$builder, \$options);
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27data_class\x27 => Integration::class,
            ]
        );

        \$resolver->setRequired([\x27integration\x27, \x27integration_object\x27, \x27lead_fields\x27, \x27company_fields\x27]);
        \$resolver->setAllowedTypes(\x27integration_object\x27, [AbstractIntegration::class]);
    }

    public function getBlockPrefix(): string
    {
        return \x27integration_details\x27;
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
        return "@bundles/PluginBundle/Form/Type/DetailsType.php";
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
        return new Source("", "@bundles/PluginBundle/Form/Type/DetailsType.php", "/var/www/html/mautic/app/bundles/PluginBundle/Form/Type/DetailsType.php");
    }
}
