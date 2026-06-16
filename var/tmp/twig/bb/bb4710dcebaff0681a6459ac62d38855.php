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

/* @bundles/PluginBundle/Form/Type/IntegrationsListType.php */
class __TwigTemplate_e9e3b46579feadfdae8bd0773daa9def extends Template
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

use Mautic\\PluginBundle\\Helper\\IntegrationHelper;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;

/**
 * @extends AbstractType<mixed>
 */
class IntegrationsListType extends AbstractType
{
    public function __construct(
        private IntegrationHelper \$integrationHelper,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$integrationObjects = \$this->integrationHelper->getIntegrationObjects(null, \$options[\x27supported_features\x27], true);
        \$integrations       = [\x27\x27 => \x27\x27];

        foreach (\$integrationObjects as \$object) {
            \$settings = \$object->getIntegrationSettings();

            if (\$settings->isPublished()) {
                \$pluginName = \$settings->getPlugin()->getName();
                if (!isset(\$integrations[\$pluginName])) {
                    \$integrations[\$pluginName] = [];
                }
                \$integrations[\$pluginName][\$object->getDisplayName()] = \$object->getName();
            }
        }

        \$builder->add(
            \x27integration\x27,
            ChoiceType::class,
            [
                \x27choices\x27    => \$integrations,
                \x27expanded\x27   => false,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27multiple\x27   => false,
                \x27label\x27      => \x27mautic.integration.integration\x27,
                \x27attr\x27       => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27tooltip\x27  => \x27mautic.integration.integration.tooltip\x27,
                    \x27onchange\x27 => \x27Mautic.getIntegrationConfig(this);\x27,
                ],
                \x27required\x27    => true,
                \x27constraints\x27 => [
                    new NotBlank(
                        [\x27message\x27 => \x27mautic.core.value.required\x27]
                    ),
                ],
            ]
        );

        \$formModifier = function (FormEvent \$event) use (\$integrationObjects): void {
            \$data            = \$event->getData();
            \$form            = \$event->getForm();
            \$statusChoices   = [];
            \$campaignChoices = [];

            if (!empty(\$data[\x27integration\x27])) {
                \$integrationObject = \$this->integrationHelper->getIntegrationObject(\$data[\x27integration\x27]);
                if (method_exists(\$integrationObject, \x27getCampaigns\x27)) {
                    \$campaigns = \$integrationObject->getCampaigns();

                    if (isset(\$campaigns[\x27records\x27]) && !empty(\$campaigns[\x27records\x27])) {
                        foreach (\$campaigns[\x27records\x27] as \$campaign) {
                            \$campaignChoices[\$campaign[\x27Id\x27]] = \$campaign[\x27Name\x27];
                        }
                    }
                }
                if (method_exists(\$integrationObject, \x27getCampaignMemberStatus\x27) && isset(\$data[\x27config\x27][\x27campaigns\x27])) {
                    \$campaignStatus = \$integrationObject->getCampaignMemberStatus(\$data[\x27config\x27][\x27campaigns\x27]);

                    if (isset(\$campaignStatus[\x27records\x27]) && !empty(\$campaignStatus[\x27records\x27])) {
                        foreach (\$campaignStatus[\x27records\x27] as \$campaignS) {
                            \$statusChoices[\$campaignS[\x27Label\x27]] = \$campaignS[\x27Label\x27];
                        }
                    }
                }
            }
            \$form->add(
                \x27config\x27,
                IntegrationConfigType::class,
                [
                    \x27label\x27 => false,
                    \x27attr\x27  => [
                        \x27class\x27 => \x27integration-config-container\x27,
                    ],
                    \x27integration\x27 => isset(\$data[\x27integration\x27], \$integrationObjects[\$data[\x27integration\x27]]) ? \$integrationObjects[\$data[\x27integration\x27]] : null,
                    \x27campaigns\x27   => \$campaignChoices,
                    \x27data\x27        => \$data[\x27config\x27] ?? [],
                ]
            );

            \$hideClass = (isset(\$data[\x27campaign_member_status\x27]) && !empty(\$data[\x27campaign_member_status\x27][\x27campaign_member_status\x27])) ? \x27\x27 : \x27 hide\x27;
            \$form->add(
                \x27campaign_member_status\x27,
                IntegrationCampaignsType::class,
                [
                    \x27label\x27 => false,
                    \x27attr\x27  => [
                        \x27class\x27 => \x27integration-campaigns-status\x27.\$hideClass,
                    ],
                    \x27campaignContactStatus\x27 => \$statusChoices,
                    \x27data\x27                  => \$data[\x27campaign_member_status\x27] ?? [],
                ]
            );
        };

        \$builder->addEventListener(FormEvents::PRE_SET_DATA, \$formModifier);

        \$builder->addEventListener(FormEvents::PRE_SUBMIT, \$formModifier);
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefined([\x27supported_features\x27]);
        \$resolver->setDefaults(
            [
                \x27supported_features\x27 => \x27push_lead\x27,
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27integration_list\x27;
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
        return "@bundles/PluginBundle/Form/Type/IntegrationsListType.php";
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
        return new Source("", "@bundles/PluginBundle/Form/Type/IntegrationsListType.php", "/var/www/html/mautic/app/bundles/PluginBundle/Form/Type/IntegrationsListType.php");
    }
}
