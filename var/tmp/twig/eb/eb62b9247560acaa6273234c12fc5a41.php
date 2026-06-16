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

/* @bundles/LeadBundle/Model/CompanyReportData.php */
class __TwigTemplate_04d4f3c7eef88d3d790879c976369e61 extends Template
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

namespace Mautic\\LeadBundle\\Model;

use Mautic\\LeadBundle\\Entity\\LeadField;
use Mautic\\ReportBundle\\Event\\ReportGeneratorEvent;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class CompanyReportData
{
    public function __construct(
        private FieldModel \$fieldModel,
        private TranslatorInterface \$translator,
    ) {
    }

    public function getCompanyData(): array
    {
        \$companyColumns = \$this->getCompanyColumns();
        \$companyFields  = \$this->fieldModel->getEntities([
            \x27filter\x27 => [
                \x27force\x27 => [
                    [
                        \x27column\x27 => \x27f.object\x27,
                        \x27expr\x27   => \x27like\x27,
                        \x27value\x27  => \x27company\x27,
                    ],
                ],
            ],
        ]);

        return array_merge(\$companyColumns, \$this->getFieldColumns(\$companyFields, \x27comp.\x27));
    }

    public function eventHasCompanyColumns(ReportGeneratorEvent \$event): bool
    {
        \$companyColumns = \$this->getCompanyData();
        foreach (\$companyColumns as \$key => \$column) {
            if (\$event->hasColumn(\$key)) {
                return true;
            }
        }

        return false;
    }

    private function getCompanyColumns(): array
    {
        return [
            \x27comp.id\x27 => [
                \x27alias\x27 => \x27comp_id\x27,
                \x27label\x27 => \x27mautic.lead.report.company.company_id\x27,
                \x27type\x27  => \x27int\x27,
                \x27link\x27  => \x27mautic_company_action\x27,
            ],
            \x27companies_lead.is_primary\x27 => [
                \x27label\x27 => \x27mautic.lead.report.company.is_primary\x27,
                \x27type\x27  => \x27bool\x27,
            ],
            \x27companies_lead.date_added\x27 => [
                \x27label\x27 => \x27mautic.lead.report.company.date_added\x27,
                \x27type\x27  => \x27datetime\x27,
            ],
        ];
    }

    /**
     * @param LeadField[] \$fields
     * @param string      \$prefix
     */
    private function getFieldColumns(\$fields, \$prefix): array
    {
        \$columns = [];
        foreach (\$fields as \$f) {
            \$type = match (\$f->getType()) {
                \x27boolean\x27  => \x27bool\x27,
                \x27date\x27     => \x27date\x27,
                \x27datetime\x27 => \x27datetime\x27,
                \x27time\x27     => \x27time\x27,
                \x27url\x27      => \x27url\x27,
                \x27email\x27    => \x27email\x27,
                \x27number\x27   => \x27float\x27,
                default    => \x27string\x27,
            };
            \$columns[\$prefix.\$f->getAlias()] = [
                \x27label\x27 => \$this->translator->trans(\x27mautic.report.field.company.label\x27, [\x27%field%\x27 => \$f->getLabel()]),
                \x27type\x27  => \$type,
            ];
        }

        return \$columns;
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
        return "@bundles/LeadBundle/Model/CompanyReportData.php";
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
        return new Source("", "@bundles/LeadBundle/Model/CompanyReportData.php", "/var/www/html/mautic/app/bundles/LeadBundle/Model/CompanyReportData.php");
    }
}
