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

/* @bundles/PluginBundle/Entity/IntegrationEntity.php */
class __TwigTemplate_00ab40173f81e713678d62f793aa9e08 extends Template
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

namespace Mautic\\PluginBundle\\Entity;

use Doctrine\\Common\\Collections\\ArrayCollection;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\CommonEntity;

class IntegrationEntity extends CommonEntity
{
    /**
     * @var int
     */
    private \$id;

    /**
     * @var string|null
     */
    private \$integration;

    /**
     * @var string|null
     */
    private \$integrationEntity;

    /**
     * @var string|null
     */
    private \$integrationEntityId;

    /**
     * @var \\DateTimeInterface
     */
    private \$dateAdded;

    /**
     * @var \\DateTimeInterface
     */
    private \$lastSyncDate;

    /**
     * @var string|null
     */
    private \$internalEntity;

    /**
     * @var int|null
     */
    private \$internalEntityId;

    /**
     * @var array
     */
    private \$internal;

    public function __construct()
    {
        \$this->internal = new ArrayCollection();
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27integration_entity\x27)
            ->setCustomRepositoryClass(IntegrationEntityRepository::class)
            ->addIndex([\x27integration\x27, \x27integration_entity\x27, \x27integration_entity_id\x27], \x27integration_external_entity\x27)
            ->addIndex([\x27integration\x27, \x27internal_entity\x27, \x27internal_entity_id\x27], \x27integration_internal_entity\x27)
            ->addIndex([\x27integration\x27, \x27internal_entity\x27, \x27integration_entity\x27], \x27integration_entity_match\x27)
            ->addIndex([\x27integration\x27, \x27last_sync_date\x27], \x27integration_last_sync_date\x27)
            ->addIndex([\x27internal_entity_id\x27, \x27integration_entity_id\x27, \x27internal_entity\x27, \x27integration_entity\x27], \x27internal_integration_entity\x27);

        \$builder->addId();

        \$builder->addDateAdded();

        \$builder->addNullableField(\x27integration\x27, \x27string\x27);

        \$builder->createField(\x27integrationEntity\x27, \x27string\x27)
            ->columnName(\x27integration_entity\x27)
            ->nullable()
            ->build();
        \$builder->createField(\x27integrationEntityId\x27, \x27string\x27)
            ->columnName(\x27integration_entity_id\x27)
            ->nullable()
            ->build();
        \$builder->createField(\x27internalEntity\x27, \x27string\x27)
            ->columnName(\x27internal_entity\x27)
            ->nullable()
            ->build();
        \$builder->createField(\x27internalEntityId\x27, \x27integer\x27)
            ->columnName(\x27internal_entity_id\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27lastSyncDate\x27, \x27datetime\x27)
            ->columnName(\x27last_sync_date\x27)
            ->nullable()
            ->build();

        \$builder->addNullableField(\x27internal\x27, \x27array\x27);
    }

    /**
     * @return int
     */
    public function getId()
    {
        return \$this->id;
    }

    /**
     * @return string
     */
    public function getIntegration()
    {
        return \$this->integration;
    }

    /**
     * @param string \$integration
     *
     * @return IntegrationEntity
     */
    public function setIntegration(\$integration)
    {
        \$this->integration = \$integration;

        return \$this;
    }

    /**
     * @return string
     */
    public function getIntegrationEntity()
    {
        return \$this->integrationEntity;
    }

    /**
     * @param string \$integrationEntity
     *
     * @return IntegrationEntity
     */
    public function setIntegrationEntity(\$integrationEntity)
    {
        \$this->integrationEntity = \$integrationEntity;

        return \$this;
    }

    /**
     * @return string
     */
    public function getIntegrationEntityId()
    {
        return \$this->integrationEntityId;
    }

    /**
     * @param string \$integrationEntityId
     *
     * @return IntegrationEntity
     */
    public function setIntegrationEntityId(\$integrationEntityId)
    {
        \$this->integrationEntityId = \$integrationEntityId;

        return \$this;
    }

    /**
     * @return \\DateTimeInterface
     */
    public function getDateAdded()
    {
        return \$this->dateAdded;
    }

    /**
     * @param \\DateTime \$dateAdded
     *
     * @return IntegrationEntity
     */
    public function setDateAdded(\$dateAdded)
    {
        \$this->dateAdded = \$dateAdded;

        return \$this;
    }

    /**
     * @return \\DateTimeInterface
     */
    public function getLastSyncDate()
    {
        return \$this->lastSyncDate;
    }

    /**
     * @param \\DateTime \$lastSyncDate
     *
     * @return IntegrationEntity
     */
    public function setLastSyncDate(\$lastSyncDate)
    {
        \$this->lastSyncDate = \$lastSyncDate;

        return \$this;
    }

    /**
     * @return string
     */
    public function getInternalEntity()
    {
        return \$this->internalEntity;
    }

    /**
     * @param string \$internalEntity
     *
     * @return IntegrationEntity
     */
    public function setInternalEntity(\$internalEntity)
    {
        \$this->internalEntity = \$internalEntity;

        return \$this;
    }

    /**
     * @return int
     */
    public function getInternalEntityId()
    {
        return \$this->internalEntityId;
    }

    /**
     * @param int \$internalEntityId
     *
     * @return IntegrationEntity
     */
    public function setInternalEntityId(\$internalEntityId)
    {
        \$this->internalEntityId = \$internalEntityId;

        return \$this;
    }

    /**
     * @return array
     */
    public function getInternal()
    {
        return \$this->internal;
    }

    /**
     * @param array \$internal
     *
     * @return IntegrationEntity
     */
    public function setInternal(\$internal)
    {
        \$this->internal = \$internal;

        return \$this;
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
        return "@bundles/PluginBundle/Entity/IntegrationEntity.php";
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
        return new Source("", "@bundles/PluginBundle/Entity/IntegrationEntity.php", "/var/www/html/mautic/app/bundles/PluginBundle/Entity/IntegrationEntity.php");
    }
}
