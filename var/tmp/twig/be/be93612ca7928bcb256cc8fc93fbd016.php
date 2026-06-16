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

/* @bundles/CoreBundle/Command/PushTransifexCommand.php */
class __TwigTemplate_378cf140443eeaa244fcb44a0abf9161 extends Template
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
use Mautic\\CoreBundle\\Helper\\UrlHelper;
use Mautic\\Transifex\\Connector\\Resources;
use Mautic\\Transifex\\Exception\\InvalidConfigurationException;
use Mautic\\Transifex\\Exception\\ResponseException;
use Mautic\\Transifex\\Exception\\TransifexException;
use Mautic\\Transifex\\Promise;
use Psr\\Http\\Message\\ResponseInterface;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * CLI Command to push language resources to Transifex.
 */
#[AsCommand(
    name: PushTransifexCommand::NAME,
    description: \x27Pushes Mautic translation resources to Transifex\x27
)]
class PushTransifexCommand extends Command
{
    public const NAME = \x27mautic:transifex:push\x27;

    public function __construct(
        private TransifexFactory \$transifexFactory,
        private TranslatorInterface \$translator,
        private LanguageHelper \$languageHelper,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        \$this
            ->addOption(\x27bundle\x27, null, InputOption::VALUE_OPTIONAL, \x27Optional bundle to pull. Example value: WebhookBundle\x27, null)
            ->setHelp(<<<\x27EOT\x27
The <info>%command.name%</info> command is used to push translation resources to Transifex

<info>php %command.full_name%</info>

You can optionally choose to update resources for one bundle only with the --bundle option:

<info>php %command.full_name% --bundle AssetBundle</info>
EOT
            );
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$bundleFilter = \$input->getOption(\x27bundle\x27);
        \$files        = \$this->languageHelper->getLanguageFiles(\$bundleFilter ? [\$bundleFilter] : []);

        try {
            \$transifex = \$this->transifexFactory->getTransifex();
        } catch (InvalidConfigurationException) {
            \$output->writeln(\$this->translator->trans(
                \x27mautic.core.command.transifex_no_credentials\x27)
            );

            return Command::FAILURE;
        }

        \$resources = \$transifex->getConnector(Resources::class);
        \\assert(\$resources instanceof Resources);

        \$existingResources = json_decode((string) \$resources->getAll()->getBody(), true);
        \$promises          = new \\SplQueue();

        foreach (\$files as \$bundle => \$stringFiles) {
            foreach (\$stringFiles as \$file) {
                \$name    = \$bundle.\x27 \x27.str_replace(\x27.ini\x27, \x27\x27, basename(\$file));
                \$alias   = UrlHelper::stringURLUnicodeSlug(\$name);
                \$content = file_get_contents(\$file);
                \$output->writeln(
                    \$this->translator->trans(
                        \x27mautic.core.command.transifex_processing_resource\x27,
                        [\x27%resource%\x27 => \$name]
                    )
                );

                try {
                    if (false === \$content) {
                        throw new \\RuntimeException(\x27Unable to read file \x27.\$file);
                    }

                    if (!\$resources->resourceExists(\$existingResources[\x27data\x27], \$alias)) {
                        \$resources->create(\$name, \$alias, \x27INI\x27);
                        \$output->writeln(
                            \$this->translator->trans(\x27mautic.core.command.transifex_resource_created\x27)
                        );
                    }

                    \$promise = \$transifex->getApiConnector()->createPromise(
                        \$resources->uploadContent(\$alias, \$content, true)
                    );
                    \$promise->setFilePath(\$file);
                    \$promises->enqueue(\$promise);
                } catch (TransifexException \$exception) {
                    \$output->writeln(
                        \$this->translator->trans(
                            \x27mautic.core.command.transifex_error_pushing_data\x27,
                            [\x27%message%\x27 => \$exception->getMessage()]
                        )
                    );
                }
            }
        }

        \$transifex->getApiConnector()->fulfillPromises(
            \$promises,
            function (ResponseInterface \$response, Promise \$promise) use (\$output): void {
                \$output->writeln(
                    \$this->translator->trans(
                        \x27mautic.core.command.transifex_resource_updated\x27,
                        [\x27%file%\x27 => \$promise->getFilePath()]
                    )
                );
            },
            function (ResponseException \$exception, Promise \$promise) use (\$output): void {
                \$output->writeln(\$promise->getFilePath());
                \$output->writeln(\$exception->getMessage());
            }
        );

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
        return "@bundles/CoreBundle/Command/PushTransifexCommand.php";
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
        return new Source("", "@bundles/CoreBundle/Command/PushTransifexCommand.php", "/var/www/html/mautic/app/bundles/CoreBundle/Command/PushTransifexCommand.php");
    }
}
