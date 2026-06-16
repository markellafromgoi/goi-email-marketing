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

/* @bundles/CoreBundle/EventListener/ReportSubscriber.php */
class __TwigTemplate_dfd1ef9cfb2db9040929e672232ef4e9 extends Template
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

namespace Mautic\\CoreBundle\\EventListener;

use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\ReportBundle\\Event\\AbstractReportEvent;
use Mautic\\ReportBundle\\Event\\ReportBuilderEvent;
use Mautic\\ReportBundle\\Event\\ReportDataEvent;
use Mautic\\ReportBundle\\Event\\ReportGeneratorEvent;
use Mautic\\ReportBundle\\ReportEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class ReportSubscriber implements EventSubscriberInterface
{
    public const CONTEXT_AUDIT_LOG = \x27audit.log\x27;

    public function __construct(private CorePermissions \$security)
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            ReportEvents::REPORT_ON_BUILD    => [\x27onReportBuilder\x27, 0],
            ReportEvents::REPORT_ON_GENERATE => [\x27onReportGenerate\x27, 0],
            ReportEvents::REPORT_ON_DISPLAY  => [\x27onReportDisplay\x27, 0],
        ];
    }

    public function onReportBuilder(ReportBuilderEvent \$event): void
    {
        if (!\$this->allowAuditLogReportBuild(\$event)) {
            return;
        }

        \$prefix  = \x27al.\x27;
        \$columns = [
            \$prefix.\x27user_id\x27    => [
                \x27alias\x27 => \x27user_id\x27,
                \x27label\x27 => \x27mautic.audit_log.report.user_id\x27,
                \x27type\x27  => \x27int\x27,
            ],
            \$prefix.\x27user_name\x27  => [
                \x27alias\x27 => \x27user_name\x27,
                \x27label\x27 => \x27mautic.audit_log.report.user_name\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \$prefix.\x27object\x27     => [
                \x27alias\x27 => \x27object\x27,
                \x27label\x27 => \x27mautic.audit_log.report.object\x27,
                \x27type\x27  => \x27select\x27,
                \x27list\x27  => [
                    \x27email\x27                  => \x27email\x27,
                    \x27lead\x27                   => \x27lead\x27,
                    \x27company\x27                => \x27company\x27,
                    \x27client\x27                 => \x27client\x27,
                    \x27asset\x27                  => \x27asset\x27,
                    \x27campaign\x27               => \x27campaign\x27,
                    \x27category\x27               => \x27category\x27,
                    \x27message\x27                => \x27message\x27,
                    \x27dynamicContent\x27         => \x27dynamicContent\x27,
                    \x27form\x27                   => \x27form\x27,
                    \x27ContactExportScheduler\x27 => \x27ContactExportScheduler\x27,
                    \x27ContactExports\x27         => \x27ContactExports\x27,
                    \x27import\x27                 => \x27import\x27,
                    \x27field\x27                  => \x27field\x27,
                    \x27note\x27                   => \x27note\x27,
                    \x27segment\x27                => \x27segment\x27,
                    \x27notification\x27           => \x27notification\x27,
                    \x27page\x27                   => \x27page\x27,
                    \x27point\x27                  => \x27point\x27,
                    \x27trigger\x27                => \x27trigger\x27,
                    \x27report\x27                 => \x27report\x27,
                    \x27sms\x27                    => \x27sms\x27,
                    \x27stage\x27                  => \x27stage\x27,
                    \x27user\x27                   => \x27user\x27,
                    \x27security\x27               => \x27security\x27,
                    \x27role\x27                   => \x27role\x27,
                    \x27webhook\x27                => \x27webhook\x27,
                    // \x27config\x27, intentionally ignored as it can contain passwords to various services
                ],
            ],
            \$prefix.\x27object_id\x27  => [
                \x27alias\x27 => \x27object_id\x27,
                \x27label\x27 => \x27mautic.audit_log.report.object_id\x27,
                \x27type\x27  => \x27int\x27,
            ],
            \$prefix.\x27action\x27     => [
                \x27alias\x27 => \x27action\x27,
                \x27label\x27 => \x27mautic.audit_log.report.action\x27,
                \x27type\x27  => \x27select\x27,
                \x27list\x27  => [
                    \x27create\x27     => \x27create\x27,
                    \x27update\x27     => \x27update\x27,
                    \x27delete\x27     => \x27delete\x27,
                    \x27sendEmail\x27  => \x27sendEmail\x27,
                    \x27identified\x27 => \x27identified\x27,
                    \x27ipadded\x27    => \x27ipadded\x27,
                    \x27merge\x27      => \x27merge\x27,
                    \x27login\x27      => \x27login\x27,
                ],
            ],
            \$prefix.\x27details\x27    => [
                \x27alias\x27    => \x27details\x27,
                \x27label\x27    => \x27mautic.audit_log.report.details\x27,
                \x27type\x27     => \x27string\x27,
                \x27collapse\x27 => true,
            ],
            \$prefix.\x27date_added\x27 => [
                \x27alias\x27 => \x27date_added\x27,
                \x27label\x27 => \x27mautic.audit_log.report.date_added\x27,
                \x27type\x27  => \x27datetime\x27,
            ],
            \$prefix.\x27ip_address\x27 => [
                \x27alias\x27 => \x27ip_address\x27,
                \x27label\x27 => \x27mautic.audit_log.report.ip_address\x27,
                \x27type\x27  => \x27string\x27,
            ],
        ];

        \$event->addTable(
            self::CONTEXT_AUDIT_LOG,
            [
                \x27display_name\x27 => \x27mautic.core.audit_log\x27,
                \x27columns\x27      => \$columns,
            ]
        );
    }

    public function onReportGenerate(ReportGeneratorEvent \$event): void
    {
        if (!\$this->allowAuditLogReportBuild(\$event)) {
            return;
        }

        \$queryBuilder = \$event->getQueryBuilder();

        \$options  = \$event->getOptions();
        \$dateFrom = \$options[\x27dateFrom\x27];
        \$dateTo   = \$options[\x27dateTo\x27];
        \$queryBuilder->from(MAUTIC_TABLE_PREFIX.\x27audit_log\x27, \x27al\x27);

        if (\$dateFrom instanceof \\DateTimeInterface) {
            \$queryBuilder->andWhere(\$queryBuilder->expr()->gte(\x27al.date_added\x27, \x27:dateFrom\x27));
            \$queryBuilder->setParameter(\x27dateFrom\x27, \$dateFrom->format(DateTimeHelper::FORMAT_DB));
        }

        if (\$dateTo instanceof \\DateTimeInterface) {
            \$queryBuilder->andWhere(\$queryBuilder->expr()->lte(\x27al.date_added\x27, \x27:dateTo\x27));
            \$queryBuilder->setParameter(\x27dateTo\x27, \$dateTo->format(DateTimeHelper::FORMAT_DB));
        }

        \$event->setQueryBuilder(\$queryBuilder);
    }

    public function onReportDisplay(ReportDataEvent \$event): void
    {
        if (!\$this->security->isAdmin() || !\$event->checkContext([self::CONTEXT_AUDIT_LOG])) {
            return;
        }

        \$data = \$event->getData();

        foreach (\$data as \$key => \$auditLog) {
            if (empty(\$auditLog[\x27details\x27])) {
                continue;
            }

            \$data[\$key][\x27details\x27] = json_encode(unserialize(\$auditLog[\x27details\x27], [\x27allowed_classes\x27 => false]));
        }

        \$event->setData(\$data);
    }

    private function allowAuditLogReportBuild(AbstractReportEvent \$event): bool
    {
        // Allow to create audit_log report only for admin user and cli
        return (\$this->security->isAdmin() || \x27cli\x27 === PHP_SAPI) && \$event->checkContext([self::CONTEXT_AUDIT_LOG]);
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
        return "@bundles/CoreBundle/EventListener/ReportSubscriber.php";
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
        return new Source("", "@bundles/CoreBundle/EventListener/ReportSubscriber.php", "/var/www/html/mautic/app/bundles/CoreBundle/EventListener/ReportSubscriber.php");
    }
}
