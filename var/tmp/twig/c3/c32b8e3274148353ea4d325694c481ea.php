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

/* @bundles/CoreBundle/Command/CleanupMediaAssetsCommand.php */
class __TwigTemplate_1d2d790e3f2e9943841810f177e0c467 extends Template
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

use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Component\\Console\\Question\\ConfirmationQuestion;
use Symfony\\Component\\Finder\\Finder;

/**
 * CLI Command to clean up obsolete files in the media folder.
 */
#[AsCommand(
    name: \x27mautic:assets:cleanup\x27,
    description: \x27Cleans up obsolete files in the media folder that are present in the app/assets folder\x27
)]
class CleanupMediaAssetsCommand extends Command
{
    public function __construct(
        private PathsHelper \$pathsHelper,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        \$this
          ->setHelp(
              <<<\x27EOT\x27
                The <info>%command.name%</info> command is used to clean up obsolete files in the media folder that are present in the app/assets folder.

<info>php %command.full_name%</info>
EOT
          );
        parent::configure();
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$assetsPath = \$this->pathsHelper->getAssetsPath();
        \$mediaPath  = \$this->pathsHelper->getMediaPath();

        \$finder = new Finder();
        \$finder->files()->in(\$assetsPath)->path([\x27images\x27, \x27dashboards\x27])->notName(\x27.htaccess\x27);

        \$files_to_delete = [];

        foreach (\$finder as \$file) {
            \$absoluteFilePath = \$file->getRealPath();
            \$relativeFilePath = \$file->getRelativePathname();
            \$md5_source       = md5_file(\$absoluteFilePath);

            \$mediaOverride = \$mediaPath.\x27/\x27.\$relativeFilePath;
            if (file_exists(\$mediaOverride)) {
                \$md5_override = md5_file(\$mediaOverride);

                if (\$md5_source == \$md5_override) {
                    \$files_to_delete[] = \$mediaOverride;
                }
            }
        }
        \$output->writeln(\x27<info>\x27.count(\$files_to_delete).\x27 obsolete files found</info>\x27);

        if (count(\$files_to_delete)) {
            foreach (\$files_to_delete as \$file) {
                \$output->writeln(\x27<comment> - \x27.\$file.\x27</comment>\x27);
            }
            \$output->writeln(\x27\x27);

            /** @var \\Symfony\\Component\\Console\\Helper\\SymfonyQuestionHelper \$helper */
            \$helper   = \$this->getHelperSet()->get(\x27question\x27);
            \$question = new ConfirmationQuestion(
                \x27<question>delete files?</question> \x27, false
            );

            if (\$helper->ask(\$input, \$output, \$question)) {
                foreach (\$files_to_delete as \$file) {
                    unlink(\$file);
                }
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
        return "@bundles/CoreBundle/Command/CleanupMediaAssetsCommand.php";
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
        return new Source("", "@bundles/CoreBundle/Command/CleanupMediaAssetsCommand.php", "/var/www/html/mautic/app/bundles/CoreBundle/Command/CleanupMediaAssetsCommand.php");
    }
}
