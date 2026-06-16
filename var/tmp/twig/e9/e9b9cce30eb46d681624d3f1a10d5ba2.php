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

/* @bundles/LeadBundle/Field/Command/ModifyCustomFieldCommand.php */
class __TwigTemplate_672e0727b1c88509800617d2b84ae614 extends Template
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

use Mautic\\LeadBundle\\Entity\\LeadField;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputArgument;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

final class ModifyCustomFieldCommand extends Command
{
    public function __construct(private FieldModel \$fieldModel, private TranslatorInterface \$translator)
    {
        parent::__construct();
    }

    /**
     * {@inheritdoc}
     */
    protected function configure(): void
    {
        \$this
            ->setName(\x27mautic:fields:modify\x27)
            ->setDescription(\x27Change the sizes of the fields\x27)
            ->addArgument(
                \x27csv-path\x27,
                InputArgument::REQUIRED,
                \x27Path to a CSV file containing alteration details.\x27
            );
    }

    /**
     * {@inheritdoc}
     */
    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$csvPath = \$input->getArgument(\x27csv-path\x27);

        try {
            \$inputCsv = new \\SplFileObject(\$csvPath);
        } catch (\\RuntimeException|\\LogicException \$e) {
            \$output->writeln(sprintf(\x27<error>Could not open file \"%s\" because of error \"%s\".</error>\x27, \$csvPath, \$e->getMessage()));

            return Command::FAILURE;
        }

        \$fieldData = \$this->convertCsvToArray(\$inputCsv);

        \$fieldsNeedsToBeUpdated = [];
        foreach (\$fieldData as \$field) {
            if (\$field[\x27length\x27] === \$field[\x27suggested_length\x27]) {
                continue;
            }

            if (\$field[\x27suggested_length\x27] < 1 || \$field[\x27suggested_length\x27] > LeadField::MAX_VARCHAR_LENGTH) {
                \$output->writeln(sprintf(\x27<comment>Skipping \"%s\", the suggested length must be between 1 and %s.</comment>\x27, \$field[\x27name\x27], LeadField::MAX_VARCHAR_LENGTH));
                continue;
            }

            \$fieldsNeedsToBeUpdated[\$field[\x27alias\x27]] = \$field;
        }

        if (empty(\$fieldsNeedsToBeUpdated)) {
            \$output->writeln(\x27<info>No custom field(s) to update!!!</info>\x27);

            return Command::SUCCESS;
        }

        \$lists = \$this->getCustomFieldsByAliases(array_keys(\$fieldsNeedsToBeUpdated));

        foreach (\$lists as \$field) {
            \$field->setCharLengthLimit((int) \$fieldsNeedsToBeUpdated[\$field->getAlias()][\x27suggested_length\x27]);
        }

        \$this->fieldModel->saveEntities(\$lists);

        \$output->writeln(sprintf(\x27<info>%s Field(s) updated successfully.</info>\x27, count(\$fieldsNeedsToBeUpdated)));

        return Command::SUCCESS;
    }

    /**
     * @return mixed[]
     */
    private function convertCsvToArray(\\SplFileObject \$inputCsv): array
    {
        \$inputCsv->setFlags(\\SplFileObject::READ_CSV | \\SplFileObject::SKIP_EMPTY | \\SplFileObject::DROP_NEW_LINE);
        \$headerSkipped  = false;
        \$keys           = [];
        \$data           = [];

        foreach (\$inputCsv as \$row) {
            if (false === \$row) {
                // skip the last empty row
                continue;
            }

            \$row = array_map(\x27trim\x27, \$row);

            // skip the first(header) row
            if (!\$headerSkipped) {
                \$headerSkipped  = true;
                \$keys           = \$this->getRowKeys(\$row);
                continue;
            }

            \$data[] = array_combine(\$keys, \$row);
        }

        return \$data;
    }

    /**
     * @param string[] \$aliases
     *
     * @return LeadField[]
     */
    private function getCustomFieldsByAliases(array \$aliases): array
    {
        \$filters = [
            [
                \x27column\x27    => \x27f.object\x27,
                \x27expr\x27      => \x27like\x27,
                \x27value\x27     => \x27lead\x27,
            ],
            [
                \x27column\x27    => \x27f.alias\x27,
                \x27expr\x27      => \x27in\x27,
                \x27value\x27     => \$aliases,
            ],
        ];
        \$args = [
            \x27filter\x27 => [
                \x27force\x27 => \$filters,
            ],
            \x27ignore_paginator\x27 => true,
        ];

        return \$this->fieldModel->getEntities(\$args);
    }

    /**
     * @param string[] \$row
     *
     * @return string[]
     */
    private function getRowKeys(array \$row): array
    {
        \$headers = [
            \x27name\x27              => \$this->translator->trans(\x27mautic.lead.field.analyse.header.name\x27),
            \x27alias\x27             => \$this->translator->trans(\x27mautic.lead.field.analyse.header.alias\x27),
            \x27length\x27            => \$this->translator->trans(\x27mautic.lead.field.analyse.header.length\x27),
            \x27max_length\x27        => \$this->translator->trans(\x27mautic.lead.field.analyse.header.max_length\x27),
            \x27suggested_length\x27  => \$this->translator->trans(\x27mautic.lead.field.analyse.header.suggested_length\x27),
            \x27isIndexed\x27         => \$this->translator->trans(\x27mautic.lead.field.analyse.header.indexed\x27),
        ];

        return array_map(fn (\$val) => array_search(\$val, \$headers), \$row);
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
        return "@bundles/LeadBundle/Field/Command/ModifyCustomFieldCommand.php";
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
        return new Source("", "@bundles/LeadBundle/Field/Command/ModifyCustomFieldCommand.php", "/var/www/html/mautic/app/bundles/LeadBundle/Field/Command/ModifyCustomFieldCommand.php");
    }
}
