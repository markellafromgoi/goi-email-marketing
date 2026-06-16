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

/* @bundles/LeadBundle/Entity/LeadList.php */
class __TwigTemplate_f6966c4b1bd655b263038e9d8b695bf6 extends Template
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
use Doctrine\\Common\\Collections\\ArrayCollection;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CategoryBundle\\Entity\\Category;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\FormEntity;
use Mautic\\CoreBundle\\Entity\\UuidInterface;
use Mautic\\CoreBundle\\Entity\\UuidTrait;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\LeadBundle\\Form\\Validator\\Constraints\\SegmentInUse;
use Mautic\\LeadBundle\\Form\\Validator\\Constraints\\UniqueUserAlias;
use Mautic\\LeadBundle\\Validator\\Constraints\\SegmentUsedInCampaigns;
use Mautic\\ProjectBundle\\Entity\\ProjectTrait;
use Symfony\\Component\\Serializer\\Attribute\\Groups;
use Symfony\\Component\\Validator\\Constraints as Assert;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata;

#[ApiResource(
    shortName: \x27Segments\x27,
    operations: [
        new GetCollection(uriTemplate: \x27/segments\x27, security: \"is_granted(\x27lead:lists:viewown\x27)\"),
        new Post(uriTemplate: \x27/segments\x27, security: \"is_granted(\x27lead:lists:create\x27)\"),
        new Get(uriTemplate: \x27/segments/{id}\x27, security: \"is_granted(\x27lead:lists:viewown\x27, object)\"),
        new Put(uriTemplate: \x27/segments/{id}\x27, security: \"is_granted(\x27lead:lists:editown\x27, object)\"),
        new Patch(uriTemplate: \x27/segments/{id}\x27, security: \"is_granted(\x27lead:lists:editother\x27, object)\"),
        new Delete(uriTemplate: \x27/segments/{id}\x27, security: \"is_granted(\x27lead:lists:deleteown\x27, object)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27segment:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
        \x27api_included\x27            => [\x27category\x27],
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27segment:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class LeadList extends FormEntity implements UuidInterface
{
    use UuidTrait;

    use ProjectTrait;

    public const TABLE_NAME  = \x27lead_lists\x27;
    public const ENTITY_NAME = \x27lists\x27;

    /**
     * @var int|null
     */
    #[Groups([\x27segment:read\x27, \x27campaign:read\x27, \x27email:read\x27, \x27sms:read\x27])]
    private \$id;

    /**
     * @var string
     */
    #[Groups([\x27segment:read\x27, \x27segment:write\x27, \x27campaign:read\x27, \x27email:read\x27, \x27sms:read\x27])]
    private \$name;

    /**
     * @var string
     */
    #[Groups([\x27segment:read\x27, \x27segment:write\x27, \x27campaign:read\x27, \x27email:read\x27, \x27sms:read\x27])]
    private \$publicName;

    /**
     * @var Category|null
     **/
    #[Groups([\x27segment:read\x27, \x27segment:write\x27, \x27campaign:read\x27, \x27email:read\x27, \x27sms:read\x27])]
    private \$category;

    /**
     * @var string|null
     */
    #[Groups([\x27segment:read\x27, \x27segment:write\x27, \x27campaign:read\x27, \x27email:read\x27, \x27sms:read\x27])]
    private \$description;

    /**
     * @var string
     */
    #[Groups([\x27segment:read\x27, \x27segment:write\x27, \x27campaign:read\x27, \x27email:read\x27, \x27sms:read\x27])]
    private \$alias;

    /**
     * @var array
     */
    #[Groups([\x27segment:read\x27, \x27segment:write\x27, \x27campaign:read\x27, \x27email:read\x27, \x27sms:read\x27])]
    private \$filters = [];

    /**
     * @var bool
     */
    #[Groups([\x27segment:read\x27, \x27segment:write\x27, \x27campaign:read\x27, \x27email:read\x27, \x27sms:read\x27])]
    private \$isGlobal = true;

    /**
     * @var bool
     */
    #[Groups([\x27segment:read\x27, \x27segment:write\x27, \x27campaign:read\x27, \x27email:read\x27, \x27sms:read\x27])]
    private \$isPreferenceCenter = false;

    /**
     * @var ArrayCollection<ListLead>
     */
    private \$leads;

    /**
     * @var \\DateTimeInterface|null
     */
    #[Groups([\x27segment:read\x27, \x27campaign:read\x27, \x27email:read\x27, \x27sms:read\x27])]
    private \$lastBuiltDate;

    /**
     * @var float|null
     */
    #[Groups([\x27segment:read\x27, \x27campaign:read\x27, \x27email:read\x27, \x27sms:read\x27])]
    private \$lastBuiltTime;

    #[Groups([\x27segment:read\x27, \x27campaign:read\x27, \x27email:read\x27, \x27sms:read\x27])]
    private ?\\DateTimeInterface \$deleted = null;

    public function __construct()
    {
        \$this->leads = new ArrayCollection();
        \$this->initializeProjects();
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(self::TABLE_NAME)
            ->setCustomRepositoryClass(LeadListRepository::class)
            ->addIndex([\x27alias\x27], \x27lead_list_alias\x27)
            ->addIndex([\x27deleted\x27], \x27segment_deleted\x27);

        \$builder->addIdColumns();

        \$builder->addField(\x27alias\x27, \x27string\x27);

        \$builder->createField(\x27publicName\x27, \x27string\x27)
            ->columnName(\x27public_name\x27)
            ->build();

        \$builder->addCategory();

        \$builder->addField(\x27filters\x27, \x27array\x27);

        \$builder->createField(\x27isGlobal\x27, \x27boolean\x27)
            ->columnName(\x27is_global\x27)
            ->build();

        \$builder->createField(\x27isPreferenceCenter\x27, \x27boolean\x27)
            ->columnName(\x27is_preference_center\x27)
            ->build();

        \$builder->createOneToMany(\x27leads\x27, \x27ListLead\x27)
            ->mappedBy(\x27list\x27)
            ->fetchExtraLazy()
            ->build();

        \$builder->createField(\x27lastBuiltDate\x27, \x27datetime\x27)
            ->columnName(\x27last_built_date\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27lastBuiltTime\x27, \x27float\x27)
            ->columnName(\x27last_built_time\x27)
            ->nullable()
            ->build();

        self::addProjectsField(\$builder, \x27lead_list_projects_xref\x27, \x27leadlist_id\x27);
        \$builder->addNullableField(\x27deleted\x27, \x27datetime\x27);

        static::addUuidField(\$builder);
    }

    public static function loadValidatorMetadata(ClassMetadata \$metadata): void
    {
        \$metadata->addPropertyConstraint(\x27name\x27, new Assert\\NotBlank(
            [\x27message\x27 => \x27mautic.core.name.required\x27]
        ));

        \$metadata->addConstraint(new UniqueUserAlias([
            \x27field\x27   => \x27alias\x27,
            \x27message\x27 => \x27mautic.lead.list.alias.unique\x27,
        ]));

        \$metadata->addConstraint(new SegmentUsedInCampaigns());
        \$metadata->addConstraint(new SegmentInUse());
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27leadList\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27name\x27,
                    \x27publicName\x27,
                    \x27alias\x27,
                    \x27description\x27,
                    \x27category\x27,
                ]
            )
            ->addProperties(
                [
                    \x27filters\x27,
                    \x27isGlobal\x27,
                    \x27isPreferenceCenter\x27,
                ]
            )
            ->build();

        self::addProjectsInLoadApiMetadata(\$metadata, \x27leadList\x27);
    }

    /**
     * @return int|null
     */
    public function getId()
    {
        return \$this->id;
    }

    public function setId(?int \$id): void
    {
        \$this->id = \$id;
    }

    /**
     * @param string|null \$name
     *
     * @return LeadList
     */
    public function setName(\$name)
    {
        \$this->isChanged(\x27name\x27, \$name);
        \$this->name = \$name;

        return \$this;
    }

    /**
     * @return string|null
     */
    public function getName()
    {
        return \$this->name;
    }

    /**
     * @param string|null \$description
     *
     * @return LeadList
     */
    public function setDescription(\$description)
    {
        \$this->isChanged(\x27description\x27, \$description);
        \$this->description = \$description;

        return \$this;
    }

    /**
     * @return string|null
     */
    public function getDescription()
    {
        return \$this->description;
    }

    public function setCategory(?Category \$category = null): LeadList
    {
        \$this->isChanged(\x27category\x27, \$category);
        \$this->category = \$category;

        return \$this;
    }

    public function getCategory(): ?Category
    {
        return \$this->category;
    }

    /**
     * Get publicName.
     *
     * @return string|null
     */
    public function getPublicName()
    {
        return \$this->publicName;
    }

    /**
     * @param string|null \$publicName
     *
     * @return LeadList
     */
    public function setPublicName(\$publicName)
    {
        \$this->isChanged(\x27publicName\x27, \$publicName);
        \$this->publicName = \$publicName;

        return \$this;
    }

    /**
     * @return LeadList
     */
    public function setFilters(array \$filters)
    {
        \$this->isChanged(\x27filters\x27, \$filters);
        \$this->filters = \$filters;

        return \$this;
    }

    /**
     * @return array
     */
    public function getFilters()
    {
        if (is_array(\$this->filters)) {
            return \$this->setFirstFilterGlueToAnd(\$this->addLegacyParams(\$this->filters)); // @phpstan-ignore method.deprecated
        }

        return \$this->filters;
    }

    public function needsRebuild(): bool
    {
        // Manual or unpublished segments never require rebuild
        if (empty(\$this->getFilters()) || !\$this->isPublished()) {
            return false;
        }

        // A segment with filters requires rebuild if it was changed since the last build date, or was never built
        if (null === \$this->getLastBuiltDate()) {
            return true;
        }
        if (null !== \$this->getDateModified() && \$this->getDateModified()->getTimestamp() >= \$this->getLastBuiltDate()->getTimestamp()) {
            return true;
        }

        return false;
    }

    public function hasFilterTypeOf(string \$type): bool
    {
        foreach (\$this->getFilters() as \$filter) {
            if (\$filter[\x27type\x27] === \$type) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param bool \$isGlobal
     *
     * @return LeadList
     */
    public function setIsGlobal(\$isGlobal)
    {
        \$this->isChanged(\x27isGlobal\x27, (bool) \$isGlobal);
        \$this->isGlobal = (bool) \$isGlobal;

        return \$this;
    }

    /**
     * @return bool
     */
    public function getIsGlobal()
    {
        return \$this->isGlobal;
    }

    /**
     * Proxy function to getIsGlobal().
     *
     * @return bool
     */
    public function isGlobal()
    {
        return \$this->getIsGlobal();
    }

    /**
     * @param string|null \$alias
     *
     * @return LeadList
     */
    public function setAlias(\$alias)
    {
        \$this->isChanged(\x27alias\x27, \$alias);
        \$this->alias = \$alias;

        return \$this;
    }

    /**
     * @return string|null
     */
    public function getAlias()
    {
        return \$this->alias;
    }

    /**
     * @return \\Doctrine\\Common\\Collections\\Collection
     */
    public function getLeads()
    {
        return \$this->leads;
    }

    /**
     * Clone entity with empty contact list.
     */
    public function __clone()
    {
        parent::__clone();

        \$this->id    = null;
        \$this->leads = new ArrayCollection();
        \$this->setIsPublished(false);
        \$this->setAlias(\x27\x27);
        \$this->lastBuiltDate = null;
    }

    /**
     * @return bool
     */
    public function getIsPreferenceCenter()
    {
        return \$this->isPreferenceCenter;
    }

    /**
     * @param bool \$isPreferenceCenter
     */
    public function setIsPreferenceCenter(\$isPreferenceCenter): void
    {
        \$this->isChanged(\x27isPreferenceCenter\x27, (bool) \$isPreferenceCenter);
        \$this->isPreferenceCenter = (bool) \$isPreferenceCenter;
    }

    /**
     * @deprecated remove after several of years.
     *
     * This is needed go keep BC after we moved \x27filter\x27 and \x27display\x27 params
     * to the \x27properties\x27 array.
     */
    private function addLegacyParams(array \$filters): array
    {
        return array_map(
            function (array \$filter): array {
                if (isset(\$filter[\x27properties\x27]) && \$filter[\x27properties\x27] && array_key_exists(\x27filter\x27, \$filter[\x27properties\x27])) {
                    \$filter[\x27filter\x27] = \$filter[\x27properties\x27][\x27filter\x27];
                } else {
                    \$filter[\x27filter\x27] ??= null;
                }

                if (isset(\$filter[\x27properties\x27]) && \$filter[\x27properties\x27] && array_key_exists(\x27display\x27, \$filter[\x27properties\x27])) {
                    \$filter[\x27display\x27] = \$filter[\x27properties\x27][\x27display\x27];
                } else {
                    \$filter[\x27display\x27] ??= null;
                }

                return \$filter;
            },
            \$filters
        );
    }

    public function getLastBuiltDate(): ?\\DateTimeInterface
    {
        return \$this->lastBuiltDate;
    }

    public function setLastBuiltDate(?\\DateTime \$lastBuiltDate): void
    {
        \$this->lastBuiltDate = \$lastBuiltDate;
    }

    public function setLastBuiltDateToCurrentDatetime(): void
    {
        \$now = (new DateTimeHelper())->getUtcDateTime();
        \$this->setLastBuiltDate(\$now);
    }

    public function getLastBuiltTime(): ?float
    {
        return \$this->lastBuiltTime;
    }

    public function setLastBuiltTime(?float \$lastBuiltTime): void
    {
        \$this->lastBuiltTime = \$lastBuiltTime;
    }

    public function setDeleted(?\\DateTimeInterface \$deletedDate): void
    {
        \$this->deleted = \$deletedDate;
    }

    /**
     * @param mixed[] \$filters
     *
     * @return mixed[]
     */
    private function setFirstFilterGlueToAnd(array \$filters): array
    {
        foreach (\$filters as &\$filter) {
            \$filter[\x27glue\x27] = \x27and\x27;
            break;
        }

        return \$filters;
    }

    public function isDeleted(): bool
    {
        return !is_null(\$this->deleted);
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
        return "@bundles/LeadBundle/Entity/LeadList.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/LeadList.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/LeadList.php");
    }
}
