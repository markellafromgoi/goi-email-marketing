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

/* @bundles/CoreBundle/Command/UnusedIpDeleteCommand.php */
class __TwigTemplate_d9c2cd79c1269e452cfff62acb283a23 extends Template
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

namespace Mautic\\CoreBundle\\Command;

use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Mautic\\LeadBundle\\Model\\IpAddressModel;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;

/**
 * CLI Command to delete unused IP addresses.
 */
#[AsCommand(
    name: \x27mautic:unusedip:delete\x27,
    description: \x27Deletes IP addresses that are not used in any other database table\x27
)]
class UnusedIpDeleteCommand extends ModeratedCommand
{
    private const DEFAULT_LIMIT = 10000;

    public function __construct(
        private IpAddressModel \$ipAddressModel,
        PathsHelper \$pathsHelper,
        CoreParametersHelper \$coreParametersHelper,
    ) {
        parent::__construct(\$pathsHelper, \$coreParametersHelper);
    }

    protected function configure(): void
    {
        \$this
            ->addOption(
                \x27--limit\x27,
                \x27-l\x27,
                InputOption::VALUE_OPTIONAL,
                \x27LIMIT for deleted rows\x27,
                self::DEFAULT_LIMIT
            )
            ->setHelp(
                <<<\x27EOT\x27
                The <info>%command.name%</info> command is used to delete IP addresses that are not used in any other database table.

<info>php %command.full_name%</info>
EOT
            );
        parent::configure();
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        if (!\$this->checkRunStatus(\$input, \$output)) {
            return \\Symfony\\Component\\Console\\Command\\Command::SUCCESS;
        }

        try {
            \$limit       = \$input->getOption(\x27limit\x27) ?? self::DEFAULT_LIMIT;
            \$deletedRows = \$this->ipAddressModel->deleteUnusedIpAddresses((int) \$limit);
            \$output->writeln(sprintf(\x27<info>%s unused IP addresses have been deleted</info>\x27, \$deletedRows));
        } catch (\\Doctrine\\DBAL\\Exception \$e) {
            \$output->writeln(sprintf(\x27<error>Deletion of unused IP addresses failed because of database error: %s</error>\x27, \$e->getMessage()));
            \$this->completeRun();

            return \\Symfony\\Component\\Console\\Command\\Command::FAILURE;
        }
        \$this->completeRun();

        return \\Symfony\\Component\\Console\\Command\\Command::SUCCESS;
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
        return "@bundles/CoreBundle/Command/UnusedIpDeleteCommand.php";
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
        return new Source("", "@bundles/CoreBundle/Command/UnusedIpDeleteCommand.php", "/var/www/html/mautic/app/bundles/CoreBundle/Command/UnusedIpDeleteCommand.php");
    }
}
