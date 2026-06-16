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

/* @bundles/LeadBundle/Field/Command/UpdateCustomFieldCommand.php */
class __TwigTemplate_91b474d9119713cf510505bea33f4107 extends Template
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

use Doctrine\\DBAL\\Exception as DBALException;
use Doctrine\\DBAL\\Exception\\DriverException;
use Doctrine\\DBAL\\Schema\\SchemaException;
use Mautic\\LeadBundle\\Field\\BackgroundService;
use Mautic\\LeadBundle\\Field\\Exception\\AbortColumnUpdateException;
use Mautic\\LeadBundle\\Field\\Exception\\LeadFieldWasNotFoundException;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

#[AsCommand(
    name: \x27mautic:custom-field:update-column\x27,
    description: \x27Create custom field column in the background\x27
)]
class UpdateCustomFieldCommand extends Command
{
    public function __construct(private BackgroundService \$backgroundService, private TranslatorInterface \$translator)
    {
        parent::__construct();
    }

    public function configure(): void
    {
        parent::configure();

        \$this
            ->addOption(\x27--id\x27, \x27-i\x27, InputOption::VALUE_REQUIRED, \x27LeadField ID.\x27)
            ->addOption(\x27--user\x27, \x27-u\x27, InputOption::VALUE_OPTIONAL, \x27User ID - User which receives a notification.\x27)
            ->setHelp(
                <<<\x27EOT\x27
The <info>%command.name%</info> command will create a column in a lead_fields table if the proces should run in background.

<info>php %command.full_name%</info>
EOT
            );
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$leadFieldId = (int) \$input->getOption(\x27id\x27);
        \$userId      = (int) \$input->getOption(\x27user\x27);

        try {
            \$this->backgroundService->updateColumn(\$leadFieldId, \$userId);
        } catch (LeadFieldWasNotFoundException) {
            \$output->writeln(\x27<error>\x27.\$this->translator->trans(\x27mautic.lead.field.notfound\x27).\x27</error>\x27);

            return Command::FAILURE;
        } catch (AbortColumnUpdateException) {
            \$output->writeln(\x27<error>\x27.\$this->translator->trans(\x27mautic.lead.field.column_update_aborted\x27).\x27</error>\x27);

            return Command::SUCCESS;
        } catch (DriverException|SchemaException|DBALException|\\Mautic\\CoreBundle\\Exception\\SchemaException \$e) {
            \$output->writeln(\x27<error>\x27.\$this->translator->trans(\$e->getMessage()).\x27</error>\x27);

            return Command::FAILURE;
        }

        \$output->writeln(\x27\x27);
        \$output->writeln(\x27<info>\x27.\$this->translator->trans(\x27mautic.lead.field.column_was_updated\x27).\x27</info>\x27);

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
        return "@bundles/LeadBundle/Field/Command/UpdateCustomFieldCommand.php";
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
        return new Source("", "@bundles/LeadBundle/Field/Command/UpdateCustomFieldCommand.php", "/var/www/html/mautic/app/bundles/LeadBundle/Field/Command/UpdateCustomFieldCommand.php");
    }
}
