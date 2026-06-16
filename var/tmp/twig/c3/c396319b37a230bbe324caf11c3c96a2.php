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

/* @bundles/LeadBundle/Entity/LeadCategory.php */
class __TwigTemplate_d89967cf0c4fa1f20ee917c235670e29 extends Template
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
use Mautic\\CategoryBundle\\Entity\\Category;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Symfony\\Component\\Serializer\\Attribute\\Groups;

#[ApiResource(
    shortName: \x27Contact Category\x27,
    operations: [
        new GetCollection(uriTemplate: \x27/contactcategories\x27, security: \"is_granted(\x27lead:leads:viewown\x27)\"),
        new Post(uriTemplate: \x27/contactcategories\x27, security: \"is_granted(\x27lead:leads:create\x27)\"),
        new Get(uriTemplate: \x27/contactcategories/{id}\x27, security: \"is_granted(\x27lead:leads:viewown\x27, object)\"),
        new Put(uriTemplate: \x27/contactcategories/{id}\x27, security: \"is_granted(\x27lead:leads:editown\x27, object)\"),
        new Patch(uriTemplate: \x27/contactcategories/{id}\x27, security: \"is_granted(\x27lead:leads:editother\x27, object)\"),
        new Delete(uriTemplate: \x27/contactcategories/{id}\x27, security: \"is_granted(\x27lead:leads:deleteown\x27, object)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27leadcategory:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
        \x27api_included\x27            => [\x27category\x27],
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27leadcategory:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class LeadCategory
{
    /**
     * @var int
     */
    #[Groups([\x27leadcategory:read\x27])]
    private \$id;

    /**
     * @var Category
     **/
    #[Groups([\x27leadcategory:read\x27, \x27leadcategory:write\x27])]
    private \$category;

    /**
     * @var Lead
     */
    #[Groups([\x27leadcategory:read\x27, \x27leadcategory:write\x27])]
    private \$lead;

    /**
     * @var \\DateTimeInterface
     */
    #[Groups([\x27leadcategory:read\x27, \x27leadcategory:write\x27])]
    private \$dateAdded;

    /**
     * @var bool
     */
    #[Groups([\x27leadcategory:read\x27, \x27leadcategory:write\x27])]
    private \$manuallyRemoved = false;

    /**
     * @var bool
     */
    #[Groups([\x27leadcategory:read\x27, \x27leadcategory:write\x27])]
    private \$manuallyAdded = false;

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27lead_categories\x27)
            ->setCustomRepositoryClass(LeadCategoryRepository::class);

        \$builder->addId();

        \$builder->createManyToOne(\x27category\x27, Category::class)
            ->addJoinColumn(\x27category_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->build();

        \$builder->createManyToOne(\x27lead\x27, Lead::class)
            ->addJoinColumn(\x27lead_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->isOwnershipParent()
            ->build();

        \$builder->addDateAdded();

        \$builder->createField(\x27manuallyRemoved\x27, \x27boolean\x27)
            ->columnName(\x27manually_removed\x27)
            ->build();

        \$builder->createField(\x27manuallyAdded\x27, \x27boolean\x27)
            ->columnName(\x27manually_added\x27)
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
     * @return \\DateTimeInterface
     */
    public function getDateAdded()
    {
        return \$this->dateAdded;
    }

    /**
     * @param \\DateTime \$date
     */
    public function setDateAdded(\$date): void
    {
        \$this->dateAdded = \$date;
    }

    /**
     * @return mixed
     */
    public function getLead()
    {
        return \$this->lead;
    }

    /**
     * @param mixed \$lead
     */
    public function setLead(\$lead): void
    {
        \$this->lead = \$lead;
    }

    /**
     * @return Category
     */
    public function getCategory()
    {
        return \$this->category;
    }

    /**
     * @param Category \$category
     */
    public function setCategory(\$category): void
    {
        \$this->category = \$category;
    }

    /**
     * @return bool
     */
    public function getManuallyRemoved()
    {
        return \$this->manuallyRemoved;
    }

    /**
     * @param bool \$manuallyRemoved
     */
    public function setManuallyRemoved(\$manuallyRemoved): void
    {
        \$this->manuallyRemoved = \$manuallyRemoved;
    }

    /**
     * @return bool
     */
    public function wasManuallyRemoved()
    {
        return \$this->manuallyRemoved;
    }

    /**
     * @return bool
     */
    public function getManuallyAdded()
    {
        return \$this->manuallyAdded;
    }

    /**
     * @param bool \$manuallyAdded
     */
    public function setManuallyAdded(\$manuallyAdded): void
    {
        \$this->manuallyAdded = \$manuallyAdded;
    }

    /**
     * @return bool
     */
    public function wasManuallyAdded()
    {
        return \$this->manuallyAdded;
    }

    public function getPermissionUser(): mixed
    {
        return \$this->getLead()?->getPermissionUser();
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
        return "@bundles/LeadBundle/Entity/LeadCategory.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/LeadCategory.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/LeadCategory.php");
    }
}
