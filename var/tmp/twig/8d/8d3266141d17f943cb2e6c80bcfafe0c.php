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

/* @bundles/LeadBundle/Command/UpdateLeadListsCommand.php */
class __TwigTemplate_f79464e4fbf59fded9d34bce35fbe17a extends Template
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

namespace Mautic\\LeadBundle\\Command;

use Mautic\\CoreBundle\\Command\\ModeratedCommand;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Mautic\\LeadBundle\\Entity\\LeadList;
use Mautic\\LeadBundle\\Model\\ListModel;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\NullOutput;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

#[AsCommand(
    name: UpdateLeadListsCommand::NAME,
    description: \x27Update contacts in smart segments based on new contact data.\x27,
    aliases: [\x27mautic:segments:rebuild\x27]
)]
class UpdateLeadListsCommand extends ModeratedCommand
{
    public const NAME = \x27mautic:segments:update\x27;

    public function __construct(
        private ListModel \$listModel,
        private TranslatorInterface \$translator,
        PathsHelper \$pathsHelper,
        CoreParametersHelper \$coreParametersHelper,
    ) {
        parent::__construct(\$pathsHelper, \$coreParametersHelper);
    }

    protected function configure()
    {
        \$this
            ->addOption(
                \x27--batch-limit\x27,
                \x27-b\x27,
                InputOption::VALUE_OPTIONAL,
                \x27Set batch size of contacts to process per round. Defaults to 300.\x27,
                300
            )
            ->addOption(
                \x27--max-contacts\x27,
                \x27-m\x27,
                InputOption::VALUE_OPTIONAL,
                \x27Set max number of contacts to process per segment for this script execution. Defaults to all.\x27,
                false
            )
            ->addOption(
                \x27--list-id\x27,
                \x27-i\x27,
                InputOption::VALUE_OPTIONAL,
                \x27Specific ID to rebuild. Defaults to all.\x27,
                false
            )
            ->addOption(
                \x27--timing\x27,
                \x27-tm\x27,
                InputOption::VALUE_OPTIONAL,
                \x27Measure timing of build with output to CLI .\x27,
                false
            )
            ->addOption(
                \x27exclude\x27,
                \x27d\x27,
                InputOption::VALUE_IS_ARRAY | InputOption::VALUE_OPTIONAL,
                \x27Exclude a specific segment from being rebuilt. Otherwise, all segments will be rebuilt.\x27,
                []
            );

        parent::configure();
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$id                    = \$input->getOption(\x27list-id\x27);
        \$batch                 = \$input->getOption(\x27batch-limit\x27);
        \$max                   = \$input->getOption(\x27max-contacts\x27) ? (int) \$input->getOption(\x27max-contacts\x27) : null;
        \$enableTimeMeasurement = (bool) \$input->getOption(\x27timing\x27);
        \$output                = (\$input->getOption(\x27quiet\x27)) ? new NullOutput() : \$output;
        \$excludeSegments       = \$input->getOption(\x27exclude\x27);

        if (!\$this->checkRunStatus(\$input, \$output, \$id)) {
            return \\Symfony\\Component\\Console\\Command\\Command::SUCCESS;
        }

        if (\$enableTimeMeasurement) {
            \$startTime = microtime(true);
        }

        if (\$id) {
            \$list = \$this->listModel->getEntity(\$id);

            if (!\$list) {
                \$output->writeln(\x27<error>\x27.\$this->translator->trans(\x27mautic.lead.list.rebuild.not_found\x27, [\x27%id%\x27 => \$id]).\x27</error>\x27);

                return \\Symfony\\Component\\Console\\Command\\Command::FAILURE;
            }

            // Track already rebuilt lists to avoid rebuilding them multiple times
            \$rebuiltLists = [];

            // First check if this segment has dependencies and rebuild them
            if (\$list->hasFilterTypeOf(\x27leadlist\x27)) {
                \$this->rebuildDependentSegments(\$list, \$rebuiltLists, \$batch, \$max, \$output, \$enableTimeMeasurement, [], \$excludeSegments);
            }

            // Add the current list ID to the rebuilt lists to avoid rebuilding it again
            \$rebuiltLists[] = (int) \$list->getId();

            \$this->rebuildSegment(\$list, \$batch, \$max, \$output, \$enableTimeMeasurement);
        } else {
            \$filter = [
                \x27iterable_mode\x27 => true,
            ];

            if (is_array(\$excludeSegments) && count(\$excludeSegments) > 0) {
                \$filter[\x27filter\x27] = [
                    \x27force\x27 => [
                        [
                            \x27expr\x27   => \x27notIn\x27,
                            \x27column\x27 => \$this->listModel->getRepository()->getTableAlias().\x27.id\x27,
                            \x27value\x27  => \$excludeSegments,
                        ],
                    ],
                ];
            }

            \$rebuiltLists = [];
            \$leadLists    = \$this->listModel->getEntities(\$filter);

            /** @var LeadList \$leadList */
            foreach (\$leadLists as \$leadList) {
                \$listId = \$leadList->getId();

                // Skip if already rebuilt
                if (in_array(\$listId, \$rebuiltLists)) {
                    continue;
                }

                // Process any dependent segments first (segments that are used as filters in this segment)
                if (\$leadList->hasFilterTypeOf(\x27leadlist\x27)) {
                    \$this->rebuildDependentSegments(\$leadList, \$rebuiltLists, \$batch, \$max, \$output, \$enableTimeMeasurement, [], \$excludeSegments);
                }

                // Add the current list ID to the rebuilt lists to avoid rebuilding it again
                \$rebuiltLists[] = \$listId;

                // Rebuild the current segment
                \$this->rebuildSegment(\$leadList, \$batch, \$max, \$output, \$enableTimeMeasurement);
            }
        }

        \$this->completeRun();

        if (\$enableTimeMeasurement) {
            \$totalTime = round(microtime(true) - \$startTime, 2);
            \$output->writeln(\x27<fg=magenta>\x27.\$this->translator->trans(\x27mautic.lead.list.rebuild.total.time\x27, [\x27%time%\x27 => \$totalTime]).\x27</>\x27.\"\\n\");
        }

        return \\Symfony\\Component\\Console\\Command\\Command::SUCCESS;
    }

    /**
     * @param array<int>        \$rebuiltLists    List of segment IDs that have already been rebuilt
     * @param array<int>        \$dependencyChain Chain of segment IDs to detect circular dependencies
     * @param array<int|string> \$excludeSegments List of segment IDs to exclude from rebuilding
     *
     * @param-out array<int> \$rebuiltLists Updated list of segment IDs that have been rebuilt
     */
    private function rebuildDependentSegments(
        LeadList \$leadList,
        array &\$rebuiltLists,
        int \$batch,
        ?int \$max,
        OutputInterface \$output,
        bool \$enableTimeMeasurement,
        array \$dependencyChain = [],
        array \$excludeSegments = [],
    ): void {
        // Track the current segment in our dependency chain
        \$currentId         = \$leadList->getId();
        \$dependencyChain[] = \$currentId;

        foreach (\$leadList->getFilters() as \$filter) {
            if (\x27leadlist\x27 === \$filter[\x27type\x27]) {
                foreach (\$filter[\x27filter\x27] ?? [] as \$dependentListId) {
                    \$dependentListId = (int) \$dependentListId;

                    // Skip if already rebuilt or in exclude list
                    if (in_array(\$dependentListId, \$rebuiltLists) || in_array(\$dependentListId, \$excludeSegments)) {
                        continue;
                    }

                    // Check for circular dependency
                    if (in_array(\$dependentListId, \$dependencyChain)) {
                        \$output->writeln(
                            \x27<error>\x27.\$this->translator->trans(
                                \x27Circular dependency detected in segment chain: %chain%\x27,
                                [\x27%chain%\x27 => implode(\x27 → \x27, array_merge(\$dependencyChain, [\$dependentListId]))]
                            ).\x27</error>\x27
                        );
                        continue; // Skip this dependency to prevent infinite recursion
                    }

                    \$dependentLeadList = \$this->listModel->getEntity(\$dependentListId);
                    if (!\$dependentLeadList) {
                        continue; // Skip if the dependent segment doesn\x27t exist - it may have been deleted
                    }

                    // Check if this dependent segment has its own dependencies
                    if (\$dependentLeadList->hasFilterTypeOf(\x27leadlist\x27)) {
                        // Recursively process this segment\x27s dependencies first, passing the current chain
                        \$this->rebuildDependentSegments(
                            \$dependentLeadList,
                            \$rebuiltLists,
                            \$batch,
                            \$max,
                            \$output,
                            \$enableTimeMeasurement,
                            \$dependencyChain,
                            \$excludeSegments
                        );
                    }

                    // Now rebuild this dependent segment
                    \$this->rebuildSegment(\$dependentLeadList, \$batch, \$max, \$output, \$enableTimeMeasurement);
                    \$rebuiltLists[] = \$dependentListId;
                }
            }
        }
    }

    private function rebuildSegment(LeadList \$segment, int \$batch, ?int \$max, OutputInterface \$output, bool \$enableTimeMeasurement = false): void
    {
        if (!\$segment->isPublished()) {
            return;
        }

        \$output->writeln(\x27<info>\x27.\$this->translator->trans(\x27mautic.lead.list.rebuild.rebuilding\x27, [\x27%id%\x27 => \$segment->getId()]).\x27</info>\x27);
        \$startTime   = microtime(true);
        \$processed   = \$this->listModel->rebuildListLeads(\$segment, \$batch, \$max, \$output);
        \$rebuildTime = round(microtime(true) - \$startTime, 2);

        if (0 >= (int) \$max) {
            // Only full segment rebuilds count
            \$segment->setLastBuiltDateToCurrentDatetime();
            \$segment->setLastBuiltTime(\$rebuildTime);
            \$this->listModel->saveEntity(\$segment);
        }

        \$output->writeln(
            \x27<comment>\x27.\$this->translator->trans(\x27mautic.lead.list.rebuild.leads_affected\x27, [\x27%leads%\x27 => \$processed]).\x27</comment>\x27
        );

        if (\$enableTimeMeasurement) {
            \$output->writeln(\x27<fg=cyan>\x27.\$this->translator->trans(
                \x27mautic.lead.list.rebuild.contacts.time\x27,
                [\x27%time%\x27 => \$rebuildTime]
            ).\x27</>\x27.\"\\n\");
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
        return "@bundles/LeadBundle/Command/UpdateLeadListsCommand.php";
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
        return new Source("", "@bundles/LeadBundle/Command/UpdateLeadListsCommand.php", "/var/www/html/mautic/app/bundles/LeadBundle/Command/UpdateLeadListsCommand.php");
    }
}
