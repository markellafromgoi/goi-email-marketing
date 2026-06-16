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

/* @bundles/LeadBundle/Report/FieldsBuilder.php */
class __TwigTemplate_4ed1178ce656dbb5e84523b2b21b299b extends Template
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

namespace Mautic\\LeadBundle\\Report;

use Mautic\\LeadBundle\\Entity\\LeadField;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\LeadBundle\\Model\\ListModel;
use Mautic\\UserBundle\\Model\\UserModel;

class FieldsBuilder
{
    public function __construct(
        private FieldModel \$fieldModel,
        private ListModel \$listModel,
        private UserModel \$userModel,
        private LeadModel \$leadModel,
        private DncReportService \$dncReportService,
    ) {
    }

    /**
     * @param string \$prefix
     */
    public function getLeadFieldsColumns(\$prefix): array
    {
        \$baseColumns  = \$this->getBaseLeadColumns();
        \$leadFields   = \$this->fieldModel->getLeadFields();
        \$fieldColumns = \$this->getFieldColumns(\$leadFields, \$prefix);

        return array_merge(\$baseColumns, \$fieldColumns);
    }

    /**
     * @param string \$prefix
     * @param string \$segmentPrefix
     */
    public function getLeadFilter(\$prefix, \$segmentPrefix): array
    {
        \$filters = \$this->getLeadFieldsColumns(\$prefix);

        \$segmentPrefix = \$this->sanitizePrefix(\$segmentPrefix);
        \$prefix        = \$this->sanitizePrefix(\$prefix);

        // Append segment filters
        \$userSegments = \$this->listModel->getUserLists();

        \$list = [];
        foreach (\$userSegments as \$segment) {
            \$list[\$segment[\x27id\x27]] = \$segment[\x27name\x27];
        }

        \$segmentKey           = \$segmentPrefix.\x27leadlist_id\x27;
        \$filters[\$segmentKey] = [
            \x27alias\x27     => \x27segment_id\x27,
            \x27label\x27     => \x27mautic.core.filter.lists\x27,
            \x27type\x27      => \x27select\x27,
            \x27list\x27      => \$list,
            \x27operators\x27 => [
                \x27eq\x27 => \x27mautic.core.operator.equals\x27,
            ],
        ];

        \$aTags     = [];
        \$aTagsList = \$this->leadModel->getTagList();
        foreach (\$aTagsList as \$aTemp) {
            \$aTags[\$aTemp[\x27value\x27]] = \$aTemp[\x27label\x27];
        }

        \$filters[\x27tag\x27] = [
            \x27label\x27     => \x27mautic.core.filter.tags\x27,
            \x27type\x27      => \x27multiselect\x27,
            \x27list\x27      => \$aTags,
            \x27operators\x27 => [
                \x27in\x27       => \x27mautic.core.operator.in\x27,
                \x27notIn\x27    => \x27mautic.core.operator.notin\x27,
                \x27empty\x27    => \x27mautic.core.operator.isempty\x27,
                \x27notEmpty\x27 => \x27mautic.core.operator.isnotempty\x27,
            ],
        ];

        // Add DNC Status filter
        \$filters = array_merge(\$filters, \$this->dncReportService->getDncFilters());

        \$ownerPrefix           = \$prefix.\x27owner_id\x27;
        \$ownersList            = [];
        \$owners                = \$this->userModel->getUserList(\x27\x27, 0);
        foreach (\$owners as \$owner) {
            \$ownersList[\$owner[\x27id\x27]] = sprintf(\x27%s %s\x27, \$owner[\x27firstName\x27], \$owner[\x27lastName\x27]);
        }
        \$filters[\$ownerPrefix] = [
            \x27label\x27 => \x27mautic.lead.list.filter.owner\x27,
            \x27type\x27  => \x27select\x27,
            \x27list\x27  => \$ownersList,
        ];

        return \$filters;
    }

    /**
     * @param string \$prefix
     */
    public function getCompanyFieldsColumns(\$prefix): array
    {
        \$baseColumns   = \$this->getBaseCompanyColumns();
        \$companyFields = \$this->fieldModel->getCompanyFields();
        \$fieldColumns  = \$this->getFieldColumns(\$companyFields, \$prefix);

        return array_merge(\$baseColumns, \$fieldColumns);
    }

    private function getBaseLeadColumns(): array
    {
        return [
            \x27l.id\x27 => [
                \x27label\x27 => \x27mautic.lead.report.contact_id\x27,
                \x27type\x27  => \x27int\x27,
                \x27link\x27  => \x27mautic_contact_action\x27,
            ],
            \x27i.ip_address\x27 => [
                \x27label\x27 => \x27mautic.core.ipaddress\x27,
                \x27type\x27  => \x27text\x27,
            ],
            \x27l.date_identified\x27 => [
                \x27label\x27          => \x27mautic.lead.report.date_identified\x27,
                \x27type\x27           => \x27datetime\x27,
                \x27groupByFormula\x27 => \x27DATE(l.date_identified)\x27,
            ],
            \x27l.date_added\x27 => [
                \x27label\x27          => \x27mautic.core.date.added\x27,
                \x27type\x27           => \x27datetime\x27,
                \x27groupByFormula\x27 => \x27DATE(l.date_added)\x27,
            ],
            \x27l.points\x27 => [
                \x27label\x27 => \x27mautic.lead.points\x27,
                \x27type\x27  => \x27int\x27,
            ],
            \x27l.owner_id\x27 => [
                \x27label\x27 => \x27mautic.lead.report.owner_id\x27,
                \x27type\x27  => \x27int\x27,
            ],
            \x27u.first_name\x27 => [
                \x27label\x27 => \x27mautic.lead.report.owner_firstname\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \x27u.last_name\x27 => [
                \x27label\x27 => \x27mautic.lead.report.owner_lastname\x27,
                \x27type\x27  => \x27string\x27,
            ],
            \x27l.generated_email_domain\x27 => [
                \x27label\x27 => \x27mautic.lead.report.generated_email_domain\x27,
                \x27type\x27  => \x27string\x27,
            ],
        ];
    }

    private function getBaseCompanyColumns(): array
    {
        return [
            \x27comp.id\x27 => [
                \x27label\x27 => \x27mautic.lead.report.company.company_id\x27,
                \x27type\x27  => \x27int\x27,
                \x27link\x27  => \x27mautic_company_action\x27,
            ],
            \x27comp.companyname\x27 => [
                \x27label\x27 => \x27mautic.lead.report.company.company_name\x27,
                \x27type\x27  => \x27string\x27,
                \x27link\x27  => \x27mautic_company_action\x27,
            ],
            \x27comp.companycity\x27 => [
                \x27label\x27 => \x27mautic.lead.report.company.company_city\x27,
                \x27type\x27  => \x27string\x27,
                \x27link\x27  => \x27mautic_company_action\x27,
            ],
            \x27comp.companystate\x27 => [
                \x27label\x27 => \x27mautic.lead.report.company.company_state\x27,
                \x27type\x27  => \x27string\x27,
                \x27link\x27  => \x27mautic_company_action\x27,
            ],
            \x27comp.companycountry\x27 => [
                \x27label\x27 => \x27mautic.lead.report.company.company_country\x27,
                \x27type\x27  => \x27string\x27,
                \x27link\x27  => \x27mautic_company_action\x27,
            ],
            \x27comp.companyindustry\x27 => [
                \x27label\x27 => \x27mautic.lead.report.company.company_industry\x27,
                \x27type\x27  => \x27string\x27,
                \x27link\x27  => \x27mautic_company_action\x27,
            ],
        ];
    }

    /**
     * @param LeadField[] \$fields
     * @param string      \$prefix
     */
    private function getFieldColumns(\$fields, \$prefix): array
    {
        \$prefix = \$this->sanitizePrefix(\$prefix);

        \$columns = [];
        foreach (\$fields as \$field) {
            \$type = match (\$field->getType()) {
                \x27boolean\x27  => \x27bool\x27,
                \x27date\x27     => \x27date\x27,
                \x27datetime\x27 => \x27datetime\x27,
                \x27time\x27     => \x27time\x27,
                \x27url\x27      => \x27url\x27,
                \x27email\x27    => \x27email\x27,
                \x27number\x27   => \x27float\x27,
                default    => \x27string\x27,
            };
            \$columns[\$prefix.\$field->getAlias()] = [
                \x27label\x27 => \$field->getLabel(),
                \x27type\x27  => \$type,
            ];
        }

        return \$columns;
    }

    /**
     * @param string \$prefix
     */
    private function sanitizePrefix(\$prefix): string
    {
        if (!str_contains(\$prefix, \x27.\x27)) {
            \$prefix .= \x27.\x27;
        }

        return \$prefix;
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
        return "@bundles/LeadBundle/Report/FieldsBuilder.php";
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
        return new Source("", "@bundles/LeadBundle/Report/FieldsBuilder.php", "/var/www/html/mautic/app/bundles/LeadBundle/Report/FieldsBuilder.php");
    }
}
