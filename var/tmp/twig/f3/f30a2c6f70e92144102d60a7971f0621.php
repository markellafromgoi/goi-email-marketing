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

/* @bundles/CoreBundle/Command/MaxMindDoNotSellPurgeCommand.php */
class __TwigTemplate_162a9db726a7199f13243462df695c2b extends Template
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

use Doctrine\\ORM\\EntityManager;
use Mautic\\CoreBundle\\IpLookup\\DoNotSellList\\MaxMindDoNotSellList;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Entity\\LeadRepository;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Helper\\ProgressBar;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;

/**
 * CLI Command to purge data from Mautic that appears on the
 * MaxMind Do Not Sell list.
 */
#[AsCommand(
    name: \x27mautic:max-mind:purge\x27,
    description: \x27Purge data connected to MaxMind Do Not Sell list.\x27
)]
class MaxMindDoNotSellPurgeCommand extends Command
{
    public function __construct(
        private EntityManager \$em,
        private LeadRepository \$leadRepository,
        private MaxMindDoNotSellList \$doNotSellList,
    ) {
        parent::__construct();
    }

    protected function configure()
    {
        \$this
            ->addOption(
                \x27dry-run\x27,
                \x27d\x27,
                InputOption::VALUE_NONE,
                \x27Get a list of data that will be purged.\x27
            )
            ->setHelp(<<<\x27EOT\x27
The <info>%command.name%</info> command will purge all data from Mautic which is related to any IP found on the MaxMind Do Not Sell List.

<info>php %command.full_name% --dry-run</info>

Performs a dry-run which will not actually purge any data, but will produce a list of what would be purged.

<info>php %command.full_name% --batch-size</info>

Set the number of records to return in a batch when processing the Do Not Sell List. This option is ignored if IPs are passed as an argument.
EOT
            );
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        try {
            \$dryRun = \$input->getOption(\x27dry-run\x27);

            \$output->writeln(\x27<info>Step 1: Searching for contacts with data from Do Not Sell List...</info>\x27);

            \$this->doNotSellList->loadList();
            \$doNotSellListIPs = array_map(fn (\$item): string =>
                // strip subnet mask characters
                \$this->doNotSellList->stripCIDR(\$item[\x27value\x27]), \$this->doNotSellList->getList());
            \$doNotSellContacts = \$this->findContactsFromIPs(\$doNotSellListIPs);

            if (0 == count(\$doNotSellContacts)) {
                \$output->writeln(\x27<info>No matches found.</info>\x27);

                return Command::SUCCESS;
            }

            \$output->writeln(\x27Found \x27.count(\$doNotSellContacts).\" contacts with an IP from the Do Not Sell list.\\n\");

            if (\$dryRun) {
                \$output->writeln(\x27<info>Dry run; skipping purge.</info>\x27);

                return Command::SUCCESS;
            }

            \$output->writeln(\x27<info>Step 2: Purging data...</info>\x27);
            \$purgeProgress = new ProgressBar(\$output, count(\$doNotSellContacts));

            foreach (\$doNotSellContacts as \$contact) {
                \$this->purgeData(\$contact[\x27id\x27], \$contact[\x27ip_address\x27]);
                \$purgeProgress->advance(1);
            }

            \$purgeProgress->finish();
            \$output->writeln(\"\\n<info>Purge complete.</info>\\n\");

            return Command::SUCCESS;
        } catch (\\Exception \$e) {
            \$output->writeln(\"\\n<error>\".\$e->getMessage().\x27</error>\x27);

            return Command::FAILURE;
        }
    }

    private function findContactsFromIPs(array \$ips): array
    {
        \$in  = \"\x27\".implode(\"\x27,\x27\", \$ips).\"\x27\";
        \$sql =
            \x27SELECT x.lead_id AS id, ip.ip_address AS ip_address \x27.
             \x27FROM \x27.MAUTIC_TABLE_PREFIX.\x27lead_ips_xref x \x27.
             \x27JOIN \x27.MAUTIC_TABLE_PREFIX.\x27ip_addresses ip ON x.ip_id = ip.id \x27.
             \x27WHERE ip.ip_address IN (\x27.\$in.\x27)\x27;

        \$conn   = \$this->em->getConnection();
        \$stmt   = \$conn->prepare(\$sql);
        \$result = \$stmt->executeQuery();

        return \$result->fetchAllAssociative();
    }

    private function purgeData(string \$contactId, string \$ip): void
    {
        /** @var Lead \$lead */
        \$lead       = \$this->leadRepository->findOneBy([\x27id\x27 => \$contactId]);
        \$matchedIps = array_filter(\$lead->getIpAddresses()->getValues(), fn (\$item): bool => \$item->getIpAddress() == \$ip);

        if (!\$matchedIps) {
            return;
        }

        // We only purge data from the contact if it matches the data in the IP details
        if (\$ipDetails = \$matchedIps[0]->getIpDetails()) {
            return;
        }

        \$changed = false;
        if ((\$ipDetails[\x27city\x27] ?? \x27\x27) == \$lead->getCity()) {
            \$lead->setCity(null);
            \$changed = true;
        }
        if ((\$ipDetails[\x27region\x27] ?? \x27\x27) == \$lead->getState()) {
            \$lead->setState(null);
            \$changed = true;
        }
        if ((\$ipDetails[\x27country\x27] ?? \x27\x27) == \$lead->getCountry()) {
            \$lead->setCountry(null);
            \$changed = true;
        }
        if ((\$ipDetails[\x27zipcode\x27] ?? \x27\x27) == \$lead->getZipcode()) {
            \$lead->setZipcode(null);
            \$changed = true;
        }

        if (\$changed) {
            \$this->leadRepository->saveEntity(\$lead);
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
        return "@bundles/CoreBundle/Command/MaxMindDoNotSellPurgeCommand.php";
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
        return new Source("", "@bundles/CoreBundle/Command/MaxMindDoNotSellPurgeCommand.php", "/var/www/html/mautic/app/bundles/CoreBundle/Command/MaxMindDoNotSellPurgeCommand.php");
    }
}
