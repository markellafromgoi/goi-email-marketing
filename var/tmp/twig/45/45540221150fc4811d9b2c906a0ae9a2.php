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

/* @bundles/CoreBundle/Entity/FormEntity.php */
class __TwigTemplate_bae366853a2a72315ed4c07d41b4de48 extends Template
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

namespace Mautic\\CoreBundle\\Entity;

use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\UserBundle\\Entity\\User;
use Symfony\\Component\\Serializer\\Attribute\\Groups;

class FormEntity extends CommonEntity
{
    /**
     * @var bool
     */
    #[Groups([
        \x27category:read\x27, \x27category:write\x27,
        \x27notification:read\x27, \x27notification:write\x27,
        \x27company:read\x27, \x27company:write\x27,
        \x27leadfield:read\x27, \x27leadfield:write\x27,
        \x27page:read\x27, \x27page:write\x27,
        \x27campaign:read\x27, \x27campaign:write\x27,
        \x27point:read\x27, \x27point:write\x27,
        \x27trigger:read\x27, \x27trigger:write\x27,
        \x27message:read\x27, \x27message:write\x27,
        \x27focus:read\x27, \x27focus:write\x27,
        \x27sms:read\x27, \x27sms:write\x27,
        \x27asset:read\x27, \x27asset:write\x27,
        \x27dynamicContent:read\x27, \x27dynamicContent:write\x27,
        \x27form:read\x27, \x27form:write\x27,
        \x27stage:read\x27, \x27stage:write\x27,
        \x27segment:read\x27, \x27segment:write\x27,
        \x27email:read\x27, \x27email:write\x27,
    ])]
    private \$isPublished = true;

    /**
     * @var \\DateTimeInterface|null
     */
    #[Groups([
        \x27category:read\x27, \x27category:write\x27,
        \x27notification:read\x27, \x27notification:write\x27,
        \x27company:read\x27, \x27company:write\x27,
        \x27leadfield:read\x27, \x27leadfield:write\x27,
        \x27page:read\x27, \x27page:write\x27,
        \x27campaign:read\x27, \x27campaign:write\x27,
        \x27point:read\x27, \x27point:write\x27,
        \x27trigger:read\x27, \x27trigger:write\x27,
        \x27message:read\x27, \x27message:write\x27,
        \x27focus:read\x27, \x27focus:write\x27,
        \x27asset:read\x27, \x27asset:write\x27,
        \x27sms:read\x27, \x27sms:write\x27,
        \x27segment:read\x27, \x27segment:write\x27,
        \x27email:read\x27, \x27email:write\x27,
        \x27dynamicContent:read\x27, \x27dynamicContent:write\x27,
        \x27form:read\x27, \x27form:write\x27,
        \x27stage:read\x27, \x27stage:write\x27,
    ])]
    private \$dateAdded;

    /**
     * @var int|null
     */
    private \$createdBy;

    /**
     * @var string|null
     */
    private \$createdByUser;

    /**
     * @var \\DateTimeInterface|null
     */
    #[Groups([
        \x27category:read\x27, \x27category:write\x27,
        \x27notification:read\x27, \x27notification:write\x27,
        \x27company:read\x27, \x27company:write\x27,
        \x27leadfield:read\x27, \x27leadfield:write\x27,
        \x27page:read\x27, \x27page:write\x27,
        \x27campaign:read\x27, \x27campaign:write\x27,
        \x27point:read\x27, \x27point:write\x27,
        \x27trigger:read\x27, \x27trigger:write\x27,
        \x27message:read\x27, \x27message:write\x27,
        \x27focus:read\x27, \x27focus:write\x27,
        \x27dynamicContent:read\x27, \x27dynamicContent:write\x27,
        \x27form:read\x27, \x27form:write\x27,
        \x27stage:read\x27, \x27stage:write\x27,
        \x27segment:read\x27, \x27segment:write\x27,
        \x27asset:read\x27, \x27asset:write\x27,
    ])]
    private \$dateModified;

    /**
     * @var int|null
     */
    private \$modifiedBy;

    /**
     * @var string|null
     */
    private \$modifiedByUser;

    /**
     * @var \\DateTimeInterface|null
     */
    private \$checkedOut;

    /**
     * @var int|null
     */
    private \$checkedOutBy;

    /**
     * @var string|null
     */
    private \$checkedOutByUser;

    /**
     * @var array
     */
    protected \$changes = [];

    /**
     * @var bool
     */
    protected \$new = false;

    /**
     * @var int|null
     */
    public \$deletedId;

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setMappedSuperClass();

        \$builder->createField(\x27isPublished\x27, \x27boolean\x27)
            ->columnName(\x27is_published\x27)
            ->build();

        \$builder->addDateAdded(true);

        \$builder->createField(\x27createdBy\x27, \x27integer\x27)
            ->columnName(\x27created_by\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27createdByUser\x27, \x27string\x27)
            ->columnName(\x27created_by_user\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27dateModified\x27, \x27datetime\x27)
            ->columnName(\x27date_modified\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27modifiedBy\x27, \x27integer\x27)
            ->columnName(\x27modified_by\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27modifiedByUser\x27, \x27string\x27)
            ->columnName(\x27modified_by_user\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27checkedOut\x27, \x27datetime\x27)
            ->columnName(\x27checked_out\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27checkedOutBy\x27, \x27integer\x27)
            ->columnName(\x27checked_out_by\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27checkedOutByUser\x27, \x27string\x27)
            ->columnName(\x27checked_out_by_user\x27)
            ->nullable()
            ->build();
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27publish\x27)
            ->addListProperties(
                [
                    \x27isPublished\x27,
                    \x27dateAdded\x27,
                    \x27dateModified\x27,
                ]
            )
            ->addProperties(
                [
                    \x27createdBy\x27,
                    \x27createdByUser\x27,
                    \x27dateModified\x27,
                    \x27modifiedBy\x27,
                    \x27modifiedByUser\x27,
                ]
            )
            ->build();
    }

    /**
     * Clear dates on clone.
     */
    public function __clone()
    {
        \$this->dateAdded    = null;
        \$this->dateModified = new \\DateTime();
        \$this->checkedOut   = null;
        \$this->isPublished  = false;
        \$this->createdBy    = null;
        \$this->changes      = [];
    }

    /**
     * Check publish status with option to check against category, publish up and down dates.
     *
     * @param bool \$checkPublishStatus
     * @param bool \$checkCategoryStatus
     *
     * @return bool
     */
    public function isPublished(\$checkPublishStatus = true, \$checkCategoryStatus = true)
    {
        if (\$checkPublishStatus && method_exists(\$this, \x27getPublishUp\x27)) {
            \$status = \$this->getPublishStatus();
            if (\x27published\x27 == \$status) {
                // check to see if there is a category to check
                if (\$checkCategoryStatus && method_exists(\$this, \x27getCategory\x27)) {
                    \$category = \$this->getCategory();
                    if (null !== \$category && !\$category->isPublished()) {
                        return false;
                    }
                }
            }

            return \x27published\x27 === \$status;
        }

        return \$this->getIsPublished();
    }

    /**
     * Set dateAdded.
     *
     * @param \\DateTime \$dateAdded
     *
     * @return \$this
     */
    public function setDateAdded(\$dateAdded)
    {
        \$this->dateAdded = \$dateAdded;

        return \$this;
    }

    /**
     * Get dateAdded.
     *
     * @return \\DateTimeInterface|null
     */
    public function getDateAdded()
    {
        return \$this->dateAdded;
    }

    /**
     * Set dateModified.
     *
     * @param \\DateTime \$dateModified
     *
     * @return \$this
     */
    public function setDateModified(\$dateModified)
    {
        \$this->isChanged(\x27dateModified\x27, \$dateModified);
        \$this->dateModified = \$dateModified;

        return \$this;
    }

    /**
     * Get dateModified.
     *
     * @return \\DateTimeInterface|null
     */
    public function getDateModified()
    {
        return \$this->dateModified;
    }

    /**
     * Set checkedOut.
     *
     * @param \\DateTime \$checkedOut
     *
     * @return \$this
     */
    public function setCheckedOut(\$checkedOut)
    {
        \$this->checkedOut = \$checkedOut;

        return \$this;
    }

    /**
     * Get checkedOut.
     *
     * @return \\DateTimeInterface
     */
    public function getCheckedOut()
    {
        return \$this->checkedOut;
    }

    /**
     * @param User|int|null \$createdBy
     *
     * @return \$this
     */
    public function setCreatedBy(\$createdBy = null)
    {
        if (null != \$createdBy && !\$createdBy instanceof User) {
            \$this->createdBy = \$createdBy;
        } else {
            \$this->createdBy = (null != \$createdBy) ? \$createdBy->getId() : null;
            if (null != \$createdBy) {
                \$this->createdByUser = \$createdBy->getName();
            }
        }

        return \$this;
    }

    /**
     * Get createdBy.
     *
     * @return int
     */
    public function getCreatedBy()
    {
        return \$this->createdBy;
    }

    /**
     * Set modifiedBy.
     *
     * @param User|int|null \$modifiedBy
     *
     * @return mixed
     */
    public function setModifiedBy(\$modifiedBy = null)
    {
        if (null != \$modifiedBy && !\$modifiedBy instanceof User) {
            \$this->modifiedBy = \$modifiedBy;
        } else {
            \$this->modifiedBy = (null != \$modifiedBy) ? \$modifiedBy->getId() : null;

            if (null != \$modifiedBy) {
                \$this->modifiedByUser = \$modifiedBy->getName();
            }
        }

        return \$this;
    }

    /**
     * Get modifiedBy.
     *
     * @return int|null
     */
    public function getModifiedBy()
    {
        return \$this->modifiedBy;
    }

    /**
     * Set checkedOutBy.
     *
     * @param User \$checkedOutBy
     *
     * @return mixed
     */
    public function setCheckedOutBy(\$checkedOutBy = null)
    {
        if (null != \$checkedOutBy && !\$checkedOutBy instanceof User) {
            \$this->checkedOutBy = \$checkedOutBy;
        } else {
            \$this->checkedOutBy = (null != \$checkedOutBy) ? \$checkedOutBy->getId() : null;

            if (null != \$checkedOutBy) {
                \$this->checkedOutByUser = \$checkedOutBy->getName();
            }
        }

        return \$this;
    }

    /**
     * Get checkedOutBy.
     *
     * @return User
     */
    public function getCheckedOutBy()
    {
        return \$this->checkedOutBy;
    }

    /**
     * Set isPublished.
     *
     * @param bool \$isPublished
     *
     * @return \$this
     */
    public function setIsPublished(\$isPublished)
    {
        \$this->isChanged(\x27isPublished\x27, (bool) \$isPublished);

        \$this->isPublished = (bool) \$isPublished;

        return \$this;
    }

    /**
     * Get isPublished.
     *
     * @return bool
     */
    public function getIsPublished()
    {
        return \$this->isPublished;
    }

    /**
     * Check the publish status of an entity based on publish up and down datetimes.
     *
     * @return string early|expired|published|unpublished
     *
     * @throws \\BadMethodCallException
     */
    public function getPublishStatus()
    {
        \$dt      = new DateTimeHelper();
        \$current = \$dt->getLocalDateTime();
        if (!\$this->isPublished(false)) {
            return \x27unpublished\x27;
        }

        \$status = \x27published\x27;
        if (method_exists(\$this, \x27getPublishUp\x27)) {
            \$up = \$this->getPublishUp();
            if (!empty(\$up) && \$current < \$up) {
                \$status = \x27pending\x27;
            }
        }
        if (method_exists(\$this, \x27getPublishDown\x27)) {
            \$down = \$this->getPublishDown();
            if (!empty(\$down) && \$current >= \$down) {
                \$status = \x27expired\x27;
            }
        }

        return \$status;
    }

    /**
     * @return bool
     */
    public function isNew()
    {
        if (\$this->new) {
            return true;
        }

        if (!method_exists(\$this, \x27getId\x27)) {
            return true;
        }

        return !\$this->getId();
    }

    /**
     * Set this entity as new in case it has to be saved prior to the events.
     */
    public function setNew(): void
    {
        \$this->new = true;
    }

    /**
     * @return string
     */
    public function getCheckedOutByUser()
    {
        return \$this->checkedOutByUser;
    }

    /**
     * @return string
     */
    public function getCreatedByUser()
    {
        return \$this->createdByUser;
    }

    /**
     * @return string
     */
    public function getModifiedByUser()
    {
        return \$this->modifiedByUser;
    }

    /**
     * @param mixed \$createdByUser
     *
     * @return \$this
     */
    public function setCreatedByUser(\$createdByUser)
    {
        \$this->createdByUser = \$createdByUser;

        return \$this;
    }

    /**
     * @param mixed \$modifiedByUser
     *
     * @return \$this
     */
    public function setModifiedByUser(\$modifiedByUser)
    {
        \$this->modifiedByUser = \$modifiedByUser;

        return \$this;
    }

    /**
     * @param mixed \$checkedOutByUser
     *
     * @return \$this
     */
    public function setCheckedOutByUser(\$checkedOutByUser)
    {
        \$this->checkedOutByUser = \$checkedOutByUser;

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
        return "@bundles/CoreBundle/Entity/FormEntity.php";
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
        return new Source("", "@bundles/CoreBundle/Entity/FormEntity.php", "/var/www/html/mautic/app/bundles/CoreBundle/Entity/FormEntity.php");
    }
}
