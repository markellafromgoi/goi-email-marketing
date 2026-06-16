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

/* @bundles/LeadBundle/Controller/AuditlogController.php */
class __TwigTemplate_be3725af937bd57142740b5ccf62bfb9 extends Template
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

namespace Mautic\\LeadBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\CommonController;
use Mautic\\CoreBundle\\Helper\\ExportHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Twig\\Helper\\DateHelper;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class AuditlogController extends CommonController
{
    use LeadAccessTrait;
    use LeadDetailsTrait;

    public function indexAction(Request \$request, \$leadId, \$page = 1)
    {
        if (empty(\$leadId)) {
            return \$this->accessDenied();
        }

        \$lead = \$this->checkLeadAccess(\$leadId, \x27view\x27);
        if (\$lead instanceof Response) {
            return \$lead;
        }

        \$this->setListFilters();

        \$session = \$request->getSession();
        if (\x27POST\x27 == \$request->getMethod() && \$request->request->has(\x27search\x27)) {
            \$filters = [
                \x27search\x27        => InputHelper::clean(\$request->request->get(\x27search\x27)),
                \x27includeEvents\x27 => InputHelper::clean(\$request->request->all()[\x27includeEvents\x27] ?? []),
                \x27excludeEvents\x27 => InputHelper::clean(\$request->request->all()[\x27excludeEvents\x27] ?? []),
            ];
            \$session->set(\x27mautic.lead.\x27.\$leadId.\x27.auditlog.filters\x27, \$filters);
        } else {
            \$filters = null;
        }

        \$order = [
            \$session->get(\x27mautic.lead.\x27.\$leadId.\x27.auditlog.orderby\x27),
            \$session->get(\x27mautic.lead.\x27.\$leadId.\x27.auditlog.orderbydir\x27),
        ];

        \$events = \$this->getAuditlogs(\$lead, \$filters, \$order, \$page);

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27lead\x27                   => \$lead,
                    \x27page\x27                   => \$page,
                    \x27events\x27                 => \$events,
                    \x27enableExportPermission\x27 => \$this->security->isAdmin() || \$this->security->isGranted(\x27report:export:enable\x27, \x27MATCH_ONE\x27),
                ],
                \x27passthroughVars\x27 => [
                    \x27route\x27         => false,
                    \x27mauticContent\x27 => \x27leadAuditlog\x27,
                    \x27auditLogCount\x27 => \$events[\x27total\x27],
                ],
                \x27contentTemplate\x27 => \x27@MauticLead/Auditlog/_list.html.twig\x27,
            ]
        );
    }

    /**
     * @return array|Response
     */
    public function batchExportAction(Request \$request, DateHelper \$dateHelper, ExportHelper \$exportHelper, \$leadId)
    {
        if (empty(\$leadId)) {
            return \$this->accessDenied();
        }

        \$lead = \$this->checkLeadAccess(\$leadId, \x27view\x27);
        if (\$lead instanceof Response) {
            return \$lead;
        }

        if (!\$this->security->isGranted(\x27report:export:enable\x27, \x27MATCH_ONE\x27)) {
            return \$this->accessDenied();
        }

        \$this->setListFilters();

        \$session = \$request->getSession();
        if (\x27POST\x27 == \$request->getMethod() && \$request->request->has(\x27search\x27)) {
            \$filters = [
                \x27search\x27        => InputHelper::clean(\$request->request->get(\x27search\x27)),
                \x27includeEvents\x27 => InputHelper::clean(\$request->request->all()[\x27includeEvents\x27] ?? []),
                \x27excludeEvents\x27 => InputHelper::clean(\$request->request->all()[\x27excludeEvents\x27] ?? []),
            ];
            \$session->set(\x27mautic.lead.\x27.\$leadId.\x27.auditlog.filters\x27, \$filters);
        } else {
            \$filters = null;
        }

        \$order = [
            \$session->get(\x27mautic.lead.\x27.\$leadId.\x27.auditlog.orderby\x27),
            \$session->get(\x27mautic.lead.\x27.\$leadId.\x27.auditlog.orderbydir\x27),
        ];

        \$dataType = \$request->get(\x27filetype\x27, \x27csv\x27);

        \$resultsCallback = function (\$event) use (\$dateHelper): array {
            \$userName = \$event[\x27userName\x27] ?? \$event[\x27eventType\x27];
            if (is_array(\$userName)) {
                \$userName = \$userName[\x27label\x27];
            }

            return [
                \x27userName\x27       => \$userName,
                \x27eventType\x27      => \$event[\x27eventType\x27] ?? \x27\x27,
                \x27eventTimestamp\x27 => \$dateHelper->toText(\$event[\x27timestamp\x27], \x27local\x27, \x27Y-m-d H:i:s\x27, true),
            ];
        };

        \$results    = \$this->getAuditlogs(\$lead, \$filters, \$order, 1, 200);
        \$count      = \$results[\x27total\x27];
        \$items      = \$results[\x27events\x27];
        \$iterations = ceil(\$count / 200);
        \$loop       = 1;

        // Max of 50 iterations for 10K result export
        if (\$iterations > 50) {
            \$iterations = 50;
        }

        \$toExport = [];

        while (\$loop <= \$iterations) {
            if (is_callable(\$resultsCallback)) {
                foreach (\$items as \$item) {
                    \$toExport[] = \$resultsCallback(\$item);
                }
            } else {
                foreach (\$items as \$item) {
                    \$toExport[] = (array) \$item;
                }
            }

            \$items = \$this->getAuditlogs(\$lead, \$filters, \$order, \$loop + 1, 200);

            \$this->doctrine->getManager()->clear();

            ++\$loop;
        }

        return \$this->exportResultsAs(\$toExport, \$dataType, \x27contact_auditlog\x27, \$exportHelper);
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
        return "@bundles/LeadBundle/Controller/AuditlogController.php";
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
        return new Source("", "@bundles/LeadBundle/Controller/AuditlogController.php", "/var/www/html/mautic/app/bundles/LeadBundle/Controller/AuditlogController.php");
    }
}
