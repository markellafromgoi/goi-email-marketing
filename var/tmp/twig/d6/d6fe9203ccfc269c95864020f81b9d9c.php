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

/* @bundles/IntegrationsBundle/Form/Type/IntegrationConfigType.php */
class __TwigTemplate_e7a224c6e0470172df661d6c8bbf8acc extends Template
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

declare(strict_types=1);

namespace Mautic\\IntegrationsBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\IntegrationsBundle\\Exception\\IntegrationNotFoundException;
use Mautic\\IntegrationsBundle\\Helper\\ConfigIntegrationsHelper;
use Mautic\\IntegrationsBundle\\Integration\\Interfaces\\ConfigFormAuthInterface;
use Mautic\\IntegrationsBundle\\Integration\\Interfaces\\ConfigFormFeaturesInterface;
use Mautic\\PluginBundle\\Entity\\Integration;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<Integration>
 */
class IntegrationConfigType extends AbstractType
{
    public function __construct(
        private ConfigIntegrationsHelper \$integrationsHelper,
    ) {
    }

    /**
     * @throws IntegrationNotFoundException
     */
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$integrationObject = \$this->integrationsHelper->getIntegration(\$options[\x27integration\x27]);

        // isPublished
        \$builder->add(
            \x27isPublished\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27      => \x27mautic.integration.enabled\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            ]
        );

        // apiKeys
        if (\$integrationObject instanceof ConfigFormAuthInterface) {
            \$builder->add(
                \x27apiKeys\x27,
                \$integrationObject->getAuthConfigFormName(),
                [
                    \x27label\x27       => false,
                    \x27integration\x27 => \$integrationObject,
                ]
            );
        }

        // supportedFeatures
        if (\$integrationObject instanceof ConfigFormFeaturesInterface) {
            // @todo add tooltip support
            \$builder->add(
                \x27supportedFeatures\x27,
                ChoiceType::class,
                [
                    \x27label\x27      => \x27mautic.integration.features\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27choices\x27    => array_flip(\$integrationObject->getSupportedFeatures()),
                    \x27expanded\x27   => true,
                    \x27multiple\x27   => true,
                    \x27required\x27   => false,
                ]
            );
        }

        // featureSettings
        \$builder->add(
            \x27featureSettings\x27,
            IntegrationFeatureSettingsType::class,
            [
                \x27label\x27             => false,
                \x27integrationObject\x27 => \$integrationObject,
            ]
        );

        \$builder->add(\x27buttons\x27, FormButtonsType::class);

        \$builder->setAction(\$options[\x27action\x27]);
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setRequired(
            [
                \x27integration\x27,
            ]
        );

        \$resolver->setDefined(
            [
                \x27data_class\x27  => Integration::class,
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
        return "@bundles/IntegrationsBundle/Form/Type/IntegrationConfigType.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Form/Type/IntegrationConfigType.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Form/Type/IntegrationConfigType.php");
    }
}
