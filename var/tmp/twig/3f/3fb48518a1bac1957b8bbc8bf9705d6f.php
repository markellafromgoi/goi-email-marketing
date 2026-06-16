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

/* @bundles/CampaignBundle/Entity/Summary.php */
class __TwigTemplate_65cc9a3406bfdbc7c62c6fe2e2fb6c2c extends Template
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

namespace Mautic\\CampaignBundle\\Entity;

use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;

class Summary
{
    public const TABLE_NAME = \x27campaign_summary\x27;

    /**
     * @var int|null
     */
    private \$id;

    /**
     * @var \\DateTimeImmutable|null
     **/
    private \$dateTriggered;

    /**
     * @var int
     */
    private \$scheduledCount = 0;

    /**
     * @var int
     */
    private \$triggeredCount = 0;

    /**
     * @var int
     */
    private \$nonActionPathTakenCount = 0;

    /**
     * @var int
     */
    private \$failedCount = 0;

    /**
     * @var Event|null
     */
    private \$event;

    /**
     * @var Campaign|null
     */
    private \$campaign;

    /**
     * @var int|null
     */
    private \$logCountsProcessed = 0;

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(self::TABLE_NAME)
            ->setCustomRepositoryClass(SummaryRepository::class)
            ->addUniqueConstraint([\x27campaign_id\x27, \x27event_id\x27, \x27date_triggered\x27], \x27campaign_event_date_triggered\x27);

        \$builder->addId();

        \$builder->createManyToOne(\x27campaign\x27, Campaign::class)
            ->addJoinColumn(\x27campaign_id\x27, \x27id\x27)
            ->fetchExtraLazy()
            ->build();

        \$builder->createManyToOne(\x27event\x27, Event::class)
            ->addJoinColumn(\x27event_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->fetchExtraLazy()
            ->build();

        \$builder->addNullableField(\x27dateTriggered\x27, Types::DATETIME_IMMUTABLE, \x27date_triggered\x27);
        \$builder->addNamedField(\x27scheduledCount\x27, Types::INTEGER, \x27scheduled_count\x27);
        \$builder->addNamedField(\x27triggeredCount\x27, Types::INTEGER, \x27triggered_count\x27);
        \$builder->addNamedField(\x27nonActionPathTakenCount\x27, Types::INTEGER, \x27non_action_path_taken_count\x27);
        \$builder->addNamedField(\x27failedCount\x27, Types::INTEGER, \x27failed_count\x27);
        \$builder->addNamedField(\x27logCountsProcessed\x27, Types::INTEGER, \x27log_counts_processed\x27, true);
    }

    public function getScheduledCount(): ?int
    {
        return \$this->scheduledCount;
    }

    public function setScheduledCount(int \$scheduledCount): void
    {
        \$this->scheduledCount = \$scheduledCount;
    }

    public function getTriggeredCount(): ?int
    {
        return \$this->triggeredCount;
    }

    public function setTriggeredCount(int \$triggeredCount): void
    {
        \$this->triggeredCount = \$triggeredCount;
    }

    public function getNonActionPathTakenCount(): ?int
    {
        return \$this->nonActionPathTakenCount;
    }

    public function setNonActionPathTakenCount(int \$nonActionPathTakenCount): void
    {
        \$this->nonActionPathTakenCount = \$nonActionPathTakenCount;
    }

    public function getFailedCount(): ?int
    {
        return \$this->failedCount;
    }

    public function setFailedCount(int \$failedCount): void
    {
        \$this->failedCount = \$failedCount;
    }

    public function getCampaign(): ?Campaign
    {
        return \$this->campaign;
    }

    public function setCampaign(Campaign \$campaign): void
    {
        \$this->campaign = \$campaign;
    }

    public function getEvent(): ?Event
    {
        return \$this->event;
    }

    public function setEvent(Event \$event): void
    {
        \$this->event = \$event;

        if (!\$this->campaign) {
            \$this->setCampaign(\$event->getCampaign());
        }
    }

    public function getDateTriggered(): ?\\DateTimeInterface
    {
        return \$this->dateTriggered;
    }

    public function setDateTriggered(?\\DateTimeImmutable \$dateTriggered = null): void
    {
        \$this->dateTriggered = \$dateTriggered;
    }

    public function getId(): ?int
    {
        return \$this->id;
    }

    public function getLogCountsProcessed(): ?int
    {
        return \$this->logCountsProcessed;
    }

    public function setLogCountsProcessed(?int \$logCountsProcessed): void
    {
        \$this->logCountsProcessed = \$logCountsProcessed;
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
        return "@bundles/CampaignBundle/Entity/Summary.php";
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
        return new Source("", "@bundles/CampaignBundle/Entity/Summary.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Entity/Summary.php");
    }
}
