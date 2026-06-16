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

/* @bundles/LeadBundle/Field/Command/AnalyseCustomFieldCommand.php */
class __TwigTemplate_24fca59e5b445fa6be41b148ea0455cd extends Template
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

namespace Mautic\\LeadBundle\\Field\\Command;

use Mautic\\LeadBundle\\Field\\SchemaDefinition;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Helper\\Table;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

#[AsCommand(
    name: \x27mautic:fields:analyse\x27,
    description: \x27Analyse actual usage of custom columns in leads table.\x27
)]
class AnalyseCustomFieldCommand extends Command
{
    public function __construct(private FieldModel \$fieldModel, private LeadModel \$leadModel, private TranslatorInterface \$translator)
    {
        parent::__construct();
    }

    /**
     * {@inheritdoc}
     */
    protected function configure(): void
    {
        \$this
            ->addOption(
                \x27display-table\x27,
                \x27t\x27,
                InputOption::VALUE_NONE,
                \x27Display results in table format\x27
            );
    }

    /**
     * {@inheritdoc}
     */
    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$displayAsTable = \$input->getOption(\x27display-table\x27);

        \$fieldDetails = \$this->getCustomFieldDetails();
        if (empty(\$fieldDetails)) {
            \$output->writeln(\x27No custom field(s) to analyse!!!\x27);

            return Command::SUCCESS;
        }

        \$results = \$this->leadModel->getCustomLeadFieldLength(array_keys(\$fieldDetails));

        \$fieldLengths = [];
        foreach (\$results as \$key => \$detail) {
            \$fieldLengths[\$key] = [\x27max_length\x27 => \$detail];
        }

        \$analysisDetails = array_merge_recursive(\$fieldDetails, \$fieldLengths);

        \$headers = [
            \$this->translator->trans(\x27mautic.lead.field.analyse.header.name\x27),
            \$this->translator->trans(\x27mautic.lead.field.analyse.header.alias\x27),
            \$this->translator->trans(\x27mautic.lead.field.analyse.header.length\x27),
            \$this->translator->trans(\x27mautic.lead.field.analyse.header.max_length\x27),
            \$this->translator->trans(\x27mautic.lead.field.analyse.header.suggested_length\x27),
            \$this->translator->trans(\x27mautic.lead.field.analyse.header.indexed\x27),
        ];

        \$rows = [];
        foreach (\$analysisDetails as \$analysisDetail) {
            \$maxLength        = (int) \$analysisDetail[\x27max_length\x27] ?: 0;
            \$columnLength     = (int) \$analysisDetail[\x27char_length_limit\x27] ?: 0;
            \$suggestedMaxSize = \$this->getSuggestedMaxSize(\$columnLength, \$maxLength);

            \$label  = \$analysisDetail[\x27label\x27];
            \$rows[] = [
                \"\\\"\$label\\\"\",
                \$analysisDetail[\x27alias\x27],
                \$columnLength,
                \$maxLength,
                \$suggestedMaxSize,
                \$analysisDetail[\x27is_index\x27] ? \$this->translator->trans(\x27mautic.core.yes\x27) : \$this->translator->trans(\x27mautic.core.no\x27),
            ];
        }

        if (\$displayAsTable) {
            \$table = new Table(\$output);
            \$table
                ->setHeaders(\$headers)
                ->setRows(\$rows);
            \$table->render();
        } else {
            \$output->writeln(implode(\x27, \x27, \$headers));
            foreach (\$rows as \$row) {
                \$output->writeln(implode(\x27, \x27, \$row));
            }
        }

        return Command::SUCCESS;
    }

    /**
     * @return mixed[]
     */
    private function getCustomFieldDetails(): array
    {
        \$fields       = \$this->fieldModel->getLeadFieldCustomFields();
        \$fieldSchemas = \$this->fieldModel->getLeadFieldCustomFieldSchemaDetails();

        \$fieldDetails = [];
        foreach (\$fields as \$field) {
            if (!isset(\$fieldSchemas[\$field->getAlias()])) {
                continue;
            }

            \$schemaDef = SchemaDefinition::getSchemaDefinition(\$field->getAlias(), \$field->getType(), \$field->getIsUniqueIdentifier(), \$field->getCharLengthLimit());
            if (\x27string\x27 !== \$schemaDef[\x27type\x27]) {
                continue;
            }

            \$fieldDetails[\$field->getAlias()] = [
                \x27label\x27             => \$field->getLabel(),
                \x27alias\x27             => \$field->getAlias(),
                \x27type\x27              => \$schemaDef[\x27type\x27],
                \x27char_length_limit\x27 => \$fieldSchemas[\$field->getAlias()]->getLength(),
                \x27is_index\x27          => \$field->isIsIndex(),
            ];
        }

        return \$fieldDetails;
    }

    private function getSuggestedMaxSize(int \$columnLength, int \$utilisedLength): int
    {
        if (\$utilisedLength > 0) {
            if (191 < \$utilisedLength) {
                return \$columnLength;
            }

            return min(\$utilisedLength * 2, \$columnLength, 191);
        }

        return min(\$columnLength, 191);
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
        return "@bundles/LeadBundle/Field/Command/AnalyseCustomFieldCommand.php";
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
        return new Source("", "@bundles/LeadBundle/Field/Command/AnalyseCustomFieldCommand.php", "/var/www/html/mautic/app/bundles/LeadBundle/Field/Command/AnalyseCustomFieldCommand.php");
    }
}
