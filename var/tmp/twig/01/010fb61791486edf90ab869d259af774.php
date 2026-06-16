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

/* @bundles/CampaignBundle/Entity/Campaign.php */
class __TwigTemplate_2aebabef40cf20067e95a03522d9b62d extends Template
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

namespace Mautic\\CampaignBundle\\Entity;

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
use Mautic\\CampaignBundle\\Validator\\Constraints\\NoOrphanEvents;
use Mautic\\CategoryBundle\\Entity\\Category;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\FormEntity;
use Mautic\\CoreBundle\\Entity\\OptimisticLockInterface;
use Mautic\\CoreBundle\\Entity\\OptimisticLockTrait;
use Mautic\\CoreBundle\\Entity\\UuidInterface;
use Mautic\\CoreBundle\\Entity\\UuidTrait;
use Mautic\\FormBundle\\Entity\\Form;
use Mautic\\LeadBundle\\Entity\\Lead as Contact;
use Mautic\\LeadBundle\\Entity\\LeadList;
use Mautic\\ProjectBundle\\Entity\\Project;
use Mautic\\ProjectBundle\\Entity\\ProjectTrait;
use Symfony\\Component\\Serializer\\Attribute\\Groups;
use Symfony\\Component\\Validator\\Constraints as Assert;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata;

#[ApiResource(
    operations: [
        new GetCollection(security: \"is_granted(\x27campaign:campaigns:viewown\x27)\"),
        new Post(security: \"is_granted(\x27campaign:campaigns:create\x27)\"),
        new Get(security: \"is_granted(\x27campaign:campaigns:viewown\x27, object)\"),
        new Put(security: \"is_granted(\x27campaign:campaigns:editown\x27, object)\"),
        new Patch(security: \"is_granted(\x27campaign:campaigns:editother\x27, object)\"),
        new Delete(security: \"is_granted(\x27campaign:campaigns:deleteown\x27, object)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27campaign:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
        \x27api_included\x27            => [\x27category\x27, \x27events\x27, \x27lists\x27, \x27forms\x27, \x27fields\x27, \x27actions\x27],
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27campaign:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class Campaign extends FormEntity implements OptimisticLockInterface, UuidInterface
{
    use UuidTrait;

    use OptimisticLockTrait;

    use ProjectTrait;

    public const TABLE_NAME  = \x27campaigns\x27;
    public const ENTITY_NAME = \x27campaign\x27;

    /**
     * @var int
     */
    #[Groups([\x27campaign:read\x27, \x27campaign:write\x27])]
    private \$id;

    /**
     * @var string|null
     */
    #[Groups([\x27campaign:read\x27, \x27campaign:write\x27])]
    private \$name;

    /**
     * @var string|null
     */
    #[Groups([\x27campaign:read\x27, \x27campaign:write\x27])]
    private \$description;

    /**
     * @var \\DateTimeInterface|null
     */
    #[Groups([\x27campaign:read\x27, \x27campaign:write\x27])]
    private \$publishUp;

    /**
     * @var \\DateTimeInterface|null
     */
    #[Groups([\x27campaign:read\x27, \x27campaign:write\x27])]
    private \$publishDown;

    #[Groups([\x27campaign:read\x27, \x27campaign:write\x27])]
    public ?\\DateTimeInterface \$deleted = null;

    // see Mautic\\CampaignBundle\\Enum\\RepublishBehavior for available values.
    #[Groups([\x27campaign:read\x27, \x27campaign:write\x27])]
    private ?string \$republishBehavior = null;

    /**
     * @var Category|null
     **/
    #[Groups([\x27campaign:read\x27, \x27campaign:write\x27])]
    private \$category;

    /**
     * @var Collection<int, Event>|ArrayCollection<int, Event>
     */
    #[Groups([\x27campaign:read\x27, \x27campaign:write\x27])]
    private \$events;

    /**
     * @var ArrayCollection<int, Lead>
     */
    #[Groups([\x27campaign:read\x27, \x27campaign:write\x27])]
    private Collection \$leads;

    /**
     * @var Collection<int, LeadList>
     */
    #[Groups([\x27campaign:read\x27, \x27campaign:write\x27])]
    private Collection \$lists;

    /**
     * @var Collection<int, Form>
     */
    #[Groups([\x27campaign:read\x27, \x27campaign:write\x27])]
    private Collection \$forms;

    #[Groups([\x27campaign:read\x27, \x27campaign:write\x27])]
    private array \$canvasSettings = [];

    #[Groups([\x27campaign:read\x27, \x27campaign:write\x27])]
    private bool \$allowRestart = false;

    public function __construct()
    {
        \$this->events = new ArrayCollection();
        \$this->leads  = new ArrayCollection();
        \$this->lists  = new ArrayCollection();
        \$this->forms  = new ArrayCollection();
        \$this->initializeProjects();
    }

    public function __clone()
    {
        \$this->leads  = new ArrayCollection();
        \$this->events = new ArrayCollection();
        \$this->lists  = new ArrayCollection();
        \$this->forms  = new ArrayCollection();
        \$this->id     = null;

        parent::__clone();
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(self::TABLE_NAME)
            ->setCustomRepositoryClass(CampaignRepository::class);

        \$builder->addIdColumns();

        \$builder->addPublishDates();

        \$builder->createField(\x27republishBehavior\x27, Types::STRING)
            ->columnName(\x27republish_behavior\x27)
            ->nullable()
            ->length(32)
            ->build();

        \$builder->addCategory();

        \$builder->createOneToMany(\x27events\x27, Event::class)
            ->setIndexBy(\x27id\x27)
            ->setOrderBy([\x27order\x27 => \x27ASC\x27])
            ->mappedBy(\x27campaign\x27)
            ->cascadeAll()
            ->fetchExtraLazy()
            ->build();

        \$builder->createOneToMany(\x27leads\x27, Lead::class)
            ->mappedBy(\x27campaign\x27)
            ->fetchExtraLazy()
            ->build();

        \$builder->createManyToMany(\x27lists\x27, LeadList::class)
            ->setJoinTable(\x27campaign_leadlist_xref\x27)
            ->setIndexBy(\x27id\x27)
            ->addInverseJoinColumn(\x27leadlist_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->addJoinColumn(\x27campaign_id\x27, \x27id\x27, true, false, \x27CASCADE\x27)
            ->build();

        \$builder->createManyToMany(\x27forms\x27, Form::class)
            ->setJoinTable(\x27campaign_form_xref\x27)
            ->setIndexBy(\x27id\x27)
            ->addInverseJoinColumn(\x27form_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->addJoinColumn(\x27campaign_id\x27, \x27id\x27, true, false, \x27CASCADE\x27)
            ->build();

        \$builder->createField(\x27canvasSettings\x27, \x27array\x27)
            ->columnName(\x27canvas_settings\x27)
            ->nullable()
            ->build();

        \$builder->addNamedField(\x27allowRestart\x27, \x27boolean\x27, \x27allow_restart\x27);
        \$builder->addNullableField(\x27deleted\x27, \x27datetime\x27);

        self::addVersionField(\$builder);
        static::addUuidField(\$builder);
        self::addProjectsField(\$builder, \x27campaign_projects_xref\x27, \x27campaign_id\x27);
    }

    public static function loadValidatorMetadata(ClassMetadata \$metadata): void
    {
        \$metadata->addPropertyConstraint(
            \x27name\x27,
            new Assert\\NotBlank(
                [
                    \x27message\x27 => \x27mautic.core.name.required\x27,
                ]
            )
        );

        \$metadata->addConstraint(new NoOrphanEvents());
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27campaign\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27name\x27,
                    \x27category\x27,
                    \x27description\x27,
                ]
            )
            ->addProperties(
                [
                    \x27allowRestart\x27,
                    \x27publishUp\x27,
                    \x27publishDown\x27,
                    \x27republishBehavior\x27,
                    \x27events\x27,
                    \x27forms\x27,
                    \x27lists\x27, // @deprecated, will be renamed to \x27segments\x27 in 3.0.0
                    \x27canvasSettings\x27,
                ]
            )
            ->setGroupPrefix(\x27campaignBasic\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27name\x27,
                    \x27description\x27,
                    \x27allowRestart\x27,
                    \x27events\x27,
                    \x27publishUp\x27,
                    \x27publishDown\x27,
                    \x27deleted\x27,
                ]
            )
            ->build();

        self::addProjectsInLoadApiMetadata(\$metadata, \x27campaign\x27);
    }

    public function convertToArray(): array
    {
        return get_object_vars(\$this);
    }

    /**
     * @param string \$prop
     * @param mixed  \$val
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
        } elseif (\x27projects\x27 === \$prop) {
            // Initialize project tracking on first change
            if (!isset(\$this->changes[\x27projects\x27][\x27old\x27])) {
                \$currentProjects           = array_map(fn (\$project) => \$project->getName(), iterator_to_array(\$current));
                \$this->changes[\x27projects\x27] = [
                    \x27old\x27 => \$currentProjects,
                    \x27new\x27 => \$currentProjects,
                ];
            }

            // Update the new state based on the operation
            if (\$val instanceof Project) {
                // Add project if not already in the list
                \$projectName = \$val->getName();
                if (!in_array(\$projectName, \$this->changes[\x27projects\x27][\x27new\x27], true)) {
                    \$this->changes[\x27projects\x27][\x27new\x27][] = \$projectName;
                }
            } else {
                // Remove project from the list
                \$this->changes[\x27projects\x27][\x27new\x27] = array_values(
                    array_diff(\$this->changes[\x27projects\x27][\x27new\x27], [\$val])
                );
            }
        } else {
            parent::isChanged(\$prop, \$val);
        }
    }

    public function getId(): ?int
    {
        return \$this->id;
    }

    /**
     * Override to convert projects changes to final format.
     */
    public function getChanges(\$includePast = false)
    {
        \$changes = parent::getChanges(\$includePast);

        // Convert projects format if it exists and is in the intermediate format
        if (isset(\$changes[\x27projects\x27][\x27old\x27]) && isset(\$changes[\x27projects\x27][\x27new\x27])) {
            \$changes[\x27projects\x27] = [
                implode(\x27, \x27, \$changes[\x27projects\x27][\x27old\x27]),
                implode(\x27, \x27, \$changes[\x27projects\x27][\x27new\x27]),
            ];
        }

        return \$changes;
    }

    /**
     * @param string \$description
     *
     * @return Campaign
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
     * @return Campaign
     */
    public function setName(string \$name)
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
     * Calls \$this->addEvent on every item in the collection.
     *
     * @return Campaign
     */
    public function addEvents(array \$events)
    {
        foreach (\$events as \$id => \$event) {
            \$this->addEvent(\$id, \$event);
        }

        return \$this;
    }

    /**
     * @return Campaign
     */
    public function addEvent(\$key, Event \$event)
    {
        if (\$changes = \$event->getChanges()) {
            \$this->changes[\x27events\x27][\x27added\x27][\$key] = [\$key, \$changes];
        }
        \$this->events[\$key] = \$event;

        return \$this;
    }

    public function removeEvent(Event \$event): void
    {
        \$this->changes[\x27events\x27][\x27removed\x27][\$event->getId()] = \$event->getName();

        \$this->events->removeElement(\$event);
    }

    /**
     * @return ArrayCollection<int, Event>
     */
    public function getEvents()
    {
        return \$this->events;
    }

    public function getRootEvents(): ArrayCollection
    {
        \$criteria = Criteria::create()->where(
            Criteria::expr()->andX(
                Criteria::expr()->isNull(\x27parent\x27),
                Criteria::expr()->isNull(\x27deleted\x27)
            )
        );
        \$events   = \$this->getEvents()->matching(\$criteria);

        return \$this->reindexEventsByIdKey(\$events);
    }

    public function getInactionBasedEvents(): ArrayCollection
    {
        \$criteria = Criteria::create()->where(Criteria::expr()->eq(\x27decisionPath\x27, Event::PATH_INACTION));
        \$events   = \$this->getEvents()->matching(\$criteria);

        return \$this->reindexEventsByIdKey(\$events);
    }

    /**
     * @param string \$type
     *
     * @return ArrayCollection<int,Event>
     */
    public function getEventsByType(\$type): ArrayCollection
    {
        \$criteria = Criteria::create()->where(Criteria::expr()->eq(\x27eventType\x27, \$type));
        \$events   = \$this->getEvents()->matching(\$criteria);

        return \$this->reindexEventsByIdKey(\$events);
    }

    /**
     * @return ArrayCollection<int, Event>
     */
    public function getEmailSendEvents(): ArrayCollection
    {
        \$criteria = Criteria::create()->where(Criteria::expr()->eq(\x27type\x27, \x27email.send\x27));
        \$events   = \$this->getEvents()->matching(\$criteria);

        // Doctrine loses the indexBy mapping definition when using matching so we have to manually reset them.
        // @see https://github.com/doctrine/doctrine2/issues/4693
        \$keyedArrayCollection = new ArrayCollection();
        /** @var Event \$event */
        foreach (\$events as \$event) {
            \$keyedArrayCollection->set(\$event->getId(), \$event);
        }

        return \$keyedArrayCollection;
    }

    public function isEmailCampaign(): bool
    {
        \$criteria     = Criteria::create()->where(Criteria::expr()->eq(\x27type\x27, \x27email.send\x27))->setMaxResults(1);
        \$emailEvent   = \$this->getEvents()->matching(\$criteria);

        return !\$emailEvent->isEmpty();
    }

    /**
     * @param ?\\DateTime \$publishUp
     *
     * @return Campaign
     */
    public function setPublishUp(\$publishUp)
    {
        \$this->isChanged(\x27publishUp\x27, \$publishUp);
        \$this->publishUp = \$publishUp;

        return \$this;
    }

    /**
     * @return \\DateTimeInterface|null
     */
    public function getPublishUp()
    {
        return \$this->publishUp;
    }

    /**
     * @param ?\\DateTime \$publishDown
     *
     * @return Campaign
     */
    public function setPublishDown(\$publishDown)
    {
        \$this->isChanged(\x27publishDown\x27, \$publishDown);
        \$this->publishDown = \$publishDown;

        return \$this;
    }

    public function getRepublishBehavior(): ?string
    {
        return \$this->republishBehavior;
    }

    public function setRepublishBehavior(?string \$republishBehavior): self
    {
        \$this->isChanged(\x27republishBehavior\x27, \$republishBehavior);
        \$this->republishBehavior = \$republishBehavior;

        return \$this;
    }

    /**
     * @return \\DateTimeInterface
     */
    public function getPublishDown()
    {
        return \$this->publishDown;
    }

    /**
     * @return mixed
     */
    public function getCategory()
    {
        return \$this->category;
    }

    /**
     * @param mixed \$category
     */
    public function setCategory(\$category): void
    {
        \$this->isChanged(\x27category\x27, \$category);
        \$this->category = \$category;
    }

    /**
     * @return Campaign
     */
    public function addLead(\$key, Lead \$lead)
    {
        \$action     = (\$this->leads->contains(\$lead)) ? \x27updated\x27 : \x27added\x27;
        \$leadEntity = \$lead->getLead();

        \$this->changes[\x27leads\x27][\$action][\$leadEntity->getId()] = \$leadEntity->getPrimaryIdentifier();
        \$this->leads[\$key]                                     = \$lead;

        return \$this;
    }

    public function removeLead(Lead \$lead): void
    {
        \$leadEntity                                              = \$lead->getLead();
        \$this->changes[\x27leads\x27][\x27removed\x27][\$leadEntity->getId()] = \$leadEntity->getPrimaryIdentifier();
        \$this->leads->removeElement(\$lead);
    }

    /**
     * @return Lead[]|Collection
     */
    public function getLeads()
    {
        return \$this->leads;
    }

    /**
     * @return ArrayCollection<int, LeadList>
     */
    public function getLists()
    {
        return \$this->lists;
    }

    /**
     * @return Campaign
     */
    public function addList(LeadList \$list)
    {
        \$this->lists[\$list->getId() ?? \x27\x27] = \$list;

        \$this->changes[\x27lists\x27][\x27added\x27][\$list->getId() ?? \x27\x27] = \$list->getName();

        return \$this;
    }

    public function removeList(LeadList \$list): void
    {
        \$this->changes[\x27lists\x27][\x27removed\x27][\$list->getId() ?? \x27\x27] = \$list->getName();
        \$this->lists->removeElement(\$list);
    }

    /**
     * @return ArrayCollection<int, Form>
     */
    public function getForms()
    {
        return \$this->forms;
    }

    /**
     * @return Campaign
     */
    public function addForm(Form \$form)
    {
        \$this->forms[\$form->getId() ?? \x27\x27] = \$form;

        \$this->changes[\x27forms\x27][\x27added\x27][\$form->getId() ?? \x27\x27] = \$form->getName();

        return \$this;
    }

    public function removeForm(Form \$form): void
    {
        \$this->changes[\x27forms\x27][\x27removed\x27][\$form->getId() ?? \x27\x27] = \$form->getName();
        \$this->forms->removeElement(\$form);
    }

    /**
     * @return mixed
     */
    public function getCanvasSettings()
    {
        return \$this->canvasSettings;
    }

    public function setCanvasSettings(array \$canvasSettings): void
    {
        \$this->canvasSettings = \$canvasSettings;
    }

    /**
     * Check if there are any orphan events that are not connected to any parent node.
     */
    public function hasOrphanEvents(): bool
    {
        \$canvasSettings = \$this->getCanvasSettings() ?? [];

        if (empty(\$canvasSettings[\x27nodes\x27])) {
            return false;
        }

        // Extract event IDs from canvas nodes (excludes \x27lists\x27, \x27forms\x27 and other non-event nodes)
        \$eventIds = array_filter(
            array_column(\$canvasSettings[\x27nodes\x27], \x27id\x27),
            fn (\$id) => !in_array(\$id, [\x27lists\x27, \x27forms\x27])
        );

        if (empty(\$eventIds)) {
            return false;
        }

        // Extract connected event IDs from connections
        \$connectedEventIds = [];
        if (!empty(\$canvasSettings[\x27connections\x27])) {
            \$connectedEventIds = array_filter(array_column(\$canvasSettings[\x27connections\x27], \x27targetId\x27));
        }

        return !empty(array_diff(\$eventIds, \$connectedEventIds));
    }

    public function getAllowRestart(): bool
    {
        return (bool) \$this->allowRestart;
    }

    public function allowRestart(): bool
    {
        return \$this->getAllowRestart();
    }

    /**
     * @param bool \$allowRestart
     *
     * @return Campaign
     */
    public function setAllowRestart(\$allowRestart)
    {
        \$allowRestart = (bool) \$allowRestart;
        \$this->isChanged(\x27allowRestart\x27, \$allowRestart);

        \$this->allowRestart = \$allowRestart;

        return \$this;
    }

    public function setDeleted(?\\DateTimeInterface \$deleted): void
    {
        \$this->isChanged(\x27deleted\x27, \$deleted);
        \$this->deleted = \$deleted;
    }

    public function isDeleted(): bool
    {
        return !is_null(\$this->deleted);
    }

    /**
     * Get contact membership.
     */
    public function getContactMembership(Contact \$contact): Collection
    {
        return \$this->leads->matching(
            Criteria::create()
                ->where(Criteria::expr()->eq(\x27lead\x27, \$contact))
                ->orderBy([\x27dateAdded\x27 => Order::Descending->value])
        );
    }

    /**
     * @deprecated use CoreEvents::VIEW_INJECT_CUSTOM_TEMPLATE to change template params instead
     */
    public function getOnclickMethod(): string
    {
        return \x27Mautic.confirmationCampaignPublishStatus(mQuery(this));\x27;
    }

    /**
     * @deprecated use CoreEvents::VIEW_INJECT_CUSTOM_TEMPLATE to change template params instead
     *
     * @return array<string, string>
     */
    public function getDataAttributes(): array
    {
        return [
            \x27data-toggle\x27           => \x27confirmation\x27,
            \x27data-confirm-callback\x27 => \x27confirmCallbackCampaignPublishStatus\x27,
            \x27data-cancel-callback\x27  => \x27dismissConfirmation\x27,
        ];
    }

    /**
     * @deprecated use CoreEvents::VIEW_INJECT_CUSTOM_TEMPLATE to change template params instead
     *
     * @return array<string, string>
     */
    public function getTranslationKeysDataAttributes(): array
    {
        return [
            \x27data-message\x27      => \x27mautic.campaign.form.confirmation.message\x27,
            \x27data-confirm-text\x27 => \x27mautic.campaign.form.confirmation.confirm_text\x27,
            \x27data-cancel-text\x27  => \x27mautic.campaign.form.confirmation.cancel_text\x27,
        ];
    }

    /**
     * Re-index collection by event ID to work around Doctrine\x27s indexBy mapping issue.
     *
     * @see https://github.com/doctrine/doctrine2/issues/4693
     */
    private function reindexEventsByIdKey(Collection \$events): ArrayCollection
    {
        // Doctrine loses the indexBy mapping definition when using matching so we have to manually reset them.
        // @see https://github.com/doctrine/doctrine2/issues/4693
        \$keyedArrayCollection = new ArrayCollection();
        /** @var Event \$event */
        foreach (\$events as \$event) {
            \$keyedArrayCollection->set(\$event->getId(), \$event);
        }
        unset(\$events);

        return \$keyedArrayCollection;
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
        return "@bundles/CampaignBundle/Entity/Campaign.php";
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
        return new Source("", "@bundles/CampaignBundle/Entity/Campaign.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Entity/Campaign.php");
    }
}
