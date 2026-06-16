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

/* @bundles/ReportBundle/Model/CsvExporter.php */
class __TwigTemplate_18266341954a771ffa02e343b9878a91 extends Template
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

namespace Mautic\\ReportBundle\\Model;

use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\CsvHelper;
use Mautic\\CoreBundle\\Twig\\Helper\\FormatterHelper;
use Mautic\\ReportBundle\\Crate\\ReportDataResult;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class CsvExporter
{
    public function __construct(
        protected FormatterHelper \$formatterHelper,
        private CoreParametersHelper \$coreParametersHelper,
        private TranslatorInterface \$translator,
    ) {
    }

    /**
     * @param resource \$handle
     * @param int      \$page
     */
    public function export(ReportDataResult \$reportDataResult, \$handle, \$page = 1): void
    {
        if (1 === \$page) {
            \$this->putHeader(\$reportDataResult, \$handle);
        }

        foreach (\$reportDataResult->getData() as \$data) {
            \$row = [];
            foreach (\$data as \$k => \$v) {
                \$type       = \$reportDataResult->getType(\$k);
                \$typeString = \x27string\x27 !== \$type;
                \$row[]      = \$typeString ? \$this->formatterHelper->_(\$v, \$type, true) : \$v;
            }
            \$this->putRow(\$handle, \$row);
        }

        if (\$reportDataResult->isLastPage()) {
            \$totalsRow = \$reportDataResult->getTotalsToExport(\$this->formatterHelper);

            if (!empty(\$totalsRow)) {
                \$this->putTotals(\$totalsRow, \$handle);
            }
        }
    }

    /**
     * @param resource \$handle
     */
    public function putHeader(ReportDataResult \$reportDataResult, \$handle): void
    {
        \$this->putRow(\$handle, \$reportDataResult->getHeaders());
    }

    /**
     * @param array<string> \$totals
     * @param resource      \$handle
     */
    public function putTotals(array \$totals, \$handle): void
    {
        // Put label if the first item is empty
        \$key = array_key_first(\$totals);

        if (empty(\$totals[\$key])) {
            \$totals[\$key] = \$this->translator->trans(\x27mautic.report.report.groupby.totals\x27);
        }

        \$this->putRow(\$handle, \$totals);
    }

    /**
     * @param resource \$handle
     */
    private function putRow(\$handle, array \$row): void
    {
        if (\$this->coreParametersHelper->get(\x27csv_always_enclose\x27)) {
            fputs(\$handle, \x27\"\x27.implode(\x27\",\"\x27, \$row).\x27\"\x27.\"\\n\");
        } else {
            CsvHelper::putCsv(\$handle, \$row);
        }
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
        return "@bundles/ReportBundle/Model/CsvExporter.php";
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
        return new Source("", "@bundles/ReportBundle/Model/CsvExporter.php", "/var/www/html/mautic/app/bundles/ReportBundle/Model/CsvExporter.php");
    }
}
