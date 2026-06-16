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

/* @bundles/CoreBundle/Update/Step/InstallNewFilesStep.php */
class __TwigTemplate_e8b678c34e5621224cada653e8d0bc49 extends Template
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

use Mautic\\CoreBundle\\Exception\\UpdateFailedException;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Mautic\\CoreBundle\\Helper\\UpdateHelper;
use Symfony\\Component\\Console\\Helper\\ProgressBar;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

final class InstallNewFilesStep implements StepInterface
{
    private ?ProgressBar \$progressBar = null;

    private ?InputInterface \$input = null;

    public function __construct(
        private TranslatorInterface \$translator,
        private UpdateHelper \$updateHelper,
        private PathsHelper \$pathsHelper,
    ) {
    }

    public function getOrder(): int
    {
        return 10;
    }

    public function shouldExecuteInFinalStage(): bool
    {
        return false;
    }

    /**
     * @throws UpdateFailedException
     */
    public function execute(ProgressBar \$progressBar, InputInterface \$input, OutputInterface \$output): void
    {
        \$this->progressBar = \$progressBar;
        \$this->input       = \$input;

        \$zipFile = \$this->getZipPackage();

        \$progressBar->setMessage(\$this->translator->trans(\x27mautic.core.command.update.step.validate_update_package\x27));
        \$progressBar->advance();

        \$zipper = new \\ZipArchive();
        \$opened = \$zipper->open(\$zipFile);

        \$this->validateArchive(\$opened);

        // Extract the archive file now in place
        \$progressBar->setMessage(\$this->translator->trans(\x27mautic.core.update.step.extracting.package\x27));
        \$progressBar->advance();

        if (!\$zipper->extractTo(\$this->pathsHelper->getRootPath())) {
            throw new UpdateFailedException(\$this->translator->trans(\x27mautic.core.update.error\x27, [\x27%error%\x27 => \$this->translator->trans(\x27mautic.core.update.error_extracting_package\x27)]));
        }

        \$zipper->close();
        @unlink(\$zipFile);
    }

    /**
     * @throws UpdateFailedException
     */
    private function getZipPackage(): string
    {
        if (\$package = \$this->input->getOption(\x27update-package\x27)) {
            if (!file_exists(\$package)) {
                throw new UpdateFailedException(\$this->translator->trans(\x27mautic.core.update.archive_no_such_file\x27));
            }

            \$this->progressBar->setMessage(\$this->translator->trans(\x27mautic.core.command.update.step.loading_package\x27).\x27                  \x27);
            \$this->progressBar->advance();

            return \$package;
        }

        \$this->progressBar->setMessage(\$this->translator->trans(\x27mautic.core.command.update.step.loading_update_information\x27).\x27                  \x27);
        \$this->progressBar->advance();

        \$update = \$this->updateHelper->fetchData();

        if (!isset(\$update[\x27package\x27])) {
            throw new UpdateFailedException(\$this->translator->trans(\x27mautic.core.update.no_cache_data\x27));
        }

        \$this->progressBar->setMessage(\$this->translator->trans(\x27mautic.core.command.update.step.download_update_package\x27).\x27                  \x27);
        \$this->progressBar->advance();

        // Fetch the update package
        \$package = \$this->updateHelper->fetchPackage(\$update[\x27package\x27]);

        if (isset(\$package[\x27error\x27]) && true === \$package[\x27error\x27]) {
            throw new UpdateFailedException(\$this->translator->trans(\$package[\x27message\x27]));
        }

        return \$this->pathsHelper->getCachePath().\x27/\x27.basename(\$update[\x27package\x27]);
    }

    /**
     * @param bool|string \$opened
     *
     * @throws UpdateFailedException
     */
    private function validateArchive(\$opened): void
    {
        if (true === \$opened) {
            return;
        }

        // Get the exact error
        switch (\$opened) {
            case \\ZipArchive::ER_EXISTS:
                \$error = \x27mautic.core.update.archive_file_exists\x27;
                break;
            case \\ZipArchive::ER_INCONS:
            case \\ZipArchive::ER_INVAL:
            case \\ZipArchive::ER_MEMORY:
                \$error = \x27mautic.core.update.archive_zip_corrupt\x27;
                break;
            case \\ZipArchive::ER_NOENT:
                \$error = \x27mautic.core.update.archive_no_such_file\x27;
                break;
            case \\ZipArchive::ER_NOZIP:
                \$error = \x27mautic.core.update.archive_not_valid_zip\x27;
                break;
            case \\ZipArchive::ER_READ:
            case \\ZipArchive::ER_SEEK:
            case \\ZipArchive::ER_OPEN:
            default:
                \$error = \x27mautic.core.update.archive_could_not_open\x27;
                break;
        }

        throw new UpdateFailedException(\$this->translator->trans(\x27mautic.core.update.error\x27, [\x27%error%\x27 => \$this->translator->trans(\$error)]));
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
        return "@bundles/CoreBundle/Update/Step/InstallNewFilesStep.php";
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
        return new Source("", "@bundles/CoreBundle/Update/Step/InstallNewFilesStep.php", "/var/www/html/mautic/app/bundles/CoreBundle/Update/Step/InstallNewFilesStep.php");
    }
}
