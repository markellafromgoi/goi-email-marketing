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

/* @bundles/CoreBundle/Entity/AuditLog.php */
class __TwigTemplate_e650e2b531ff674caa72fd22223d7cfd extends Template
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
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;

class AuditLog
{
    /**
     * @var string
     */
    protected \$id;

    /**
     * @var int
     */
    protected \$userId;

    /**
     * @var string
     */
    protected \$userName;

    /**
     * @var string
     */
    protected \$bundle;

    /**
     * @var string
     */
    protected \$object;

    /**
     * @var string
     */
    protected \$objectId;

    /**
     * @var string
     */
    protected \$action;

    /**
     * @var array
     */
    protected \$details = [];

    /**
     * @var \\DateTimeInterface
     */
    protected \$dateAdded;

    /**
     * @var string
     */
    protected \$ipAddress;

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27audit_log\x27)
            ->setCustomRepositoryClass(AuditLogRepository::class)
            ->addIndex([\x27object\x27, \x27object_id\x27], \x27object_search\x27)
            ->addIndex([\x27bundle\x27, \x27object\x27, \x27action\x27, \x27object_id\x27], \x27timeline_search\x27)
            ->addIndex([\x27date_added\x27], \x27date_added_index\x27);

        \$builder->addBigIntIdField();

        \$builder->createField(\x27userId\x27, \x27integer\x27)
            ->columnName(\x27user_id\x27)
            ->build();

        \$builder->createField(\x27userName\x27, \x27string\x27)
            ->columnName(\x27user_name\x27)
            ->build();

        \$builder->createField(\x27bundle\x27, \x27string\x27)
            ->length(50)
            ->build();

        \$builder->createField(\x27object\x27, \x27string\x27)
            ->length(50)
            ->build();

        \$builder->addBigIntIdField(\x27objectId\x27, \x27object_id\x27, false);

        \$builder->createField(\x27action\x27, \x27string\x27)
            ->length(50)
            ->build();

        \$builder->createField(\x27details\x27, \x27array\x27)
            ->nullable()
            ->build();

        \$builder->addDateAdded();

        \$builder->createField(\x27ipAddress\x27, \x27string\x27)
            ->columnName(\x27ip_address\x27)
            ->length(45)
            ->build();
    }

    /**
     * Get id.
     */
    public function getId(): int
    {
        return (int) \$this->id;
    }

    /**
     * Set userId.
     *
     * @param int \$userId
     *
     * @return AuditLog
     */
    public function setUserId(\$userId)
    {
        \$this->userId = \$userId;

        return \$this;
    }

    /**
     * Get userId.
     *
     * @return int
     */
    public function getUserId()
    {
        return \$this->userId;
    }

    /**
     * Set object.
     *
     * @param string \$object
     *
     * @return AuditLog
     */
    public function setObject(\$object)
    {
        \$this->object = \$object;

        return \$this;
    }

    /**
     * Get object.
     *
     * @return string
     */
    public function getObject()
    {
        return \$this->object;
    }

    /**
     * Set objectId.
     *
     * @param int \$objectId
     *
     * @return AuditLog
     */
    public function setObjectId(\$objectId)
    {
        \$this->objectId = (string) \$objectId;

        return \$this;
    }

    /**
     * Get objectId.
     */
    public function getObjectId(): int
    {
        return (int) \$this->objectId;
    }

    /**
     * Set action.
     *
     * @param string \$action
     *
     * @return AuditLog
     */
    public function setAction(\$action)
    {
        \$this->action = \$action;

        return \$this;
    }

    /**
     * Get action.
     *
     * @return string
     */
    public function getAction()
    {
        return \$this->action;
    }

    /**
     * Set details.
     *
     * @return AuditLog
     */
    public function setDetails(array \$details)
    {
        \$this->details = \$details;

        return \$this;
    }

    /**
     * Get details.
     *
     * @return array
     */
    public function getDetails()
    {
        return \$this->details;
    }

    /**
     * Set dateAdded.
     *
     * @param \\DateTime \$dateAdded
     *
     * @return AuditLog
     */
    public function setDateAdded(\$dateAdded)
    {
        \$this->dateAdded = \$dateAdded;

        return \$this;
    }

    /**
     * Get dateAdded.
     *
     * @return \\DateTimeInterface
     */
    public function getDateAdded()
    {
        return \$this->dateAdded;
    }

    /**
     * Set ipAddress.
     *
     * @param string \$ipAddress
     *
     * @return AuditLog
     */
    public function setIpAddress(\$ipAddress)
    {
        \$this->ipAddress = \$ipAddress;

        return \$this;
    }

    /**
     * Get ipAddress.
     *
     * @return string
     */
    public function getIpAddress()
    {
        return \$this->ipAddress;
    }

    /**
     * Set bundle.
     *
     * @param string \$bundle
     *
     * @return AuditLog
     */
    public function setBundle(\$bundle)
    {
        \$this->bundle = \$bundle;

        return \$this;
    }

    /**
     * Get bundle.
     *
     * @return string
     */
    public function getBundle()
    {
        return \$this->bundle;
    }

    /**
     * Set userName.
     *
     * @param string \$userName
     *
     * @return AuditLog
     */
    public function setUserName(\$userName)
    {
        \$this->userName = \$userName;

        return \$this;
    }

    /**
     * Get userName.
     *
     * @return string
     */
    public function getUserName()
    {
        return \$this->userName;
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
        return "@bundles/CoreBundle/Entity/AuditLog.php";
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
        return new Source("", "@bundles/CoreBundle/Entity/AuditLog.php", "/var/www/html/mautic/app/bundles/CoreBundle/Entity/AuditLog.php");
    }
}
