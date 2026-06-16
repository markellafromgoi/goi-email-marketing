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

/* @bundles/ReportBundle/Entity/Report.php */
class __TwigTemplate_b4417613020d7153ff86aef1f09d26d8 extends Template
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

namespace Mautic\\ReportBundle\\Entity;

use ApiPlatform\\Metadata\\ApiResource;
use ApiPlatform\\Metadata\\Delete;
use ApiPlatform\\Metadata\\Get;
use ApiPlatform\\Metadata\\GetCollection;
use ApiPlatform\\Metadata\\Patch;
use ApiPlatform\\Metadata\\Post;
use ApiPlatform\\Metadata\\Put;
use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\ApiBundle\\Serializer\\Driver\\ApiMetadataDriver;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Mautic\\CoreBundle\\Entity\\FormEntity;
use Mautic\\CoreBundle\\Entity\\UuidInterface;
use Mautic\\CoreBundle\\Entity\\UuidTrait;
use Mautic\\EmailBundle\\Validator as EmailAssert;
use Mautic\\ReportBundle\\Scheduler\\Enum\\SchedulerEnum;
use Mautic\\ReportBundle\\Scheduler\\Exception\\ScheduleNotValidException;
use Mautic\\ReportBundle\\Scheduler\\SchedulerInterface;
use Mautic\\ReportBundle\\Scheduler\\Validator as ReportAssert;
use Symfony\\Component\\Serializer\\Attribute\\Groups;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata;

#[ApiResource(
    operations: [
        new GetCollection(security: \"is_granted(\x27report:reports:viewown\x27)\"),
        new Post(security: \"is_granted(\x27report:reports:create\x27)\"),
        new Get(security: \"is_granted(\x27report:reports:viewown\x27, object)\"),
        new Put(security: \"is_granted(\x27report:reports:editown\x27, object)\"),
        new Patch(security: \"is_granted(\x27report:reports:editother\x27, object)\"),
        new Delete(security: \"is_granted(\x27report:reports:deleteown\x27, object)\"),
    ],
    normalizationContext: [
        \x27groups\x27                  => [\x27report:read\x27],
        \x27swagger_definition_name\x27 => \x27Read\x27,
    ],
    denormalizationContext: [
        \x27groups\x27                  => [\x27report:write\x27],
        \x27swagger_definition_name\x27 => \x27Write\x27,
    ]
)]
class Report extends FormEntity implements SchedulerInterface, UuidInterface
{
    use UuidTrait;

    /**
     * @var int
     */
    #[Groups([\x27report:read\x27])]
    private \$id;

    /**
     * @var string
     */
    #[Groups([\x27report:read\x27, \x27report:write\x27])]
    private \$name;

    /**
     * @var string|null
     */
    #[Groups([\x27report:read\x27, \x27report:write\x27])]
    private \$description;

    /**
     * @var bool
     */
    #[Groups([\x27report:read\x27, \x27report:write\x27])]
    private \$system = false;

    /**
     * @var string
     */
    #[Groups([\x27report:read\x27, \x27report:write\x27])]
    private \$source;

    /**
     * @var array
     */
    #[Groups([\x27report:read\x27, \x27report:write\x27])]
    private \$columns = [];

    /**
     * @var array
     */
    #[Groups([\x27report:read\x27, \x27report:write\x27])]
    private \$filters = [];

    /**
     * @var array
     */
    #[Groups([\x27report:read\x27, \x27report:write\x27])]
    private \$tableOrder = [];

    /**
     * @var array
     */
    #[Groups([\x27report:read\x27, \x27report:write\x27])]
    private \$graphs = [];

    /**
     * @var array
     */
    #[Groups([\x27report:read\x27, \x27report:write\x27])]
    private \$groupBy = [];

    /**
     * @var array
     */
    #[Groups([\x27report:read\x27, \x27report:write\x27])]
    private \$aggregators = [];

    /**
     * @var array|null
     */
    #[Groups([\x27report:read\x27, \x27report:write\x27])]
    private \$settings = [];

    /**
     * @var bool
     *
     * @ApiProperty(readable=true)
     */
    #[Groups([\x27report:read\x27, \x27report:write\x27])]
    private \$isScheduled = false;

    /**
     * @var string|null
     */
    #[Groups([\x27report:read\x27, \x27report:write\x27])]
    private \$toAddress;

    /**
     * @var string|null
     */
    #[Groups([\x27report:read\x27, \x27report:write\x27])]
    private \$scheduleUnit;

    /**
     * @var string|null
     */
    #[Groups([\x27report:read\x27, \x27report:write\x27])]
    private \$scheduleDay;

    /**
     * @var string|null
     */
    #[Groups([\x27report:read\x27, \x27report:write\x27])]
    private \$scheduleMonthFrequency;
    private bool \$hasScheduleChanged = false;

    public function __clone()
    {
        \$this->id = null;

        parent::__clone();
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27reports\x27)
            ->setCustomRepositoryClass(ReportRepository::class);

        \$builder->addIdColumns();

        \$builder->addField(\x27system\x27, Types::BOOLEAN, [\x27columnName\x27=>\x27`system`\x27]);

        \$builder->addField(\x27source\x27, Types::STRING);

        \$builder->createField(\x27columns\x27, Types::ARRAY)
            ->nullable()
            ->build();

        \$builder->createField(\x27filters\x27, Types::ARRAY)
            ->nullable()
            ->build();

        \$builder->createField(\x27tableOrder\x27, Types::ARRAY)
            ->columnName(\x27table_order\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27graphs\x27, Types::ARRAY)
            ->nullable()
            ->build();

        \$builder->createField(\x27groupBy\x27, Types::ARRAY)
            ->columnName(\x27group_by\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27aggregators\x27, Types::ARRAY)
            ->columnName(\x27aggregators\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27settings\x27, Types::JSON)
            ->columnName(\x27settings\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27isScheduled\x27, Types::BOOLEAN)
            ->columnName(\x27is_scheduled\x27)
            ->build();

        \$builder->addNullableField(\x27scheduleUnit\x27, Types::STRING, \x27schedule_unit\x27);
        \$builder->addNullableField(\x27toAddress\x27, Types::STRING, \x27to_address\x27);
        \$builder->addNullableField(\x27scheduleDay\x27, Types::STRING, \x27schedule_day\x27);
        \$builder->addNullableField(\x27scheduleMonthFrequency\x27, Types::STRING, \x27schedule_month_frequency\x27);

        static::addUuidField(\$builder);
    }

    public static function loadValidatorMetadata(ClassMetadata \$metadata): void
    {
        \$metadata->addPropertyConstraint(\x27name\x27, new NotBlank([
            \x27message\x27 => \x27mautic.core.name.required\x27,
        ]));

        \$metadata->addPropertyConstraint(\x27toAddress\x27, new EmailAssert\\MultipleEmailsValid());

        \$metadata->addConstraint(new ReportAssert\\ScheduleIsValid());
    }

    /**
     * Prepares the metadata for API usage.
     */
    public static function loadApiMetadata(ApiMetadataDriver \$metadata): void
    {
        \$metadata->setGroupPrefix(\x27report\x27)
            ->addListProperties(
                [
                    \x27id\x27,
                    \x27name\x27,
                    \x27description\x27,
                    \x27system\x27,
                    \x27isScheduled\x27,
                ]
            )
            ->addProperties(
                [
                    \x27source\x27,
                    \x27columns\x27,
                    \x27filters\x27,
                    \x27tableOrder\x27,
                    \x27graphs\x27,
                    \x27groupBy\x27,
                    \x27settings\x27,
                    \x27aggregators\x27,
                    \x27scheduleUnit\x27,
                    \x27toAddress\x27,
                    \x27scheduleDay\x27,
                    \x27scheduleMonthFrequency\x27,
                ]
            )
            ->build();
    }

    /**
     * @return int
     */
    public function getId()
    {
        return \$this->id;
    }

    public function setId(?int \$id): void
    {
        \$this->id = \$id;
    }

    /**
     * @param string \$name
     *
     * @return Report
     */
    public function setName(\$name)
    {
        \$this->isChanged(\x27name\x27, \$name);
        \$this->name = \$name;

        return \$this;
    }

    /**
     * Get name.
     *
     * @return string
     */
    public function getName()
    {
        return \$this->name;
    }

    /**
     * @param string \$system
     *
     * @return Report
     */
    public function setSystem(\$system)
    {
        \$this->isChanged(\x27system\x27, \$system);
        \$this->system = \$system;

        return \$this;
    }

    /**
     * @return int
     */
    public function getSystem()
    {
        return \$this->system;
    }

    /**
     * Set source.
     *
     * @param string \$source
     *
     * @return Report
     */
    public function setSource(\$source)
    {
        \$this->isChanged(\x27source\x27, \$source);
        \$this->source = \$source;

        return \$this;
    }

    /**
     * @return string
     */
    public function getSource()
    {
        return \$this->source;
    }

    /**
     * @param mixed[] \$columns
     *
     * @return Report
     */
    public function setColumns(\$columns)
    {
        \$this->isChanged(\x27columns\x27, \$columns);
        \$this->columns = \$columns;

        return \$this;
    }

    /**
     * @return array
     */
    public function getColumns()
    {
        return \$this->columns;
    }

    /**
     * @param mixed[] \$filters
     *
     * @return Report
     */
    public function setFilters(\$filters)
    {
        \$this->isChanged(\x27filters\x27, \$filters);
        \$this->filters = \$filters;

        return \$this;
    }

    /**
     * @return array
     */
    public function getFilters()
    {
        return \$this->filters;
    }

    /**
     * Get filter value from a specific filter.
     *
     * @param string \$column
     *
     * @return mixed
     *
     * @throws \\UnexpectedValueException
     */
    public function getFilterValue(\$column)
    {
        foreach (\$this->getFilters() as \$field) {
            if (\$column === \$field[\x27column\x27]) {
                return \$field[\x27value\x27];
            }
        }

        throw new \\UnexpectedValueException(\"Column {\$column} doesn\x27t have any filter.\");
    }

    /**
     * Get filter values from a specific filter.
     *
     * @param string \$column
     *
     * @throws \\UnexpectedValueException
     */
    public function getFilterValues(\$column): array
    {
        \$values = [];
        foreach (\$this->getFilters() as \$field) {
            if (\$column === \$field[\x27column\x27]) {
                \$values[] = \$field[\x27value\x27];
            }
        }

        if (empty(\$values)) {
            throw new \\UnexpectedValueException(\"Column {\$column} doesn\x27t have any filter.\");
        }

        return \$values;
    }

    /**
     * @return mixed
     */
    public function getDescription()
    {
        return \$this->description;
    }

    /**
     * @param mixed \$description
     */
    public function setDescription(\$description): void
    {
        \$this->description = \$description;
    }

    /**
     * @return mixed
     */
    public function getTableOrder()
    {
        return \$this->tableOrder;
    }

    public function setTableOrder(array \$tableOrder): void
    {
        \$this->isChanged(\x27tableOrder\x27, \$tableOrder);

        \$this->tableOrder = \$tableOrder;
    }

    /**
     * @return mixed
     */
    public function getGraphs()
    {
        return \$this->graphs;
    }

    public function setGraphs(array \$graphs): void
    {
        \$this->isChanged(\x27graphs\x27, \$graphs);

        \$this->graphs = \$graphs;
    }

    /**
     * @return mixed
     */
    public function getGroupBy()
    {
        return \$this->groupBy;
    }

    public function setGroupBy(array \$groupBy): void
    {
        \$this->isChanged(\x27groupBy\x27, \$groupBy);

        \$this->groupBy = \$groupBy;
    }

    /**
     * @return mixed
     */
    public function getAggregators()
    {
        return \$this->aggregators;
    }

    public function getAggregatorColumns(): array
    {
        return array_map(fn (\$aggregator) => \$aggregator[\x27column\x27], \$this->getAggregators());
    }

    public function getOrderColumns(): array
    {
        return array_map(fn (\$order) => \$order[\x27column\x27], \$this->getTableOrder());
    }

    public function getSelectAndAggregatorAndOrderAndGroupByColumns(): array
    {
        return array_merge(\$this->getSelectAndAggregatorColumns(), \$this->getOrderColumns(), \$this->getGroupBy());
    }

    public function getSelectAndAggregatorColumns(): array
    {
        return array_merge(\$this->getColumns(), \$this->getAggregatorColumns());
    }

    public function setAggregators(array \$aggregators): void
    {
        \$this->isChanged(\x27aggregators\x27, \$aggregators);

        \$this->aggregators = \$aggregators;
    }

    public function setSettings(array \$settings): void
    {
        \$this->isChanged(\x27settings\x27, \$settings);

        \$this->settings = \$settings;
    }

    /**
     * @return array
     */
    public function getSettings()
    {
        return \$this->settings;
    }

    /**
     * @return bool
     */
    public function isScheduled()
    {
        return \$this->isScheduled;
    }

    /**
     * @param bool \$isScheduled
     */
    public function setIsScheduled(\$isScheduled): void
    {
        \$this->isChanged(\x27isScheduled\x27, \$isScheduled);

        \$this->isScheduled = \$isScheduled;
    }

    /**
     * @return string|null
     */
    public function getToAddress()
    {
        return \$this->toAddress;
    }

    /**
     * @param string|null \$toAddress
     */
    public function setToAddress(\$toAddress): void
    {
        \$this->isChanged(\x27toAddress\x27, \$toAddress);

        \$this->toAddress = \$toAddress;
    }

    /**
     * @return string|null
     */
    public function getScheduleUnit()
    {
        return \$this->scheduleUnit;
    }

    /**
     * @param string|null \$scheduleUnit
     */
    public function setScheduleUnit(\$scheduleUnit): void
    {
        \$this->isChanged(\x27scheduleUnit\x27, \$scheduleUnit);

        \$this->scheduleUnit = \$scheduleUnit;
    }

    /**
     * @return string|null
     */
    public function getScheduleDay()
    {
        return \$this->scheduleDay;
    }

    /**
     * @param string|null \$scheduleDay
     */
    public function setScheduleDay(\$scheduleDay): void
    {
        \$this->isChanged(\x27scheduleDay\x27, \$scheduleDay);

        \$this->scheduleDay = \$scheduleDay;
    }

    /**
     * @return string|null
     */
    public function getScheduleMonthFrequency()
    {
        return \$this->scheduleMonthFrequency;
    }

    /**
     * @param string|null \$scheduleMonthFrequency
     */
    public function setScheduleMonthFrequency(\$scheduleMonthFrequency): void
    {
        \$this->scheduleMonthFrequency = \$scheduleMonthFrequency;
    }

    public function setAsNotScheduled(): void
    {
        \$this->setIsScheduled(false);
        \$this->setToAddress(null);
        \$this->setScheduleUnit(null);
        \$this->setScheduleDay(null);
        \$this->setScheduleMonthFrequency(null);
    }

    public function setAsScheduledNow(string \$email): void
    {
        \$this->setIsScheduled(true);
        \$this->setToAddress(\$email);
        \$this->setScheduleUnit(SchedulerEnum::UNIT_NOW);
    }

    public function ensureIsDailyScheduled(): void
    {
        \$this->setIsScheduled(true);
        \$this->setScheduleUnit(SchedulerEnum::UNIT_DAILY);
        \$this->setScheduleDay(null);
        \$this->setScheduleMonthFrequency(null);
    }

    /**
     * @throws ScheduleNotValidException
     */
    public function ensureIsMonthlyScheduled(): void
    {
        if (
            !in_array(\$this->getScheduleMonthFrequency(), SchedulerEnum::getMonthFrequencyForSelect())
            || !in_array(\$this->getScheduleDay(), SchedulerEnum::getDayEnumForSelect())
        ) {
            throw new ScheduleNotValidException();
        }
        \$this->setIsScheduled(true);
        \$this->setScheduleUnit(SchedulerEnum::UNIT_MONTHLY);
    }

    /**
     * @throws ScheduleNotValidException
     */
    public function ensureIsWeeklyScheduled(): void
    {
        if (!in_array(\$this->getScheduleDay(), SchedulerEnum::getDayEnumForSelect())) {
            throw new ScheduleNotValidException();
        }
        \$this->setIsScheduled(true);
        \$this->setScheduleUnit(SchedulerEnum::UNIT_WEEKLY);
        \$this->setScheduleMonthFrequency(null);
    }

    public function isScheduledNow(): bool
    {
        return SchedulerEnum::UNIT_NOW === \$this->getScheduleUnit();
    }

    public function isScheduledDaily(): bool
    {
        return SchedulerEnum::UNIT_DAILY === \$this->getScheduleUnit();
    }

    public function isScheduledWeekly(): bool
    {
        return SchedulerEnum::UNIT_WEEKLY === \$this->getScheduleUnit();
    }

    public function isScheduledMonthly(): bool
    {
        return SchedulerEnum::UNIT_MONTHLY === \$this->getScheduleUnit();
    }

    public function isScheduledWeekDays(): bool
    {
        return SchedulerEnum::DAY_WEEK_DAYS === \$this->getScheduleDay();
    }

    public function getHasScheduleChanged(): bool
    {
        return \$this->hasScheduleChanged;
    }

    public function setHasScheduleChanged(bool \$hasScheduleChanged): void
    {
        \$this->hasScheduleChanged = \$hasScheduleChanged;
    }

    /**
     * @return array<string>
     */
    public function getSchedule(): array
    {
        \$schedule                             = [];
        \$schedule[\x27schedule_unit\x27]            = \$this->getScheduleUnit();
        \$schedule[\x27schedule_day\x27]             = \$this->getScheduleDay();
        \$schedule[\x27schedule_month_frequency\x27] = \$this->getScheduleMonthFrequency();

        return \$schedule;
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
        return "@bundles/ReportBundle/Entity/Report.php";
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
        return new Source("", "@bundles/ReportBundle/Entity/Report.php", "/var/www/html/mautic/app/bundles/ReportBundle/Entity/Report.php");
    }
}
