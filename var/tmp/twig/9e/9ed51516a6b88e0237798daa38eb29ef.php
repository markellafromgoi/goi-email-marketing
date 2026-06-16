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

/* @bundles/IntegrationsBundle/Sync/SyncDataExchange/Helper/FieldHelper.php */
class __TwigTemplate_922d75f31f8f992ff2cc5702df9b483f extends Template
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

namespace Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Helper;

use Mautic\\ChannelBundle\\Helper\\ChannelListHelper;
use Mautic\\IntegrationsBundle\\Event\\MauticSyncFieldsLoadEvent;
use Mautic\\IntegrationsBundle\\IntegrationEvents;
use Mautic\\IntegrationsBundle\\Sync\\DAO\\Sync\\Report\\FieldDAO;
use Mautic\\IntegrationsBundle\\Sync\\DAO\\Value\\EncodedValueDAO;
use Mautic\\IntegrationsBundle\\Sync\\DAO\\Value\\NormalizedValueDAO;
use Mautic\\IntegrationsBundle\\Sync\\Exception\\ObjectNotFoundException;
use Mautic\\IntegrationsBundle\\Sync\\Exception\\ObjectNotSupportedException;
use Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Internal\\Object\\Contact;
use Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Internal\\ObjectProvider;
use Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\MauticSyncDataExchange;
use Mautic\\IntegrationsBundle\\Sync\\VariableExpresser\\VariableExpresserHelperInterface;
use Mautic\\LeadBundle\\Field\\FieldsWithUniqueIdentifier;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class FieldHelper
{
    private array \$fieldList = [];

    private array \$requiredFieldList = [];

    private array \$syncFields = [];

    public function __construct(
        private FieldModel \$fieldModel,
        private FieldsWithUniqueIdentifier \$fieldWithUniqueIdentifier,
        private VariableExpresserHelperInterface \$variableExpresserHelper,
        private ChannelListHelper \$channelListHelper,
        private TranslatorInterface \$translator,
        private EventDispatcherInterface \$eventDispatcher,
        private ObjectProvider \$objectProvider,
    ) {
    }

    public function getFieldList(string \$object): array
    {
        if (!isset(\$this->fieldList[\$object])) {
            \$this->fieldList[\$object] = \$this->fieldModel->getFieldListWithProperties(\$object);
        }

        return \$this->fieldList[\$object];
    }

    public function getNormalizedFieldType(string \$type): string
    {
        return match (\$type) {
            \x27boolean\x27 => NormalizedValueDAO::BOOLEAN_TYPE,
            \x27date\x27, \x27datetime\x27, \x27time\x27 => NormalizedValueDAO::DATETIME_TYPE,
            \x27number\x27      => NormalizedValueDAO::FLOAT_TYPE,
            \x27select\x27      => NormalizedValueDAO::SELECT_TYPE,
            \x27multiselect\x27 => NormalizedValueDAO::MULTISELECT_TYPE,
            default       => NormalizedValueDAO::STRING_TYPE,
        };
    }

    /**
     * @throws ObjectNotSupportedException
     */
    public function getFieldObjectName(string \$objectName): string
    {
        try {
            return \$this->objectProvider->getObjectByName(\$objectName)->getEntityName();
        } catch (ObjectNotFoundException) {
            // Throwing different exception to keep BC.
            throw new ObjectNotSupportedException(MauticSyncDataExchange::NAME, \$objectName);
        }
    }

    public function getFieldChangeObject(array \$fieldChange): FieldDAO
    {
        \$changeTimestamp = new \\DateTimeImmutable(\$fieldChange[\x27modified_at\x27], new \\DateTimeZone(\x27UTC\x27));
        \$columnType      = \$fieldChange[\x27column_type\x27];
        \$columnValue     = \$fieldChange[\x27column_value\x27];
        \$newValue        = \$this->variableExpresserHelper->decodeVariable(new EncodedValueDAO(\$columnType, \$columnValue));

        \$reportFieldDAO = new FieldDAO(\$fieldChange[\x27column_name\x27], \$newValue);
        \$reportFieldDAO->setChangeDateTime(\$changeTimestamp);

        return \$reportFieldDAO;
    }

    public function getSyncFields(string \$objectName): array
    {
        if (isset(\$this->syncFields[\$objectName])) {
            return \$this->syncFields[\$objectName];
        }

        \$this->syncFields[\$objectName] = \$this->fieldModel->getFieldList(
            false,
            true,
            [
                \x27isPublished\x27 => true,
                \x27object\x27      => \$objectName,
            ]
        );

        // Dispatch event to add possibility to add field from some listener
        \$event                                     = new MauticSyncFieldsLoadEvent(\$objectName, \$this->syncFields[\$objectName]);
        \$event                                     = \$this->eventDispatcher->dispatch(\$event, IntegrationEvents::INTEGRATION_MAUTIC_SYNC_FIELDS_LOAD);
        \$this->syncFields[\$event->getObjectName()] = \$event->getFields();

        // Add ID as a read only field
        \$this->syncFields[\$objectName][\x27mautic_internal_id\x27] = \$this->translator->trans(\x27mautic.core.id\x27);

        if (Contact::NAME !== \$objectName) {
            uksort(\$this->syncFields[\$objectName], \x27strnatcmp\x27);

            return \$this->syncFields[\$objectName];
        }

        // Mautic contacts have \"pseudo\" fields such as channel do not contact, timeline, etc.
        \$channels = \$this->channelListHelper->getFeatureChannels([LeadModel::CHANNEL_FEATURE], true);
        foreach (\$channels as \$label => \$channel) {
            \$this->syncFields[\$objectName][\x27mautic_internal_dnc_\x27.\$channel] = \$this->translator->trans(\x27mautic.integration.sync.channel_dnc\x27, [\x27%channel%\x27 => \$label]);
        }

        // Add the timeline link
        \$this->syncFields[\$objectName][\x27mautic_internal_contact_timeline\x27] = \$this->translator->trans(\x27mautic.integration.sync.contact_timeline\x27);

        uksort(\$this->syncFields[\$objectName], \x27strnatcmp\x27);

        return \$this->syncFields[\$objectName];
    }

    /**
     * @return mixed[]
     */
    public function getRequiredFields(string \$object): array
    {
        if (isset(\$this->requiredFieldList[\$object])) {
            return \$this->requiredFieldList[\$object];
        }

        \$requiredFields = \$this->fieldModel->getFieldList(
            false,
            false,
            [
                \x27isPublished\x27 => true,
                \x27isRequired\x27  => true,
                \x27object\x27      => \$object,
            ]
        );

        // We don\x27t use unique identifier field for companies.
        if (\x27company\x27 === \$object) {
            \$this->requiredFieldList[\$object] = \$requiredFields;

            return \$this->requiredFieldList[\$object];
        }

        \$uniqueIdentifierFields = \$this->fieldWithUniqueIdentifier->getFieldsWithUniqueIdentifier(
            [
                \x27isPublished\x27 => true,
                \x27object\x27      => \$object,
            ]
        );

        \$this->requiredFieldList[\$object] = array_merge(\$requiredFields, \$uniqueIdentifierFields);

        return \$this->requiredFieldList[\$object];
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
        return "@bundles/IntegrationsBundle/Sync/SyncDataExchange/Helper/FieldHelper.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Sync/SyncDataExchange/Helper/FieldHelper.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Sync/SyncDataExchange/Helper/FieldHelper.php");
    }
}
