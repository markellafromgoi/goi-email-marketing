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

/* @bundles/LeadBundle/Command/CleanupExportedFilesCommand.php */
class __TwigTemplate_fb28e0900b82e3cf2bbac40768da1744 extends Template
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

namespace Mautic\\LeadBundle\\Command;

use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Helper\\ExitCode;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputArgument;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Output\\OutputInterface;

class CleanupExportedFilesCommand extends Command
{
    public const COMMAND_NAME = \x27mautic:contacts:cleanup_exported_files\x27;

    /**
     * @var string
     */
    private const CLEANUP_DAYS = \x27cleanupAfterDays\x27;

    public function __construct(
        private CoreParametersHelper \$coreParametersHelper,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        \$this
            ->setName(self::COMMAND_NAME)
            ->setDescription(\x27Remove contact export cache files from `contacts_export` directory if file is older than the week/7 days\x27)
            ->addArgument(self::CLEANUP_DAYS, InputArgument::OPTIONAL, \x27Remove exported files after days\x27);

        parent::configure();
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$days = \$input->getArgument(self::CLEANUP_DAYS);
        if (!\$days) {
            \$days = \$this->coreParametersHelper->get(\x27clear_export_files_after_days\x27);
        }

        \$dateHelper       = new DateTimeHelper();
        \$date             = \$dateHelper->getUtcDateTime()->modify(\x27-\x27.(int) \$days.\x27 days\x27);
        \$cleanUpTimestamp = \$date->getTimestamp();

        \$downloadFolder          = \$this->coreParametersHelper->get(\x27contact_export_dir\x27);
        \$contactExportedAllFiles = glob(\$downloadFolder.\x27/contacts_export_*\x27);

        foreach (\$contactExportedAllFiles as \$file) {
            if (filectime(\$file) <= \$cleanUpTimestamp) {
                @unlink(\$file);
            }
        }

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
        return "@bundles/LeadBundle/Command/CleanupExportedFilesCommand.php";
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
        return new Source("", "@bundles/LeadBundle/Command/CleanupExportedFilesCommand.php", "/var/www/html/mautic/app/bundles/LeadBundle/Command/CleanupExportedFilesCommand.php");
    }
}
