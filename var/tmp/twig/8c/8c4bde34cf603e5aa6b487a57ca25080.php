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

/* @bundles/IntegrationsBundle/Sync/SyncDataExchange/Internal/ReportBuilder/FieldBuilder.php */
class __TwigTemplate_cdee74c47325f130d8ffb6a49ba023bd extends Template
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

namespace Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Internal\\ReportBuilder;

use Mautic\\IntegrationsBundle\\Sync\\DAO\\Sync\\Report\\FieldDAO as ReportFieldDAO;
use Mautic\\IntegrationsBundle\\Sync\\DAO\\Sync\\Request\\ObjectDAO as RequestObjectDAO;
use Mautic\\IntegrationsBundle\\Sync\\DAO\\Value\\NormalizedValueDAO;
use Mautic\\IntegrationsBundle\\Sync\\Exception\\FieldNotFoundException;
use Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Helper\\FieldHelper;
use Mautic\\IntegrationsBundle\\Sync\\SyncDataExchange\\Internal\\ObjectHelper\\ContactObjectHelper;
use Mautic\\IntegrationsBundle\\Sync\\ValueNormalizer\\ValueNormalizer;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Component\\Routing\\Router;

class FieldBuilder
{
    private ValueNormalizer \$valueNormalizer;

    private ?array \$mauticObject = null;

    private ?RequestObjectDAO \$requestObject = null;

    public function __construct(
        private Router \$router,
        private FieldHelper \$fieldHelper,
        private ContactObjectHelper \$contactObjectHelper,
    ) {
        \$this->valueNormalizer = new ValueNormalizer();
    }

    /**
     * @throws FieldNotFoundException
     */
    public function buildObjectField(
        string \$field,
        array \$mauticObject,
        RequestObjectDAO \$requestObject,
        string \$integration,
        string \$defaultState = ReportFieldDAO::FIELD_CHANGED,
    ): ReportFieldDAO {
        \$this->mauticObject  = \$mauticObject;
        \$this->requestObject = \$requestObject;

        // Special handling of the ID field
        if (\x27mautic_internal_id\x27 === \$field) {
            return \$this->addContactIdField(\$field);
        }

        // Special handling of the owner ID field
        if (\x27owner_id\x27 === \$field) {
            return \$this->createOwnerIdReportFieldDAO(\$field, (int) \$mauticObject[\x27owner_id\x27]);
        }

        // Special handling of DNC fields
        if (str_starts_with(\$field, \x27mautic_internal_dnc_\x27)) {
            return \$this->addDoNotContactField(\$field);
        }

        // Special handling of timeline URL
        if (\x27mautic_internal_contact_timeline\x27 === \$field) {
            return \$this->addContactTimelineField(\$integration, \$field);
        }

        return \$this->addCustomField(\$field, \$defaultState);
    }

    private function addContactIdField(string \$field): ReportFieldDAO
    {
        \$normalizedValue = new NormalizedValueDAO(
            NormalizedValueDAO::INT_TYPE,
            \$this->mauticObject[\x27id\x27]
        );

        return new ReportFieldDAO(\$field, \$normalizedValue);
    }

    private function createOwnerIdReportFieldDAO(string \$field, int \$ownerId): ReportFieldDAO
    {
        return new ReportFieldDAO(
            \$field,
            new NormalizedValueDAO(
                NormalizedValueDAO::INT_TYPE,
                \$ownerId
            )
        );
    }

    private function addDoNotContactField(string \$field): ReportFieldDAO
    {
        \$channel = str_replace(\x27mautic_internal_dnc_\x27, \x27\x27, \$field);

        \$normalizedValue = new NormalizedValueDAO(
            NormalizedValueDAO::INT_TYPE,
            \$this->contactObjectHelper->getDoNotContactStatus((int) \$this->mauticObject[\x27id\x27], \$channel)
        );

        return new ReportFieldDAO(\$field, \$normalizedValue);
    }

    private function addContactTimelineField(string \$integration, string \$field): ReportFieldDAO
    {
        \$normalizedValue = new NormalizedValueDAO(
            NormalizedValueDAO::URL_TYPE,
            \$this->router->generate(
                \x27mautic_plugin_timeline_view\x27,
                [
                    \x27integration\x27 => \$integration,
                    \x27leadId\x27      => \$this->mauticObject[\x27id\x27],
                ],
                UrlGeneratorInterface::ABSOLUTE_URL
            )
        );

        return new ReportFieldDAO(\$field, \$normalizedValue);
    }

    /**
     * @throws FieldNotFoundException
     */
    private function addCustomField(string \$field, string \$defaultState): ReportFieldDAO
    {
        // The rest should be Mautic custom fields and if not, just ignore
        \$mauticFields = \$this->fieldHelper->getFieldList(\$this->requestObject->getObject());
        if (!isset(\$mauticFields[\$field])) {
            // Field must have been deleted or something so let\x27s skip
            throw new FieldNotFoundException(\$field, \$this->requestObject->getObject());
        }

        \$requiredFields  = \$this->requestObject->getRequiredFields();
        \$fieldType       = \$this->fieldHelper->getNormalizedFieldType(\$mauticFields[\$field][\x27type\x27]);
        \$normalizedValue = \$this->valueNormalizer->normalizeForMautic(\$fieldType, \$this->mauticObject[\$field]);

        return new ReportFieldDAO(
            \$field,
            \$normalizedValue,
            in_array(\$field, \$requiredFields) ? ReportFieldDAO::FIELD_REQUIRED : \$defaultState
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
        return "@bundles/IntegrationsBundle/Sync/SyncDataExchange/Internal/ReportBuilder/FieldBuilder.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Sync/SyncDataExchange/Internal/ReportBuilder/FieldBuilder.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Sync/SyncDataExchange/Internal/ReportBuilder/FieldBuilder.php");
    }
}
