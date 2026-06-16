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

/* @bundles/WebhookBundle/Entity/Webhook.php */
class __TwigTemplate_dabe7dea2591e244ce986ed5f7548f67 extends Template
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

use ApiPlatform\\Metadata\\ApiResource;
use ApiPlatform\\Metadata\\Delete;
use ApiPlatform\\Metadata\\Get;
use ApiPlatform\\Metadata\\GetCollection;
use ApiPlatform\\Metadata\\Patch;
use ApiPlatform\\Metadata\\Post;
use ApiPlatform\\Metadata\\Put;
use Doctrine\\Common\\Collections\\ArrayCollection;
use Doctrine\\Common\\Collections\\Collection;
use Doctrine\\Common\\Collections\\Criteria;
use Doctrine\\Common\\Collections\\Order;
use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CategoryBundle\\Entity\\Category;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\FormEntity;
use Mautic\\CoreBundle\\Entity\\SkipModifiedInterface;
use Symfony\\Component\\Serializer\\Attribute\\Groups;
use Symfony\\Component\\Validator\\Constraints as Assert;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata;

#[ApiResource(
    shortName: \x27Webhooks\x27,
    operations: [
        new GetCollection(uriTemplate: \x27/webhooks\x27, security: \"is_granted(\x27webhook:webhooks:viewown\x27)\"),
        new Post(uriTemplate: \x27/webhooks\x27, security: \"is_granted(\x27webhook:webhooks:create\x27)\"),
        new Get(uriTemplate: \x27/webhooks/{id}\x27, security: \"is_granted(\x27webhook:webhooks:viewown\x27, object)\"),
        new Put(uriTemplate: \x27/webhooks/{id}\x27, security: \"is_granted(\x27webhook:webhooks:editown\x27, object)\"),
        new Patch(uriTemplate: \x27/webhooks/{id}\x27, security: \"is_granted(\x27webhook:webhooks:editother\x27, object)\"),
        new Delete(uriTemplate: \x27/webhooks/{id}\x27, security: \"is_granted(\x27webhook:webhooks:deleteown\x27, object)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27webhook:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
        \x27api_included\x27            => [\x27category\x27],
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27webhook:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class Webhook extends FormEntity implements SkipModifiedInterface
{
    public const LOGS_DISPLAY_LIMIT = 100;

    /**
     * @var ?int
     */
    #[Groups([\x27webhook:read\x27])]
    private \$id;

    /**
     * @var ?string
     */
    #[Groups([\x27webhook:read\x27, \x27webhook:write\x27])]
    private \$name;

    /**
     * @var string|null
     */
    #[Groups([\x27webhook:read\x27, \x27webhook:write\x27])]
    private \$description;

    /**
     * @var ?string
     */
    #[Groups([\x27webhook:read\x27, \x27webhook:write\x27])]
    private \$webhookUrl;

    /**
     * @var ?string
     */
    #[Groups([\x27webhook:read\x27, \x27webhook:write\x27])]
    private \$secret;

    /**
     * @var Category|null
     **/
    #[Groups([\x27webhook:read\x27, \x27webhook:write\x27])]
    private \$category;

    /**
     * @var Collection<int, Event>
     */
    #[Groups([\x27webhook:read\x27, \x27webhook:write\x27])]
    private \$events;

    /**
     * @var ArrayCollection<int, Log>
     */
    private \$logs;

    /**
     * @var array
     */
    private \$removedEvents = [];

    /**
     * @var mixed[]
     */
    #[Groups([\x27webhook:read\x27, \x27webhook:write\x27])]
    private \$payload;

    /**
     * Holds a simplified array of events, just an array of event types.
     * It\x27s used for API serializaiton.
     *
     * @var array
     */
    #[Groups([\x27webhook:read\x27, \x27webhook:write\x27])]
    private \$triggers = [];

    /**
     * ASC or DESC order for fetching order of the events when queue mode is on.
     * Null means use the global default.
     *
     * @var string|null
     */
    #[Groups([\x27webhook:read\x27, \x27webhook:write\x27])]
    private \$eventsOrderbyDir;

    private ?\\DateTimeImmutable \$markedUnhealthyAt      = null;
    private ?\\DateTimeImmutable \$unHealthySince         = null;
    private ?\\DateTimeImmutable \$lastNotificationSentAt = null;

    public function __construct()
    {
        \$this->events = new ArrayCollection();
        \$this->logs   = new ArrayCollection();
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);
        \$builder->setTable(\x27webhooks\x27)
            ->setCustomRepositoryClass(WebhookRepository::class);

        \$builder->addIdColumns();

        \$builder->addCategory();

        \$builder->createOneToMany(\x27events\x27, \x27Event\x27)
            ->orphanRemoval()
            ->setIndexBy(\x27eventType\x27)
            ->mappedBy(\x27webhook\x27)
            ->cascadePersist()
            ->cascadeMerge()
            ->cascadeDetach()
            ->build();

        \$builder->createOneToMany(\x27logs\x27, \x27Log\x27)->setOrderBy([\x27dateAdded\x27 => Order::Descending->value])
            ->fetchExtraLazy()
            ->mappedBy(\x27webhook\x27)
            ->cascadePersist()
            ->cascadeMerge()
            ->cascadeDetach()
            ->build();

        \$builder->addNamedField(\x27webhookUrl\x27, Types::TEXT, \x27webhook_url\x27);
        \$builder->addField(\x27secret\x27, Types::STRING);
        \$builder->addNullableField(\x27eventsOrderbyDir\x27, Types::STRING, \x27events_orderby_dir\x27);
        \$builder->addNullableField(\x27markedUnhealthyAt\x27, Types::DATETIME_IMMUTABLE, \x27marked_unhealthy_at\x27);
        \$builder->addNullableField(\x27unHealthySince\x27, Types::DATETIME_IMMUTABLE, \x27unhealthy_since\x27);
        \$builder->addNullableField(\x27lastNotificationSentAt\x27, Types::DATETIME_IMMUTABLE, \x27last_notification_sent_at\x27);
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27hook\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27name\x27,
                    \x27description\x27,
                    \x27webhookUrl\x27,
                    \x27secret\x27,
                    \x27eventsOrderbyDir\x27,
                    \x27category\x27,
                    \x27triggers\x27,
                ]
            )
            ->build();
    }

    public static function loadValidatorMetadata(ClassMetadata \$metadata): void
    {
        \$metadata->addPropertyConstraint(
            \x27name\x27,
            new NotBlank(
                [
                    \x27message\x27 => \x27mautic.core.name.required\x27,
                ]
            )
        );

        \$metadata->addPropertyConstraint(
            \x27webhookUrl\x27,
            new Assert\\Url(
                [
                    \x27message\x27 => \x27mautic.core.valid_url_required\x27,
                ]
            )
        );

        \$metadata->addPropertyConstraint(
            \x27webhookUrl\x27,
            new NotBlank(
                [
                    \x27message\x27 => \x27mautic.core.valid_url_required\x27,
                ]
            )
        );

        \$metadata->addPropertyConstraint(
            \x27eventsOrderbyDir\x27,
            new Assert\\Choice(
                [
                    null,
                    Order::Ascending->value,
                    Order::Descending->value,
                ]
            )
        );
    }

    /**
     * @return int
     */
    public function getId()
    {
        return \$this->id;
    }

    /**
     * @param string \$name
     *
     * @return Webhook
     */
    public function setName(\$name)
    {
        \$this->isChanged(\x27name\x27, \$name);
        \$this->name = \$name;

        return \$this;
    }

    /**
     * @return string
     */
    public function getName()
    {
        return \$this->name;
    }

    /**
     * @param string \$description
     *
     * @return Webhook
     */
    public function setDescription(\$description)
    {
        \$this->isChanged(\x27description\x27, \$description);
        \$this->description = \$description;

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
     * @param string \$webhookUrl
     *
     * @return Webhook
     */
    public function setWebhookUrl(\$webhookUrl)
    {
        \$this->isChanged(\x27webhookUrl\x27, \$webhookUrl);
        \$this->webhookUrl = \$webhookUrl;

        return \$this;
    }

    /**
     * @return string
     */
    public function getWebhookUrl()
    {
        return \$this->webhookUrl;
    }

    /**
     * @param ?string \$secret
     *
     * @return Webhook
     */
    public function setSecret(\$secret)
    {
        \$this->isChanged(\x27secret\x27, \$secret);
        \$this->secret = \$secret;

        return \$this;
    }

    /**
     * @return ?string
     */
    public function getSecret()
    {
        return \$this->secret;
    }

    /**
     * @return Webhook
     */
    public function setCategory(?Category \$category = null)
    {
        \$this->isChanged(\x27category\x27, \$category);
        \$this->category = \$category;

        return \$this;
    }

    /**
     * @return Category
     */
    public function getCategory()
    {
        return \$this->category;
    }

    /**
     * @return Collection<int, Event>
     */
    public function getEvents()
    {
        return \$this->events;
    }

    /**
     * @param Collection<int, Event> \$events
     *
     * @return \$this
     */
    public function setEvents(\$events)
    {
        \$this->isChanged(\x27events\x27, \$events);

        \$this->events = \$events;

        foreach (\$events as \$event) {
            \$event->setWebhook(\$this);
        }

        return \$this;
    }

    /**
     * This builds a simple array with subscribed events.
     */
    public function buildTriggers(): void
    {
        foreach (\$this->events as \$event) {
            \$this->triggers[] = \$event->getEventType();
        }
    }

    /**
     * Takes the array of triggers and builds events from them if they don\x27t exist already.
     */
    public function setTriggers(array \$triggers): void
    {
        foreach (\$triggers as \$key) {
            \$this->addTrigger(\$key);
        }
    }

    /**
     * Takes a trigger (event type) and builds the Event object form it if it doesn\x27t exist already.
     *
     * @param string \$key
     */
    public function addTrigger(\$key): bool
    {
        if (\$this->eventExists(\$key)) {
            return false;
        }

        \$event = new Event();
        \$event->setEventType(\$key);
        \$event->setWebhook(\$this);
        \$this->addEvent(\$event);

        return true;
    }

    /**
     * Check if an event exists comared to its type.
     *
     * @param string \$key
     */
    public function eventExists(\$key): bool
    {
        foreach (\$this->events as \$event) {
            if (\$event->getEventType() === \$key) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return \$this
     */
    public function addEvent(Event \$event)
    {
        \$this->isChanged(\x27events\x27, \$event);

        \$this->events[] = \$event;

        return \$this;
    }

    /**
     * @return \$this
     */
    public function removeEvent(Event \$event)
    {
        \$this->isChanged(\x27events\x27, \$event);
        \$this->removedEvents[] = \$event;
        \$this->events->removeElement(\$event);

        return \$this;
    }

    /**
     * @param string \$eventsOrderbyDir
     */
    public function setEventsOrderbyDir(\$eventsOrderbyDir)
    {
        \$this->isChanged(\x27eventsOrderbyDir\x27, \$eventsOrderbyDir);
        \$this->eventsOrderbyDir = \$eventsOrderbyDir;

        return \$this;
    }

    /**
     * @return string
     */
    public function getEventsOrderbyDir()
    {
        return \$this->eventsOrderbyDir;
    }

    /**
     * Get log entities.
     *
     * @return ArrayCollection<int,Log>
     */
    public function getLogs()
    {
        return \$this->logs;
    }

    /**
     * @return Collection<int,Log>
     */
    public function getLimitedLogs(): Collection
    {
        \$criteria = Criteria::create()
            ->setMaxResults(self::LOGS_DISPLAY_LIMIT);

        return \$this->logs->matching(\$criteria);
    }

    /**
     * @param ArrayCollection<int,Log> \$logs
     *
     * @return \$this
     */
    public function addLogs(\$logs)
    {
        \$this->logs = \$logs;

        /** @var Log \$log */
        foreach (\$logs as \$log) {
            \$log->setWebhook(\$this);
        }

        return \$this;
    }

    /**
     * @return \$this
     */
    public function addLog(Log \$log)
    {
        \$this->logs[] = \$log;

        return \$this;
    }

    /**
     * @return \$this
     */
    public function removeLog(Log \$log)
    {
        \$this->logs->removeElement(\$log);

        return \$this;
    }

    /**
     * @return array
     */
    public function getPayload()
    {
        return \$this->payload;
    }

    /**
     * @return Webhook
     */
    public function setPayload(\$payload)
    {
        \$this->payload = \$payload;

        return \$this;
    }

    public function wasModifiedRecently(): bool
    {
        \$dateModified = \$this->getDateModified();

        if (null === \$dateModified) {
            return false;
        }

        \$aWhileBack = (new \\DateTime())->modify(\x27-2 days\x27);

        if (\$dateModified < \$aWhileBack) {
            return false;
        }

        return true;
    }

    /**
     * @param string \$prop
     */
    protected function isChanged(\$prop, \$val)
    {
        \$getter  = \x27get\x27.ucfirst(\$prop);
        \$current = \$this->\$getter();
        if (\x27category\x27 == \$prop) {
            \$currentId = (\$current) ? \$current->getId() : \x27\x27;
            \$newId     = (\$val) ? \$val->getId() : null;
            if (\$currentId != \$newId) {
                \$this->changes[\$prop] = [\$currentId, \$newId];
            }
        } elseif (\x27events\x27 == \$prop) {
            \$this->changes[\$prop] = [];
        } elseif (\$current != \$val) {
            \$this->changes[\$prop] = [\$current, \$val];
        } else {
            parent::isChanged(\$prop, \$val);
        }
    }

    public function getMarkedUnhealthyAt(): ?\\DateTimeImmutable
    {
        return \$this->markedUnhealthyAt;
    }

    public function setMarkedUnhealthyAt(?\\DateTimeImmutable \$markedUnhealthyAt): Webhook
    {
        \$this->isChanged(\x27markedUnhealthyAt\x27, \$markedUnhealthyAt);
        \$this->markedUnhealthyAt = \$markedUnhealthyAt;

        return \$this;
    }

    public function getUnHealthySince(): ?\\DateTimeImmutable
    {
        return \$this->unHealthySince;
    }

    public function setUnHealthySince(?\\DateTimeImmutable \$unHealthySince): self
    {
        \$this->unHealthySince = \$unHealthySince;

        return \$this;
    }

    public function getLastNotificationSentAt(): ?\\DateTimeImmutable
    {
        return \$this->lastNotificationSentAt;
    }

    public function setLastNotificationSentAt(?\\DateTimeImmutable \$lastNotificationSentAt): self
    {
        \$this->lastNotificationSentAt = \$lastNotificationSentAt;

        return \$this;
    }

    /**
     * Do not update modified_by and date_modified fields if only DNC or manipulator was changed.
     * Avoid unnecessary update queries.
     */
    public function shouldSkipSettingModifiedProperties(): bool
    {
        \$changes = \$this->changes;

        unset(\$changes[\x27markedUnhealthyAt\x27]);
        unset(\$changes[\x27unHealthySince\x27]);
        unset(\$changes[\x27lastNotificationSentAt\x27]);

        return 0 === count(\$changes);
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
        return "@bundles/WebhookBundle/Entity/Webhook.php";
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
        return new Source("", "@bundles/WebhookBundle/Entity/Webhook.php", "/var/www/html/mautic/app/bundles/WebhookBundle/Entity/Webhook.php");
    }
}
