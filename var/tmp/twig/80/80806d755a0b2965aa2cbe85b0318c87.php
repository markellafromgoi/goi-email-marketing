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

/* @bundles/PluginBundle/Model/IntegrationEntityModel.php */
class __TwigTemplate_f79d92ec63d923558850b88514bad547 extends Template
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

namespace Mautic\\PluginBundle\\Model;

use Mautic\\CoreBundle\\Model\\FormModel;
use Mautic\\PluginBundle\\Entity\\IntegrationEntity;
use Mautic\\PluginBundle\\Integration\\IntegrationObject;

/**
 * @extends FormModel<IntegrationEntity>
 */
class IntegrationEntityModel extends FormModel
{
    public function getIntegrationEntityRepository()
    {
        return \$this->em->getRepository(IntegrationEntity::class);
    }

    public function logDataSync(IntegrationObject \$integrationObject): void
    {
    }

    public function getSyncedRecords(IntegrationObject \$integrationObject, \$integrationName, \$recordList, \$internalEntityId = null)
    {
        if (!\$formattedRecords = \$this->formatListOfContacts(\$recordList)) {
            return [];
        }

        \$integrationEntityRepo = \$this->getIntegrationEntityRepository();

        return \$integrationEntityRepo->getIntegrationsEntityId(
            \$integrationName,
            \$integrationObject->getType(),
            \$integrationObject->getInternalType(),
            \$internalEntityId,
            null,
            null,
            false,
            0,
            0,
            \$formattedRecords
        );
    }

    /**
     * @return array<mixed, array<\x27id\x27, mixed>>
     */
    public function getRecordList(\$integrationObject): array
    {
        \$recordList = [];

        foreach (\$integrationObject->getRecords() as \$record) {
            \$recordList[\$record[\x27Id\x27]] = [
                \x27id\x27 => \$record[\x27Id\x27],
            ];
        }

        return \$recordList;
    }

    public function formatListOfContacts(\$recordList): ?string
    {
        if (empty(\$recordList)) {
            return null;
        }

        \$csList = is_array(\$recordList) ? implode(\x27\", \"\x27, array_keys(\$recordList)) : \$recordList;

        return \x27\"\x27.\$csList.\x27\"\x27;
    }

    public function getMauticContactsById(\$mauticContactIds, \$integrationName, \$internalObject)
    {
        if (!\$formattedRecords = \$this->formatListOfContacts(\$mauticContactIds)) {
            return [];
        }
        \$integrationEntityRepo = \$this->getIntegrationEntityRepository();

        return \$integrationEntityRepo->getIntegrationsEntityId(
            \$integrationName,
            null,
            \$internalObject,
            null,
            null,
            null,
            false,
            0,
            0,
            \$formattedRecords
        );
    }

    /**
     * @param int \$id
     *
     * @return IntegrationEntity|null
     */
    public function getEntityByIdAndSetSyncDate(\$id, \\DateTime \$dateTime)
    {
        \$entity = \$this->getIntegrationEntityRepository()->find(\$id);
        if (\$entity) {
            \$entity->setLastSyncDate(\$dateTime);
        }

        return \$entity;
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
        return "@bundles/PluginBundle/Model/IntegrationEntityModel.php";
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
        return new Source("", "@bundles/PluginBundle/Model/IntegrationEntityModel.php", "/var/www/html/mautic/app/bundles/PluginBundle/Model/IntegrationEntityModel.php");
    }
}
