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

/* @bundles/IntegrationsBundle/Helper/FieldValidationHelper.php */
class __TwigTemplate_2505188885234f621a660f044358e8f7 extends Template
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

namespace Mautic\\IntegrationsBundle\\Helper;

use Mautic\\IntegrationsBundle\\Integration\\Interfaces\\ConfigFormFeaturesInterface;
use Mautic\\IntegrationsBundle\\Integration\\Interfaces\\ConfigFormSyncInterface;
use Mautic\\IntegrationsBundle\\Sync\\Exception\\ObjectNotFoundException;
use Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Helper\\FieldHelper;
use Symfony\\Component\\Form\\Form;
use Symfony\\Component\\Form\\FormError;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class FieldValidationHelper
{
    private ?ConfigFormSyncInterface \$integrationObject = null;

    public function __construct(
        private FieldHelper \$fieldHelper,
        private TranslatorInterface \$translator,
    ) {
    }

    /**
     * @param FormInterface<mixed> \$form
     */
    public function validateRequiredFields(FormInterface \$form, ConfigFormSyncInterface \$integrationObject, array \$fieldMappings): void
    {
        \$integrationConfiguration = \$integrationObject->getIntegrationConfiguration();
        if (!\$integrationConfiguration->getIsPublished()) {
            // Don\x27t bind form errors if the integration is not published
            return;
        }

        \$features = \$integrationConfiguration->getSupportedFeatures();
        if (!in_array(ConfigFormFeaturesInterface::FEATURE_SYNC, \$features)) {
            // Don\x27t bind form errors if sync is not enabled
            return;
        }

        \$this->integrationObject = \$integrationObject;

        \$settings = \$integrationConfiguration->getFeatureSettings();
        foreach (\$settings[\x27sync\x27][\x27objects\x27] as \$object) {
            \$objectFieldMappings = \$fieldMappings[\$object] ?? [];
            \$fieldMappingForm    = \$form[\x27featureSettings\x27][\x27sync\x27][\x27fieldMappings\x27][\$object];

            try {
                \$missingFields = \$this->findMissingIntegrationRequiredFieldMappings(\$object, \$objectFieldMappings);
                \$this->validateIntegrationRequiredFields(\$fieldMappingForm, \$missingFields);

                \$this->validateMauticRequiredFields(\$fieldMappingForm, \$object, \$objectFieldMappings);
            } catch (\\Throwable \$exception) {
                \$fieldMappingForm->addError(new FormError(\$exception->getMessage()));
            }
        }
    }

    private function validateIntegrationRequiredFields(FormInterface \$fieldMappingsForm, array \$missingFields): void
    {
        \$hasMissingFields  = false;
        \$errorsOnGivenPage = false;

        if (!empty(\$missingFields)) {
            \$hasMissingFields = true;
        }

        foreach (\$missingFields as \$field) {
            if (!isset(\$fieldMappingsForm[\$field])) {
                continue;
            }

            \$errorsOnGivenPage = true;

            /** @var FormInterface \$formField */
            \$formField = \$fieldMappingsForm[\$field][\x27mappedField\x27];
            \$formField->addError(
                new FormError(
                    \$this->translator->trans(\x27mautic.core.value.required\x27, [], \x27validators\x27)
                )
            );
        }

        if (!\$errorsOnGivenPage && \$hasMissingFields) {
            // A hidden page has required fields that are missing so we have to tell the form there is an error
            \$fieldMappingsForm->addError(
                new FormError(
                    \$this->translator->trans(\x27mautic.core.value.required\x27, [], \x27validators\x27)
                )
            );
        }
    }

    private function findMissingIntegrationRequiredFieldMappings(string \$object, array \$mappedFields): array
    {
        \$requiredFields = \$this->integrationObject->getRequiredFieldsForMapping(\$object);

        \$missingFields = [];
        foreach (\$requiredFields as \$field => \$fieldObject) {
            if (empty(\$mappedFields[\$field][\x27mappedField\x27])) {
                \$missingFields[] = \$field;
            }
        }

        return \$missingFields;
    }

    /**
     * @throws ObjectNotFoundException
     */
    private function validateMauticRequiredFields(FormInterface \$fieldMappingsForm, string \$object, array \$objectFieldMappings): void
    {
        \$missingFields = \$this->findMissingInternalRequiredFieldMappings(\$object, \$objectFieldMappings);
        if (empty(\$missingFields)) {
            return;
        }

        \$fieldMappingsForm->addError(
            new FormError(
                \$this->translator->trans(
                    \x27mautic.integration.sync.missing_mautic_field_mappings\x27,
                    [
                        \x27%fields%\x27 => implode(\x27, \x27, \$missingFields),
                    ],
                    \x27validators\x27
                )
            )
        );
    }

    /**
     * @throws ObjectNotFoundException
     */
    private function findMissingInternalRequiredFieldMappings(string \$object, array \$objectFieldMappings): array
    {
        \$mappedObjects = \$this->integrationObject->getSyncMappedObjects();

        if (!isset(\$mappedObjects[\$object])) {
            throw new ObjectNotFoundException(\$object);
        }

        // Get Mautic mapped fields
        \$mauticMappedFields = [];
        foreach (\$objectFieldMappings as \$mapping) {
            if (empty(\$mapping[\x27mappedField\x27])) {
                continue;
            }

            \$mauticMappedFields[\$mapping[\x27mappedField\x27]] = true;
        }

        \$requiredFields = \$this->fieldHelper->getRequiredFields(\$mappedObjects[\$object]);

        return array_diff_key(\$requiredFields, \$mauticMappedFields);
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
        return "@bundles/IntegrationsBundle/Helper/FieldValidationHelper.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Helper/FieldValidationHelper.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Helper/FieldValidationHelper.php");
    }
}
