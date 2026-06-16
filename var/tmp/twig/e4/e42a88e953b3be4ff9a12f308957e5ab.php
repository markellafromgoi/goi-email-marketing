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

/* @bundles/ReportBundle/Entity/SchedulerRepository.php */
class __TwigTemplate_ff05207d11d84295e618852828538ed7 extends Template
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

use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\ReportBundle\\Scheduler\\Option\\ExportOption;

/**
 * @extends CommonRepository<Scheduler>
 */
class SchedulerRepository extends CommonRepository
{
    /**
     * @return Scheduler|null
     */
    public function getSchedulerByReport(Report \$report)
    {
        return \$this->findOneBy([\x27report\x27 => \$report]);
    }

    /**
     * @return array|Scheduler[]
     */
    public function getScheduledReportsForExport(ExportOption \$exportOption)
    {
        \$qb = \$this->createQueryBuilder(\x27scheduler\x27);
        \$qb->addSelect(\x27report\x27)
            ->leftJoin(\x27scheduler.report\x27, \x27report\x27);

        \$date = new \\DateTime();
        \$qb->andWhere(\x27scheduler.scheduleDate <= :scheduleDate\x27)
            ->setParameter(\x27scheduleDate\x27, \$date);

        if (\$exportOption->getReportId()) {
            \$qb->andWhere(\x27report.id = :id\x27)
                ->setParameter(\x27id\x27, \$exportOption->getReportId());
        }

        return \$qb->getQuery()->getResult();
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
        return "@bundles/ReportBundle/Entity/SchedulerRepository.php";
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
        return new Source("", "@bundles/ReportBundle/Entity/SchedulerRepository.php", "/var/www/html/mautic/app/bundles/ReportBundle/Entity/SchedulerRepository.php");
    }
}
