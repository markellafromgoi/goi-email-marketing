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

/* @bundles/IntegrationsBundle/Form/Type/IntegrationSyncSettingsObjectFieldType.php */
class __TwigTemplate_094045b7aa0a1950f7b11ea64cb45b57 extends Template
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

use Mautic\\IntegrationsBundle\\Exception\\InvalidFormOptionException;
use Mautic\\IntegrationsBundle\\Mapping\\MappedFieldInfoInterface;
use Mautic\\IntegrationsBundle\\Sync\\DAO\\Mapping\\ObjectMappingDAO;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
class IntegrationSyncSettingsObjectFieldType extends AbstractType
{
    /**
     * @throws InvalidFormOptionException
     */
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$field = \$options[\x27field\x27];
        if (!\$field instanceof MappedFieldInfoInterface) {
            throw new InvalidFormOptionException(\x27field must contain an instance of MappedFieldInfoInterface\x27);
        }

        \$builder->add(
            \x27mappedField\x27,
            ChoiceType::class,
            [
                \x27label\x27          => false,
                \x27choices\x27        => array_flip(\$options[\x27mauticFields\x27]),
                \x27required\x27       => \$field->showAsRequired(),
                \x27placeholder\x27    => \x27\x27,
                \x27error_bubbling\x27 => false,
                \x27attr\x27           => [
                    \x27class\x27            => \x27form-control integration-mapped-field\x27,
                    \x27data-placeholder\x27 => \$options[\x27placeholder\x27],
                    \x27data-object\x27      => \$options[\x27object\x27],
                    \x27data-integration\x27 => \$options[\x27integration\x27],
                    \x27data-field\x27       => \$field->getName(),
                ],
            ]
        );

        \$choices = [];
        if (\$field->isBidirectionalSyncEnabled()) {
            \$choices[\x27mautic.integration.sync_direction_bidirectional\x27] = ObjectMappingDAO::SYNC_BIDIRECTIONALLY;
        }
        if (\$field->isToIntegrationSyncEnabled()) {
            \$choices[\x27mautic.integration.sync_direction_integration\x27] = ObjectMappingDAO::SYNC_TO_INTEGRATION;
        }
        if (\$field->isToMauticSyncEnabled()) {
            \$choices[\x27mautic.integration.sync_direction_mautic\x27] = ObjectMappingDAO::SYNC_TO_MAUTIC;
        }

        if (empty(\$choices)) {
            throw new InvalidFormOptionException(\x27field \"\x27.\$field->getName().\x27\" must allow at least 1 direction for sync\x27);
        }

        \$defaultChoice = \$choices[array_key_first(\$choices)];

        \$builder->add(
            \x27syncDirection\x27,
            ChoiceType::class,
            [
                \x27choices\x27    => \$choices,
                \x27label\x27      => false,
                \x27empty_data\x27 => \$defaultChoice,
                \x27attr\x27       => [
                    \x27class\x27            => \x27integration-sync-direction\x27,
                    \x27data-object\x27      => \$options[\x27object\x27],
                    \x27data-integration\x27 => \$options[\x27integration\x27],
                    \x27data-field\x27       => \$field->getName(),
                ],
            ]
        );
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setRequired(
            [
                \x27mauticFields\x27,
                \x27placeholder\x27,
                \x27integration\x27,
                \x27object\x27,
                \x27field\x27,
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
        return "@bundles/IntegrationsBundle/Form/Type/IntegrationSyncSettingsObjectFieldType.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Form/Type/IntegrationSyncSettingsObjectFieldType.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Form/Type/IntegrationSyncSettingsObjectFieldType.php");
    }
}
