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

/* @bundles/WebhookBundle/Entity/WebhookQueue.php */
class __TwigTemplate_4a9b5cff8864cca654e612ae510ab1b6 extends Template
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

namespace Mautic\\WebhookBundle\\Entity;

use Doctrine\\DBAL\\Platforms\\MySQLPlatform;
use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;

class WebhookQueue
{
    public const TABLE_NAME = \x27webhook_queue\x27;

    private ?string \$id = null;

    private ?Webhook \$webhook = null;

    private ?\\DateTime \$dateAdded = null;

    private ?\\DateTimeImmutable \$dateModified = null; // @phpstan-ignore-line (BC: plain payload is fetched by ORM)

    /**
     * @var string|resource|null
     */
    private \$payloadCompressed;

    private ?Event \$event = null;

    private int \$retries = 0;

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);
        \$builder->setTable(WebhookQueue::TABLE_NAME)
            ->setCustomRepositoryClass(WebhookQueueRepository::class);
        \$builder->addBigIntIdField();
        \$builder->createManyToOne(\x27webhook\x27, \x27Webhook\x27)
            ->addJoinColumn(\x27webhook_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->build();
        \$builder->addNullableField(\x27dateAdded\x27, Types::DATETIME_MUTABLE, \x27date_added\x27);
        \$builder->addNullableField(\x27dateModified\x27, Types::DATETIME_IMMUTABLE, \x27date_modified\x27);
        \$builder->createField(\x27payloadCompressed\x27, Types::BLOB)
            ->columnName(\x27payload_compressed\x27)
            ->nullable()
            ->length(MySQLPlatform::LENGTH_LIMIT_MEDIUMBLOB)
            ->build();
        \$builder->createManyToOne(\x27event\x27, \x27Event\x27)
            ->inversedBy(\x27queues\x27)
            ->addJoinColumn(\x27event_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->build();
        \$builder->createField(\x27retries\x27, Types::SMALLINT)
            ->columnName(\x27retries\x27)
            ->option(\x27unsigned\x27, true)
            ->option(\x27default\x27, 0)
            ->build();
    }

    /**
     * @return string|null
     */
    public function getId()
    {
        return \$this->id;
    }

    /**
     * @return Webhook|null
     */
    public function getWebhook()
    {
        return \$this->webhook;
    }

    /**
     * @param Webhook|null \$webhook
     *
     * @return WebhookQueue
     */
    public function setWebhook(\$webhook)
    {
        \$this->webhook = \$webhook;

        return \$this;
    }

    /**
     * @return \\DateTimeInterface|null
     */
    public function getDateAdded()
    {
        return \$this->dateAdded;
    }

    /**
     * @param \\DateTime|null \$dateAdded
     *
     * @return WebhookQueue
     */
    public function setDateAdded(\$dateAdded)
    {
        \$this->dateAdded = \$dateAdded;

        return \$this;
    }

    /**
     * @return string|null
     */
    public function getPayload()
    {
        if (null === \$this->payloadCompressed) {
            // no payload is set
            return null;
        }

        \$payloadCompressed = \$this->payloadCompressed;

        if (is_resource(\$payloadCompressed)) {
            // compressed payload is fetched by ORM
            \$payloadCompressed = stream_get_contents(\$this->payloadCompressed);
        }

        return gzuncompress(\$payloadCompressed);
    }

    /**
     * @param string \$payload
     *
     * @return WebhookQueue
     */
    public function setPayload(\$payload)
    {
        \$this->payloadCompressed = gzcompress(\$payload, 9);

        return \$this;
    }

    /**
     * @return Event|null
     */
    public function getEvent()
    {
        return \$this->event;
    }

    /**
     * @param Event|null \$event
     *
     * @return WebhookQueue
     */
    public function setEvent(\$event)
    {
        \$this->event = \$event;

        return \$this;
    }

    public function getRetries(): int
    {
        return \$this->retries;
    }

    public function setRetries(int \$retries): WebhookQueue
    {
        \$this->retries = \$retries;

        return \$this;
    }

    public function getDateModified(): ?\\DateTimeImmutable
    {
        return \$this->dateModified;
    }

    public function setDateModified(?\\DateTimeImmutable \$dateModified): WebhookQueue
    {
        \$this->dateModified = \$dateModified;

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
        return "@bundles/WebhookBundle/Entity/WebhookQueue.php";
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
        return new Source("", "@bundles/WebhookBundle/Entity/WebhookQueue.php", "/var/www/html/mautic/app/bundles/WebhookBundle/Entity/WebhookQueue.php");
    }
}
