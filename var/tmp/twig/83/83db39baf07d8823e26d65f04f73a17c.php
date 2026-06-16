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

/* @bundles/CoreBundle/Update/Step/RemoveDeletedFilesStep.php */
class __TwigTemplate_35fc3d1631a7c754ef764394a6a1d06e extends Template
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

namespace Mautic\\CoreBundle\\Update\\Step;

use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\Console\\Helper\\ProgressBar;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

final class RemoveDeletedFilesStep implements StepInterface
{
    private string \$appRoot;

    public function __construct(
        private TranslatorInterface \$translator,
        PathsHelper \$pathsHelper,
        private LoggerInterface \$logger,
    ) {
        \$this->appRoot    = \$pathsHelper->getRootPath();
    }

    public function getOrder(): int
    {
        return 20;
    }

    public function shouldExecuteInFinalStage(): bool
    {
        return false;
    }

    public function execute(ProgressBar \$progressBar, InputInterface \$input, OutputInterface \$output): void
    {
        // Make sure we have a deleted_files list otherwise we can\x27t process this step
        if (!file_exists(\$this->appRoot.\x27/deleted_files.txt\x27)) {
            return;
        }

        \$progressBar->setMessage(\$this->translator->trans(\x27mautic.core.update.remove.deleted.files\x27));
        \$progressBar->advance();

        \$deletedFiles = json_decode(file_get_contents(\$this->appRoot.\x27/deleted_files.txt\x27), true);

        // Before looping over the deleted files, add in our upgrade specific files
        \$deletedFiles += [\x27deleted_files.txt\x27, \x27upgrade.php\x27];

        foreach (\$deletedFiles as \$file) {
            \$this->deleteFile(\$file);
        }

        @unlink(\$this->appRoot.\x27/deleted_files.txt\x27);
    }

    private function deleteFile(string \$file): void
    {
        \$path = \$this->appRoot.\x27/\x27.\$file;

        if (!file_exists(\$path)) {
            return;
        }

        // Try setting the permissions to 777 just to make sure we can get rid of the file
        @chmod(\$path, 0777);

        if (@unlink(\$path)) {
            return;
        }

        // Failed to delete, reset the permissions to 644 for safety
        @chmod(\$path, 0644);

        \$this->logger->error(
            \x27UPDATE ERROR: \x27.\$this->translator->trans(\x27mautic.core.update.error.removing.file\x27, [\x27%path%\x27 => \$file])
        );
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
        return "@bundles/CoreBundle/Update/Step/RemoveDeletedFilesStep.php";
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
        return new Source("", "@bundles/CoreBundle/Update/Step/RemoveDeletedFilesStep.php", "/var/www/html/mautic/app/bundles/CoreBundle/Update/Step/RemoveDeletedFilesStep.php");
    }
}
