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

/* @bundles/IntegrationsBundle/Entity/FieldChange.php */
class __TwigTemplate_b133cff467f0b73c416a0913794333d6 extends Template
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

class FieldChange
{
    /**
     * @var int
     */
    private \$id;

    /**
     * @var string
     */
    private \$integration;

    /**
     * @var int|string
     */
    private \$objectId;

    /**
     * @var string
     */
    private \$objectType;

    /**
     * @var \\DateTimeInterface
     */
    private \$modifiedAt;

    /**
     * @var string
     */
    private \$columnName;

    /**
     * @var string
     */
    private \$columnType;

    /**
     * @var string
     */
    private \$columnValue;

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder
            ->setTable(\x27sync_object_field_change_report\x27)
            ->setCustomRepositoryClass(FieldChangeRepository::class)
            ->addIndex([\x27object_type\x27, \x27object_id\x27, \x27column_name\x27], \x27object_composite_key\x27)
            ->addIndex([\x27integration\x27, \x27object_type\x27, \x27object_id\x27, \x27column_name\x27], \x27integration_object_composite_key\x27)
            ->addIndex([\x27integration\x27, \x27object_type\x27, \x27modified_at\x27], \x27integration_object_type_modification_composite_key\x27);

        \$builder->addId();

        \$builder
            ->createField(\x27integration\x27, Types::STRING)
            ->build();

        \$builder->addBigIntIdField(\x27objectId\x27, \x27object_id\x27, false);

        \$builder
            ->createField(\x27objectType\x27, Types::STRING)
            ->columnName(\x27object_type\x27)
            ->build();

        \$builder
            ->createField(\x27modifiedAt\x27, Types::DATETIME_MUTABLE)
            ->columnName(\x27modified_at\x27)
            ->build();

        \$builder
            ->createField(\x27columnName\x27, Types::STRING)
            ->columnName(\x27column_name\x27)
            ->build();

        \$builder
            ->createField(\x27columnType\x27, Types::STRING)
            ->columnName(\x27column_type\x27)
            ->build();

        \$builder
            ->createField(\x27columnValue\x27, Types::TEXT)
            ->columnName(\x27column_value\x27)
            ->build();
    }

    /**
     * @return int
     */
    public function getId()
    {
        return \$this->id;
    }

    public function getIntegration(): string
    {
        return \$this->integration;
    }

    /**
     * @param string \$integration
     *
     * @return FieldChange
     */
    public function setIntegration(\$integration)
    {
        \$this->integration = \$integration;

        return \$this;
    }

    public function setObjectId(int \$id): self
    {
        \$this->objectId = (string) \$id;

        return \$this;
    }

    public function getObjectId(): int
    {
        return (int) \$this->objectId;
    }

    public function setObjectType(string \$type): self
    {
        \$this->objectType = \$type;

        return \$this;
    }

    public function getObjectType(): string
    {
        return \$this->objectType;
    }

    public function setModifiedAt(\\DateTime \$time): self
    {
        \$this->modifiedAt = \$time;

        return \$this;
    }

    public function getModifiedAt(): \\DateTimeInterface
    {
        return \$this->modifiedAt;
    }

    public function setColumnName(string \$name): self
    {
        \$this->columnName = \$name;

        return \$this;
    }

    public function getColumnName(): string
    {
        return \$this->columnName;
    }

    public function setColumnType(string \$type): self
    {
        \$this->columnType = \$type;

        return \$this;
    }

    public function getColumnType(): string
    {
        return \$this->columnType;
    }

    public function setColumnValue(string \$value): self
    {
        \$this->columnValue = \$value;

        return \$this;
    }

    public function getColumnValue(): string
    {
        return \$this->columnValue;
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
        return "@bundles/IntegrationsBundle/Entity/FieldChange.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Entity/FieldChange.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Entity/FieldChange.php");
    }
}
