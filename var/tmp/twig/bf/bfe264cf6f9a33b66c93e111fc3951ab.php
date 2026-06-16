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

/* @bundles/ReportBundle/Entity/Scheduler.php */
class __TwigTemplate_ae8ccf9ed3e5b5f645a560ab2d8f3f72 extends Template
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

use Doctrine\\DBAL\\Types\\Types;
use Doctrine\\ORM\\Mapping as ORM;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;

class Scheduler
{
    /**
     * @var int
     */
    private \$id;

    public static function loadMetadata(ORM\\ClassMetadata \$metadata): void
    {
        \$builder = new ClassMetadataBuilder(\$metadata);

        \$builder->setTable(\x27reports_schedulers\x27)
            ->setCustomRepositoryClass(SchedulerRepository::class);

        \$builder->addId();

        \$builder->createManyToOne(\x27report\x27, Report::class)
            ->addJoinColumn(\x27report_id\x27, \x27id\x27, false, false, \x27CASCADE\x27)
            ->build();

        \$builder->createField(\x27scheduleDate\x27, Types::DATETIME_MUTABLE)
            ->columnName(\x27schedule_date\x27)
            ->nullable(false)
            ->build();
    }

    public function __construct(
        private Report \$report,
        private \\DateTimeInterface \$scheduleDate,
    ) {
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
     * @return Report
     */
    public function getReport()
    {
        return \$this->report;
    }

    /**
     * @return \\DateTimeInterface
     */
    public function getScheduleDate()
    {
        return \$this->scheduleDate;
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
        return "@bundles/ReportBundle/Entity/Scheduler.php";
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
        return new Source("", "@bundles/ReportBundle/Entity/Scheduler.php", "/var/www/html/mautic/app/bundles/ReportBundle/Entity/Scheduler.php");
    }
}
