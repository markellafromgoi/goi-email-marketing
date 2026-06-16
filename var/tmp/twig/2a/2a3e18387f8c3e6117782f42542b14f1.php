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

/* @bundles/CoreBundle/Command/PullTransifexCommand.php */
class __TwigTemplate_37b39792276dfa3998a3c8a059daab35 extends Template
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

use Mautic\\CoreBundle\\Factory\\TransifexFactory;
use Mautic\\CoreBundle\\Helper\\LanguageHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Mautic\\CoreBundle\\Helper\\UrlHelper;
use Mautic\\Transifex\\Connector\\Statistics;
use Mautic\\Transifex\\Connector\\Translations;
use Mautic\\Transifex\\Exception\\InvalidConfigurationException;
use Mautic\\Transifex\\Exception\\ResponseException;
use Mautic\\Transifex\\Promise;
use Psr\\Http\\Message\\ResponseInterface;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * CLI Command to pull language resources from Transifex.
 */
#[AsCommand(
    name: PullTransifexCommand::NAME,
    description: \x27Fetches translations for Mautic from Transifex\x27
)]
class PullTransifexCommand extends Command
{
    public const NAME = \x27mautic:transifex:pull\x27;

    public function __construct(
        private TransifexFactory \$transifexFactory,
        private TranslatorInterface \$translator,
        private PathsHelper \$pathsHelper,
        private LanguageHelper \$languageHelper,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        \$this
            ->addOption(\x27language\x27, null, InputOption::VALUE_OPTIONAL, \x27Optional language to pull\x27, null)
            ->addOption(\x27bundle\x27, null, InputOption::VALUE_OPTIONAL, \x27Optional bundle to pull. Example value: WebhookBundle\x27, null)
            ->addOption(\x27path\x27, null, InputOption::VALUE_OPTIONAL, \x27Optional path to a directory where to store the traslations.\x27, null)
            ->setHelp(<<<\x27EOT\x27
The <info>%command.name%</info> command is used to retrieve updated Mautic translations from Transifex and writes them to the filesystem.

<info>php %command.full_name%</info>

The command can optionally only pull files for a specific language with the --language option

<info>php %command.full_name% --language=<language_code></info>
EOT
            );
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$languageFilter = \$input->getOption(\x27language\x27);
        \$bundleFilter   = \$input->getOption(\x27bundle\x27);
        \$path           = \$input->getOption(\x27path\x27);
        \$files          = \$this->languageHelper->getLanguageFiles();
        \$translationDir = (\$path ?? \$this->pathsHelper->getTranslationsPath()).\x27/\x27;

        try {
            \$transifex = \$this->transifexFactory->getTransifex();
        } catch (InvalidConfigurationException) {
            \$output->writeln(\$this->translator->trans(\x27mautic.core.command.transifex_no_credentials\x27));

            return Command::FAILURE;
        }

        \$statistics = \$transifex->getConnector(Statistics::class);
        \\assert(\$statistics instanceof Statistics);

        \$translations = \$transifex->getConnector(Translations::class);
        \\assert(\$translations instanceof Translations);

        /** @var \\SplQueue<Promise> \$queue */
        \$queue = new \\SplQueue();

        foreach (\$files as \$bundle => \$stringFiles) {
            if (\$bundleFilter && \$bundle !== \$bundleFilter) {
                continue;
            }
            foreach (\$stringFiles as \$file) {
                \$name     = \$bundle.\x27 \x27.str_replace(\x27.ini\x27, \x27\x27, basename(\$file));
                \$resource = UrlHelper::stringURLUnicodeSlug(\$name);
                \$output->writeln(\$this->translator->trans(\x27mautic.core.command.transifex_processing_resource\x27, [\x27%resource%\x27 => \$name]));

                try {
                    \$response      = \$statistics->getLanguageStats(\$resource);
                    \$languageStats = json_decode((string) \$response->getBody(), true);

                    foreach (\$languageStats[\x27data\x27] as \$stats) {
                        \$language = ltrim(\$stats[\x27relationships\x27][\x27language\x27][\x27data\x27][\x27id\x27], \x27l:\x27);
                        if (\x27en\x27 === \$language) {
                            continue;
                        }

                        // If we are filtering on a specific language, skip anything that doesn\x27t match
                        if (\$languageFilter && \$languageFilter !== \$language) {
                            continue;
                        }

                        \$output->writeln(\$this->translator->trans(\x27mautic.core.command.transifex_processing_language\x27, [\x27%language%\x27 => \$language]));

                        \$completed = \$stats[\x27attributes\x27][\x27translated_strings\x27] / \$stats[\x27attributes\x27][\x27total_strings\x27];

                        // We only want resources which are 80% completed
                        if (\$completed >= 0.8) {
                            \$path = \$translationDir.\$language.\x27/\x27.\$bundle.\x27/\x27.basename(\$file);
                            try {
                                \$promise = \$transifex->getApiConnector()->createPromise(\$translations->download(\$resource, \$language));
                                \$promise->setFilePath(\$path);
                                \$queue->enqueue(\$promise);
                            } catch (ResponseException \$responseException) {
                                \$output->writeln(\$this->translator->trans(\$responseException->getMessage()));
                            }
                        }
                    }
                } catch (\\Exception \$exception) {
                    \$output->writeln(\$this->translator->trans(\x27mautic.core.command.transifex_error_pulling_data\x27, [\x27%message%\x27 => \$exception->getMessage()]));

                    return Command::FAILURE;
                }
            }
        }

        \$transifex->getApiConnector()->fulfillPromises(
            \$queue,
            function (ResponseInterface \$response, Promise \$promise) use (\$output): void {
                try {
                    \$this->languageHelper->createLanguageFile(\$promise->getFilePath(), \$response->getBody()->__toString());
                } catch (\\Exception \$exception) {
                    \$output->writeln(\$exception->getMessage());
                }
            },
            function (ResponseException \$exception) use (\$output): void {
                \$output->writeln(\$exception->getMessage());
            }
        );

        \$output->writeln(\$this->translator->trans(\x27mautic.core.command.transifex_resource_downloaded\x27));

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
        return "@bundles/CoreBundle/Command/PullTransifexCommand.php";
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
        return new Source("", "@bundles/CoreBundle/Command/PullTransifexCommand.php", "/var/www/html/mautic/app/bundles/CoreBundle/Command/PullTransifexCommand.php");
    }
}
