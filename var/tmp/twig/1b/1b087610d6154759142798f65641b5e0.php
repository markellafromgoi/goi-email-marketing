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

/* @bundles/CoreBundle/Command/RemoveAnonymousContactsCommand.php */
class __TwigTemplate_f482fe863ade8e8e5b26c6e2d3227dfa extends Template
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

namespace Mautic\\CoreBundle\\Command;

use Mautic\\CampaignBundle\\Entity\\LeadEventLogRepository;
use Mautic\\CampaignBundle\\Entity\\LeadRepository;
use Mautic\\CoreBundle\\Helper\\ExitCode;
use Mautic\\LeadBundle\\Entity\\ListLeadRepository;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Output\\OutputInterface;

class RemoveAnonymousContactsCommand extends Command
{
    /**
     * @var string
     */
    public const COMMAND_NAME = \x27mautic:remove:anonymous_contacts\x27;

    public function __construct(
        private ListLeadRepository \$listLeadRepository,
        private LeadRepository \$campaignLeadRepository,
        private LeadEventLogRepository \$campaignLeadEventLog,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        \$this->setName(self::COMMAND_NAME)
            ->setDescription(\x27Delete all anonymous contacts from segment, campaign and campaign event logs.\x27);
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$deletedRecords = \$this->listLeadRepository->deleteAnonymousContacts();
        \$output->writeln(sprintf(\x27<info>%d record(s) deleted from segment leads.</info>\x27, \$deletedRecords));

        \$deletedRecords = \$this->campaignLeadRepository->deleteAnonymousContacts();
        \$output->writeln(sprintf(\x27<info>%d record(s) deleted from campaign leads.</info>\x27, \$deletedRecords));

        \$deletedRecords = \$this->campaignLeadEventLog->deleteAnonymousContacts();
        \$output->writeln(sprintf(\x27<info>%d record(s) deleted from campaign leads event logs.</info>\x27, \$deletedRecords));

        return ExitCode::SUCCESS;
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
        return "@bundles/CoreBundle/Command/RemoveAnonymousContactsCommand.php";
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
        return new Source("", "@bundles/CoreBundle/Command/RemoveAnonymousContactsCommand.php", "/var/www/html/mautic/app/bundles/CoreBundle/Command/RemoveAnonymousContactsCommand.php");
    }
}
