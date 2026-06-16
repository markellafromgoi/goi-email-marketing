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

/* @bundles/LeadBundle/Field/Command/DeleteCustomFieldCommand.php */
class __TwigTemplate_c569bd3f791b0afc4e7981dd418e9dc2 extends Template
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

use Doctrine\\DBAL\\Exception\\DriverException;
use Doctrine\\DBAL\\Schema\\SchemaException;
use Mautic\\LeadBundle\\Entity\\LeadField;
use Mautic\\LeadBundle\\Entity\\LeadFieldRepository;
use Mautic\\LeadBundle\\Field\\BackgroundService;
use Mautic\\LeadBundle\\Field\\Exception\\AbortColumnUpdateException;
use Mautic\\LeadBundle\\Field\\Exception\\LeadFieldWasNotFoundException;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

final class DeleteCustomFieldCommand extends Command
{
    public function __construct(
        private BackgroundService \$backgroundService,
        private TranslatorInterface \$translator,
        private LeadFieldRepository \$leadFieldRepository,
    ) {
        parent::__construct();
    }

    public function configure(): void
    {
        parent::configure();

        \$this->setName(\x27mautic:custom-field:delete-column\x27)
            ->setDescription(\x27Delete custom field column in the background\x27)
            ->addOption(\x27--id\x27, \x27-i\x27, InputOption::VALUE_REQUIRED, \x27LeadField ID.\x27)
            ->addOption(\x27--user\x27, \x27-u\x27, InputOption::VALUE_OPTIONAL, \x27User ID - User which receives a notification.\x27)
            ->setHelp(
                <<<\x27EOT\x27
The <info>%command.name%</info> command will delete a column in a lead_fields table if the proces should run in background.

<info>php %command.full_name%</info>
EOT
            );
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$leadFieldId = (int) \$input->getOption(\x27id\x27);
        \$userId      = (int) \$input->getOption(\x27user\x27);

        // Field ID wasn\x27t provided. Try to find a field that is marked for deletion.
        if (!\$leadFieldId) {
            /** @var ?LeadField \$field */
            \$field = \$this->leadFieldRepository->findOneBy([\x27columnIsNotRemoved\x27 => true]);

            if (\$field) {
                \$output->writeln(\x27<info>\x27.\$this->translator->trans(
                    \x27mautic.lead.field.column_was_found_for_deletion\x27,
                    [\x27%fieldName%\x27 => \$field->getName(), \x27%fieldId%\x27 => \$field->getId()]
                ).\x27</info>\x27);

                \$leadFieldId = \$field->getId();

                if (!\$userId && \$field->getModifiedBy()) {
                    \$userId = \$field->getModifiedBy();
                }
            }
        }

        try {
            \$this->backgroundService->deleteColumn(\$leadFieldId, \$userId);
        } catch (LeadFieldWasNotFoundException) {
            \$output->writeln(\x27<error>\x27.\$this->translator->trans(\x27mautic.lead.field.notfound\x27).\x27</error>\x27);

            return Command::FAILURE;
        } catch (AbortColumnUpdateException) {
            \$output->writeln(\x27<error>\x27.\$this->translator->trans(\x27mautic.lead.field.column_delete_aborted\x27).\x27</error>\x27);

            return Command::SUCCESS;
        } catch (DriverException|SchemaException|\\Mautic\\CoreBundle\\Exception\\SchemaException \$e) {
            \$output->writeln(\x27<error>\x27.\$this->translator->trans(\$e->getMessage()).\x27</error>\x27);

            return Command::FAILURE;
        }

        \$output->writeln(\x27\x27);
        \$output->writeln(\x27<info>\x27.\$this->translator->trans(\x27mautic.lead.field.column_was_deleted\x27).\x27</info>\x27);

        return Command::SUCCESS;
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
        return "@bundles/LeadBundle/Field/Command/DeleteCustomFieldCommand.php";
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
        return new Source("", "@bundles/LeadBundle/Field/Command/DeleteCustomFieldCommand.php", "/var/www/html/mautic/app/bundles/LeadBundle/Field/Command/DeleteCustomFieldCommand.php");
    }
}
