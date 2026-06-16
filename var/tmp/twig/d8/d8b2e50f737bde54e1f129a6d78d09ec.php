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

/* @bundles/CoreBundle/Command/MessageOfTheDayCommand.php */
class __TwigTemplate_c53835257ec76cae9d43585d876768ae extends Template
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

use Mautic\\CoreBundle\\Exception\\MessageOfTheDayException;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Helper\\Helper;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Contracts\\HttpClient\\Exception\\ExceptionInterface;
use Symfony\\Contracts\\HttpClient\\HttpClientInterface;

#[AsCommand(
    name: \x27mautic:motd\x27,
    description: \x27Displays the Message of the Day\x27
)]
final class MessageOfTheDayCommand extends Command
{
    private const CHANNEL = \x27cli\x27;

    public function __construct(
        private readonly HttpClientInterface \$httpClient,
        private readonly CoreParametersHelper \$coreParametersHelper,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        try {
            \$json            = \$this->fetchMotdJson(\$output);
            \$messages        = \$this->getMessages(\$json);
            \$selectedMessage = \$this->selectMessage(\$messages);

            if (null === \$selectedMessage) {
                return Command::SUCCESS;
            }

            \$this->renderMessage(\$output, \$selectedMessage);
        } catch (MessageOfTheDayException \$e) {
            \$output->writeln(\x27<error>Failed to load MOTD: \x27.\$e->getMessage().\x27</error>\x27);

            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }

    private function fetchMotdJson(OutputInterface \$output): string
    {
        \$url = \$this->coreParametersHelper->get(\x27motd_url\x27);

        if (empty(\$url)) {
            throw new MessageOfTheDayException(\x27MOTD URL is not configured\x27);
        }

        if (false === filter_var(\$url, FILTER_VALIDATE_URL)) {
            throw new MessageOfTheDayException(\x27MOTD URL is not valid\x27);
        }

        \$cachePath = \$this->coreParametersHelper->get(\x27motd_cache_path\x27);
        \$cacheTtl  = (int) \$this->coreParametersHelper->get(\x27motd_cache_ttl\x27);

        if (is_file(\$cachePath) && time() - filemtime(\$cachePath) < \$cacheTtl) {
            \$cached = file_get_contents(\$cachePath);

            if (false !== \$cached) {
                return \$cached;
            }
        }

        try {
            \$response = \$this->httpClient->request(\x27GET\x27, \$url, [
                \x27timeout\x27 => 3,
                \x27headers\x27 => [
                    \x27Accept\x27 => \x27application/json\x27,
                ],
            ]);

            \$json = \$response->getContent();
        } catch (ExceptionInterface) {
            throw new MessageOfTheDayException(\x27Could not fetch motd.json\x27);
        }

        if (\x27\x27 === \$json) {
            throw new MessageOfTheDayException(\x27MOTD response was empty\x27);
        }

        \$written = file_put_contents(\$cachePath, \$json);

        if (false === \$written && \$output->isVerbose()) {
            \$output->writeln(\x27<error>Could not write MOTD cache to \x27.\$cachePath.\x27</error>\x27);
        }

        return \$json;
    }

    /**
     * @return array{
     *     timed: list<array{category: array{label: string}, lines: list<string>}>,
     *     timeless: list<array{category: array{label: string}, lines: list<string>}>
     * }
     */
    private function getMessages(string \$json): array
    {
        try {
            /** @var array{
             *     categories?: array<string, array{label: string}>,
             *     messages?: array<int, array{
             *         content: array<string, list<string>>,
             *         category: string,
             *         start: string|null,
             *         end: string|null
             *     }>
             * } \$data
             */
            \$data = json_decode(\$json, true, 512, JSON_THROW_ON_ERROR);
        } catch (\\JsonException) {
            throw new MessageOfTheDayException(\x27Could not decode MOTD JSON\x27);
        }

        \$messages = [\x27timed\x27 => [], \x27timeless\x27 => []];

        if (empty(\$data[\x27messages\x27]) || !is_array(\$data[\x27messages\x27])) {
            return \$messages;
        }

        if (empty(\$data[\x27categories\x27]) || !is_array(\$data[\x27categories\x27])) {
            return \$messages;
        }

        \$utc = new \\DateTimeZone(\x27UTC\x27);
        \$now = new \\DateTimeImmutable(\x27now\x27, \$utc);

        foreach (\$data[\x27messages\x27] as \$message) {
            if (empty(\$message[\x27content\x27]) || !is_array(\$message[\x27content\x27])) {
                continue;
            }

            if (empty(\$message[\x27content\x27][self::CHANNEL]) || !is_array(\$message[\x27content\x27][self::CHANNEL])) {
                continue;
            }

            if (empty(\$message[\x27category\x27])) {
                continue;
            }

            if (!isset(\$data[\x27categories\x27][\$message[\x27category\x27]])) {
                continue;
            }

            try {
                \$start = !empty(\$message[\x27start\x27]) ? new \\DateTimeImmutable(\$message[\x27start\x27], \$utc) : null;
                \$end   = !empty(\$message[\x27end\x27]) ? new \\DateTimeImmutable(\$message[\x27end\x27], \$utc) : null;
            } catch (\\Exception) {
                continue;
            }

            if (null !== \$start && \$now < \$start) {
                continue;
            }

            if (null !== \$end && \$now > \$end) {
                continue;
            }

            \$pool = (null !== \$start && null !== \$end) ? \x27timed\x27 : \x27timeless\x27;

            \$messages[\$pool][] = [
                \x27category\x27 => \$data[\x27categories\x27][\$message[\x27category\x27]],
                \x27lines\x27    => \$message[\x27content\x27][self::CHANNEL],
            ];
        }

        return \$messages;
    }

    /**
     * @param array{
     *     timed: list<array{category: array{label: string}, lines: list<string>}>,
     *     timeless: list<array{category: array{label: string}, lines: list<string>}>
     * } \$messages
     *
     * @return array{category: array{label: string}, lines: list<string>}|null
     */
    private function selectMessage(array \$messages): ?array
    {
        [\x27timed\x27 => \$timed, \x27timeless\x27 => \$timeless] = \$messages;

        if ([] === \$timed && [] === \$timeless) {
            return null;
        }

        if ([] === \$timed) {
            return \$timeless[array_rand(\$timeless)];
        }

        if ([] === \$timeless) {
            return \$timed[array_rand(\$timed)];
        }

        // When both sets are non-empty, pick timed message 75% of the time
        \$pool = (random_int(1, 100) <= 75) ? \$timed : \$timeless;

        return \$pool[array_rand(\$pool)];
    }

    /**
     * @param array{category: array{label: string}, lines: list<string>} \$message
     */
    private function renderMessage(OutputInterface \$output, array \$message): void
    {
        \$label = \$message[\x27category\x27][\x27label\x27];
        \$lines = \$message[\x27lines\x27];

        if ([] === \$lines) {
            return;
        }

        \$horizontalPadding = 2;
        \$contentIndent     = 3;

        \$labelWidth       = Helper::width(\$label);
        \$longestLineWidth = max(array_map(
            static fn (string \$line): int => Helper::width(\$line),
            \$lines
        ));

        \$longest = max(
            \$longestLineWidth + \$contentIndent,
            \$labelWidth
        );

        \$padding = str_repeat(\x27 \x27, \$longest + \$horizontalPadding * 2);

        \$output->writeln(\x27\x27);
        \$output->writeln(\x27<fg=white;bg=blue>\x27.\$padding.\x27</>\x27);
        \$output->writeln(
            \x27<fg=white;bg=blue>\x27.
            str_repeat(\x27 \x27, \$horizontalPadding).
            \$label.
            str_repeat(\x27 \x27, \$longest - \$labelWidth + \$horizontalPadding).
            \x27</>\x27
        );
        \$output->writeln(\x27<fg=white;bg=blue>\x27.\$padding.\x27</>\x27);

        foreach (\$lines as \$line) {
            \$lineWidth = Helper::width(\$line);
            \$output->writeln(
                \x27<fg=white;bg=blue>\x27.
                str_repeat(\x27 \x27, \$horizontalPadding + \$contentIndent).
                \$line.
                str_repeat(\x27 \x27, \$longest - \$lineWidth - \$contentIndent + \$horizontalPadding).
                \x27</>\x27
            );
        }

        \$output->writeln(\x27<fg=white;bg=blue>\x27.\$padding.\x27</>\x27);
        \$output->writeln(\x27\x27);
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
        return "@bundles/CoreBundle/Command/MessageOfTheDayCommand.php";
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
        return new Source("", "@bundles/CoreBundle/Command/MessageOfTheDayCommand.php", "/var/www/html/mautic/app/bundles/CoreBundle/Command/MessageOfTheDayCommand.php");
    }
}
