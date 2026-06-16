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

/* @bundles/LeadBundle/Entity/LeadEventLog.php */
class __TwigTemplate_9a213fad9e2571e9aa21bd33202b4c12 extends Template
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

use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;

/**
 * Store here contact events.
 */
class LeadEventLog
{
    /**
     * @var string
     */
    public const INDEX_SEARCH = \x27IDX_SEARCH\x27;

    /**
     * @var string
     */
    protected \$id;

    /**
     * @var Lead|null
     */
    protected \$lead;

    /**
     * @var int|null
     */
    protected \$userId;

    /**
     * @var string|null
     */
    protected \$userName;

    /**
     * @var string|null
     */
    protected \$bundle;

    /**
     * @var string|null
     */
    protected \$object;

    /**
     * @var int|null
     */
    protected \$objectId;

    /**
     * @var string|null
     */
    protected \$action;

    /**
     * @var \\DateTimeInterface
     */
    protected \$dateAdded;

    /**
     * @var array|null
     */
    private \$properties = [];

    public function __construct()
    {
        \$this->setDateAdded(new \\DateTime());
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);
        \$builder->setTable(\x27lead_event_log\x27)
            ->setCustomRepositoryClass(LeadEventLogRepository::class)
            ->addIndex([\x27lead_id\x27], \x27lead_id_index\x27)
            ->addIndex([\x27object\x27, \x27object_id\x27], \x27lead_object_index\x27)
            ->addIndex([\x27bundle\x27, \x27object\x27, \x27action\x27, \x27object_id\x27], \x27lead_timeline_index\x27)
            ->addIndex([\x27bundle\x27, \x27object\x27, \x27action\x27, \x27object_id\x27, \x27date_added\x27], self::INDEX_SEARCH)
            ->addIndex([\x27action\x27], \x27lead_timeline_action_index\x27)
            ->addIndex([\x27date_added\x27], \x27lead_date_added_index\x27)
            ->addBigIntIdField()
            ->addNullableField(\x27userId\x27, Types::INTEGER, \x27user_id\x27)
            ->addNullableField(\x27userName\x27, Types::STRING, \x27user_name\x27)
            ->addNullableField(\x27bundle\x27, Types::STRING)
            ->addNullableField(\x27object\x27, Types::STRING)
            ->addNullableField(\x27action\x27, Types::STRING)
            ->addNullableField(\x27objectId\x27, Types::INTEGER, \x27object_id\x27)
            ->addNamedField(\x27dateAdded\x27, Types::DATETIME_MUTABLE, \x27date_added\x27)
            ->addNullableField(\x27properties\x27, Types::JSON);

        \$builder->createManyToOne(\x27lead\x27, Lead::class)
            ->addJoinColumn(\x27lead_id\x27, \x27id\x27, true, false, \x27CASCADE\x27)
            ->inversedBy(\x27eventLog\x27)
            ->build();
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27import\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27leadId\x27,
                    \x27userId\x27,
                    \x27userName\x27,
                    \x27bundle\x27,
                    \x27object\x27,
                    \x27action\x27,
                    \x27objectId\x27,
                    \x27dateAdded\x27,
                    \x27properties\x27,
                ]
            )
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
     * Set lead.
     *
     * @return LeadEventLog
     */
    public function setLead(Lead \$lead)
    {
        \$this->lead = \$lead;

        return \$this;
    }

    /**
     * Get lead.
     *
     * @return Lead|null
     */
    public function getLead()
    {
        return \$this->lead;
    }

    /**
     * Set userId.
     *
     * @param int \$userId
     *
     * @return LeadEventLog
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
     * @return LeadEventLog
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
     * @return LeadEventLog
     */
    public function setObjectId(\$objectId)
    {
        \$this->objectId = \$objectId;

        return \$this;
    }

    /**
     * Get objectId.
     *
     * @return int
     */
    public function getObjectId()
    {
        return \$this->objectId;
    }

    /**
     * Set action.
     *
     * @param string \$action
     *
     * @return LeadEventLog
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
     * Set properties.
     *
     * @return LeadEventLog
     */
    public function setProperties(array \$properties)
    {
        \$this->properties = \$properties;

        return \$this;
    }

    /**
     * Set one property into the properties array.
     *
     * @param string \$key
     * @param string \$value
     *
     * @return LeadEventLog
     */
    public function addProperty(\$key, \$value)
    {
        \$this->properties[\$key] = \$value;

        return \$this;
    }

    /**
     * Get properties.
     *
     * @return array
     */
    public function getProperties()
    {
        return \$this->properties;
    }

    /**
     * Set dateAdded.
     *
     * @param \\DateTime \$dateAdded
     *
     * @return LeadEventLog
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
     * Set bundle.
     *
     * @param string \$bundle
     *
     * @return LeadEventLog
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
     * @return LeadEventLog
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
        return "@bundles/LeadBundle/Entity/LeadEventLog.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/LeadEventLog.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/LeadEventLog.php");
    }
}
