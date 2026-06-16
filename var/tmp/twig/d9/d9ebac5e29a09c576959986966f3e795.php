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

/* @bundles/LeadBundle/Entity/Tag.php */
class __TwigTemplate_b33461b2154ebd455ef50c8c01a09618 extends Template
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

namespace Mautic\\LeadBundle\\Entity;

use ApiPlatform\\Metadata\\ApiResource;
use ApiPlatform\\Metadata\\Delete;
use ApiPlatform\\Metadata\\Get;
use ApiPlatform\\Metadata\\GetCollection;
use ApiPlatform\\Metadata\\Patch;
use ApiPlatform\\Metadata\\Post;
use ApiPlatform\\Metadata\\Put;
use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Mapping\\ClassMetadata;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\UuidInterface;
use Mautic\\CoreBundle\\Entity\\UuidTrait;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Symfony\\Component\\Serializer\\Attribute\\Groups;

#[ApiResource(
    operations: [
        new GetCollection(security: \"is_granted(\x27tagManager:tagManager:view\x27)\"),
        new Post(security: \"is_granted(\x27tagManager:tagManager:create\x27)\"),
        new Get(security: \"is_granted(\x27tagManager:tagManager:view\x27)\"),
        new Put(security: \"is_granted(\x27tagManager:tagManager:edit\x27)\"),
        new Patch(security: \"is_granted(\x27tagManager:tagManager:edit\x27)\"),
        new Delete(security: \"is_granted(\x27tagManager:tagManager:delete\x27)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27leadfield:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27leadfield:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class Tag implements UuidInterface
{
    use UuidTrait;

    /**
     * @var int
     */
    #[Groups([\x27leadfield:read\x27])]
    private \$id;

    /**
     * @var string
     */
    #[Groups([\x27leadfield:read\x27, \x27leadfield:write\x27])]
    private \$tag;

    /**
     * @var string|null
     */
    #[Groups([\x27leadfield:read\x27, \x27leadfield:write\x27])]
    private \$description;

    public ?int \$deletedId = null;

    public function __construct(?string \$tag = null, bool \$clean = true)
    {
        \$this->tag = \$clean && \$tag ? \$this->validateTag(\$tag) : \$tag;
    }

    public static function loadMetadata(ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);
        \$builder->setTable(\x27lead_tags\x27)
            ->setCustomRepositoryClass(TagRepository::class)
            ->addIndex([\x27tag\x27], \x27lead_tag_search\x27);

        \$builder->addId();
        \$builder->addField(\x27tag\x27, Types::STRING);
        \$builder->addNamedField(\x27description\x27, Types::TEXT, \x27description\x27, true);
        static::addUuidField(\$builder);
    }

    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27tag\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27tag\x27,
                    \x27description\x27,
                ]
            )
            ->build();
    }

    /**
     * @return mixed
     */
    public function getId()
    {
        return \$this->id;
    }

    /**
     * @return string
     */
    public function getTag()
    {
        return \$this->tag;
    }

    /**
     * @return Tag
     */
    public function setTag(string \$tag)
    {
        \$this->tag = \$this->validateTag(\$tag);

        return \$this;
    }

    /**
     * @return string
     */
    public function getDescription()
    {
        return \$this->description;
    }

    /**
     * @param string \$description
     *
     * @return Tag
     */
    public function setDescription(\$description)
    {
        \$this->description = \$description;

        return \$this;
    }

    private function validateTag(string \$tag): string
    {
        return InputHelper::string(trim((string) \$tag));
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
        return "@bundles/LeadBundle/Entity/Tag.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/Tag.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/Tag.php");
    }
}
