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

/* @bundles/DynamicContentBundle/Entity/Stat.php */
class __TwigTemplate_a4ab1d81e3b6865e428942d30793111f extends Template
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

namespace Mautic\\DynamicContentBundle\\Entity;

use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\LeadBundle\\Entity\\Lead;

class Stat
{
    /**
     * @var string
     */
    private \$id;

    /**
     * @var DynamicContent|null
     */
    private \$dynamicContent;

    /**
     * @var Lead|null
     */
    private \$lead;

    /**
     * @var \\DateTimeInterface
     */
    private \$dateSent;

    /**
     * @var int|null
     */
    private \$sentCount;

    /**
     * @var int
     */
    private \$lastSent;

    /**
     * @var array
     */
    private \$sentDetails = [];

    /**
     * @var string|null
     */
    private \$source;

    /**
     * @var int|null
     */
    private \$sourceId;

    /**
     * @var array
     */
    private \$tokens = [];

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27dynamic_content_stats\x27)
            ->setCustomRepositoryClass(StatRepository::class)
            ->addIndex([\x27dynamic_content_id\x27, \x27lead_id\x27], \x27stat_dynamic_content_search\x27)
            ->addIndex([\x27source\x27, \x27source_id\x27], \x27stat_dynamic_content_source_search\x27)
            ->addIndex([\x27date_sent\x27], \x27stat_dynamic_content_date_sent\x27);

        \$builder->addBigIntIdField();

        \$builder->createManyToOne(\x27dynamicContent\x27, \x27DynamicContent\x27)
            ->inversedBy(\x27stats\x27)
            ->addJoinColumn(\x27dynamic_content_id\x27, \x27id\x27, true, false, \x27SET NULL\x27)
            ->build();

        \$builder->addLead(true, \x27SET NULL\x27);

        \$builder->createField(\x27dateSent\x27, \x27datetime\x27)
            ->columnName(\x27date_sent\x27)
            ->build();

        \$builder->createField(\x27source\x27, \x27string\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27sourceId\x27, \x27integer\x27)
            ->columnName(\x27source_id\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27tokens\x27, \x27array\x27)
            ->nullable()
            ->build();

        \$builder->addNullableField(\x27sentCount\x27, \x27integer\x27, \x27sent_count\x27);

        \$builder->addNullableField(\x27lastSent\x27, \x27datetime\x27, \x27last_sent\x27);

        \$builder->addNullableField(\x27sentDetails\x27, \x27array\x27, \x27sent_details\x27);
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27stat\x27)
            ->addProperties(
                [
                    \x27id\x27,
                    \x27dateSent\x27,
                    \x27source\x27,
                    \x27sentCount\x27,
                    \x27lastSent\x27,
                    \x27sourceId\x27,
                    \x27lead\x27,
                    \x27dynamicContent\x27,
                ]
            )
            ->build();
    }

    public function addSentDetails(\$details): void
    {
        \$this->sentDetails[] = \$details;

        ++\$this->sentCount;
    }

    /**
     * Up the sent count.
     *
     * @return Stat
     */
    public function upSentCount()
    {
        \$count           = (int) \$this->sentCount + 1;
        \$this->sentCount = \$count;

        return \$this;
    }

    public function getId(): int
    {
        return (int) \$this->id;
    }

    /**
     * @param int \$id
     */
    public function setId(\$id): void
    {
        \$this->id = (string) \$id;
    }

    /**
     * @return DynamicContent
     */
    public function getDynamicContent()
    {
        return \$this->dynamicContent;
    }

    public function setDynamicContent(DynamicContent \$dynamicContent): void
    {
        \$this->dynamicContent = \$dynamicContent;
    }

    /**
     * @return Lead
     */
    public function getLead()
    {
        return \$this->lead;
    }

    /**
     * @param Lead \$lead
     */
    public function setLead(\$lead): void
    {
        \$this->lead = \$lead;
    }

    /**
     * @return \\DateTimeInterface
     */
    public function getDateSent()
    {
        return \$this->dateSent;
    }

    /**
     * @param \\DateTime \$dateSent
     */
    public function setDateSent(\$dateSent): void
    {
        \$this->dateSent = \$dateSent;
    }

    /**
     * @return int
     */
    public function getSentCount()
    {
        return \$this->sentCount;
    }

    /**
     * @param int \$sentCount
     */
    public function setSentCount(\$sentCount): void
    {
        \$this->sentCount = \$sentCount;
    }

    /**
     * @return int
     */
    public function getLastSent()
    {
        return \$this->lastSent;
    }

    /**
     * @param int \$lastSent
     */
    public function setLastSent(\$lastSent): void
    {
        \$this->lastSent = \$lastSent;
    }

    /**
     * @return array
     */
    public function getSentDetails()
    {
        return \$this->sentDetails;
    }

    /**
     * @param array \$sentDetails
     */
    public function setSentDetails(\$sentDetails): void
    {
        \$this->sentDetails = \$sentDetails;
    }

    /**
     * @return string
     */
    public function getSource()
    {
        return \$this->source;
    }

    /**
     * @param string \$source
     */
    public function setSource(\$source): void
    {
        \$this->source = \$source;
    }

    /**
     * @return int
     */
    public function getSourceId()
    {
        return \$this->sourceId;
    }

    /**
     * @param int \$sourceId
     */
    public function setSourceId(\$sourceId): void
    {
        \$this->sourceId = \$sourceId;
    }

    /**
     * @return array
     */
    public function getTokens()
    {
        return \$this->tokens;
    }

    /**
     * @param array \$tokens
     */
    public function setTokens(\$tokens): void
    {
        \$this->tokens = \$tokens;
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
        return "@bundles/DynamicContentBundle/Entity/Stat.php";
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
        return new Source("", "@bundles/DynamicContentBundle/Entity/Stat.php", "/var/www/html/mautic/app/bundles/DynamicContentBundle/Entity/Stat.php");
    }
}
