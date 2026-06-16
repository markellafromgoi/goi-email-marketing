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

/* @bundles/PointBundle/Entity/Group.php */
class __TwigTemplate_9ac1a5812cbb1e01552f1eb094e9b5ef extends Template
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

namespace Mautic\\PointBundle\\Entity;

use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\FormEntity;
use Mautic\\CoreBundle\\Entity\\UuidInterface;
use Mautic\\CoreBundle\\Entity\\UuidTrait;
use Symfony\\Component\\Validator\\Constraints as Assert;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata;

class Group extends FormEntity implements UuidInterface
{
    use UuidTrait;

    public const TABLE_NAME  = \x27point_groups\x27;
    public const ENTITY_NAME = \x27point_group\x27;

    private ?int \$id             = null;

    private ?string \$name        = \x27\x27;

    private ?string \$description = \x27\x27;

    /**
     * @param ORM\\ClassMetadata<Group> \$metadata
     */
    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(self::TABLE_NAME)
            ->setCustomRepositoryClass(GroupRepository::class);

        static::addUuidField(\$builder);

        \$builder->addIdColumns();
    }

    public static function loadValidatorMetadata(ClassMetadata \$metadata): void
    {
        \$metadata->addPropertyConstraint(\x27name\x27, new Assert\\NotBlank([
            \x27message\x27 => \x27mautic.core.name.required\x27,
        ]));
    }

    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27pointGroup\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27name\x27,
                    \x27description\x27,
                ]
            )
            ->addProperties(
                [
                    \x27id\x27,
                    \x27name\x27,
                    \x27description\x27,
                ]
            )
            ->build();
    }

    public function getId(): ?int
    {
        return \$this->id;
    }

    public function setDescription(?string \$description): self
    {
        \$this->isChanged(\x27description\x27, \$description);
        \$this->description = \$description;

        return \$this;
    }

    public function getDescription(): ?string
    {
        return \$this->description;
    }

    public function setName(?string \$name): self
    {
        \$this->isChanged(\x27name\x27, \$name);
        \$this->name = \$name;

        return \$this;
    }

    public function getName(): ?string
    {
        return \$this->name;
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
        return "@bundles/PointBundle/Entity/Group.php";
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
        return new Source("", "@bundles/PointBundle/Entity/Group.php", "/var/www/html/mautic/app/bundles/PointBundle/Entity/Group.php");
    }
}
