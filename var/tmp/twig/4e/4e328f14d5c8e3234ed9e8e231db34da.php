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

/* @bundles/WebhookBundle/Entity/Event.php */
class __TwigTemplate_faa1bc2559d9e49cbfcc51c29ba7b3a4 extends Template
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

namespace Mautic\\WebhookBundle\\Entity;

use Doctrine\\Common\\Collections\\ArrayCollection;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;

class Event
{
    /**
     * @var int
     */
    private \$id;

    /**
     * @var Webhook
     */
    private \$webhook;

    /**
     * @var ArrayCollection<int, WebhookQueue>
     */
    private \$queues;

    /**
     * @var string
     */
    private \$eventType;

    public function __construct()
    {
        \$this->queues = new ArrayCollection();
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);
        \$builder->setTable(\x27webhook_events\x27)
            ->setCustomRepositoryClass(EventRepository::class);

        \$builder->addId();

        \$builder->createManyToOne(\x27webhook\x27, \x27Webhook\x27)
            ->inversedBy(\x27events\x27)
            ->cascadeDetach()
            ->cascadeMerge()
            ->addJoinColumn(\x27webhook_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->build();

        \$builder->createOneToMany(\x27queues\x27, \x27WebhookQueue\x27)
            ->mappedBy(\x27event\x27)
            ->cascadeDetach()
            ->cascadeMerge()
            ->fetchExtraLazy()
            ->build();

        \$builder->createField(\x27eventType\x27, \x27string\x27)
            ->columnName(\x27event_type\x27)
            ->length(50)
            ->build();
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27event\x27)
            ->addListProperties(
                [
                    \x27eventType\x27,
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
     * @return Webhook
     */
    public function getWebhook()
    {
        return \$this->webhook;
    }

    /**
     * @return \$this
     */
    public function setWebhook(Webhook \$webhook)
    {
        \$this->webhook = \$webhook;

        return \$this;
    }

    /**
     * @return mixed
     */
    public function getEventType()
    {
        return \$this->eventType;
    }

    /**
     * @param mixed \$eventType
     */
    public function setEventType(\$eventType)
    {
        \$this->eventType = \$eventType;

        return \$this;
    }

    /**
     * @param ArrayCollection \$queues
     *
     * @return self
     */
    public function setQueues(\$queues)
    {
        \$this->queues = \$queues;

        return \$this;
    }

    /**
     * @return ArrayCollection
     */
    public function getQueues()
    {
        return \$this->queues;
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
        return "@bundles/WebhookBundle/Entity/Event.php";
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
        return new Source("", "@bundles/WebhookBundle/Entity/Event.php", "/var/www/html/mautic/app/bundles/WebhookBundle/Entity/Event.php");
    }
}
