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

/* @bundles/LeadBundle/Entity/Import.php */
class __TwigTemplate_cacf1a1f3c841bf355a52aa0d97ab88c extends Template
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
use Mautic\\CoreBundle\\Entity\\FormEntity;
use Mautic\\CoreBundle\\Helper\\Chart\\PieChart;
use Mautic\\CoreBundle\\Translation\\Translator;
use Symfony\\Component\\Validator\\Constraints as Assert;
use Symfony\\Component\\Validator\\Mapping\\ClassMetadata;

class Import extends FormEntity
{
    /** ===== Statuses: ===== */
    /**
     * When the import entity is created for background processing.
     */
    public const QUEUED = 1;

    /**
     * When the background process started the import.
     */
    public const IN_PROGRESS = 2;

    /**
     * When the import is finished.
     */
    public const IMPORTED = 3;

    /**
     * When the import process failed.
     */
    public const FAILED = 4;

    /**
     * When the import has been stopped by a user.
     */
    public const STOPPED = 5;

    /**
     * When the import happens in the browser.
     */
    public const MANUAL = 6;

    /**
     * When the import is scheduled for later processing.
     */
    public const DELAYED = 7;

    /**
     * ===== Priorities: =====.
     */
    public const LOW    = 512;

    public const NORMAL = 64;

    public const HIGH   = 1;

    /**
     * @var int
     */
    private \$id;

    /**
     * Base directory of the import.
     *
     * @var string
     */
    private \$dir;

    /**
     * File name of the CSV file which is in the \$dir.
     *
     * @var string
     */
    private \$file = \x27import.csv\x27;

    /**
     * Name of the original uploaded file.
     *
     * @var string|null
     */
    private \$originalFile;

    /**
     * Tolal line count of the CSV file.
     */
    private int \$lineCount = 0;

    /**
     * Count of entities which were newly created.
     */
    private int \$insertedCount = 0;

    /**
     * Count of entities which were updated.
     */
    private int \$updatedCount = 0;

    /**
     * Count of ignored items.
     */
    private int \$ignoredCount = 0;

    /**
     * @var int
     */
    private \$priority;

    /**
     * @var int
     */
    private \$status;

    private ?\\DateTimeInterface \$dateStarted = null;

    private ?\\DateTimeInterface \$dateEnded = null;

    private string \$object = \x27lead\x27;

    /**
     * @var array<mixed>|null
     */
    private \$properties = [];

    public function __clone()
    {
        \$this->id = null;

        parent::__clone();
    }

    public function __construct()
    {
        \$this->status   = self::QUEUED;
        \$this->priority = self::LOW;
    }

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);
        \$builder->setTable(\x27imports\x27)
            ->setCustomRepositoryClass(ImportRepository::class)
            ->addIndex([\x27object\x27], \x27import_object\x27)
            ->addIndex([\x27status\x27], \x27import_status\x27)
            ->addIndex([\x27priority\x27], \x27import_priority\x27)
            ->addId()
            ->addField(\x27dir\x27, Types::STRING)
            ->addField(\x27file\x27, Types::STRING)
            ->addNullableField(\x27originalFile\x27, Types::STRING, \x27original_file\x27)
            ->addNamedField(\x27lineCount\x27, Types::INTEGER, \x27line_count\x27)
            ->addNamedField(\x27insertedCount\x27, Types::INTEGER, \x27inserted_count\x27)
            ->addNamedField(\x27updatedCount\x27, Types::INTEGER, \x27updated_count\x27)
            ->addNamedField(\x27ignoredCount\x27, Types::INTEGER, \x27ignored_count\x27)
            ->addField(\x27priority\x27, Types::INTEGER)
            ->addField(\x27status\x27, Types::INTEGER)
            ->addNullableField(\x27dateStarted\x27, Types::DATETIME_MUTABLE, \x27date_started\x27)
            ->addNullableField(\x27dateEnded\x27, Types::DATETIME_MUTABLE, \x27date_ended\x27)
            ->addField(\x27object\x27, Types::STRING)
            ->addNullableField(\x27properties\x27, Types::JSON);
    }

    public static function loadValidatorMetadata(ClassMetadata \$metadata): void
    {
        \$metadata->addPropertyConstraint(\x27dir\x27, new Assert\\NotBlank(
            [\x27message\x27 => \x27mautic.lead.import.dir.notblank\x27]
        ));

        \$metadata->addPropertyConstraint(\x27file\x27, new Assert\\NotBlank(
            [\x27message\x27 => \x27mautic.lead.import.file.notblank\x27]
        ));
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
                    \x27dir\x27,
                    \x27file\x27,
                    \x27originalFile\x27,
                    \x27lineCount\x27,
                    \x27insertedCount\x27,
                    \x27updatedCount\x27,
                    \x27ignoredCount\x27,
                    \x27priority\x27,
                    \x27status\x27,
                    \x27dateStarted\x27,
                    \x27dateEnded\x27,
                    \x27object\x27,
                    \x27properties\x27,
                ]
            )
            ->build();
    }

    /**
     * Checks if the import has everything needed to proceed.
     */
    public function canProceed(): bool
    {
        if (!in_array(\$this->getStatus(), [self::QUEUED, self::DELAYED])) {
            \$this->setStatusInfo(\x27Import could not be triggered since it is not queued nor delayed\x27);

            return false;
        }

        if (false === file_exists(\$this->getFilePath()) || false === is_readable(\$this->getFilePath())) {
            \$this->setStatus(self::FAILED);
            \$this->setStatusInfo(\$this->getFile().\x27 not found\x27);

            return false;
        }

        return true;
    }

    /**
     * Get id.
     *
     * @return int
     */
    public function getId()
    {
        return \$this->id;
    }

    /**
     * Decides if this import entity is triggered as the background
     * job or as UI process.
     */
    public function isBackgroundProcess(): bool
    {
        return !(self::MANUAL === \$this->getStatus());
    }

    /**
     * @param string \$dir
     *
     * @return Import
     */
    public function setDir(\$dir)
    {
        \$this->isChanged(\x27dir\x27, \$dir);
        \$this->dir = \$dir;

        return \$this;
    }

    /**
     * @return string
     */
    public function getDir()
    {
        return \$this->dir;
    }

    /**
     * @param string \$file
     *
     * @return Import
     */
    public function setFile(\$file)
    {
        \$this->isChanged(\x27file\x27, \$file);
        \$this->file = \$file;

        return \$this;
    }

    /**
     * @return string
     */
    public function getFile()
    {
        return \$this->file;
    }

    /**
     * Get import file path.
     */
    public function getFilePath(): string
    {
        return \$this->getDir().\x27/\x27.\$this->getFile();
    }

    /**
     * Set import file path.
     *
     * @param string \$path
     *
     * @return Import
     */
    public function setFilePath(\$path)
    {
        \$fileName = basename(\$path);
        \$dir      = substr(\$path, 0, -1 * (strlen(\$fileName) + 1));

        \$this->setDir(\$dir);
        \$this->setFile(\$fileName);

        return \$this;
    }

    /**
     * Removes the file if exists.
     * It won\x27t throw any exception if the file is not readable.
     * Not removing the CSV file is not considered a big trouble.
     * It will be removed on the next cache:clear.
     */
    public function removeFile(): void
    {
        \$file = \$this->getFilePath();

        if (file_exists(\$file) && is_writable(\$file)) {
            unlink(\$file);
        }
    }

    /**
     * @param string \$originalFile
     *
     * @return Import
     */
    public function setOriginalFile(\$originalFile)
    {
        \$this->isChanged(\x27originalFile\x27, \$originalFile);
        \$this->originalFile = \$originalFile;

        return \$this;
    }

    /**
     * @return string
     */
    public function getOriginalFile()
    {
        return \$this->originalFile;
    }

    /**
     * getName method is used by standard templates so there it is for this entity.
     *
     * @return string
     */
    public function getName()
    {
        return \$this->getOriginalFile() ?: \$this->getId();
    }

    public function setLineCount(int \$lineCount): self
    {
        \$this->isChanged(\x27lineCount\x27, \$lineCount);
        \$this->lineCount = \$lineCount;

        return \$this;
    }

    public function getLineCount(): int
    {
        return \$this->lineCount;
    }

    public function setInsertedCount(int \$insertedCount): self
    {
        \$this->isChanged(\x27insertedCount\x27, \$insertedCount);
        \$this->insertedCount = \$insertedCount;

        return \$this;
    }

    public function increaseInsertedCount(): self
    {
        return \$this->setInsertedCount(\$this->insertedCount + 1);
    }

    public function getInsertedCount(): int
    {
        return \$this->insertedCount;
    }

    public function setUpdatedCount(int \$updatedCount): self
    {
        \$this->isChanged(\x27updatedCount\x27, \$updatedCount);
        \$this->updatedCount = \$updatedCount;

        return \$this;
    }

    public function increaseUpdatedCount(): self
    {
        return \$this->setUpdatedCount(\$this->updatedCount + 1);
    }

    public function getUpdatedCount(): int
    {
        return \$this->updatedCount;
    }

    public function setIgnoredCount(int \$ignoredCount): self
    {
        \$this->isChanged(\x27ignoredCount\x27, \$ignoredCount);
        \$this->ignoredCount = \$ignoredCount;

        return \$this;
    }

    public function increaseIgnoredCount(): self
    {
        return \$this->setIgnoredCount(\$this->ignoredCount + 1);
    }

    public function getIgnoredCount(): int
    {
        return \$this->ignoredCount;
    }

    /**
     * Counts how many rows have been processed so far.
     */
    public function getProcessedRows(): int
    {
        return \$this->getInsertedCount() + \$this->getUpdatedCount() + \$this->getIgnoredCount();
    }

    /**
     * Counts current progress percentage.
     */
    public function getProgressPercentage(): float|int
    {
        \$processed = \$this->getProcessedRows();

        if (\$processed && \$total = \$this->getLineCount()) {
            return round((\$processed / \$total) * 100, 2);
        }

        return 0.0;
    }

    /**
     * @param int \$priority
     *
     * @return Import
     */
    public function setPriority(\$priority)
    {
        \$this->isChanged(\x27priority\x27, \$priority);
        \$this->priority = \$priority;

        return \$this;
    }

    /**
     * @return int
     */
    public function getPriority()
    {
        return \$this->priority;
    }

    /**
     * @param int \$status
     *
     * @return Import
     */
    public function setStatus(\$status)
    {
        \$this->isChanged(\x27status\x27, \$status);
        \$this->status = \$status;

        return \$this;
    }

    /**
     * @return int
     */
    public function getStatus()
    {
        return \$this->status;
    }

    /**
     * Returns Twitter Bootstrap label class based on current status.
     */
    public function getSatusLabelClass(): string
    {
        return match (\$this->status) {
            self::QUEUED => \x27info\x27,
            self::IN_PROGRESS, self::MANUAL => \x27primary\x27,
            self::IMPORTED => \x27success\x27,
            self::FAILED   => \x27danger\x27,
            self::STOPPED, self::DELAYED => \x27warning\x27,
            default => \x27default\x27,
        };
    }

    public function setDateStarted(?\\DateTimeInterface \$dateStarted): self
    {
        \$this->isChanged(\x27dateStarted\x27, \$dateStarted);
        \$this->dateStarted = \$dateStarted;

        return \$this;
    }

    public function getDateStarted(): ?\\DateTimeInterface
    {
        return \$this->dateStarted;
    }

    /**
     * Modify the entity for the start of import.
     */
    public function start(): self
    {
        if (empty(\$this->getDateStarted())) {
            \$this->setDateStarted(new \\DateTime());
        }

        \$this->setStatus(self::IN_PROGRESS);

        return \$this;
    }

    /**
     * Modify the entity for the end of import.
     */
    public function end(\$removeFile = true): self
    {
        \$this->setDateEnded(new \\DateTime());

        if (self::IN_PROGRESS === \$this->getStatus()) {
            \$this->setStatus(self::IMPORTED);

            if (\$removeFile) {
                \$this->removeFile();
            }
        }

        return \$this;
    }

    public function setDateEnded(?\\DateTimeInterface \$dateEnded): self
    {
        \$this->isChanged(\x27dateEnded\x27, \$dateEnded);
        \$this->dateEnded = \$dateEnded;

        return \$this;
    }

    public function getDateEnded(): ?\\DateTimeInterface
    {
        return \$this->dateEnded;
    }

    /**
     * Counts how long the import has run so far.
     *
     * @return \\DateInterval|null
     */
    public function getRunTime()
    {
        \$startTime = \$this->getDateStarted();
        \$endTime   = \$this->getDateEnded();

        if (!\$endTime && self::IN_PROGRESS === \$this->getStatus()) {
            \$endTime = \$this->getDateModified();
        }

        if (\$startTime instanceof \\DateTimeInterface && \$endTime instanceof \\DateTimeInterface) {
            return \$endTime->diff(\$startTime);
        }

        return null;
    }

    /**
     * Returns run time in seconds.
     *
     * @return int
     */
    public function getRunTimeSeconds()
    {
        \$startTime = \$this->getDateStarted();
        \$endTime   = \$this->getDateEnded();

        if (!\$endTime && self::IN_PROGRESS === \$this->getStatus()) {
            \$endTime = \$this->getDateModified();
        }

        if (\$startTime instanceof \\DateTime && \$endTime instanceof \\DateTime) {
            return \$endTime->format(\x27U\x27) - \$startTime->format(\x27U\x27);
        }

        return 0;
    }

    /**
     * Counts speed in items per second.
     */
    public function getSpeed(): float
    {
        \$runtime       = \$this->getRunTimeSeconds();
        \$processedRows = \$this->getProcessedRows();

        if (\$runtime && \$processedRows) {
            return round(\$processedRows / \$runtime, 2);
        }

        return (float) \$processedRows;
    }

    /**
     * @param string \$object
     *
     * @return Import
     */
    public function setObject(\$object)
    {
        \$this->isChanged(\x27object\x27, \$object);
        \$this->object = \$object;

        return \$this;
    }

    /**
     * @return string
     */
    public function getObject()
    {
        return \$this->object;
    }

    /**
     * @return Import
     */
    public function setMatchedFields(array \$fields)
    {
        \$properties           = \$this->properties;
        \$properties[\x27fields\x27] = \$fields;

        return \$this->setProperties(\$properties);
    }

    public function setLastLineImported(\$line): void
    {
        \$this->properties[\x27line\x27] = (int) \$line;
    }

    /**
     * @return int
     */
    public function getLastLineImported()
    {
        return \$this->properties[\x27line\x27] ?? 0;
    }

    /**
     * @return array
     */
    public function getMatchedFields()
    {
        return empty(\$this->properties[\x27fields\x27]) ? [] : \$this->properties[\x27fields\x27];
    }

    /**
     * @param array \$properties
     *
     * @return Import
     */
    public function setProperties(\$properties)
    {
        \$this->isChanged(\x27properties\x27, \$properties);
        \$this->properties = \$properties;

        return \$this;
    }

    /**
     * @param array<mixed> \$properties
     *
     * @return Import
     */
    public function mergeToProperties(\$properties)
    {
        return \$this->setProperties(array_merge(\$this->properties, \$properties));
    }

    /**
     * Get array of default values.
     *
     * @return array
     */
    public function getDefaults()
    {
        return \$this->properties[\x27defaults\x27] ?? [];
    }

    /**
     * Set a default value to the defaults array.
     *
     * @param string \$key
     * @param mixed  \$value
     *
     * @return Import
     */
    public function setDefault(\$key, \$value)
    {
        return \$this->mergeToProperties([
            \x27defaults\x27 => array_merge(\$this->getDefaults(), [\$key => \$value]),
        ]);
    }

    /**
     * @param string \$key
     *
     * @return string|null
     */
    public function getDefault(\$key)
    {
        return empty(\$this->properties[\x27defaults\x27][\$key]) ? null : \$this->properties[\x27defaults\x27][\$key];
    }

    /**
     * Set headers array to the properties.
     *
     * @return Import
     */
    public function setHeaders(array \$headers)
    {
        \$properties            = \$this->properties;
        \$properties[\x27headers\x27] = \$headers;

        return \$this->setProperties(\$properties);
    }

    /**
     * @return array
     */
    public function getHeaders()
    {
        return empty(\$this->properties[\x27headers\x27]) ? [] : \$this->properties[\x27headers\x27];
    }

    /**
     * Set parser config array to the properties.
     *
     * @return Import
     */
    public function setParserConfig(array \$parser)
    {
        \$properties           = \$this->properties;
        \$properties[\x27parser\x27] = \$parser;

        return \$this->setProperties(\$properties);
    }

    /**
     * @return array
     */
    public function getParserConfig()
    {
        return empty(\$this->properties[\x27parser\x27]) ? [] : \$this->properties[\x27parser\x27];
    }

    /**
     * @return array
     */
    public function getProperties()
    {
        return \$this->properties;
    }

    /**
     * @return string
     */
    public function getStatusInfo()
    {
        return empty(\$this->properties[\x27status_info\x27]) ? \x27unknown\x27 : \$this->properties[\x27status_info\x27];
    }

    /**
     * @param string \$info
     *
     * @return Import
     */
    public function setStatusInfo(\$info)
    {
        \$properties                = \$this->properties;
        \$properties[\x27status_info\x27] = \$info;

        return \$this->setProperties(\$properties);
    }

    /**
     * Overwrite this method so we could change import status based on it.
     *
     * @param bool \$isPublished
     *
     * @return \$this
     */
    public function setIsPublished(\$isPublished)
    {
        if (\$isPublished && self::STOPPED === \$this->getStatus()) {
            \$this->setStatus(self::QUEUED);
        }

        if (!\$isPublished && (self::IN_PROGRESS === \$this->getStatus() || self::QUEUED === \$this->getStatus())) {
            \$this->setStatus(self::STOPPED);
        }

        return parent::setIsPublished(\$isPublished);
    }

    /**
     * Get pie graph data for row status counts.
     *
     * @return array{labels: mixed[], datasets: mixed[]}
     */
    public function getRowStatusesPieChart(Translator \$translator): array
    {
        \$chart = new PieChart();
        \$chart->setDataset(\$translator->trans(\x27mautic.lead.import.inserted.count\x27), \$this->getInsertedCount());
        \$chart->setDataset(\$translator->trans(\x27mautic.lead.import.updated.count\x27), \$this->getUpdatedCount());
        \$chart->setDataset(\$translator->trans(\x27mautic.lead.import.ignored.count\x27), \$this->getIgnoredCount());

        return \$chart->render();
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
        return "@bundles/LeadBundle/Entity/Import.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/Import.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/Import.php");
    }
}
