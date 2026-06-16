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

/* @bundles/IntegrationsBundle/Entity/ObjectMapping.php */
class __TwigTemplate_f4db41dc35486cd0e18834fd1a272360 extends Template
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

namespace Mautic\\IntegrationsBundle\\Entity;

use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;

class ObjectMapping
{
    /**
     * @var int
     */
    private \$id;

    private ?\\DateTimeInterface \$dateCreated;

    /**
     * @var string
     */
    private \$integration;

    /**
     * @var string
     */
    private \$internalObjectName;

    /**
     * @var string
     */
    private \$internalObjectId;

    /**
     * @var string
     */
    private \$integrationObjectName;

    /**
     * @var string
     */
    private \$integrationObjectId;

    private ?\\DateTimeInterface \$lastSyncDate;

    /**
     * @var array
     */
    private \$internalStorage = [];

    /**
     * @var bool
     */
    private \$isDeleted = false;

    /**
     * @var string|null
     */
    private \$integrationReferenceId;

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder
            ->setTable(\x27sync_object_mapping\x27)
            ->setCustomRepositoryClass(ObjectMappingRepository::class)
            ->addIndex([\x27internal_object_id\x27], \x27internal_object_id_idx\x27)
            ->addIndex([\x27integration\x27, \x27integration_object_name\x27, \x27integration_object_id\x27, \x27integration_reference_id\x27], \x27integration_object\x27)
            ->addIndex([\x27integration\x27, \x27integration_object_name\x27, \x27integration_reference_id\x27, \x27integration_object_id\x27], \x27integration_reference\x27)
            ->addIndex([\x27integration\x27, \x27internal_object_name\x27, \x27last_sync_date\x27], \x27integration_integration_object_name_last_sync_date\x27)
            ->addIndex([\x27integration\x27, \x27last_sync_date\x27], \x27integration_last_sync_date\x27);

        \$builder->addId();

        \$builder
            ->createField(\x27dateCreated\x27, Types::DATETIME_MUTABLE)
            ->columnName(\x27date_created\x27)
            ->build();

        \$builder
            ->createField(\x27integration\x27, Types::STRING)
            ->build();

        \$builder
            ->createField(\x27internalObjectName\x27, Types::STRING)
            ->columnName(\x27internal_object_name\x27)
            ->build();

        \$builder->addBigIntIdField(\x27internalObjectId\x27, \x27internal_object_id\x27, false);

        \$builder
            ->createField(\x27integrationObjectName\x27, Types::STRING)
            ->columnName(\x27integration_object_name\x27)
            ->build();

        // Must be a string as not all IDs are integer based
        \$builder
            ->createField(\x27integrationObjectId\x27, Types::STRING)
            ->columnName(\x27integration_object_id\x27)
            ->build();

        \$builder
            ->createField(\x27lastSyncDate\x27, Types::DATETIME_MUTABLE)
            ->columnName(\x27last_sync_date\x27)
            ->build();

        \$builder
            ->createField(\x27internalStorage\x27, Types::JSON)
            ->columnName(\x27internal_storage\x27)
            ->build();

        \$builder
            ->createField(\x27isDeleted\x27, Types::BOOLEAN)
            ->columnName(\x27is_deleted\x27)
            ->build();

        \$builder
            ->createField(\x27integrationReferenceId\x27, Types::STRING)
            ->columnName(\x27integration_reference_id\x27)
            ->nullable()
            ->build();
    }

    public function __construct(?\\DateTime \$dateCreated = null)
    {
        if (null === \$dateCreated) {
            \$dateCreated = new \\DateTime();
        }

        \$this->dateCreated  = \$dateCreated;
        \$this->lastSyncDate = \$dateCreated;
    }

    /**
     * @return int|null ?int
     */
    public function getId()
    {
        return \$this->id;
    }

    /**
     * @param int \$id
     *
     * @return ObjectMapping
     */
    public function setId(\$id)
    {
        \$this->id = \$id;

        return \$this;
    }

    /**
     * @return \\DateTimeInterface|null
     */
    public function getDateCreated()
    {
        return \$this->dateCreated;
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
     * @return ObjectMapping
     */
    public function setIntegration(\$integration)
    {
        \$this->integration = \$integration;

        return \$this;
    }

    /**
     * @return string
     */
    public function getInternalObjectName()
    {
        return \$this->internalObjectName;
    }

    /**
     * @param string \$internalObjectName
     *
     * @return ObjectMapping
     */
    public function setInternalObjectName(\$internalObjectName)
    {
        \$this->internalObjectName = \$internalObjectName;

        return \$this;
    }

    public function getInternalObjectId(): int
    {
        return (int) \$this->internalObjectId;
    }

    /**
     * @param int \$internalObjectId
     *
     * @return ObjectMapping
     */
    public function setInternalObjectId(\$internalObjectId)
    {
        \$this->internalObjectId = (string) \$internalObjectId;

        return \$this;
    }

    /**
     * @return string
     */
    public function getIntegrationObjectName()
    {
        return \$this->integrationObjectName;
    }

    /**
     * @param string \$integrationObjectName
     *
     * @return ObjectMapping
     */
    public function setIntegrationObjectName(\$integrationObjectName)
    {
        \$this->integrationObjectName = \$integrationObjectName;

        return \$this;
    }

    /**
     * @return string
     */
    public function getIntegrationObjectId()
    {
        return \$this->integrationObjectId;
    }

    /**
     * @param string \$integrationObjectId
     *
     * @return ObjectMapping
     */
    public function setIntegrationObjectId(\$integrationObjectId)
    {
        \$this->integrationObjectId = \$integrationObjectId;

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
     * @param \\DateTimeInterface|null \$lastSyncDate
     *
     * @return ObjectMapping
     */
    public function setLastSyncDate(\$lastSyncDate)
    {
        if (null === \$lastSyncDate) {
            \$lastSyncDate = new \\DateTime();
        }

        \$this->lastSyncDate = \$lastSyncDate;

        return \$this;
    }

    /**
     * @return array
     */
    public function getInternalStorage()
    {
        return \$this->internalStorage;
    }

    /**
     * @param array \$internalStorage
     *
     * @return ObjectMapping
     */
    public function setInternalStorage(\$internalStorage)
    {
        \$this->internalStorage = \$internalStorage;

        return \$this;
    }

    /**
     * @return \$this
     */
    public function appendToInternalStorage(\$key, \$value)
    {
        \$this->internalStorage[\$key] = \$value;

        return \$this;
    }

    /**
     * @return bool
     */
    public function isDeleted()
    {
        return \$this->isDeleted;
    }

    /**
     * @param bool \$isDeleted
     *
     * @return ObjectMapping
     */
    public function setIsDeleted(\$isDeleted)
    {
        \$this->isDeleted = \$isDeleted;

        return \$this;
    }

    /**
     * @return string|null
     */
    public function getIntegrationReferenceId()
    {
        return \$this->integrationReferenceId;
    }

    /**
     * @param string|null \$integrationReferenceId
     *
     * @return ObjectMapping
     */
    public function setIntegrationReferenceId(\$integrationReferenceId)
    {
        \$this->integrationReferenceId = \$integrationReferenceId;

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
        return "@bundles/IntegrationsBundle/Entity/ObjectMapping.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Entity/ObjectMapping.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Entity/ObjectMapping.php");
    }
}
