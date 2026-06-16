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

/* @bundles/ReportBundle/Scheduler/Model/MessageSchedule.php */
class __TwigTemplate_376bbe7628d1911bca61505935d773bb extends Template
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

namespace Mautic\\ReportBundle\\Scheduler\\Model;

use Mautic\\ReportBundle\\Entity\\Report;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class MessageSchedule
{
    public function __construct(
        private TranslatorInterface \$translator,
        private UrlGeneratorInterface \$router,
    ) {
    }

    public function getMessageForAttachedFile(Report \$report): string
    {
        \$link = \$this->router->generate(\x27mautic_report_view\x27, [\x27objectId\x27 => \$report->getId()], UrlGeneratorInterface::ABSOLUTE_URL);
        \$date = new \\DateTime();

        return \$this->translator->trans(
            \x27mautic.report.schedule.email.message\x27,
            [\x27%report_name%\x27 => \$report->getName(), \x27%date%\x27 => \$date->format(\x27Y-m-d\x27), \x27%link%\x27 => \$link]
        );
    }

    public function getMessageForLinkedFile(Report \$report): string
    {
        \$link = \$this->router->generate(\x27mautic_report_download\x27, [\x27reportId\x27 => \$report->getId()], UrlGeneratorInterface::ABSOLUTE_URL);

        return \$this->translator->trans(
            \x27mautic.report.schedule.email.message_file_linked\x27,
            [\x27%report_name%\x27 => \$report->getName(), \x27%link%\x27 => \$link]
        );
    }

    public function getSubject(Report \$report): string
    {
        \$date = new \\DateTime();

        return \$this->translator->trans(
            \x27mautic.report.schedule.email.subject\x27,
            [\x27%report_name%\x27 => \$report->getName(), \x27%date%\x27 => \$date->format(\x27Y-m-d\x27)]
        );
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
        return "@bundles/ReportBundle/Scheduler/Model/MessageSchedule.php";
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
        return new Source("", "@bundles/ReportBundle/Scheduler/Model/MessageSchedule.php", "/var/www/html/mautic/app/bundles/ReportBundle/Scheduler/Model/MessageSchedule.php");
    }
}
