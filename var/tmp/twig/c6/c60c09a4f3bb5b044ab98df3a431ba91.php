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

/* @bundles/LeadBundle/Entity/Company.php */
class __TwigTemplate_f1df43ff57845efdbc4a35109f7a3c8a extends Template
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
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\FormEntity;
use Mautic\\LeadBundle\\Form\\Validator\\Constraints\\UniqueCustomField;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Mautic\\ProjectBundle\\Entity\\ProjectTrait;
use Mautic\\UserBundle\\Entity\\User;
use Symfony\\Component\\Serializer\\Attribute\\Groups;
use Symfony\\Component\\Validator\\Constraints as Assert;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata;

#[ApiResource(
    shortName: \x27Companies\x27,
    operations: [
        new GetCollection(uriTemplate: \x27/companies\x27, security: \"is_granted(\x27lead:leads:viewown\x27)\"),
        new Post(uriTemplate: \x27/companies\x27, security: \"is_granted(\x27lead:leads:create\x27)\"),
        new Get(uriTemplate: \x27/companies/{id}\x27, security: \"is_granted(\x27lead:leads:viewown\x27, object)\"),
        new Put(uriTemplate: \x27/companies/{id}\x27, security: \"is_granted(\x27lead:leads:editown\x27, object)\"),
        new Patch(uriTemplate: \x27/companies/{id}\x27, security: \"is_granted(\x27lead:leads:editother\x27, object)\"),
        new Delete(uriTemplate: \x27/companies/{id}\x27, security: \"is_granted(\x27lead:leads:deleteown\x27, object)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27company:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27company:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class Company extends FormEntity implements CustomFieldEntityInterface, IdentifierFieldEntityInterface
{
    use CustomFieldEntityTrait;
    use ProjectTrait;

    public const FIELD_ALIAS = \x27company\x27;
    public const TABLE_NAME  = \x27companies\x27;

    /**
     * @var int
     */
    #[Groups([\x27company:read\x27])]
    private \$id;

    /**
     * @var int|null
     */
    #[Groups([\x27company:read\x27, \x27company:write\x27])]
    private \$score = 0;

    #[Groups([\x27company:read\x27, \x27company:write\x27])]
    private ?User \$owner = null;

    /**
     * @var mixed[]
     */
    #[Groups([\x27company:read\x27, \x27company:write\x27])]
    private \$socialCache = [];

    /**
     * @var ?string
     */
    #[Groups([\x27company:read\x27, \x27company:write\x27])]
    private \$email;

    /**
     * @var ?string
     */
    #[Groups([\x27company:read\x27, \x27company:write\x27])]
    private \$address1;

    /**
     * @var ?string
     */
    #[Groups([\x27company:read\x27, \x27company:write\x27])]
    private \$address2;

    /**
     * @var string|null
     */
    #[Groups([\x27company:read\x27, \x27company:write\x27])]
    private \$phone;

    /**
     * @var string|null
     */
    #[Groups([\x27company:read\x27, \x27company:write\x27])]
    private \$city;

    /**
     * @var ?string
     */
    #[Groups([\x27company:read\x27, \x27company:write\x27])]
    private \$state;

    /**
     * @var string|null
     */
    #[Groups([\x27company:read\x27, \x27company:write\x27])]
    private \$zipcode;

    /**
     * @var string|null
     */
    #[Groups([\x27company:read\x27, \x27company:write\x27])]
    private \$country;

    /**
     * @var string|null
     */
    #[Groups([\x27company:read\x27, \x27company:write\x27])]
    private \$name;

    /**
     * @var string|null
     */
    #[Groups([\x27company:read\x27, \x27company:write\x27])]
    private \$website;

    /**
     * @var string|null
     */
    #[Groups([\x27company:read\x27, \x27company:write\x27])]
    private \$industry;

    /**
     * @var string|null
     */
    #[Groups([\x27company:read\x27, \x27company:write\x27])]
    private \$description;

    public function __construct()
    {
        \$this->initializeProjects();
    }

    public function __clone()
    {
        \$this->id = null;

        parent::__clone();
    }

    /**
     * @return mixed[]
     */
    public function getSocialCache()
    {
        return \$this->socialCache;
    }

    /**
     * @param mixed[] \$cache
     */
    public function setSocialCache(\$cache): void
    {
        \$this->socialCache = \$cache;
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);
        \$builder->setTable(self::TABLE_NAME)
            ->setCustomRepositoryClass(CompanyRepository::class);

        \$builder->createField(\x27id\x27, \x27integer\x27)
            ->makePrimaryKey()
            ->generatedValue()
            ->build();

        \$builder->createField(\x27socialCache\x27, \x27array\x27)
            ->columnName(\x27social_cache\x27)
            ->nullable()
            ->build();

        \$builder->createManyToOne(\x27owner\x27, User::class)
            ->cascadeMerge()
            ->addJoinColumn(\x27owner_id\x27, \x27id\x27, true, false, \x27SET NULL\x27)
            ->build();

        \$builder->createField(\x27score\x27, \x27integer\x27)
            ->nullable()
            ->build();

        self::loadFixedFieldMetadata(
            \$builder,
            [
                \x27email\x27,
                \x27address1\x27,
                \x27address2\x27,
                \x27phone\x27,
                \x27city\x27,
                \x27state\x27,
                \x27zipcode\x27,
                \x27country\x27,
                \x27name\x27,
                \x27website\x27,
                \x27industry\x27,
                \x27description\x27,
            ],
            FieldModel::\$coreCompanyFields
        );

        self::addProjectsField(\$builder, \x27company_projects_xref\x27, \x27company_id\x27);
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27companyBasic\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27name\x27,
                    \x27email\x27,
                    \x27address1\x27,
                    \x27address2\x27,
                    \x27phone\x27,
                    \x27city\x27,
                    \x27state\x27,
                    \x27zipcode\x27,
                    \x27country\x27,
                    \x27website\x27,
                    \x27industry\x27,
                    \x27description\x27,
                    \x27score\x27,
                ]
            )
            ->setGroupPrefix(\x27company\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27fields\x27,
                    \x27score\x27,
                ]
            )
            ->build();

        self::addProjectsInLoadApiMetadata(\$metadata, \x27company\x27);
    }

    public static function loadValidatorMetadata(ClassMetadata \$metadata): void
    {
        \$metadata->addConstraint(new UniqueCustomField([\x27object\x27 => \x27company\x27]));
        \$metadata->addPropertyConstraint(\x27score\x27, new Assert\\Range([
            \x27min\x27 => 0,
            \x27max\x27 => 2147483647,
        ]));
    }

    public static function getDefaultIdentifierFields(): array
    {
        return [
            \x27companyname\x27,
            \x27companyemail\x27,
            \x27companywebsite\x27,
            \x27city\x27,
            \x27state\x27,
            \x27country\x27,
        ];
    }

    protected function isChanged(\$prop, \$val)
    {
        \$prefix = \x27company\x27;

        if (str_starts_with(\$prop, \$prefix)) {
            \$getter  = \x27get\x27.ucfirst(substr(\$prop, strlen(\$prefix)));
            \$current = \$this->\$getter();
            if (\$current !== \$val) {
                \$this->addChange(\$prop, [\$current, \$val]);
            }
        } elseif (\x27owner\x27 === \$prop) {
            \$current = \$this->getOwner();
            if (\$current && !\$val) {
                \$this->changes[\x27owner\x27] = [\$current->getName().\x27 (\x27.\$current->getId().\x27)\x27, \$val];
            } elseif (!\$current && \$val) {
                \$this->changes[\x27owner\x27] = [\$current, \$val->getName().\x27 (\x27.\$val->getId().\x27)\x27];
            } elseif (\$current && \$current->getId() != \$val->getId()) {
                \$this->changes[\x27owner\x27] = [
                    \$current->getName().\x27(\x27.\$current->getId().\x27)\x27,
                    \$val->getName().\x27(\x27.\$val->getId().\x27)\x27,
                ];
            }
        } else {
            parent::isChanged(\$prop, \$val);
        }
    }

    /**
     * @return int
     */
    public function getId()
    {
        return \$this->id;
    }

    /**
     * Get the primary identifier for the company.
     *
     * @return string
     */
    public function getPrimaryIdentifier()
    {
        if (\$name = \$this->getName()) {
            return \$name;
        } elseif (!empty(\$this->fields[\x27core\x27][\x27companyemail\x27][\x27value\x27])) {
            return \$this->fields[\x27core\x27][\x27companyemail\x27][\x27value\x27];
        }
    }

    /**
     * @return Company
     */
    public function setOwner(?User \$owner = null)
    {
        \$this->isChanged(\x27owner\x27, \$owner);
        \$this->owner = \$owner;

        return \$this;
    }

    public function getOwner(): ?User
    {
        return \$this->owner;
    }

    /**
     * Returns the user to be used for permissions.
     *
     * @return User|int
     */
    public function getPermissionUser()
    {
        return \$this->getOwner() ?? \$this->getCreatedBy();
    }

    /**
     * @param int \$score
     *
     * @return Company
     */
    public function setScore(\$score)
    {
        \$score = (int) \$score;

        \$this->isChanged(\x27score\x27, \$score);
        \$this->score = \$score;

        return \$this;
    }

    /**
     * @return int
     */
    public function getScore()
    {
        return \$this->score;
    }

    /**
     * @return string|null
     */
    public function getName()
    {
        return \$this->name;
    }

    /**
     * @param string|null \$name
     *
     * @return Company
     */
    public function setName(\$name)
    {
        \$this->isChanged(\x27companyname\x27, \$name);
        \$this->name = \$name;

        return \$this;
    }

    /**
     * @return string|null
     */
    public function getEmail()
    {
        return \$this->email;
    }

    /**
     * @param string|null \$email
     *
     * @return Company
     */
    public function setEmail(\$email)
    {
        \$this->isChanged(\x27companyemail\x27, \$email);
        \$this->email = \$email;

        return \$this;
    }

    /**
     * @return string|null
     */
    public function getAddress1()
    {
        return \$this->address1;
    }

    /**
     * @param string|null \$address1
     *
     * @return Company
     */
    public function setAddress1(\$address1)
    {
        \$this->isChanged(\x27companyaddress1\x27, \$address1);
        \$this->address1 = \$address1;

        return \$this;
    }

    /**
     * @return string|null
     */
    public function getAddress2()
    {
        return \$this->address2;
    }

    /**
     * @param string|null \$address2
     *
     * @return Company
     */
    public function setAddress2(\$address2)
    {
        \$this->isChanged(\x27companyaddress2\x27, \$address2);
        \$this->address2 = \$address2;

        return \$this;
    }

    /**
     * @return string|null
     */
    public function getPhone()
    {
        return \$this->phone;
    }

    /**
     * @param string|null \$phone
     *
     * @return Company
     */
    public function setPhone(\$phone)
    {
        \$this->isChanged(\x27companyphone\x27, \$phone);
        \$this->phone = \$phone;

        return \$this;
    }

    /**
     * @return string|null
     */
    public function getCity()
    {
        return \$this->city;
    }

    /**
     * @param string|null \$city
     *
     * @return Company
     */
    public function setCity(\$city)
    {
        \$this->isChanged(\x27companycity\x27, \$city);
        \$this->city = \$city;

        return \$this;
    }

    /**
     * @return string|null
     */
    public function getState()
    {
        return \$this->state;
    }

    /**
     * @param string|null \$state
     *
     * @return Company
     */
    public function setState(\$state)
    {
        \$this->isChanged(\x27companystate\x27, \$state);
        \$this->state = \$state;

        return \$this;
    }

    /**
     * @return string|null
     */
    public function getZipcode()
    {
        return \$this->zipcode;
    }

    /**
     * @param string|null \$zipcode
     *
     * @return Company
     */
    public function setZipcode(\$zipcode)
    {
        \$this->isChanged(\x27companyzipcode\x27, \$zipcode);
        \$this->zipcode = \$zipcode;

        return \$this;
    }

    /**
     * @return string|null
     */
    public function getCountry()
    {
        return \$this->country;
    }

    /**
     * @param string|null \$country
     *
     * @return Company
     */
    public function setCountry(\$country)
    {
        \$this->isChanged(\x27companycountry\x27, \$country);
        \$this->country = \$country;

        return \$this;
    }

    /**
     * @return string|null
     */
    public function getWebsite()
    {
        return \$this->website;
    }

    /**
     * @param string|null \$website
     *
     * @return Company
     */
    public function setWebsite(\$website)
    {
        \$this->isChanged(\x27companywebsite\x27, \$website);
        \$this->website = \$website;

        return \$this;
    }

    /**
     * @return string|null
     */
    public function getIndustry()
    {
        return \$this->industry;
    }

    /**
     * @param string|null \$industry
     *
     * @return Company
     */
    public function setIndustry(\$industry)
    {
        \$this->isChanged(\x27companyindustry\x27, \$industry);
        \$this->industry = \$industry;

        return \$this;
    }

    /**
     * @return string|null
     */
    public function getDescription()
    {
        return \$this->description;
    }

    /**
     * @param string|null \$description
     *
     * @return Company
     */
    public function setDescription(\$description)
    {
        \$this->isChanged(\x27companydescription\x27, \$description);
        \$this->description = \$description;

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
        return "@bundles/LeadBundle/Entity/Company.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/Company.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/Company.php");
    }
}
