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

/* @bundles/IntegrationsBundle/Form/Type/IntegrationSyncSettingsObjectFieldMappingType.php */
class __TwigTemplate_3dab0f6b8808203d623e59402044bfc8 extends Template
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
use Mautic\\IntegrationsBundle\\Integration\\Interfaces\\ConfigFormSyncInterface;
use Mautic\\IntegrationsBundle\\Mapping\\MappedFieldInfoInterface;
use Mautic\\IntegrationsBundle\\Sync\\Exception\\ObjectNotFoundException;
use Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Helper\\FieldHelper;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<mixed>
 */
class IntegrationSyncSettingsObjectFieldMappingType extends AbstractType
{
    public function __construct(
        private TranslatorInterface \$translator,
        private FieldHelper \$fieldHelper,
    ) {
    }

    /**
     * @throws InvalidFormOptionException
     * @throws ObjectNotFoundException
     */
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$integrationFields = \$options[\x27integrationFields\x27];
        \$integrationObject = \$options[\x27integrationObject\x27];
        \\assert(\$integrationObject instanceof ConfigFormSyncInterface);

        \$objectName = \$options[\x27object\x27];
        foreach (\$integrationFields as \$fieldName => \$fieldInfo) {
            if (!\$fieldInfo instanceof MappedFieldInfoInterface) {
                throw new InvalidFormOptionException(\x27integrationFields must contain an instance of MappedFieldInfoInterface\x27);
            }

            \$attr = [
                \x27label\x27        => \$fieldInfo->getLabel(),
                \x27mauticFields\x27 => \$this->getMauticFields(\$integrationObject, \$objectName),
                \x27required\x27     => \$fieldInfo->showAsRequired(),
                \x27placeholder\x27  => \$this->translator->trans(\x27mautic.integration.sync_mautic_field\x27),
                \x27object\x27       => \$objectName,
                \x27integration\x27  => \$integrationObject->getName(),
                \x27field\x27        => \$fieldInfo,
            ];

            if (\$fieldInfo->hasTooltip()) {
                \$attr[\x27attr\x27] = [
                    \x27tooltip\x27 => \$fieldInfo->getTooltip(),
                    \x27class\x27   => \x27form-control\x27,
                ];
            }

            \$builder->add(
                \$fieldName,
                IntegrationSyncSettingsObjectFieldType::class,
                \$attr
            );
        }

        \$builder->add(
            \x27filter-keyword\x27,
            TextType::class,
            [
                \x27label\x27  => false,
                \x27mapped\x27 => false,
                \x27data\x27   => \$options[\x27keyword\x27],
                \x27attr\x27   => [
                    \x27class\x27            => \x27form-control integration-keyword-filter\x27,
                    \x27placeholder\x27      => \$this->translator->trans(\x27mautic.integration.sync_filter_fields\x27),
                    \x27data-object\x27      => \$objectName,
                    \x27data-integration\x27 => \$integrationObject->getName(),
                ],
            ]
        );

        \$builder->add(
            \x27filter-totalFieldCount\x27,
            HiddenType::class,
            [
                \x27label\x27  => false,
                \x27mapped\x27 => false,
                \x27data\x27   => \$options[\x27totalFieldCount\x27],
            ]
        );
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setRequired(
            [
                \x27integrationFields\x27,
                \x27page\x27,
                \x27keyword\x27,
                \x27totalFieldCount\x27,
                \x27object\x27,
                \x27integrationObject\x27,
            ]
        );
    }

    /**
     * @throws ObjectNotFoundException
     */
    private function getMauticFields(ConfigFormSyncInterface \$integrationObject, string \$objectName): array
    {
        \$mappedObjects = \$integrationObject->getSyncMappedObjects();
        if (!isset(\$mappedObjects[\$objectName])) {
            throw new ObjectNotFoundException(\$objectName);
        }

        \$mauticObject = \$mappedObjects[\$objectName];

        return \$this->fieldHelper->getSyncFields(\$mauticObject);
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
        return "@bundles/IntegrationsBundle/Form/Type/IntegrationSyncSettingsObjectFieldMappingType.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Form/Type/IntegrationSyncSettingsObjectFieldMappingType.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Form/Type/IntegrationSyncSettingsObjectFieldMappingType.php");
    }
}
