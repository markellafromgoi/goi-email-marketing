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

/* @bundles/IntegrationsBundle/Form/Type/IntegrationSyncSettingsType.php */
class __TwigTemplate_db26f3644f36aac1f457d1feab6d16e4 extends Template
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

use Mautic\\IntegrationsBundle\\Exception\\IntegrationNotFoundException;
use Mautic\\IntegrationsBundle\\Integration\\Interfaces\\ConfigFormSyncInterface;
use Mautic\\IntegrationsBundle\\Integration\\Interfaces\\IntegrationInterface;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
class IntegrationSyncSettingsType extends AbstractType
{
    /**
     * @throws IntegrationNotFoundException
     */
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$integrationObject = \$options[\x27integrationObject\x27];
        if (!\$integrationObject instanceof IntegrationInterface || !\$integrationObject instanceof ConfigFormSyncInterface) {
            throw new IntegrationNotFoundException(\"{\$options[\x27integrationObject\x27]} is not recognized\");
        }

        // Build field mapping
        \$objects = \$integrationObject->getSyncConfigObjects();

        \$builder->add(
            \x27objects\x27,
            ChoiceType::class,
            [
                \x27choices\x27     => array_flip(\$objects),
                \x27expanded\x27    => true,
                \x27multiple\x27    => true,
                \x27label\x27       => \x27mautic.integration.sync_objects\x27,
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27placeholder\x27 => [],
                \x27required\x27    => false,
            ]
        );

        // @todo
        /*
        \$builder->add(
            \x27updateBlanks\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27       => \x27mautic.integration.sync.update_blanks\x27,
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27placeholder\x27 => false,
                \x27required\x27    => false,
                \x27data\x27        => !empty(\$options[\x27data\x27][\x27updateBlanks\x27])
            ]
        );
        */

        \$builder->add(
            \x27fieldMappings\x27,
            IntegrationSyncSettingsFieldMappingsType::class,
            [
                \x27label\x27             => false,
                \x27integrationObject\x27 => \$integrationObject,
                \x27objects\x27           => \$objects,
            ]
        );

        if (\$customSettings = \$integrationObject->getSyncConfigFormName()) {
            \$builder->add(
                \x27integration\x27,
                \$customSettings,
                [
                    \x27label\x27 => false,
                ]
            );
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setRequired(
            [
                \x27integrationObject\x27,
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
        return "@bundles/IntegrationsBundle/Form/Type/IntegrationSyncSettingsType.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Form/Type/IntegrationSyncSettingsType.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Form/Type/IntegrationSyncSettingsType.php");
    }
}
