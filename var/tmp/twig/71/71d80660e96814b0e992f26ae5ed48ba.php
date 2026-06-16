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

/* @bundles/PluginBundle/Command/FetchLeadsCommand.php */
class __TwigTemplate_652f58f24608be79a9b3b0b2cafeb542 extends Template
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

namespace Mautic\\PluginBundle\\Command;

use Mautic\\PluginBundle\\Helper\\IntegrationHelper;
use Mautic\\PluginBundle\\Integration\\UnifiedIntegrationInterface;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

#[AsCommand(
    name: \x27mautic:integration:fetchleads\x27,
    description: \x27Fetch leads from integration.\x27,
    aliases: [
        \x27mautic:integration:synccontacts\x27,
    ]
)]
class FetchLeadsCommand extends Command
{
    public function __construct(
        private TranslatorInterface \$translator,
        private IntegrationHelper \$integrationHelper,
    ) {
        parent::__construct();
    }

    protected function configure()
    {
        \$this
            ->addOption(
                \x27--integration\x27,
                \x27-i\x27,
                InputOption::VALUE_REQUIRED,
                \x27Fetch leads from integration. Integration must be enabled and authorised.\x27,
                null
            )
            ->addOption(\x27--start-date\x27, \x27-d\x27, InputOption::VALUE_REQUIRED, \x27Set start date for updated values.\x27)
            ->addOption(
                \x27--end-date\x27,
                \x27-t\x27,
                InputOption::VALUE_REQUIRED,
                \x27Set end date for updated values.\x27
            )
            ->addOption(
                \x27--fetch-all\x27,
                null,
                InputOption::VALUE_NONE,
                \x27Get all CRM contacts whatever the date is. Should be used at instance initialization only\x27
            )
            ->addOption(
                \x27--time-interval\x27,
                \x27-a\x27,
                InputOption::VALUE_OPTIONAL,
                \x27Send time interval to check updates on Salesforce, it should be a correct php formatted time interval in the past eg:(10 minutes)\x27
            )
            ->addOption(
                \x27--limit\x27,
                \x27-l\x27,
                InputOption::VALUE_OPTIONAL,
                \x27Number of records to process when syncing objects\x27,
                100
            )
            ->addOption(\x27--force\x27, \x27-f\x27, InputOption::VALUE_NONE, \x27Force execution even if another process is assumed running.\x27);

        parent::configure();
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$integration   = \$input->getOption(\x27integration\x27);
        \$startDate     = \$input->getOption(\x27start-date\x27);
        \$endDate       = \$input->getOption(\x27end-date\x27);
        \$interval      = \$input->getOption(\x27time-interval\x27);
        \$limit         = \$input->getOption(\x27limit\x27);
        \$fetchAll      = \$input->getOption(\x27fetch-all\x27);
        \$leadsExecuted = \$contactsExecuted = null;

        // @TODO Since integration is mandatory it should really be turned into an agument, but that would not be B.C.
        if (!\$integration) {
            throw new \\RuntimeException(\x27An integration must be specified\x27);
        }

        \$integrationObject = \$this->integrationHelper->getIntegrationObject(\$integration);
        if (!\$integrationObject instanceof UnifiedIntegrationInterface) {
            \$availableIntegrations = array_filter(\$this->integrationHelper->getIntegrationObjects(),
                fn (UnifiedIntegrationInterface \$availableIntegration) => \$availableIntegration->isConfigured());
            throw new \\RuntimeException(sprintf(\x27The Integration \"%s\" is not one of the available integrations (%s)\x27, \$integration, implode(\x27, \x27, array_keys(\$availableIntegrations))));
        }

        if (!\$interval) {
            \$interval = \x2715 minutes\x27;
        }
        \$startDate = !\$startDate ? date(\x27c\x27, strtotime(\x27-\x27.\$interval)) : date(\x27c\x27, strtotime(\$startDate));
        \$endDate   = !\$endDate ? date(\x27c\x27) : date(\x27c\x27, strtotime(\$endDate));

        if (!\$endDate) {
            \$output->writeln(sprintf(\x27<info>Invalid date rage given %s -> %s</info>\x27, \$startDate, \$endDate));

            return 255;
        }

        \$integrationObject = \$this->integrationHelper->getIntegrationObject(\$integration);

        if (!\$integrationObject->isAuthorized()) {
            \$output->writeln(sprintf(\x27<error>ERROR:</error> <info>\x27.\$this->translator->trans(\x27mautic.plugin.command.notauthorized\x27).\x27</info>\x27, \$integration));

            return 255;
        }

        // Tell audit log to use integration name
        define(\x27MAUTIC_AUDITLOG_USER\x27, \$integration);

        \$config            = \$integrationObject->mergeConfigToFeatureSettings();
        \$supportedFeatures = \$integrationObject->getIntegrationSettings()->getSupportedFeatures();

        defined(\x27MAUTIC_CONSOLE_VERBOSITY\x27) or define(\x27MAUTIC_CONSOLE_VERBOSITY\x27, \$output->getVerbosity());

        if (!isset(\$config[\x27objects\x27])) {
            \$config[\x27objects\x27] = [];
        }

        \$params[\x27start\x27]    = \$startDate;
        \$params[\x27end\x27]      = \$endDate;
        \$params[\x27limit\x27]    = \$limit;
        \$params[\x27fetchAll\x27] = \$fetchAll;
        \$params[\x27output\x27]   = \$output;

        \$integrationObject->setCommandParameters(\$params);

        // set this constant to ensure that all contacts have the same date modified time and date synced time to prevent a pull/push loop
        define(\x27MAUTIC_DATE_MODIFIED_OVERRIDE\x27, time());

        if (isset(\$supportedFeatures) && in_array(\x27get_leads\x27, \$supportedFeatures)) {
            if (null !== \$integrationObject && method_exists(\$integrationObject, \x27getLeads\x27) && isset(\$config[\x27objects\x27])) {
                \$output->writeln(\x27<info>\x27.\$this->translator->trans(\x27mautic.plugin.command.fetch.leads\x27, [\x27%integration%\x27 => \$integration]).\x27</info>\x27);
                \$output->writeln(\x27<comment>\x27.\$this->translator->trans(\x27mautic.plugin.command.fetch.leads.starting\x27).\x27</comment>\x27);

                // Handle case when integration object are named \"Contacts\" and \"Leads\"
                \$leadObjectName = \x27Lead\x27;
                if (in_array(\x27Leads\x27, \$config[\x27objects\x27])) {
                    \$leadObjectName = \x27Leads\x27;
                }
                \$contactObjectName = \x27Contact\x27;
                if (in_array(strtolower(\x27Contacts\x27), array_map(fn (\$i): string => strtolower(\$i), \$config[\x27objects\x27]), true)) {
                    \$contactObjectName = \x27Contacts\x27;
                }

                \$updated = \$created = \$processed = 0;
                if (in_array(\$leadObjectName, \$config[\x27objects\x27])) {
                    \$leadList = [];
                    \$results  = \$integrationObject->getLeads(\$params, null, \$leadsExecuted, \$leadList, \$leadObjectName);
                    if (is_array(\$results)) {
                        [\$justUpdated, \$justCreated] = \$results;
                        \$updated += (int) \$justUpdated;
                        \$created += (int) \$justCreated;
                    } else {
                        \$processed += (int) \$results;
                    }
                }
                if (in_array(strtolower(\$contactObjectName), array_map(fn (\$i): string => strtolower(\$i), \$config[\x27objects\x27]), true)) {
                    \$output->writeln(\x27\x27);
                    \$output->writeln(\x27<comment>\x27.\$this->translator->trans(\x27mautic.plugin.command.fetch.contacts.starting\x27).\x27</comment>\x27);
                    \$contactList = [];
                    \$results     = \$integrationObject->getLeads(\$params, null, \$contactsExecuted, \$contactList, \$contactObjectName);
                    if (is_array(\$results)) {
                        [\$justUpdated, \$justCreated] = \$results;
                        \$updated += (int) \$justUpdated;
                        \$created += (int) \$justCreated;
                    } else {
                        \$processed += (int) \$results;
                    }
                }

                \$output->writeln(\x27\x27);

                if (\$processed) {
                    \$output->writeln(
                        \x27<comment>\x27.\$this->translator->trans(\x27mautic.plugin.command.fetch.leads.events_executed\x27, [\x27%events%\x27 => \$processed])
                        .\x27</comment>\x27.\"\\n\"
                    );
                } else {
                    \$output->writeln(
                        \x27<comment>\x27.\$this->translator->trans(
                            \x27mautic.plugin.command.fetch.leads.events_executed_breakout\x27,
                            [\x27%updated%\x27 => \$updated, \x27%created%\x27 => \$created]
                        )
                        .\x27</comment>\x27.\"\\n\"
                    );
                }
            }

            if (null !== \$integrationObject && method_exists(\$integrationObject, \x27getCompanies\x27) && isset(\$config[\x27objects\x27])
                && in_array(
                    \x27company\x27,
                    \$config[\x27objects\x27]
                )
            ) {
                \$updated = \$created = \$processed = 0;
                \$output->writeln(\x27<info>\x27.\$this->translator->trans(\x27mautic.plugin.command.fetch.companies\x27, [\x27%integration%\x27 => \$integration]).\x27</info>\x27);
                \$output->writeln(\x27<comment>\x27.\$this->translator->trans(\x27mautic.plugin.command.fetch.companies.starting\x27).\x27</comment>\x27);

                \$results = \$integrationObject->getCompanies(\$params);
                if (is_array(\$results)) {
                    [\$justUpdated, \$justCreated] = \$results;
                    \$updated += (int) \$justUpdated;
                    \$created += (int) \$justCreated;
                } else {
                    \$processed += (int) \$results;
                }
                \$output->writeln(\x27\x27);
                if (\$processed) {
                    \$output->writeln(
                        \x27<comment>\x27.\$this->translator->trans(\x27mautic.plugin.command.fetch.companies.events_executed\x27, [\x27%events%\x27 => \$processed])
                        .\x27</comment>\x27.\"\\n\"
                    );
                } else {
                    \$output->writeln(
                        \x27<comment>\x27.\$this->translator->trans(
                            \x27mautic.plugin.command.fetch.companies.events_executed_breakout\x27,
                            [\x27%updated%\x27 => \$updated, \x27%created%\x27 => \$created]
                        )
                        .\x27</comment>\x27.\"\\n\"
                    );
                }
            }
        }

        if (isset(\$supportedFeatures) && in_array(\x27push_leads\x27, \$supportedFeatures) && method_exists(\$integrationObject, \x27pushLeads\x27)) {
            \$output->writeln(\x27<info>\x27.\$this->translator->trans(\x27mautic.plugin.command.pushing.leads\x27, [\x27%integration%\x27 => \$integration]).\x27</info>\x27);
            \$result  = \$integrationObject->pushLeads(\$params);
            \$ignored = 0;

            if (4 === count(\$result)) {
                [\$updated, \$created, \$errored, \$ignored] = \$result;
            } elseif (3 === count(\$result)) {
                [\$updated, \$created, \$errored] = \$result;
            } else {
                \$errored                 = \x27?\x27;
                [\$updated, \$created]     = \$result;
            }
            \$output->writeln(
                \x27<comment>\x27.\$this->translator->trans(
                    \x27mautic.plugin.command.fetch.pushing.leads.events_executed\x27,
                    [
                        \x27%updated%\x27 => \$updated,
                        \x27%created%\x27 => \$created,
                        \x27%errored%\x27 => \$errored,
                        \x27%ignored%\x27 => \$ignored,
                    ]
                )
                .\x27</comment>\x27.\"\\n\"
            );

            if (in_array(\x27push_companies\x27, \$supportedFeatures) && method_exists(\$integrationObject, \x27pushCompanies\x27)) {
                \$output->writeln(\x27<info>\x27.\$this->translator->trans(\x27mautic.plugin.command.pushing.companies\x27, [\x27%integration%\x27 => \$integration]).\x27</info>\x27);
                \$result  = \$integrationObject->pushCompanies(\$params);
                \$ignored = 0;

                if (4 === count(\$result)) {
                    [\$updated, \$created, \$errored, \$ignored] = \$result;
                } elseif (3 === count(\$result)) {
                    [\$updated, \$created, \$errored] = \$result;
                } else {
                    \$errored                 = \x27?\x27;
                    [\$updated, \$created]     = \$result;
                }
                \$output->writeln(
                    \x27<comment>\x27.\$this->translator->trans(
                        \x27mautic.plugin.command.fetch.pushing.companies.events_executed\x27,
                        [
                            \x27%updated%\x27 => \$updated,
                            \x27%created%\x27 => \$created,
                            \x27%errored%\x27 => \$errored,
                            \x27%ignored%\x27 => \$ignored,
                        ]
                    )
                    .\x27</comment>\x27.\"\\n\"
                );
            }
        }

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
        return "@bundles/PluginBundle/Command/FetchLeadsCommand.php";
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
        return new Source("", "@bundles/PluginBundle/Command/FetchLeadsCommand.php", "/var/www/html/mautic/app/bundles/PluginBundle/Command/FetchLeadsCommand.php");
    }
}
